<?php
class OrderController
{
    public static function index(): void
    {
        // Kitchen view
        if (isset($_GET['kitchen']) && $_GET['kitchen'] === 'true') {
            Response::success(Order::kitchenOrders());
            return;
        }

        $page = (int)($_GET['page'] ?? 1);
        $limit = min((int)($_GET['limit'] ?? DEFAULT_PAGE_SIZE), MAX_PAGE_SIZE);
        $search = $_GET['search'] ?? '';
        $status = $_GET['status'] ?? '';

        $orders = Order::paginate($page, $limit, $search, $status);
        $total = Order::count($search, $status);
        Response::paginated($orders, $total, $page, $limit);
    }

    public static function show(int $id): void
    {
        $order = Order::find($id);
        if (!$order) Response::notFound('Order not found');
        Response::success($order);
    }

    public static function store(): void
    {
        $data = Validator::body();

        $validator = Validator::make($data)
            ->in('order_type', ['Dine-in', 'Takeaway', 'Delivery']);
        $validator->validate();

        if (empty($data['items']) || !is_array($data['items'])) {
            Response::error('Order must have at least one item', 400);
        }

        // Validate and calculate items
        $subtotal = 0;
        $itemsData = [];
        foreach ($data['items'] as $item) {
            if (empty($item['menu_item_id']) || empty($item['quantity'])) {
                Response::error('Each item must have menu_item_id and quantity', 400);
            }
            $menuItem = MenuItem::find((int)$item['menu_item_id']);
            if (!$menuItem) {
                Response::error('Menu item not found: ' . $item['menu_item_id'], 404);
            }
            if ($menuItem['availability'] !== 'Available') {
                Response::error('Menu item is unavailable: ' . $menuItem['name'], 400);
            }
            $qty = (int)$item['quantity'];
            $totalPrice = $menuItem['price'] * $qty;
            $subtotal += $totalPrice;
            $itemsData[] = [
                'menu_item_id' => $menuItem['id'],
                'quantity'     => $qty,
                'unit_price'   => $menuItem['price'],
                'total_price'  => $totalPrice,
                'notes'        => $item['notes'] ?? null
            ];
        }

        // Validate table if dine-in
        if (($data['order_type'] ?? 'Dine-in') === 'Dine-in' && !empty($data['table_id'])) {
            $table = RestaurantTable::find((int)$data['table_id']);
            if (!$table) Response::notFound('Table not found');
        }

        // Calculate totals
        $taxRate = (float)($data['tax_rate'] ?? Setting::get('tax_rate', DEFAULT_TAX_RATE));
        $discount = (float)($data['discount'] ?? 0);
        $taxAmount = round($subtotal * ($taxRate / 100), 2);
        $total = round($subtotal + $taxAmount - $discount, 2);

        // Get employee from logged in user
        $employeeId = null;
        $db = Database::getInstance();
        $empStmt = $db->prepare("SELECT id FROM employees WHERE user_id = ?");
        $empStmt->execute([Auth::id()]);
        $emp = $empStmt->fetch();
        if ($emp) $employeeId = $emp['id'];

        // Create order
        $orderId = Order::create([
            'order_number' => Order::generateOrderNumber(),
            'customer_id'  => $data['customer_id'] ?? null,
            'table_id'     => $data['table_id'] ?? null,
            'employee_id'  => $employeeId,
            'status'       => 'Pending',
            'order_type'   => $data['order_type'] ?? 'Dine-in',
            'subtotal'     => $subtotal,
            'tax_rate'     => $taxRate,
            'tax_amount'   => $taxAmount,
            'discount'     => $discount,
            'total'        => $total,
            'notes'        => $data['notes'] ?? null
        ]);

        // Create order items
        foreach ($itemsData as $itemData) {
            $itemData['order_id'] = $orderId;
            OrderItem::create($itemData);
        }

        // Update table status
        if (!empty($data['table_id'])) {
            RestaurantTable::updateStatus((int)$data['table_id'], 'Occupied');
        }

        $order = Order::find($orderId);

        // Notify chefs
        Notification::notifyRole(ROLE_CHEF, 'New Order', "Order #{$order['order_number']} is ready for preparation", 'order', '/kitchen');
        // Notify admin
        Notification::notifyRole(ROLE_ADMIN, 'New Order', "New order #{$order['order_number']} placed" . ($order['table_number'] ? " for Table {$order['table_number']}" : ''), 'order', "/orders/{$orderId}");

        ActivityLog::log('create', 'orders', 'Created order: ' . $order['order_number']);
        Response::created($order, 'Order created successfully');
    }

    public static function update(int $id): void
    {
        $order = Order::find($id);
        if (!$order) Response::notFound('Order not found');

        $data = Validator::body();

        if (isset($data['status'])) {
            $allowedStatuses = ['Pending', 'Preparing', 'Ready', 'Served', 'Paid', 'Cancelled'];
            if (!in_array($data['status'], $allowedStatuses)) {
                Response::error('Invalid status', 400);
            }

            // Update order item statuses when order status changes
            if (in_array($data['status'], ['Preparing', 'Ready', 'Served', 'Cancelled'])) {
                OrderItem::updateStatusByOrder($id, $data['status']);
            }

            // If cancelled, free the table
            if ($data['status'] === 'Cancelled' && $order['table_id']) {
                RestaurantTable::updateStatus((int)$order['table_id'], 'Cleaning');
                ActivityLog::log('cancel', 'orders', 'Cancelled order: ' . $order['order_number']);
            }

            // If served, notify cashiers
            if ($data['status'] === 'Ready') {
                Notification::notifyRole(ROLE_WAITER, 'Order Ready', "Order #{$order['order_number']} is ready to serve" . ($order['table_number'] ? " at Table {$order['table_number']}" : ''), 'order', "/orders/{$id}");
            }
        }

        Order::update($id, $data);
        Response::success(Order::find($id), 'Order updated successfully');
    }

    public static function updateStatus(int $id): void
    {
        $order = Order::find($id);
        if (!$order) Response::notFound('Order not found');

        $data = Validator::body();
        if (empty($data['status'])) {
            Response::error('Status is required', 400);
        }

        $data_update = ['status' => $data['status']];
        self::update($id);
    }

    public static function destroy(int $id): void
    {
        $order = Order::find($id);
        if (!$order) Response::notFound('Order not found');

        if ($order['table_id']) {
            RestaurantTable::updateStatus((int)$order['table_id'], 'Available');
        }

        Order::delete($id);
        ActivityLog::log('delete', 'orders', 'Deleted order: ' . $order['order_number']);
        Response::success(null, 'Order deleted successfully');
    }
}

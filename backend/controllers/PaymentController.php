<?php
class PaymentController
{
    public static function index(): void
    {
        $page = (int)($_GET['page'] ?? 1);
        $limit = min((int)($_GET['limit'] ?? DEFAULT_PAGE_SIZE), MAX_PAGE_SIZE);
        $search = $_GET['search'] ?? '';
        $status = $_GET['status'] ?? '';
        $method = $_GET['method'] ?? '';

        $payments = Payment::paginate($page, $limit, $search, $status, $method);
        $total = Payment::count($search, $status, $method);
        Response::paginated($payments, $total, $page, $limit);
    }

    public static function show(int $id): void
    {
        $payment = Payment::find($id);
        if (!$payment) Response::notFound('Payment not found');
        Response::success($payment);
    }

    public static function store(): void
    {
        $data = Validator::body();

        $validator = Validator::make($data)
            ->required('order_id')
            ->required('payment_method')
            ->required('paid_amount')
            ->numeric('paid_amount')
            ->in('payment_method', ['Cash', 'Card', 'Mobile']);
        $validator->validate();

        // Find order
        $order = Order::find((int)$data['order_id']);
        if (!$order) Response::notFound('Order not found');

        // Check if already paid
        $existingPayment = Payment::findByOrderId((int)$data['order_id']);
        if ($existingPayment && $existingPayment['status'] === 'Completed') {
            Response::error('This order has already been paid', 400);
        }

        $amount = (float)$order['total'];
        $paidAmount = (float)$data['paid_amount'];

        if ($paidAmount < $amount) {
            Response::error('Paid amount must be at least ' . $amount, 400);
        }

        $changeAmount = round($paidAmount - $amount, 2);

        $paymentId = Payment::create([
            'order_id'       => $order['id'],
            'amount'         => $amount,
            'payment_method' => $data['payment_method'],
            'status'         => 'Completed',
            'transaction_ref'=> Payment::generateRef(),
            'paid_amount'    => $paidAmount,
            'change_amount'  => $changeAmount,
            'notes'          => $data['notes'] ?? null,
            'paid_at'        => date('Y-m-d H:i:s')
        ]);

        // Update order status to Paid
        Order::updateStatus($order['id'], 'Paid');

        // Free the table
        if ($order['table_id']) {
            RestaurantTable::updateStatus((int)$order['table_id'], 'Cleaning');
        }

        // Notifications
        Notification::notifyRole(ROLE_ADMIN, 'Payment Received', "Payment of $" . number_format($amount, 2) . " received for Order #{$order['order_number']}", 'payment', "/payments/{$paymentId}");

        ActivityLog::log('create', 'payments', "Processed payment $" . number_format($amount, 2) . " for order #{$order['order_number']}");

        Response::created(Payment::find($paymentId), 'Payment processed successfully');
    }
}

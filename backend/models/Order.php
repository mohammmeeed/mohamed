<?php
class Order
{
    public static function paginate(int $page = 1, int $limit = 10, string $search = '', string $status = ''): array
    {
        $db = Database::getInstance();
        $offset = ($page - 1) * $limit;
        $sql = "
            SELECT o.*,
                   CONCAT(c.first_name, ' ', c.last_name) as customer_name,
                   rt.table_number,
                   CONCAT(e.first_name, ' ', e.last_name) as employee_name
            FROM orders o
            LEFT JOIN customers c ON o.customer_id = c.id
            LEFT JOIN restaurant_tables rt ON o.table_id = rt.id
            LEFT JOIN employees e ON o.employee_id = e.id
        ";
        $where = [];
        $params = [];
        if ($search) {
            $where[] = "(o.order_number LIKE ? OR CONCAT(c.first_name, ' ', c.last_name) LIKE ?)";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }
        if ($status) {
            $where[] = "o.status = ?";
            $params[] = $status;
        }
        if ($where) {
            $sql .= " WHERE " . implode(' AND ', $where);
        }
        $sql .= " ORDER BY o.created_at DESC LIMIT $limit OFFSET $offset";
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function count(string $search = '', string $status = ''): int
    {
        $db = Database::getInstance();
        $sql = "
            SELECT COUNT(*) FROM orders o
            LEFT JOIN customers c ON o.customer_id = c.id
        ";
        $where = [];
        $params = [];
        if ($search) {
            $where[] = "(o.order_number LIKE ? OR CONCAT(c.first_name, ' ', c.last_name) LIKE ?)";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }
        if ($status) {
            $where[] = "o.status = ?";
            $params[] = $status;
        }
        if ($where) {
            $sql .= " WHERE " . implode(' AND ', $where);
        }
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public static function find(int $id): ?array
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("
            SELECT o.*,
                   CONCAT(c.first_name, ' ', c.last_name) as customer_name, c.phone as customer_phone, c.email as customer_email,
                   rt.table_number, rt.capacity as table_capacity,
                   CONCAT(e.first_name, ' ', e.last_name) as employee_name
            FROM orders o
            LEFT JOIN customers c ON o.customer_id = c.id
            LEFT JOIN restaurant_tables rt ON o.table_id = rt.id
            LEFT JOIN employees e ON o.employee_id = e.id
            WHERE o.id = ?
        ");
        $stmt->execute([$id]);
        $order = $stmt->fetch();
        if ($order) {
            $order['items'] = OrderItem::getByOrderId($id);
            $order['payment'] = Payment::findByOrderId($id);
        }
        return $order ?: null;
    }

    public static function create(array $data): int
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("
            INSERT INTO orders (order_number, customer_id, table_id, employee_id, status, order_type, subtotal, tax_rate, tax_amount, discount, total, notes)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $data['order_number'],
            $data['customer_id'] ?? null,
            $data['table_id'] ?? null,
            $data['employee_id'] ?? null,
            $data['status'] ?? 'Pending',
            $data['order_type'] ?? 'Dine-in',
            $data['subtotal'] ?? 0,
            $data['tax_rate'] ?? DEFAULT_TAX_RATE,
            $data['tax_amount'] ?? 0,
            $data['discount'] ?? 0,
            $data['total'] ?? 0,
            $data['notes'] ?? null
        ]);
        return (int)$db->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $db = Database::getInstance();
        $fields = [];
        $values = [];
        foreach (['customer_id', 'table_id', 'employee_id', 'status', 'order_type', 'subtotal', 'tax_rate', 'tax_amount', 'discount', 'total', 'notes'] as $field) {
            if (array_key_exists($field, $data)) {
                $fields[] = "$field = ?";
                $values[] = $data[$field];
            }
        }
        if (empty($fields)) return false;
        $values[] = $id;
        $stmt = $db->prepare("UPDATE orders SET " . implode(', ', $fields) . " WHERE id = ?");
        return $stmt->execute($values);
    }

    public static function delete(int $id): bool
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("DELETE FROM orders WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public static function updateStatus(int $id, string $status): bool
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE orders SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }

    public static function generateOrderNumber(): string
    {
        $db = Database::getInstance();
        $date = date('Ymd');
        $stmt = $db->prepare("SELECT COUNT(*) FROM orders WHERE DATE(created_at) = CURDATE()");
        $stmt->execute();
        $count = (int)$stmt->fetchColumn() + 1;
        return "ORD-{$date}" . str_pad($count, 3, '0', STR_PAD_LEFT);
    }

    public static function todayRevenue(): float
    {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT COALESCE(SUM(total), 0) FROM orders WHERE DATE(created_at) = CURDATE() AND status IN ('Served', 'Paid')");
        return (float)$stmt->fetchColumn();
    }

    public static function monthlyRevenue(): float
    {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT COALESCE(SUM(total), 0) FROM orders WHERE MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE()) AND status IN ('Served', 'Paid')");
        return (float)$stmt->fetchColumn();
    }

    public static function todayCount(): int
    {
        $db = Database::getInstance();
        return (int)$db->query("SELECT COUNT(*) FROM orders WHERE DATE(created_at) = CURDATE()")->fetchColumn();
    }

    public static function pendingCount(): int
    {
        $db = Database::getInstance();
        return (int)$db->query("SELECT COUNT(*) FROM orders WHERE status IN ('Pending', 'Preparing')")->fetchColumn();
    }

    public static function recentOrders(int $limit = 5): array
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("
            SELECT o.id, o.order_number, o.status, o.total, o.created_at, o.order_type,
                   CONCAT(c.first_name, ' ', c.last_name) as customer_name,
                   rt.table_number
            FROM orders o
            LEFT JOIN customers c ON o.customer_id = c.id
            LEFT JOIN restaurant_tables rt ON o.table_id = rt.id
            ORDER BY o.created_at DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    public static function kitchenOrders(): array
    {
        $db = Database::getInstance();
        $stmt = $db->query("
            SELECT o.id, o.order_number, o.status, o.notes, o.created_at, o.order_type,
                   rt.table_number,
                   CONCAT(e.first_name, ' ', e.last_name) as waiter_name
            FROM orders o
            LEFT JOIN restaurant_tables rt ON o.table_id = rt.id
            LEFT JOIN employees e ON o.employee_id = e.id
            WHERE o.status IN ('Pending', 'Preparing', 'Ready')
            ORDER BY 
                CASE o.status 
                    WHEN 'Pending' THEN 1 
                    WHEN 'Preparing' THEN 2 
                    WHEN 'Ready' THEN 3 
                END,
                o.created_at ASC
        ");
        $orders = $stmt->fetchAll();
        foreach ($orders as &$order) {
            $order['items'] = OrderItem::getByOrderId($order['id']);
        }
        return $orders;
    }

    public static function revenueByPeriod(string $startDate, string $endDate): array
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("
            SELECT DATE(created_at) as date, 
                   COUNT(*) as order_count,
                   SUM(total) as revenue
            FROM orders 
            WHERE DATE(created_at) BETWEEN ? AND ? 
            AND status IN ('Served', 'Paid')
            GROUP BY DATE(created_at) 
            ORDER BY date
        ");
        $stmt->execute([$startDate, $endDate]);
        return $stmt->fetchAll();
    }

    public static function statusDistribution(): array
    {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT status, COUNT(*) as count FROM orders GROUP BY status");
        return $stmt->fetchAll();
    }

    public static function totalCount(): int
    {
        $db = Database::getInstance();
        return (int)$db->query("SELECT COUNT(*) FROM orders")->fetchColumn();
    }
}

<?php
class Payment
{
    public static function paginate(int $page = 1, int $limit = 10, string $search = '', string $status = '', string $method = ''): array
    {
        $db = Database::getInstance();
        $offset = ($page - 1) * $limit;
        $sql = "
            SELECT p.*, o.order_number, o.total as order_total,
                   CONCAT(c.first_name, ' ', c.last_name) as customer_name,
                   rt.table_number
            FROM payments p
            JOIN orders o ON p.order_id = o.id
            LEFT JOIN customers c ON o.customer_id = c.id
            LEFT JOIN restaurant_tables rt ON o.table_id = rt.id
        ";
        $where = [];
        $params = [];
        if ($search) {
            $where[] = "(o.order_number LIKE ? OR p.transaction_ref LIKE ? OR CONCAT(c.first_name, ' ', c.last_name) LIKE ?)";
            $params[] = "%$search%";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }
        if ($status) {
            $where[] = "p.status = ?";
            $params[] = $status;
        }
        if ($method) {
            $where[] = "p.payment_method = ?";
            $params[] = $method;
        }
        if ($where) {
            $sql .= " WHERE " . implode(' AND ', $where);
        }
        $sql .= " ORDER BY p.created_at DESC LIMIT $limit OFFSET $offset";
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function count(string $search = '', string $status = '', string $method = ''): int
    {
        $db = Database::getInstance();
        $sql = "
            SELECT COUNT(*) FROM payments p
            JOIN orders o ON p.order_id = o.id
            LEFT JOIN customers c ON o.customer_id = c.id
        ";
        $where = [];
        $params = [];
        if ($search) {
            $where[] = "(o.order_number LIKE ? OR p.transaction_ref LIKE ? OR CONCAT(c.first_name, ' ', c.last_name) LIKE ?)";
            $params[] = "%$search%";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }
        if ($status) {
            $where[] = "p.status = ?";
            $params[] = $status;
        }
        if ($method) {
            $where[] = "p.payment_method = ?";
            $params[] = $method;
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
            SELECT p.*, o.order_number, o.subtotal as order_subtotal, o.tax_amount, o.discount, o.total as order_total, o.order_type,
                   CONCAT(c.first_name, ' ', c.last_name) as customer_name, c.email as customer_email, c.phone as customer_phone,
                   rt.table_number,
                   CONCAT(e.first_name, ' ', e.last_name) as employee_name
            FROM payments p
            JOIN orders o ON p.order_id = o.id
            LEFT JOIN customers c ON o.customer_id = c.id
            LEFT JOIN restaurant_tables rt ON o.table_id = rt.id
            LEFT JOIN employees e ON o.employee_id = e.id
            WHERE p.id = ?
        ");
        $stmt->execute([$id]);
        $payment = $stmt->fetch();
        if ($payment) {
            $payment['items'] = OrderItem::getByOrderId($payment['order_id']);
        }
        return $payment ?: null;
    }

    public static function findByOrderId(int $orderId): ?array
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM payments WHERE order_id = ? ORDER BY created_at DESC LIMIT 1");
        $stmt->execute([$orderId]);
        return $stmt->fetch() ?: null;
    }

    public static function create(array $data): int
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("
            INSERT INTO payments (order_id, amount, payment_method, status, transaction_ref, paid_amount, change_amount, notes, paid_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $data['order_id'],
            $data['amount'],
            $data['payment_method'] ?? 'Cash',
            $data['status'] ?? 'Completed',
            $data['transaction_ref'] ?? null,
            $data['paid_amount'] ?? $data['amount'],
            $data['change_amount'] ?? 0,
            $data['notes'] ?? null,
            $data['paid_at'] ?? date('Y-m-d H:i:s')
        ]);
        return (int)$db->lastInsertId();
    }

    public static function generateRef(): string
    {
        $date = date('Ymd');
        $db = Database::getInstance();
        $stmt = $db->query("SELECT COUNT(*) FROM payments WHERE DATE(created_at) = CURDATE()");
        $count = (int)$stmt->fetchColumn() + 1;
        return "PAY-{$date}" . str_pad($count, 3, '0', STR_PAD_LEFT);
    }

    public static function todayTotal(): float
    {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT COALESCE(SUM(amount), 0) FROM payments WHERE DATE(paid_at) = CURDATE() AND status = 'Completed'");
        return (float)$stmt->fetchColumn();
    }

    public static function revenueByMethod(): array
    {
        $db = Database::getInstance();
        $stmt = $db->query("
            SELECT payment_method, COUNT(*) as count, SUM(amount) as total
            FROM payments WHERE status = 'Completed'
            GROUP BY payment_method
        ");
        return $stmt->fetchAll();
    }
}

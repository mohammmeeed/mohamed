<?php
class Customer
{
    public static function paginate(int $page = 1, int $limit = 10, string $search = ''): array
    {
        $db = Database::getInstance();
        $offset = ($page - 1) * $limit;
        $sql = "SELECT c.*, 
                (SELECT COUNT(*) FROM orders WHERE customer_id = c.id) as total_orders,
                (SELECT COALESCE(SUM(total), 0) FROM orders WHERE customer_id = c.id AND status = 'Paid') as total_spent
                FROM customers c";
        $params = [];
        if ($search) {
            $sql .= " WHERE c.first_name LIKE ? OR c.last_name LIKE ? OR c.email LIKE ? OR c.phone LIKE ?";
            $params = ["%$search%", "%$search%", "%$search%", "%$search%"];
        }
        $sql .= " ORDER BY c.created_at DESC LIMIT $limit OFFSET $offset";
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function count(string $search = ''): int
    {
        $db = Database::getInstance();
        $sql = "SELECT COUNT(*) FROM customers c";
        $params = [];
        if ($search) {
            $sql .= " WHERE c.first_name LIKE ? OR c.last_name LIKE ? OR c.email LIKE ? OR c.phone LIKE ?";
            $params = ["%$search%", "%$search%", "%$search%", "%$search%"];
        }
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public static function find(int $id): ?array
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("
            SELECT c.*, 
                (SELECT COUNT(*) FROM orders WHERE customer_id = c.id) as total_orders,
                (SELECT COALESCE(SUM(total), 0) FROM orders WHERE customer_id = c.id AND status = 'Paid') as total_spent
            FROM customers c WHERE c.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function all(): array
    {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT * FROM customers WHERE status = 'active' ORDER BY first_name");
        return $stmt->fetchAll();
    }

    public static function create(array $data): int
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("
            INSERT INTO customers (first_name, last_name, email, phone, address, notes, status)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $data['first_name'],
            $data['last_name'],
            $data['email'] ?? null,
            $data['phone'] ?? null,
            $data['address'] ?? null,
            $data['notes'] ?? null,
            $data['status'] ?? 'active'
        ]);
        return (int)$db->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $db = Database::getInstance();
        $fields = [];
        $values = [];
        foreach (['first_name', 'last_name', 'email', 'phone', 'address', 'notes', 'status'] as $field) {
            if (array_key_exists($field, $data)) {
                $fields[] = "$field = ?";
                $values[] = $data[$field];
            }
        }
        if (empty($fields)) return false;
        $values[] = $id;
        $stmt = $db->prepare("UPDATE customers SET " . implode(', ', $fields) . " WHERE id = ?");
        return $stmt->execute($values);
    }

    public static function delete(int $id): bool
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("DELETE FROM customers WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public static function totalCount(): int
    {
        $db = Database::getInstance();
        return (int)$db->query("SELECT COUNT(*) FROM customers")->fetchColumn();
    }

    public static function getOrders(int $id): array
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("
            SELECT o.*, rt.table_number
            FROM orders o
            LEFT JOIN restaurant_tables rt ON o.table_id = rt.id
            WHERE o.customer_id = ?
            ORDER BY o.created_at DESC
        ");
        $stmt->execute([$id]);
        return $stmt->fetchAll();
    }
}

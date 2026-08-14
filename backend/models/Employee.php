<?php
class Employee
{
    public static function paginate(int $page = 1, int $limit = 10, string $search = ''): array
    {
        $db = Database::getInstance();
        $offset = ($page - 1) * $limit;
        $sql = "
            SELECT e.*, u.username, u.email as user_email, r.name as role_name
            FROM employees e
            LEFT JOIN users u ON e.user_id = u.id
            LEFT JOIN roles r ON u.role_id = r.id
        ";
        $params = [];
        if ($search) {
            $sql .= " WHERE e.first_name LIKE ? OR e.last_name LIKE ? OR e.email LIKE ? OR e.phone LIKE ?";
            $params = ["%$search%", "%$search%", "%$search%", "%$search%"];
        }
        $sql .= " ORDER BY e.created_at DESC LIMIT $limit OFFSET $offset";
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function count(string $search = ''): int
    {
        $db = Database::getInstance();
        $sql = "SELECT COUNT(*) FROM employees e";
        $params = [];
        if ($search) {
            $sql .= " WHERE e.first_name LIKE ? OR e.last_name LIKE ? OR e.email LIKE ? OR e.phone LIKE ?";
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
            SELECT e.*, u.username, u.email as user_email, r.name as role_name
            FROM employees e
            LEFT JOIN users u ON e.user_id = u.id
            LEFT JOIN roles r ON u.role_id = r.id
            WHERE e.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function all(): array
    {
        $db = Database::getInstance();
        $stmt = $db->query("
            SELECT e.*, u.username, r.name as role_name
            FROM employees e
            LEFT JOIN users u ON e.user_id = u.id
            LEFT JOIN roles r ON u.role_id = r.id
            WHERE e.status = 'active'
            ORDER BY e.first_name
        ");
        return $stmt->fetchAll();
    }

    public static function create(array $data): int
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("
            INSERT INTO employees (user_id, first_name, last_name, email, phone, address, salary, hire_date, image, position, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $data['user_id'] ?? null,
            $data['first_name'],
            $data['last_name'],
            $data['email'] ?? null,
            $data['phone'] ?? null,
            $data['address'] ?? null,
            $data['salary'] ?? 0,
            $data['hire_date'],
            $data['image'] ?? null,
            $data['position'] ?? null,
            $data['status'] ?? 'active'
        ]);
        return (int)$db->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $db = Database::getInstance();
        $fields = [];
        $values = [];
        $updatable = ['user_id', 'first_name', 'last_name', 'email', 'phone', 'address', 'salary', 'hire_date', 'image', 'position', 'status'];
        foreach ($updatable as $field) {
            if (array_key_exists($field, $data)) {
                $fields[] = "$field = ?";
                $values[] = $data[$field];
            }
        }
        if (empty($fields)) return false;
        $values[] = $id;
        $stmt = $db->prepare("UPDATE employees SET " . implode(', ', $fields) . " WHERE id = ?");
        return $stmt->execute($values);
    }

    public static function delete(int $id): bool
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("DELETE FROM employees WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public static function totalCount(): int
    {
        $db = Database::getInstance();
        return (int)$db->query("SELECT COUNT(*) FROM employees WHERE status = 'active'")->fetchColumn();
    }
}

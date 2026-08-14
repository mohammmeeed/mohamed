<?php
class RestaurantTable
{
    public static function all(): array
    {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT * FROM restaurant_tables ORDER BY table_number");
        return $stmt->fetchAll();
    }

    public static function paginate(int $page = 1, int $limit = 10, string $search = '', string $status = ''): array
    {
        $db = Database::getInstance();
        $offset = ($page - 1) * $limit;
        $sql = "SELECT * FROM restaurant_tables";
        $params = [];
        $where = [];
        if ($search) {
            $where[] = "(table_number LIKE ? OR location LIKE ?)";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }
        if ($status) {
            $where[] = "status = ?";
            $params[] = $status;
        }
        if ($where) {
            $sql .= " WHERE " . implode(' AND ', $where);
        }
        $sql .= " ORDER BY table_number LIMIT $limit OFFSET $offset";
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function count(string $search = '', string $status = ''): int
    {
        $db = Database::getInstance();
        $sql = "SELECT COUNT(*) FROM restaurant_tables";
        $params = [];
        $where = [];
        if ($search) {
            $where[] = "(table_number LIKE ? OR location LIKE ?)";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }
        if ($status) {
            $where[] = "status = ?";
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
        $stmt = $db->prepare("SELECT * FROM restaurant_tables WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function create(array $data): int
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("
            INSERT INTO restaurant_tables (table_number, capacity, status, location, notes)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $data['table_number'],
            $data['capacity'] ?? 4,
            $data['status'] ?? 'Available',
            $data['location'] ?? 'Main Hall',
            $data['notes'] ?? null
        ]);
        return (int)$db->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $db = Database::getInstance();
        $fields = [];
        $values = [];
        foreach (['table_number', 'capacity', 'status', 'location', 'notes'] as $field) {
            if (array_key_exists($field, $data)) {
                $fields[] = "$field = ?";
                $values[] = $data[$field];
            }
        }
        if (empty($fields)) return false;
        $values[] = $id;
        $stmt = $db->prepare("UPDATE restaurant_tables SET " . implode(', ', $fields) . " WHERE id = ?");
        return $stmt->execute($values);
    }

    public static function delete(int $id): bool
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("DELETE FROM restaurant_tables WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public static function updateStatus(int $id, string $status): bool
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE restaurant_tables SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }

    public static function countByStatus(string $status): int
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT COUNT(*) FROM restaurant_tables WHERE status = ?");
        $stmt->execute([$status]);
        return (int)$stmt->fetchColumn();
    }

    public static function totalCount(): int
    {
        $db = Database::getInstance();
        return (int)$db->query("SELECT COUNT(*) FROM restaurant_tables")->fetchColumn();
    }
}

<?php
class Category
{
    public static function all(): array
    {
        $db = Database::getInstance();
        $stmt = $db->query("
            SELECT c.*, (SELECT COUNT(*) FROM menu_items WHERE category_id = c.id) as items_count
            FROM categories c ORDER BY c.sort_order, c.name
        ");
        return $stmt->fetchAll();
    }

    public static function paginate(int $page = 1, int $limit = 10, string $search = ''): array
    {
        $db = Database::getInstance();
        $offset = ($page - 1) * $limit;
        $sql = "
            SELECT c.*, (SELECT COUNT(*) FROM menu_items WHERE category_id = c.id) as items_count
            FROM categories c
        ";
        $params = [];
        if ($search) {
            $sql .= " WHERE c.name LIKE ? OR c.description LIKE ?";
            $params = ["%$search%", "%$search%"];
        }
        $sql .= " ORDER BY c.sort_order, c.name LIMIT $limit OFFSET $offset";
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function count(string $search = ''): int
    {
        $db = Database::getInstance();
        $sql = "SELECT COUNT(*) FROM categories c";
        $params = [];
        if ($search) {
            $sql .= " WHERE c.name LIKE ? OR c.description LIKE ?";
            $params = ["%$search%", "%$search%"];
        }
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public static function find(int $id): ?array
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("
            SELECT c.*, (SELECT COUNT(*) FROM menu_items WHERE category_id = c.id) as items_count
            FROM categories c WHERE c.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function create(array $data): int
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("INSERT INTO categories (name, description, image, sort_order, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $data['name'],
            $data['description'] ?? null,
            $data['image'] ?? null,
            $data['sort_order'] ?? 0,
            $data['status'] ?? 'active'
        ]);
        return (int)$db->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $db = Database::getInstance();
        $fields = [];
        $values = [];
        foreach (['name', 'description', 'image', 'sort_order', 'status'] as $field) {
            if (array_key_exists($field, $data)) {
                $fields[] = "$field = ?";
                $values[] = $data[$field];
            }
        }
        if (empty($fields)) return false;
        $values[] = $id;
        $stmt = $db->prepare("UPDATE categories SET " . implode(', ', $fields) . " WHERE id = ?");
        return $stmt->execute($values);
    }

    public static function delete(int $id): bool
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("DELETE FROM categories WHERE id = ?");
        return $stmt->execute([$id]);
    }
}

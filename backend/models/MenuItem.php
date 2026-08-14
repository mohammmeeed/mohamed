<?php
class MenuItem
{
    public static function paginate(int $page = 1, int $limit = 10, string $search = '', int $categoryId = 0, string $availability = ''): array
    {
        $db = Database::getInstance();
        $offset = ($page - 1) * $limit;
        $sql = "
            SELECT mi.*, c.name as category_name
            FROM menu_items mi
            JOIN categories c ON mi.category_id = c.id
        ";
        $where = [];
        $params = [];
        if ($search) {
            $where[] = "(mi.name LIKE ? OR mi.description LIKE ?)";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }
        if ($categoryId) {
            $where[] = "mi.category_id = ?";
            $params[] = $categoryId;
        }
        if ($availability) {
            $where[] = "mi.availability = ?";
            $params[] = $availability;
        }
        if ($where) {
            $sql .= " WHERE " . implode(' AND ', $where);
        }
        $sql .= " ORDER BY mi.sort_order, mi.name LIMIT $limit OFFSET $offset";
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function count(string $search = '', int $categoryId = 0, string $availability = ''): int
    {
        $db = Database::getInstance();
        $sql = "SELECT COUNT(*) FROM menu_items mi";
        $where = [];
        $params = [];
        if ($search) {
            $where[] = "(mi.name LIKE ? OR mi.description LIKE ?)";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }
        if ($categoryId) {
            $where[] = "mi.category_id = ?";
            $params[] = $categoryId;
        }
        if ($availability) {
            $where[] = "mi.availability = ?";
            $params[] = $availability;
        }
        if ($where) {
            $sql .= " WHERE " . implode(' AND ', $where);
        }
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public static function all(): array
    {
        $db = Database::getInstance();
        $stmt = $db->query("
            SELECT mi.*, c.name as category_name
            FROM menu_items mi
            JOIN categories c ON mi.category_id = c.id
            WHERE mi.availability = 'Available'
            ORDER BY c.sort_order, mi.sort_order, mi.name
        ");
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("
            SELECT mi.*, c.name as category_name
            FROM menu_items mi
            JOIN categories c ON mi.category_id = c.id
            WHERE mi.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function create(array $data): int
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("
            INSERT INTO menu_items (category_id, name, description, price, image, preparation_time, availability, is_featured, sort_order)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $data['category_id'],
            $data['name'],
            $data['description'] ?? null,
            $data['price'],
            $data['image'] ?? null,
            $data['preparation_time'] ?? 15,
            $data['availability'] ?? 'Available',
            $data['is_featured'] ?? 0,
            $data['sort_order'] ?? 0
        ]);
        return (int)$db->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $db = Database::getInstance();
        $fields = [];
        $values = [];
        foreach (['category_id', 'name', 'description', 'price', 'image', 'preparation_time', 'availability', 'is_featured', 'sort_order'] as $field) {
            if (array_key_exists($field, $data)) {
                $fields[] = "$field = ?";
                $values[] = $data[$field];
            }
        }
        if (empty($fields)) return false;
        $values[] = $id;
        $stmt = $db->prepare("UPDATE menu_items SET " . implode(', ', $fields) . " WHERE id = ?");
        return $stmt->execute($values);
    }

    public static function delete(int $id): bool
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("DELETE FROM menu_items WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public static function popular(int $limit = 5): array
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("
            SELECT mi.id, mi.name, mi.price, mi.image, c.name as category_name,
                   COUNT(oi.id) as order_count,
                   SUM(oi.total_price) as total_revenue
            FROM menu_items mi
            JOIN categories c ON mi.category_id = c.id
            JOIN order_items oi ON mi.id = oi.menu_item_id
            JOIN orders o ON oi.order_id = o.id
            WHERE o.status != 'Cancelled'
            GROUP BY mi.id
            ORDER BY order_count DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }
}

<?php
class OrderItem
{
    public static function getByOrderId(int $orderId): array
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("
            SELECT oi.*, mi.name as menu_item_name, mi.image as menu_item_image, c.name as category_name
            FROM order_items oi
            JOIN menu_items mi ON oi.menu_item_id = mi.id
            JOIN categories c ON mi.category_id = c.id
            WHERE oi.order_id = ?
            ORDER BY oi.id
        ");
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }

    public static function create(array $data): int
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("
            INSERT INTO order_items (order_id, menu_item_id, quantity, unit_price, total_price, notes, status)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $data['order_id'],
            $data['menu_item_id'],
            $data['quantity'],
            $data['unit_price'],
            $data['total_price'],
            $data['notes'] ?? null,
            $data['status'] ?? 'Pending'
        ]);
        return (int)$db->lastInsertId();
    }

    public static function updateStatus(int $id, string $status): bool
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE order_items SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }

    public static function updateStatusByOrder(int $orderId, string $status): bool
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE order_items SET status = ? WHERE order_id = ?");
        return $stmt->execute([$status, $orderId]);
    }

    public static function deleteByOrderId(int $orderId): bool
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("DELETE FROM order_items WHERE order_id = ?");
        return $stmt->execute([$orderId]);
    }
}

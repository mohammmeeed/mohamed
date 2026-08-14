<?php
class Notification
{
    public static function getByUser(int $userId, int $limit = 20): array
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT ?");
        $stmt->execute([$userId, $limit]);
        return $stmt->fetchAll();
    }

    public static function unreadCount(int $userId): int
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0");
        $stmt->execute([$userId]);
        return (int)$stmt->fetchColumn();
    }

    public static function markAsRead(int $id, int $userId): bool
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?");
        return $stmt->execute([$id, $userId]);
    }

    public static function markAllAsRead(int $userId): bool
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ? AND is_read = 0");
        return $stmt->execute([$userId]);
    }

    public static function create(array $data): int
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("INSERT INTO notifications (user_id, title, message, type, link) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $data['user_id'],
            $data['title'],
            $data['message'],
            $data['type'] ?? 'info',
            $data['link'] ?? null
        ]);
        return (int)$db->lastInsertId();
    }

    /**
     * Notify all users with a specific role
     */
    public static function notifyRole(string $roleName, string $title, string $message, string $type = 'info', ?string $link = null): void
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT u.id FROM users u JOIN roles r ON u.role_id = r.id WHERE r.name = ? AND u.status = 'active'");
        $stmt->execute([$roleName]);
        $users = $stmt->fetchAll(PDO::FETCH_COLUMN);
        foreach ($users as $userId) {
            self::create([
                'user_id' => $userId,
                'title' => $title,
                'message' => $message,
                'type' => $type,
                'link' => $link
            ]);
        }
    }
}

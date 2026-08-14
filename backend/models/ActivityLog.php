<?php
class ActivityLog
{
    public static function log(string $action, string $module, string $description = '', ?int $userId = null): void
    {
        $db = Database::getInstance();
        $userId = $userId ?? Auth::id();
        $stmt = $db->prepare("INSERT INTO activity_logs (user_id, action, module, description, ip_address, user_agent) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $userId,
            $action,
            $module,
            $description,
            $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
            $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown'
        ]);
    }

    public static function paginate(int $page = 1, int $limit = 20): array
    {
        $db = Database::getInstance();
        $offset = ($page - 1) * $limit;
        $stmt = $db->prepare("
            SELECT al.*, u.username, u.full_name
            FROM activity_logs al
            LEFT JOIN users u ON al.user_id = u.id
            ORDER BY al.created_at DESC
            LIMIT ? OFFSET ?
        ");
        $stmt->execute([$limit, $offset]);
        return $stmt->fetchAll();
    }

    public static function count(): int
    {
        $db = Database::getInstance();
        return (int)$db->query("SELECT COUNT(*) FROM activity_logs")->fetchColumn();
    }
}

<?php
class NotificationController
{
    public static function index(): void
    {
        $userId = Auth::id();
        $notifications = Notification::getByUser($userId, 50);
        $unreadCount = Notification::unreadCount($userId);

        Response::success([
            'notifications' => $notifications,
            'unread_count'  => $unreadCount
        ]);
    }

    public static function markAsRead(int $id): void
    {
        $userId = Auth::id();
        Notification::markAsRead($id, $userId);
        Response::success(null, 'Notification marked as read');
    }

    public static function markAllAsRead(): void
    {
        $userId = Auth::id();
        Notification::markAllAsRead($userId);
        Response::success(null, 'All notifications marked as read');
    }
}

<?php
class Setting
{
    public static function all(): array
    {
        $db = Database::getInstance();
        $stmt = $db->query("SELECT * FROM settings ORDER BY setting_group, setting_key");
        return $stmt->fetchAll();
    }

    public static function get(string $key, $default = null)
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
        $stmt->execute([$key]);
        $result = $stmt->fetchColumn();
        return $result !== false ? $result : $default;
    }

    public static function set(string $key, $value): bool
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = ?");
        return $stmt->execute([$value, $key]);
    }

    public static function updateBulk(array $settings): bool
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = ?");
        foreach ($settings as $key => $value) {
            $stmt->execute([$value, $key]);
        }
        return true;
    }

    public static function getGrouped(): array
    {
        $all = self::all();
        $grouped = [];
        foreach ($all as $setting) {
            $grouped[$setting['setting_group']][] = $setting;
        }
        return $grouped;
    }
}

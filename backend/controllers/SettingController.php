<?php
class SettingController
{
    public static function index(): void
    {
        $settings = Setting::getGrouped();
        Response::success($settings);
    }

    public static function update(): void
    {
        $data = Validator::body();

        if (empty($data) || !is_array($data)) {
            Response::error('No settings provided', 400);
        }

        Setting::updateBulk($data);
        ActivityLog::log('update', 'settings', 'Updated restaurant settings');
        Response::success(Setting::getGrouped(), 'Settings updated successfully');
    }
}

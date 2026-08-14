<?php
/**
 * File Upload Helper
 */
class Upload
{
    /**
     * Handle image upload
     */
    public static function image(array $file, string $directory = 'images'): ?string
    {
        if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
            return null;
        }

        // Validate file error
        if ($file['error'] !== UPLOAD_ERR_OK) {
            Response::error('File upload failed with error code: ' . $file['error'], 400);
        }

        // Validate file size
        if ($file['size'] > MAX_FILE_SIZE) {
            Response::error('File size exceeds maximum allowed size of ' . (MAX_FILE_SIZE / 1024 / 1024) . 'MB', 400);
        }

        // Validate MIME type
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);
        if (!in_array($mimeType, ALLOWED_IMAGE_TYPES)) {
            Response::error('Invalid file type. Allowed types: JPEG, PNG, WEBP', 400);
        }

        // Validate extension
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, ALLOWED_EXTENSIONS)) {
            Response::error('Invalid file extension. Allowed: jpg, jpeg, png, webp', 400);
        }

        // Create upload directory
        $uploadPath = UPLOAD_DIR . $directory . '/';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        // Generate unique filename
        $filename = uniqid() . '_' . time() . '.' . $extension;
        $filepath = $uploadPath . $filename;

        // Move file
        if (!move_uploaded_file($file['tmp_name'], $filepath)) {
            Response::error('Failed to save uploaded file', 500);
        }

        return $directory . '/' . $filename;
    }

    /**
     * Delete an uploaded file
     */
    public static function delete(?string $filepath): bool
    {
        if (!$filepath) return false;
        $fullPath = UPLOAD_DIR . $filepath;
        if (file_exists($fullPath)) {
            return unlink($fullPath);
        }
        return false;
    }

    /**
     * Get full URL for an uploaded file
     */
    public static function url(?string $filepath): ?string
    {
        if (!$filepath) return null;
        return UPLOAD_URL . $filepath;
    }
}

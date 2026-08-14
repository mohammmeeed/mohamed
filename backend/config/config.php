<?php
/**
 * Application Configuration
 */

// Load .env if exists
$envFile = dirname(__DIR__, 2) . '/.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        if (strpos($line, '=') === false) continue;
        list($key, $value) = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value);
        if (!array_key_exists($key, $_ENV)) {
            $_ENV[$key] = $value;
            putenv("$key=$value");
        }
    }
}

// Database
define('DB_HOST', $_ENV['DB_HOST'] ?? 'localhost');
define('DB_NAME', $_ENV['DB_NAME'] ?? 'restaurant_management');
define('DB_USER', $_ENV['DB_USER'] ?? 'root');
define('DB_PASSWORD', $_ENV['DB_PASSWORD'] ?? '');
define('DB_CHARSET', 'utf8mb4');

// Application
define('APP_NAME', 'Restaurant Management System');
define('APP_URL', $_ENV['APP_URL'] ?? 'http://localhost/restaurant-app/backend');
define('APP_DEBUG', ($_ENV['APP_DEBUG'] ?? 'true') === 'true');

// Authentication
define('TOKEN_EXPIRY_HOURS', 24);
define('TOKEN_LENGTH', 64);

// Upload
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('UPLOAD_URL', APP_URL . '/uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/webp']);
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'webp']);

// Pagination
define('DEFAULT_PAGE_SIZE', 10);
define('MAX_PAGE_SIZE', 100);

// Roles
define('ROLE_ADMIN', 'Admin');
define('ROLE_CASHIER', 'Cashier');
define('ROLE_WAITER', 'Waiter');
define('ROLE_CHEF', 'Chef');

// CORS
define('CORS_ORIGIN', $_ENV['CORS_ORIGIN'] ?? '*');

// Tax
define('DEFAULT_TAX_RATE', 10.00);

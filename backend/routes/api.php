<?php
/**
 * API Router
 * Routes all requests to appropriate controllers
 */

// Parse the request
$requestMethod = $_SERVER['REQUEST_METHOD'];
$requestUri = $_SERVER['REQUEST_URI'];

// Remove base path from URI
$basePath = '/restaurant-app/backend';
$uri = parse_url($requestUri, PHP_URL_PATH);
$uri = str_replace($basePath, '', $uri);
$uri = '/' . trim($uri, '/');

// Serve uploaded files directly
if (strpos($uri, '/uploads/') === 0) {
    $filePath = __DIR__ . '/..' . $uri;
    if (file_exists($filePath)) {
        $mimeType = mime_content_type($filePath);
        header("Content-Type: $mimeType");
        readfile($filePath);
        exit;
    }
    Response::notFound('File not found');
}

// Route matching helper
function matchRoute(string $pattern, string $uri, &$params = []): bool
{
    $pattern = preg_replace('/\{(\w+)\}/', '(?P<$1>[^/]+)', $pattern);
    $pattern = '#^' . $pattern . '$#';
    if (preg_match($pattern, $uri, $matches)) {
        $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
        return true;
    }
    return false;
}

$params = [];

// ==========================================
// PUBLIC ROUTES (no auth required)
// ==========================================

// Auth Routes
if ($uri === '/api/auth/login' && $requestMethod === 'POST') {
    AuthController::login();
}

if ($uri === '/api/auth/register' && $requestMethod === 'POST') {
    AuthController::register();
}

// ==========================================
// PROTECTED ROUTES (auth required)
// ==========================================
AuthMiddleware::handle();

// --- Auth ---
if ($uri === '/api/auth/logout' && $requestMethod === 'POST') {
    AuthController::logout();
}
if ($uri === '/api/auth/me' && $requestMethod === 'GET') {
    AuthController::me();
}

// --- Dashboard ---
if ($uri === '/api/dashboard' && $requestMethod === 'GET') {
    DashboardController::index();
}

// --- Users ---
if ($uri === '/api/users' && $requestMethod === 'GET') {
    RoleMiddleware::admin();
    UserController::index();
}
if (matchRoute('/api/users/{id}', $uri, $params) && $requestMethod === 'GET') {
    RoleMiddleware::admin();
    UserController::show((int)$params['id']);
}
if ($uri === '/api/users' && $requestMethod === 'POST') {
    RoleMiddleware::admin();
    UserController::store();
}
if (matchRoute('/api/users/{id}', $uri, $params) && $requestMethod === 'PUT') {
    RoleMiddleware::admin();
    UserController::update((int)$params['id']);
}
if (matchRoute('/api/users/{id}', $uri, $params) && $requestMethod === 'DELETE') {
    RoleMiddleware::admin();
    UserController::destroy((int)$params['id']);
}

// --- Employees ---
if ($uri === '/api/employees' && $requestMethod === 'GET') {
    RoleMiddleware::admin();
    EmployeeController::index();
}
if (matchRoute('/api/employees/{id}', $uri, $params) && $requestMethod === 'GET') {
    RoleMiddleware::admin();
    EmployeeController::show((int)$params['id']);
}
if ($uri === '/api/employees' && $requestMethod === 'POST') {
    RoleMiddleware::admin();
    EmployeeController::store();
}
if (matchRoute('/api/employees/{id}', $uri, $params) && $requestMethod === 'PUT') {
    RoleMiddleware::admin();
    EmployeeController::update((int)$params['id']);
}
if (matchRoute('/api/employees/{id}', $uri, $params) && $requestMethod === 'DELETE') {
    RoleMiddleware::admin();
    EmployeeController::destroy((int)$params['id']);
}

// --- Customers ---
if ($uri === '/api/customers' && $requestMethod === 'GET') {
    RoleMiddleware::staff();
    CustomerController::index();
}
if (matchRoute('/api/customers/{id}', $uri, $params) && $requestMethod === 'GET') {
    RoleMiddleware::staff();
    CustomerController::show((int)$params['id']);
}
if ($uri === '/api/customers' && $requestMethod === 'POST') {
    RoleMiddleware::staff();
    CustomerController::store();
}
if (matchRoute('/api/customers/{id}', $uri, $params) && $requestMethod === 'PUT') {
    RoleMiddleware::staff();
    CustomerController::update((int)$params['id']);
}
if (matchRoute('/api/customers/{id}', $uri, $params) && $requestMethod === 'DELETE') {
    RoleMiddleware::admin();
    CustomerController::destroy((int)$params['id']);
}

// --- Tables ---
if ($uri === '/api/tables' && $requestMethod === 'GET') {
    TableController::index();
}
if (matchRoute('/api/tables/{id}', $uri, $params) && $requestMethod === 'GET') {
    TableController::show((int)$params['id']);
}
if ($uri === '/api/tables' && $requestMethod === 'POST') {
    RoleMiddleware::admin();
    TableController::store();
}
if (matchRoute('/api/tables/{id}', $uri, $params) && $requestMethod === 'PUT') {
    RoleMiddleware::handle(ROLE_ADMIN, ROLE_WAITER);
    TableController::update((int)$params['id']);
}
if (matchRoute('/api/tables/{id}', $uri, $params) && $requestMethod === 'DELETE') {
    RoleMiddleware::admin();
    TableController::destroy((int)$params['id']);
}

// --- Categories ---
if ($uri === '/api/categories' && $requestMethod === 'GET') {
    CategoryController::index();
}
if (matchRoute('/api/categories/{id}', $uri, $params) && $requestMethod === 'GET') {
    CategoryController::show((int)$params['id']);
}
if ($uri === '/api/categories' && $requestMethod === 'POST') {
    RoleMiddleware::admin();
    CategoryController::store();
}
if (matchRoute('/api/categories/{id}', $uri, $params) && $requestMethod === 'PUT') {
    RoleMiddleware::admin();
    CategoryController::update((int)$params['id']);
}
if (matchRoute('/api/categories/{id}', $uri, $params) && $requestMethod === 'DELETE') {
    RoleMiddleware::admin();
    CategoryController::destroy((int)$params['id']);
}

// --- Menu Items ---
if ($uri === '/api/menu' && $requestMethod === 'GET') {
    MenuController::index();
}
if (matchRoute('/api/menu/{id}', $uri, $params) && $requestMethod === 'GET') {
    MenuController::show((int)$params['id']);
}
if ($uri === '/api/menu' && $requestMethod === 'POST') {
    RoleMiddleware::admin();
    MenuController::store();
}
if (matchRoute('/api/menu/{id}', $uri, $params) && $requestMethod === 'PUT') {
    RoleMiddleware::admin();
    MenuController::update((int)$params['id']);
}
if (matchRoute('/api/menu/{id}', $uri, $params) && $requestMethod === 'DELETE') {
    RoleMiddleware::admin();
    MenuController::destroy((int)$params['id']);
}

// --- Orders ---
if ($uri === '/api/orders' && $requestMethod === 'GET') {
    OrderController::index();
}
if (matchRoute('/api/orders/{id}', $uri, $params) && $requestMethod === 'GET') {
    OrderController::show((int)$params['id']);
}
if ($uri === '/api/orders' && $requestMethod === 'POST') {
    RoleMiddleware::handle(ROLE_ADMIN, ROLE_WAITER, ROLE_CASHIER);
    OrderController::store();
}
if (matchRoute('/api/orders/{id}', $uri, $params) && $requestMethod === 'PUT') {
    OrderController::update((int)$params['id']);
}
if (matchRoute('/api/orders/{id}', $uri, $params) && $requestMethod === 'DELETE') {
    RoleMiddleware::admin();
    OrderController::destroy((int)$params['id']);
}
if (matchRoute('/api/orders/{id}/status', $uri, $params) && $requestMethod === 'PUT') {
    OrderController::updateStatus((int)$params['id']);
}

// --- Payments ---
if ($uri === '/api/payments' && $requestMethod === 'GET') {
    RoleMiddleware::handle(ROLE_ADMIN, ROLE_CASHIER);
    PaymentController::index();
}
if (matchRoute('/api/payments/{id}', $uri, $params) && $requestMethod === 'GET') {
    RoleMiddleware::handle(ROLE_ADMIN, ROLE_CASHIER);
    PaymentController::show((int)$params['id']);
}
if ($uri === '/api/payments' && $requestMethod === 'POST') {
    RoleMiddleware::handle(ROLE_ADMIN, ROLE_CASHIER);
    PaymentController::store();
}

// --- Reservations ---
if ($uri === '/api/reservations' && $requestMethod === 'GET') {
    RoleMiddleware::staff();
    ReservationController::index();
}
if (matchRoute('/api/reservations/{id}', $uri, $params) && $requestMethod === 'GET') {
    RoleMiddleware::staff();
    ReservationController::show((int)$params['id']);
}
if ($uri === '/api/reservations' && $requestMethod === 'POST') {
    RoleMiddleware::staff();
    ReservationController::store();
}
if (matchRoute('/api/reservations/{id}', $uri, $params) && $requestMethod === 'PUT') {
    RoleMiddleware::staff();
    ReservationController::update((int)$params['id']);
}
if (matchRoute('/api/reservations/{id}', $uri, $params) && $requestMethod === 'DELETE') {
    RoleMiddleware::handle(ROLE_ADMIN, ROLE_CASHIER);
    ReservationController::destroy((int)$params['id']);
}

// --- Notifications ---
if ($uri === '/api/notifications' && $requestMethod === 'GET') {
    NotificationController::index();
}
if (matchRoute('/api/notifications/{id}/read', $uri, $params) && $requestMethod === 'PUT') {
    NotificationController::markAsRead((int)$params['id']);
}
if ($uri === '/api/notifications/read-all' && $requestMethod === 'PUT') {
    NotificationController::markAllAsRead();
}

// --- Reports ---
if ($uri === '/api/reports/revenue' && $requestMethod === 'GET') {
    RoleMiddleware::admin();
    ReportController::revenue();
}
if ($uri === '/api/reports/orders' && $requestMethod === 'GET') {
    RoleMiddleware::admin();
    ReportController::orders();
}
if ($uri === '/api/reports/products' && $requestMethod === 'GET') {
    RoleMiddleware::admin();
    ReportController::products();
}
if ($uri === '/api/reports/customers' && $requestMethod === 'GET') {
    RoleMiddleware::admin();
    ReportController::customers();
}

// --- Settings ---
if ($uri === '/api/settings' && $requestMethod === 'GET') {
    SettingController::index();
}
if ($uri === '/api/settings' && $requestMethod === 'PUT') {
    RoleMiddleware::admin();
    SettingController::update();
}

// --- Profile ---
if ($uri === '/api/profile' && $requestMethod === 'GET') {
    UserController::profile();
}
if ($uri === '/api/profile' && $requestMethod === 'PUT') {
    UserController::updateProfile();
}
if ($uri === '/api/profile/password' && $requestMethod === 'PUT') {
    UserController::changePassword();
}

// --- Activity Logs ---
if ($uri === '/api/activity-logs' && $requestMethod === 'GET') {
    RoleMiddleware::admin();
    $page = (int)($_GET['page'] ?? 1);
    $limit = (int)($_GET['limit'] ?? DEFAULT_PAGE_SIZE);
    $logs = ActivityLog::paginate($page, $limit);
    $total = ActivityLog::count();
    Response::paginated($logs, $total, $page, $limit);
}

// ==========================================
// 404 - Route not found
// ==========================================
Response::notFound('API endpoint not found: ' . $requestMethod . ' ' . $uri);

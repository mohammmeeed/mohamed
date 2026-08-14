<?php
class ReportController
{
    public static function revenue(): void
    {
        $startDate = $_GET['start_date'] ?? date('Y-m-01');
        $endDate = $_GET['end_date'] ?? date('Y-m-d');
        $period = $_GET['period'] ?? 'daily'; // daily, weekly, monthly

        $db = Database::getInstance();

        switch ($period) {
            case 'weekly':
                $groupBy = "YEARWEEK(created_at, 1)";
                $select = "CONCAT(DATE_FORMAT(MIN(DATE(created_at)), '%Y-%m-%d'), ' to ', DATE_FORMAT(MAX(DATE(created_at)), '%Y-%m-%d')) as label";
                break;
            case 'monthly':
                $groupBy = "DATE_FORMAT(created_at, '%Y-%m')";
                $select = "DATE_FORMAT(created_at, '%Y-%m') as label";
                break;
            default:
                $groupBy = "DATE(created_at)";
                $select = "DATE(created_at) as label";
        }

        $stmt = $db->prepare("
            SELECT $select,
                   COUNT(*) as total_orders,
                   SUM(CASE WHEN status IN ('Served', 'Paid') THEN total ELSE 0 END) as revenue,
                   SUM(CASE WHEN status IN ('Served', 'Paid') THEN subtotal ELSE 0 END) as subtotal,
                   SUM(CASE WHEN status IN ('Served', 'Paid') THEN tax_amount ELSE 0 END) as tax,
                   SUM(CASE WHEN status IN ('Served', 'Paid') THEN discount ELSE 0 END) as discounts,
                   SUM(CASE WHEN status = 'Cancelled' THEN 1 ELSE 0 END) as cancelled_orders
            FROM orders
            WHERE DATE(created_at) BETWEEN ? AND ?
            GROUP BY $groupBy
            ORDER BY MIN(created_at)
        ");
        $stmt->execute([$startDate, $endDate]);
        $data = $stmt->fetchAll();

        // Summary
        $summaryStmt = $db->prepare("
            SELECT 
                COUNT(*) as total_orders,
                SUM(CASE WHEN status IN ('Served', 'Paid') THEN total ELSE 0 END) as total_revenue,
                AVG(CASE WHEN status IN ('Served', 'Paid') THEN total ELSE NULL END) as avg_order_value,
                SUM(CASE WHEN status = 'Cancelled' THEN 1 ELSE 0 END) as cancelled_orders
            FROM orders
            WHERE DATE(created_at) BETWEEN ? AND ?
        ");
        $summaryStmt->execute([$startDate, $endDate]);
        $summary = $summaryStmt->fetch();

        // Payment methods breakdown
        $methodStmt = $db->prepare("
            SELECT p.payment_method, COUNT(*) as count, SUM(p.amount) as total
            FROM payments p
            JOIN orders o ON p.order_id = o.id
            WHERE DATE(p.paid_at) BETWEEN ? AND ? AND p.status = 'Completed'
            GROUP BY p.payment_method
        ");
        $methodStmt->execute([$startDate, $endDate]);
        $paymentMethods = $methodStmt->fetchAll();

        Response::success([
            'chart_data'      => $data,
            'summary'         => $summary,
            'payment_methods' => $paymentMethods,
            'start_date'      => $startDate,
            'end_date'        => $endDate,
            'period'          => $period
        ]);
    }

    public static function orders(): void
    {
        $startDate = $_GET['start_date'] ?? date('Y-m-01');
        $endDate = $_GET['end_date'] ?? date('Y-m-d');

        $db = Database::getInstance();

        // Orders by status
        $statusStmt = $db->prepare("
            SELECT status, COUNT(*) as count
            FROM orders
            WHERE DATE(created_at) BETWEEN ? AND ?
            GROUP BY status
        ");
        $statusStmt->execute([$startDate, $endDate]);
        $byStatus = $statusStmt->fetchAll();

        // Orders by type
        $typeStmt = $db->prepare("
            SELECT order_type, COUNT(*) as count, SUM(total) as revenue
            FROM orders
            WHERE DATE(created_at) BETWEEN ? AND ?
            GROUP BY order_type
        ");
        $typeStmt->execute([$startDate, $endDate]);
        $byType = $typeStmt->fetchAll();

        // Daily orders
        $dailyStmt = $db->prepare("
            SELECT DATE(created_at) as date, COUNT(*) as count
            FROM orders
            WHERE DATE(created_at) BETWEEN ? AND ?
            GROUP BY DATE(created_at)
            ORDER BY date
        ");
        $dailyStmt->execute([$startDate, $endDate]);
        $daily = $dailyStmt->fetchAll();

        // Peak hours
        $peakStmt = $db->prepare("
            SELECT HOUR(created_at) as hour, COUNT(*) as count
            FROM orders
            WHERE DATE(created_at) BETWEEN ? AND ?
            GROUP BY HOUR(created_at)
            ORDER BY hour
        ");
        $peakStmt->execute([$startDate, $endDate]);
        $peakHours = $peakStmt->fetchAll();

        Response::success([
            'by_status'  => $byStatus,
            'by_type'    => $byType,
            'daily'      => $daily,
            'peak_hours' => $peakHours
        ]);
    }

    public static function products(): void
    {
        $startDate = $_GET['start_date'] ?? date('Y-m-01');
        $endDate = $_GET['end_date'] ?? date('Y-m-d');
        $limit = (int)($_GET['limit'] ?? 20);

        $db = Database::getInstance();

        // Top products
        $stmt = $db->prepare("
            SELECT mi.id, mi.name, mi.price, c.name as category_name,
                   SUM(oi.quantity) as total_quantity,
                   SUM(oi.total_price) as total_revenue,
                   COUNT(DISTINCT oi.order_id) as order_count
            FROM order_items oi
            JOIN menu_items mi ON oi.menu_item_id = mi.id
            JOIN categories c ON mi.category_id = c.id
            JOIN orders o ON oi.order_id = o.id
            WHERE DATE(o.created_at) BETWEEN ? AND ? AND o.status != 'Cancelled'
            GROUP BY mi.id
            ORDER BY total_quantity DESC
            LIMIT ?
        ");
        $stmt->execute([$startDate, $endDate, $limit]);
        $topProducts = $stmt->fetchAll();

        // Revenue by category
        $catStmt = $db->prepare("
            SELECT c.name, SUM(oi.total_price) as revenue, SUM(oi.quantity) as quantity
            FROM order_items oi
            JOIN menu_items mi ON oi.menu_item_id = mi.id
            JOIN categories c ON mi.category_id = c.id
            JOIN orders o ON oi.order_id = o.id
            WHERE DATE(o.created_at) BETWEEN ? AND ? AND o.status != 'Cancelled'
            GROUP BY c.id
            ORDER BY revenue DESC
        ");
        $catStmt->execute([$startDate, $endDate]);
        $byCategory = $catStmt->fetchAll();

        Response::success([
            'top_products' => $topProducts,
            'by_category'  => $byCategory
        ]);
    }

    public static function customers(): void
    {
        $startDate = $_GET['start_date'] ?? date('Y-m-01');
        $endDate = $_GET['end_date'] ?? date('Y-m-d');
        $limit = (int)($_GET['limit'] ?? 10);

        $db = Database::getInstance();

        // Top customers
        $stmt = $db->prepare("
            SELECT c.id, CONCAT(c.first_name, ' ', c.last_name) as name, c.email, c.phone,
                   COUNT(o.id) as total_orders,
                   SUM(CASE WHEN o.status = 'Paid' THEN o.total ELSE 0 END) as total_spent,
                   MAX(o.created_at) as last_order
            FROM customers c
            JOIN orders o ON c.id = o.customer_id
            WHERE DATE(o.created_at) BETWEEN ? AND ?
            GROUP BY c.id
            ORDER BY total_spent DESC
            LIMIT ?
        ");
        $stmt->execute([$startDate, $endDate, $limit]);
        $topCustomers = $stmt->fetchAll();

        // New customers in period
        $newStmt = $db->prepare("
            SELECT COUNT(*) as count FROM customers WHERE DATE(created_at) BETWEEN ? AND ?
        ");
        $newStmt->execute([$startDate, $endDate]);
        $newCustomers = (int)$newStmt->fetchColumn();

        Response::success([
            'top_customers' => $topCustomers,
            'new_customers' => $newCustomers,
            'total_customers' => Customer::totalCount()
        ]);
    }
}

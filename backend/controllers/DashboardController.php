<?php
class DashboardController
{
    public static function index(): void
    {
        $data = [
            'today_revenue'      => Order::todayRevenue(),
            'monthly_revenue'    => Order::monthlyRevenue(),
            'today_orders'       => Order::todayCount(),
            'pending_orders'     => Order::pendingCount(),
            'total_orders'       => Order::totalCount(),
            'occupied_tables'    => RestaurantTable::countByStatus('Occupied'),
            'available_tables'   => RestaurantTable::countByStatus('Available'),
            'total_tables'       => RestaurantTable::totalCount(),
            'total_customers'    => Customer::totalCount(),
            'total_employees'    => Employee::totalCount(),
            'upcoming_reservations' => Reservation::upcomingCount(),
            'popular_dishes'     => MenuItem::popular(5),
            'recent_orders'      => Order::recentOrders(5),
            'today_reservations' => Reservation::todayReservations(),
            'order_status_dist'  => Order::statusDistribution(),
            'revenue_week'       => Order::revenueByPeriod(
                date('Y-m-d', strtotime('-6 days')),
                date('Y-m-d')
            )
        ];

        Response::success($data);
    }
}

<?php
class ReservationController
{
    public static function index(): void
    {
        $page = (int)($_GET['page'] ?? 1);
        $limit = min((int)($_GET['limit'] ?? DEFAULT_PAGE_SIZE), MAX_PAGE_SIZE);
        $search = $_GET['search'] ?? '';
        $status = $_GET['status'] ?? '';
        $date = $_GET['date'] ?? '';

        $reservations = Reservation::paginate($page, $limit, $search, $status, $date);
        $total = Reservation::count($search, $status, $date);
        Response::paginated($reservations, $total, $page, $limit);
    }

    public static function show(int $id): void
    {
        $reservation = Reservation::find($id);
        if (!$reservation) Response::notFound('Reservation not found');
        Response::success($reservation);
    }

    public static function store(): void
    {
        $data = Validator::body();

        $validator = Validator::make($data)
            ->required('table_id')
            ->required('reservation_date')
            ->required('reservation_time')
            ->required('guests')
            ->date('reservation_date')
            ->time('reservation_time')
            ->numeric('guests')
            ->min('guests', 1)
            ->in('status', ['Pending', 'Confirmed', 'Completed', 'Cancelled']);
        $validator->validate();

        // Check table exists
        $table = RestaurantTable::find((int)$data['table_id']);
        if (!$table) Response::notFound('Table not found');

        // Check guest count vs table capacity
        if ((int)$data['guests'] > $table['capacity']) {
            Response::error("Table {$table['table_number']} has a capacity of {$table['capacity']} guests", 400);
        }

        // Check availability (prevent double booking)
        $duration = (int)($data['duration'] ?? 120);
        if (!Reservation::isTableAvailable((int)$data['table_id'], $data['reservation_date'], $data['reservation_time'], $duration)) {
            Response::error('Table is not available for the selected date and time', 409);
        }

        $id = Reservation::create($data);
        $reservation = Reservation::find($id);

        // Notify admin
        $customerName = $reservation['customer_name'] ?? 'Walk-in';
        Notification::notifyRole(ROLE_ADMIN, 'New Reservation', "Reservation for {$customerName} on {$data['reservation_date']} at {$data['reservation_time']}", 'reservation', '/reservations');

        ActivityLog::log('create', 'reservations', "Created reservation for {$customerName}");
        Response::created($reservation, 'Reservation created successfully');
    }

    public static function update(int $id): void
    {
        $reservation = Reservation::find($id);
        if (!$reservation) Response::notFound('Reservation not found');

        $data = Validator::body();

        $validator = Validator::make($data);
        if (isset($data['reservation_date'])) $validator->date('reservation_date');
        if (isset($data['reservation_time'])) $validator->time('reservation_time');
        if (isset($data['guests'])) $validator->numeric('guests')->min('guests', 1);
        if (isset($data['status'])) $validator->in('status', ['Pending', 'Confirmed', 'Completed', 'Cancelled']);
        $validator->validate();

        // If date/time/table changed, check availability
        $tableId = (int)($data['table_id'] ?? $reservation['table_id']);
        $date = $data['reservation_date'] ?? $reservation['reservation_date'];
        $time = $data['reservation_time'] ?? $reservation['reservation_time'];
        $duration = (int)($data['duration'] ?? $reservation['duration']);

        if (isset($data['table_id']) || isset($data['reservation_date']) || isset($data['reservation_time'])) {
            if (!Reservation::isTableAvailable($tableId, $date, $time, $duration, $id)) {
                Response::error('Table is not available for the selected date and time', 409);
            }
        }

        // If cancelled, log it
        if (isset($data['status']) && $data['status'] === 'Cancelled') {
            ActivityLog::log('cancel', 'reservations', "Cancelled reservation #{$id}");
        }

        Reservation::update($id, $data);
        Response::success(Reservation::find($id), 'Reservation updated successfully');
    }

    public static function destroy(int $id): void
    {
        $reservation = Reservation::find($id);
        if (!$reservation) Response::notFound('Reservation not found');

        Reservation::delete($id);
        ActivityLog::log('delete', 'reservations', "Deleted reservation #{$id}");
        Response::success(null, 'Reservation deleted successfully');
    }
}

<?php
class TableController
{
    public static function index(): void
    {
        if (isset($_GET['all']) && $_GET['all'] === 'true') {
            Response::success(RestaurantTable::all());
            return;
        }

        $page = (int)($_GET['page'] ?? 1);
        $limit = min((int)($_GET['limit'] ?? DEFAULT_PAGE_SIZE), MAX_PAGE_SIZE);
        $search = $_GET['search'] ?? '';
        $status = $_GET['status'] ?? '';

        $tables = RestaurantTable::paginate($page, $limit, $search, $status);
        $total = RestaurantTable::count($search, $status);
        Response::paginated($tables, $total, $page, $limit);
    }

    public static function show(int $id): void
    {
        $table = RestaurantTable::find($id);
        if (!$table) Response::notFound('Table not found');
        Response::success($table);
    }

    public static function store(): void
    {
        $data = Validator::body();

        $validator = Validator::make($data)
            ->required('table_number')
            ->required('capacity')
            ->numeric('capacity')
            ->min('capacity', 1)
            ->unique('table_number', 'restaurant_tables')
            ->in('status', ['Available', 'Occupied', 'Reserved', 'Cleaning']);
        $validator->validate();

        $id = RestaurantTable::create($data);
        ActivityLog::log('create', 'tables', 'Created table: ' . $data['table_number']);
        Response::created(RestaurantTable::find($id), 'Table created successfully');
    }

    public static function update(int $id): void
    {
        $table = RestaurantTable::find($id);
        if (!$table) Response::notFound('Table not found');

        $data = Validator::body();

        $validator = Validator::make($data);
        if (isset($data['table_number'])) $validator->unique('table_number', 'restaurant_tables', 'table_number', $id);
        if (isset($data['capacity'])) $validator->numeric('capacity')->min('capacity', 1);
        if (isset($data['status'])) $validator->in('status', ['Available', 'Occupied', 'Reserved', 'Cleaning']);
        $validator->validate();

        RestaurantTable::update($id, $data);
        ActivityLog::log('update', 'tables', 'Updated table: ' . $table['table_number']);
        Response::success(RestaurantTable::find($id), 'Table updated successfully');
    }

    public static function destroy(int $id): void
    {
        $table = RestaurantTable::find($id);
        if (!$table) Response::notFound('Table not found');

        RestaurantTable::delete($id);
        ActivityLog::log('delete', 'tables', 'Deleted table: ' . $table['table_number']);
        Response::success(null, 'Table deleted successfully');
    }
}

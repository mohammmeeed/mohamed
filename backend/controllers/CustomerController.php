<?php
class CustomerController
{
    public static function index(): void
    {
        // Check if requesting all (no pagination) for dropdowns
        if (isset($_GET['all']) && $_GET['all'] === 'true') {
            Response::success(Customer::all());
            return;
        }

        $page = (int)($_GET['page'] ?? 1);
        $limit = min((int)($_GET['limit'] ?? DEFAULT_PAGE_SIZE), MAX_PAGE_SIZE);
        $search = $_GET['search'] ?? '';

        $customers = Customer::paginate($page, $limit, $search);
        $total = Customer::count($search);
        Response::paginated($customers, $total, $page, $limit);
    }

    public static function show(int $id): void
    {
        $customer = Customer::find($id);
        if (!$customer) Response::notFound('Customer not found');
        $customer['orders'] = Customer::getOrders($id);
        Response::success($customer);
    }

    public static function store(): void
    {
        $data = Validator::body();

        $validator = Validator::make($data)
            ->required('first_name')
            ->required('last_name');
        if (!empty($data['email'])) $validator->email('email');
        $validator->validate();

        $id = Customer::create($data);
        ActivityLog::log('create', 'customers', 'Created customer: ' . $data['first_name'] . ' ' . $data['last_name']);
        Response::created(Customer::find($id), 'Customer created successfully');
    }

    public static function update(int $id): void
    {
        $customer = Customer::find($id);
        if (!$customer) Response::notFound('Customer not found');

        $data = Validator::body();

        $validator = Validator::make($data);
        if (!empty($data['email'])) $validator->email('email');
        $validator->validate();

        Customer::update($id, $data);
        ActivityLog::log('update', 'customers', 'Updated customer: ' . $customer['first_name'] . ' ' . $customer['last_name']);
        Response::success(Customer::find($id), 'Customer updated successfully');
    }

    public static function destroy(int $id): void
    {
        $customer = Customer::find($id);
        if (!$customer) Response::notFound('Customer not found');

        Customer::delete($id);
        ActivityLog::log('delete', 'customers', 'Deleted customer: ' . $customer['first_name'] . ' ' . $customer['last_name']);
        Response::success(null, 'Customer deleted successfully');
    }
}

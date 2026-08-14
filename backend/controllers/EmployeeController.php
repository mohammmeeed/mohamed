<?php
class EmployeeController
{
    public static function index(): void
    {
        $page = (int)($_GET['page'] ?? 1);
        $limit = min((int)($_GET['limit'] ?? DEFAULT_PAGE_SIZE), MAX_PAGE_SIZE);
        $search = $_GET['search'] ?? '';

        $employees = Employee::paginate($page, $limit, $search);
        $total = Employee::count($search);
        Response::paginated($employees, $total, $page, $limit);
    }

    public static function show(int $id): void
    {
        $employee = Employee::find($id);
        if (!$employee) Response::notFound('Employee not found');
        Response::success($employee);
    }

    public static function store(): void
    {
        $data = Validator::body();

        // Handle file upload
        if (isset($_FILES['image'])) {
            $data['image'] = Upload::image($_FILES['image'], 'employees');
        }

        // Merge POST data for multipart forms
        $data = array_merge($_POST, $data);

        $validator = Validator::make($data)
            ->required('first_name')
            ->required('last_name')
            ->required('hire_date')
            ->date('hire_date')
            ->numeric('salary');
        $validator->validate();

        $id = Employee::create($data);
        ActivityLog::log('create', 'employees', 'Created employee: ' . $data['first_name'] . ' ' . $data['last_name']);
        Response::created(Employee::find($id), 'Employee created successfully');
    }

    public static function update(int $id): void
    {
        $employee = Employee::find($id);
        if (!$employee) Response::notFound('Employee not found');

        $data = Validator::body();

        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            Upload::delete($employee['image']);
            $data['image'] = Upload::image($_FILES['image'], 'employees');
        }

        $data = array_merge($_POST, $data);

        $validator = Validator::make($data);
        if (isset($data['hire_date'])) $validator->date('hire_date');
        if (isset($data['salary'])) $validator->numeric('salary');
        $validator->validate();

        Employee::update($id, $data);
        ActivityLog::log('update', 'employees', 'Updated employee: ' . $employee['first_name'] . ' ' . $employee['last_name']);
        Response::success(Employee::find($id), 'Employee updated successfully');
    }

    public static function destroy(int $id): void
    {
        $employee = Employee::find($id);
        if (!$employee) Response::notFound('Employee not found');

        Upload::delete($employee['image']);
        Employee::delete($id);
        ActivityLog::log('delete', 'employees', 'Deleted employee: ' . $employee['first_name'] . ' ' . $employee['last_name']);
        Response::success(null, 'Employee deleted successfully');
    }
}

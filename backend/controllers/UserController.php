<?php
class UserController
{
    public static function index(): void
    {
        $page = (int)($_GET['page'] ?? 1);
        $limit = min((int)($_GET['limit'] ?? DEFAULT_PAGE_SIZE), MAX_PAGE_SIZE);
        $search = $_GET['search'] ?? '';

        $users = User::paginate($page, $limit, $search);
        $total = User::count($search);

        Response::paginated($users, $total, $page, $limit);
    }

    public static function show(int $id): void
    {
        $user = User::find($id);
        if (!$user) Response::notFound('User not found');
        Response::success($user);
    }

    public static function store(): void
    {
        $data = Validator::body();

        $validator = Validator::make($data)
            ->required('username')
            ->required('email')
            ->required('password')
            ->required('full_name')
            ->required('role_id')
            ->email('email')
            ->minLength('username', 3)
            ->minLength('password', 6)
            ->unique('username', 'users')
            ->unique('email', 'users');
        $validator->validate();

        $data['password'] = Auth::hashPassword($data['password']);
        $id = User::create($data);

        ActivityLog::log('create', 'users', 'Created user: ' . $data['username']);
        Response::created(User::find($id), 'User created successfully');
    }

    public static function update(int $id): void
    {
        $user = User::find($id);
        if (!$user) Response::notFound('User not found');

        $data = Validator::body();

        $validator = Validator::make($data);
        if (isset($data['username'])) $validator->minLength('username', 3)->unique('username', 'users', 'username', $id);
        if (isset($data['email'])) $validator->email('email')->unique('email', 'users', 'email', $id);
        if (isset($data['password'])) {
            $validator->minLength('password', 6);
            $data['password'] = Auth::hashPassword($data['password']);
        }
        $validator->validate();

        User::update($id, $data);
        ActivityLog::log('update', 'users', 'Updated user: ' . ($data['username'] ?? $user['username']));
        Response::success(User::find($id), 'User updated successfully');
    }

    public static function destroy(int $id): void
    {
        $user = User::find($id);
        if (!$user) Response::notFound('User not found');
        if ($id === Auth::id()) Response::error('Cannot delete your own account', 400);

        Auth::deleteAllTokens($id);
        User::delete($id);
        ActivityLog::log('delete', 'users', 'Deleted user: ' . $user['username']);
        Response::success(null, 'User deleted successfully');
    }

    public static function profile(): void
    {
        $user = Auth::user();
        $full = User::find($user['id']);
        Response::success($full);
    }

    public static function updateProfile(): void
    {
        $user = Auth::user();
        $data = Validator::body();

        $validator = Validator::make($data);
        if (isset($data['email'])) $validator->email('email')->unique('email', 'users', 'email', $user['id']);
        if (isset($data['username'])) $validator->unique('username', 'users', 'username', $user['id']);
        $validator->validate();

        // Don't allow role/status changes via profile
        unset($data['role_id'], $data['status'], $data['password']);

        User::update($user['id'], $data);
        Response::success(User::find($user['id']), 'Profile updated successfully');
    }

    public static function changePassword(): void
    {
        $user = Auth::user();
        $data = Validator::body();

        $validator = Validator::make($data)
            ->required('current_password')
            ->required('new_password')
            ->minLength('new_password', 6);
        $validator->validate();

        // Verify current password
        $fullUser = User::findByUsername($user['username']);
        if (!Auth::verifyPassword($data['current_password'], $fullUser['password'])) {
            Response::error('Current password is incorrect', 400);
        }

        User::update($user['id'], ['password' => Auth::hashPassword($data['new_password'])]);
        ActivityLog::log('update', 'auth', 'Password changed');
        Response::success(null, 'Password changed successfully');
    }
}

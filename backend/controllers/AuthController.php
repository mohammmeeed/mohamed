<?php
class AuthController
{
    public static function login(): void
    {
        $data = Validator::body();

        $validator = Validator::make($data)
            ->required('username', 'Username')
            ->required('password', 'Password');
        $validator->validate();

        // Find user by username or email
        $user = User::findByUsername($data['username']);
        if (!$user) {
            $user = User::findByEmail($data['username']);
        }

        if (!$user || !Auth::verifyPassword($data['password'], $user['password'])) {
            Response::error('Invalid username or password', 401);
        }

        if ($user['status'] !== 'active') {
            Response::error('Your account has been deactivated', 403);
        }

        // Generate token
        $token = Auth::createToken($user['id']);

        // Update last login
        User::updateLastLogin($user['id']);

        // Log activity
        Auth::setUser($user);
        ActivityLog::log('login', 'auth', $user['full_name'] . ' logged in', $user['id']);

        // Remove password from response
        unset($user['password']);

        Response::success([
            'user'  => $user,
            'token' => $token
        ], 'Login successful');
    }

    public static function register(): void
    {
        $data = Validator::body();

        $validator = Validator::make($data)
            ->required('username', 'Username')
            ->required('email', 'Email')
            ->required('password', 'Password')
            ->required('full_name', 'Full name')
            ->email('email')
            ->minLength('username', 3)
            ->maxLength('username', 50)
            ->minLength('password', 6)
            ->unique('username', 'users')
            ->unique('email', 'users');
        $validator->validate();

        // Check if registration is allowed
        $allowReg = Setting::get('allow_registration', 'true');
        if ($allowReg !== 'true') {
            Response::error('Registration is currently disabled', 403);
        }

        // Default role: Waiter (id: 3)
        $defaultRole = Role::findByName(ROLE_WAITER);
        $roleId = $defaultRole ? $defaultRole['id'] : 3;

        $userId = User::create([
            'role_id'   => $roleId,
            'username'  => $data['username'],
            'email'     => $data['email'],
            'password'  => Auth::hashPassword($data['password']),
            'full_name' => $data['full_name'],
            'phone'     => $data['phone'] ?? null
        ]);

        $user = User::find($userId);
        $token = Auth::createToken($userId);

        ActivityLog::log('register', 'auth', 'New user registered: ' . $data['username'], $userId);

        Response::created([
            'user'  => $user,
            'token' => $token
        ], 'Registration successful');
    }

    public static function logout(): void
    {
        $token = Auth::getTokenFromHeader();
        if ($token) {
            ActivityLog::log('logout', 'auth', Auth::user()['full_name'] . ' logged out');
            Auth::deleteToken($token);
        }
        Response::success(null, 'Logged out successfully');
    }

    public static function me(): void
    {
        $user = Auth::user();
        $user['unread_notifications'] = Notification::unreadCount($user['id']);
        Response::success($user);
    }
}

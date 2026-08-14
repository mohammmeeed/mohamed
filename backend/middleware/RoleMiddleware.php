<?php
/**
 * Role-Based Authorization Middleware
 */
class RoleMiddleware
{
    /**
     * Check if user has one of the allowed roles
     */
    public static function handle(string ...$allowedRoles): void
    {
        $user = Auth::user();
        if (!$user) {
            Response::unauthorized('Authentication required');
        }

        if (!in_array($user['role_name'], $allowedRoles)) {
            Response::forbidden('You do not have permission to access this resource');
        }
    }

    /**
     * Require Admin role
     */
    public static function admin(): void
    {
        self::handle(ROLE_ADMIN);
    }

    /**
     * Require Admin or Cashier role
     */
    public static function adminOrCashier(): void
    {
        self::handle(ROLE_ADMIN, ROLE_CASHIER);
    }

    /**
     * Require Admin or Waiter role
     */
    public static function adminOrWaiter(): void
    {
        self::handle(ROLE_ADMIN, ROLE_WAITER);
    }

    /**
     * Require Admin, Cashier, or Waiter
     */
    public static function staff(): void
    {
        self::handle(ROLE_ADMIN, ROLE_CASHIER, ROLE_WAITER);
    }

    /**
     * Require Admin or Chef
     */
    public static function adminOrChef(): void
    {
        self::handle(ROLE_ADMIN, ROLE_CHEF);
    }

    /**
     * Allow all authenticated roles
     */
    public static function any(): void
    {
        self::handle(ROLE_ADMIN, ROLE_CASHIER, ROLE_WAITER, ROLE_CHEF);
    }
}

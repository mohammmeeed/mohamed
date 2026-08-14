<?php
/**
 * Authentication Middleware
 * Validates Bearer token and sets authenticated user
 */
class AuthMiddleware
{
    public static function handle(): void
    {
        $token = Auth::getTokenFromHeader();

        if (!$token) {
            Response::unauthorized('Authentication token is required');
        }

        $user = Auth::validateToken($token);

        if (!$user) {
            Response::unauthorized('Invalid or expired authentication token');
        }

        Auth::setUser($user);
    }
}

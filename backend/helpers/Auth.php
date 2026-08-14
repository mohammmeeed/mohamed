<?php
/**
 * Authentication Helper
 */
class Auth
{
    private static ?array $currentUser = null;

    /**
     * Hash a password securely
     */
    public static function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);
    }

    /**
     * Verify password against hash
     */
    public static function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    /**
     * Generate a secure random token
     */
    public static function generateToken(): string
    {
        return bin2hex(random_bytes(TOKEN_LENGTH));
    }

    /**
     * Create token in database
     */
    public static function createToken(int $userId): string
    {
        $token = self::generateToken();
        $expiresAt = date('Y-m-d H:i:s', strtotime('+' . TOKEN_EXPIRY_HOURS . ' hours'));

        $db = Database::getInstance();
        $stmt = $db->prepare("INSERT INTO user_tokens (user_id, token, expires_at) VALUES (?, ?, ?)");
        $stmt->execute([$userId, $token, $expiresAt]);

        return $token;
    }

    /**
     * Validate token and return user data
     */
    public static function validateToken(string $token): ?array
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("
            SELECT u.*, r.name as role_name, ut.expires_at as token_expires
            FROM user_tokens ut
            JOIN users u ON ut.user_id = u.id
            JOIN roles r ON u.role_id = r.id
            WHERE ut.token = ? AND ut.expires_at > NOW() AND u.status = 'active'
        ");
        $stmt->execute([$token]);
        $user = $stmt->fetch();

        if ($user) {
            unset($user['password']);
            unset($user['token_expires']);
            self::$currentUser = $user;
            return $user;
        }

        return null;
    }

    /**
     * Delete token (logout)
     */
    public static function deleteToken(string $token): void
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("DELETE FROM user_tokens WHERE token = ?");
        $stmt->execute([$token]);
    }

    /**
     * Delete all user tokens
     */
    public static function deleteAllTokens(int $userId): void
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("DELETE FROM user_tokens WHERE user_id = ?");
        $stmt->execute([$userId]);
    }

    /**
     * Clean expired tokens
     */
    public static function cleanExpiredTokens(): void
    {
        $db = Database::getInstance();
        $db->exec("DELETE FROM user_tokens WHERE expires_at < NOW()");
    }

    /**
     * Get token from request header
     */
    public static function getTokenFromHeader(): ?string
    {
        $headers = self::getAuthorizationHeader();
        if ($headers && preg_match('/Bearer\s(\S+)/', $headers, $matches)) {
            return $matches[1];
        }
        return null;
    }

    /**
     * Get the Authorization header
     */
    private static function getAuthorizationHeader(): ?string
    {
        if (isset($_SERVER['Authorization'])) {
            return trim($_SERVER['Authorization']);
        }
        if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
            return trim($_SERVER['HTTP_AUTHORIZATION']);
        }
        if (function_exists('apache_request_headers')) {
            $headers = apache_request_headers();
            if (isset($headers['Authorization'])) {
                return trim($headers['Authorization']);
            }
            if (isset($headers['authorization'])) {
                return trim($headers['authorization']);
            }
        }
        return null;
    }

    /**
     * Get current authenticated user
     */
    public static function user(): ?array
    {
        return self::$currentUser;
    }

    /**
     * Set current user
     */
    public static function setUser(array $user): void
    {
        self::$currentUser = $user;
    }

    /**
     * Get current user ID
     */
    public static function id(): ?int
    {
        return self::$currentUser['id'] ?? null;
    }

    /**
     * Get current user role
     */
    public static function role(): ?string
    {
        return self::$currentUser['role_name'] ?? null;
    }

    /**
     * Check if user has a specific role
     */
    public static function hasRole(string ...$roles): bool
    {
        $userRole = self::role();
        return $userRole && in_array($userRole, $roles);
    }

    /**
     * Check if current user is admin
     */
    public static function isAdmin(): bool
    {
        return self::hasRole(ROLE_ADMIN);
    }
}

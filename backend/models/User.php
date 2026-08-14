<?php
class User
{
    public static function all(): array
    {
        $db = Database::getInstance();
        $stmt = $db->query("
            SELECT u.id, u.role_id, u.username, u.email, u.full_name, u.phone, u.avatar, u.status, u.last_login, u.created_at, u.updated_at,
                   r.name as role_name
            FROM users u
            JOIN roles r ON u.role_id = r.id
            ORDER BY u.created_at DESC
        ");
        return $stmt->fetchAll();
    }

    public static function paginate(int $page = 1, int $limit = 10, string $search = ''): array
    {
        $db = Database::getInstance();
        $offset = ($page - 1) * $limit;
        $sql = "
            SELECT u.id, u.role_id, u.username, u.email, u.full_name, u.phone, u.avatar, u.status, u.last_login, u.created_at, u.updated_at,
                   r.name as role_name
            FROM users u
            JOIN roles r ON u.role_id = r.id
        ";
        $params = [];
        if ($search) {
            $sql .= " WHERE u.username LIKE ? OR u.email LIKE ? OR u.full_name LIKE ?";
            $params = ["%$search%", "%$search%", "%$search%"];
        }
        $sql .= " ORDER BY u.created_at DESC LIMIT $limit OFFSET $offset";
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function count(string $search = ''): int
    {
        $db = Database::getInstance();
        $sql = "SELECT COUNT(*) FROM users u";
        $params = [];
        if ($search) {
            $sql .= " WHERE u.username LIKE ? OR u.email LIKE ? OR u.full_name LIKE ?";
            $params = ["%$search%", "%$search%", "%$search%"];
        }
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public static function find(int $id): ?array
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("
            SELECT u.id, u.role_id, u.username, u.email, u.full_name, u.phone, u.avatar, u.status, u.last_login, u.created_at, u.updated_at,
                   r.name as role_name
            FROM users u
            JOIN roles r ON u.role_id = r.id
            WHERE u.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function findByUsername(string $username): ?array
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("
            SELECT u.*, r.name as role_name
            FROM users u
            JOIN roles r ON u.role_id = r.id
            WHERE u.username = ?
        ");
        $stmt->execute([$username]);
        return $stmt->fetch() ?: null;
    }

    public static function findByEmail(string $email): ?array
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("
            SELECT u.*, r.name as role_name
            FROM users u
            JOIN roles r ON u.role_id = r.id
            WHERE u.email = ?
        ");
        $stmt->execute([$email]);
        return $stmt->fetch() ?: null;
    }

    public static function create(array $data): int
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("
            INSERT INTO users (role_id, username, email, password, full_name, phone, avatar, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $data['role_id'],
            $data['username'],
            $data['email'],
            $data['password'],
            $data['full_name'],
            $data['phone'] ?? null,
            $data['avatar'] ?? null,
            $data['status'] ?? 'active'
        ]);
        return (int)$db->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $db = Database::getInstance();
        $fields = [];
        $values = [];
        foreach (['role_id', 'username', 'email', 'full_name', 'phone', 'avatar', 'status'] as $field) {
            if (array_key_exists($field, $data)) {
                $fields[] = "$field = ?";
                $values[] = $data[$field];
            }
        }
        if (isset($data['password'])) {
            $fields[] = "password = ?";
            $values[] = $data['password'];
        }
        if (empty($fields)) return false;
        $values[] = $id;
        $stmt = $db->prepare("UPDATE users SET " . implode(', ', $fields) . " WHERE id = ?");
        return $stmt->execute($values);
    }

    public static function delete(int $id): bool
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("DELETE FROM users WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public static function updateLastLogin(int $id): void
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
        $stmt->execute([$id]);
    }

    public static function totalCount(): int
    {
        $db = Database::getInstance();
        return (int)$db->query("SELECT COUNT(*) FROM users")->fetchColumn();
    }
}

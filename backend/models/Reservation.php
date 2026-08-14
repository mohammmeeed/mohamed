<?php
class Reservation
{
    public static function paginate(int $page = 1, int $limit = 10, string $search = '', string $status = '', string $date = ''): array
    {
        $db = Database::getInstance();
        $offset = ($page - 1) * $limit;
        $sql = "
            SELECT r.*, CONCAT(c.first_name, ' ', c.last_name) as customer_name, c.phone as customer_phone,
                   rt.table_number, rt.capacity as table_capacity, rt.location as table_location
            FROM reservations r
            LEFT JOIN customers c ON r.customer_id = c.id
            JOIN restaurant_tables rt ON r.table_id = rt.id
        ";
        $where = [];
        $params = [];
        if ($search) {
            $where[] = "(CONCAT(c.first_name, ' ', c.last_name) LIKE ? OR rt.table_number LIKE ?)";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }
        if ($status) {
            $where[] = "r.status = ?";
            $params[] = $status;
        }
        if ($date) {
            $where[] = "r.reservation_date = ?";
            $params[] = $date;
        }
        if ($where) {
            $sql .= " WHERE " . implode(' AND ', $where);
        }
        $sql .= " ORDER BY r.reservation_date DESC, r.reservation_time DESC LIMIT $limit OFFSET $offset";
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function count(string $search = '', string $status = '', string $date = ''): int
    {
        $db = Database::getInstance();
        $sql = "
            SELECT COUNT(*) FROM reservations r
            LEFT JOIN customers c ON r.customer_id = c.id
            JOIN restaurant_tables rt ON r.table_id = rt.id
        ";
        $where = [];
        $params = [];
        if ($search) {
            $where[] = "(CONCAT(c.first_name, ' ', c.last_name) LIKE ? OR rt.table_number LIKE ?)";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }
        if ($status) {
            $where[] = "r.status = ?";
            $params[] = $status;
        }
        if ($date) {
            $where[] = "r.reservation_date = ?";
            $params[] = $date;
        }
        if ($where) {
            $sql .= " WHERE " . implode(' AND ', $where);
        }
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public static function find(int $id): ?array
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("
            SELECT r.*, CONCAT(c.first_name, ' ', c.last_name) as customer_name, c.phone as customer_phone, c.email as customer_email,
                   rt.table_number, rt.capacity as table_capacity, rt.location as table_location
            FROM reservations r
            LEFT JOIN customers c ON r.customer_id = c.id
            JOIN restaurant_tables rt ON r.table_id = rt.id
            WHERE r.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function create(array $data): int
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("
            INSERT INTO reservations (customer_id, table_id, reservation_date, reservation_time, duration, guests, status, notes)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $data['customer_id'] ?? null,
            $data['table_id'],
            $data['reservation_date'],
            $data['reservation_time'],
            $data['duration'] ?? 120,
            $data['guests'] ?? 2,
            $data['status'] ?? 'Pending',
            $data['notes'] ?? null
        ]);
        return (int)$db->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $db = Database::getInstance();
        $fields = [];
        $values = [];
        foreach (['customer_id', 'table_id', 'reservation_date', 'reservation_time', 'duration', 'guests', 'status', 'notes'] as $field) {
            if (array_key_exists($field, $data)) {
                $fields[] = "$field = ?";
                $values[] = $data[$field];
            }
        }
        if (empty($fields)) return false;
        $values[] = $id;
        $stmt = $db->prepare("UPDATE reservations SET " . implode(', ', $fields) . " WHERE id = ?");
        return $stmt->execute($values);
    }

    public static function delete(int $id): bool
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("DELETE FROM reservations WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Check if table is available for reservation (prevent double booking)
     */
    public static function isTableAvailable(int $tableId, string $date, string $time, int $duration = 120, ?int $exceptId = null): bool
    {
        $db = Database::getInstance();
        $endTime = date('H:i:s', strtotime($time) + ($duration * 60));
        $sql = "
            SELECT COUNT(*) FROM reservations
            WHERE table_id = ? AND reservation_date = ?
            AND status IN ('Pending', 'Confirmed')
            AND (
                (reservation_time <= ? AND ADDTIME(reservation_time, SEC_TO_TIME(duration * 60)) > ?)
                OR (reservation_time < ? AND ADDTIME(reservation_time, SEC_TO_TIME(duration * 60)) >= ?)
                OR (reservation_time >= ? AND reservation_time < ?)
            )
        ";
        $params = [$tableId, $date, $time, $time, $endTime, $endTime, $time, $endTime];
        if ($exceptId) {
            $sql .= " AND id != ?";
            $params[] = $exceptId;
        }
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn() === 0;
    }

    public static function todayReservations(): array
    {
        $db = Database::getInstance();
        $stmt = $db->query("
            SELECT r.*, CONCAT(c.first_name, ' ', c.last_name) as customer_name,
                   rt.table_number
            FROM reservations r
            LEFT JOIN customers c ON r.customer_id = c.id
            JOIN restaurant_tables rt ON r.table_id = rt.id
            WHERE r.reservation_date = CURDATE() AND r.status IN ('Pending', 'Confirmed')
            ORDER BY r.reservation_time
        ");
        return $stmt->fetchAll();
    }

    public static function upcomingCount(): int
    {
        $db = Database::getInstance();
        return (int)$db->query("SELECT COUNT(*) FROM reservations WHERE reservation_date >= CURDATE() AND status IN ('Pending', 'Confirmed')")->fetchColumn();
    }
}

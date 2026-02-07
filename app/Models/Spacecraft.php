<?php
require_once __DIR__ . '/DB.php';

class Spacecraft {
    private static function db(): PDO {
        return DB::connect();
    }

    public static function findById(int $id): ?array {
        $stmt = self::db()->prepare("SELECT * FROM spacecrafts WHERE id = ?");
        $stmt->execute([$id]);
        $spacecraft = $stmt->fetch();
        return $spacecraft ?: null;
    }

    public static function findByIdAndUser(int $id, int $userId): ?array {
        $stmt = self::db()->prepare("SELECT * FROM spacecrafts WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $userId]);
        $spacecraft = $stmt->fetch();
        return $spacecraft ?: null;
    }

    public static function findWithStatus(int $id, int $userId): ?array {
        $stmt = self::db()->prepare("
            SELECT s.*, st.altitude, st.velocity, st.cabin_temp, st.pressure,
                   st.co2, st.inclination, st.fuel, st.power
            FROM spacecrafts s
            LEFT JOIN spacecraft_status st ON st.spacecraft_id = s.id
            WHERE s.id = ? AND s.user_id = ?
        ");
        $stmt->execute([$id, $userId]);
        $spacecraft = $stmt->fetch();
        return $spacecraft ?: null;
    }

    public static function getAllByUser(int $userId, array $filters = []): array {
        $sql = "SELECT * FROM spacecrafts WHERE user_id = ?";
        $params = [$userId];

        if (!empty($filters['search'])) {
            $sql .= " AND name LIKE ?";
            $params[] = "%" . $filters['search'] . "%";
        }

        if (!empty($filters['nationality'])) {
            $sql .= " AND nationality = ?";
            $params[] = $filters['nationality'];
        }

        if (!empty($filters['year_min'])) {
            $sql .= " AND build_year >= ?";
            $params[] = (int) $filters['year_min'];
        }

        if (!empty($filters['year_max'])) {
            $sql .= " AND build_year <= ?";
            $params[] = (int) $filters['year_max'];
        }

        $sql .= " ORDER BY created_at DESC";

        $stmt = self::db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function getNationalities(): array {
        return self::db()
            ->query("SELECT DISTINCT nationality FROM spacecrafts ORDER BY nationality")
            ->fetchAll(PDO::FETCH_COLUMN);
    }

    public static function create(array $data): int {
        $stmt = self::db()->prepare("
            INSERT INTO spacecrafts (user_id, name, nationality, build_year, max_speed, price, image)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $data['user_id'],
            $data['name'],
            $data['nationality'],
            $data['build_year'],
            $data['max_speed'] ?? 0,
            $data['price'] ?? 0,
            $data['image'] ?? null
        ]);

        $id = (int) self::db()->lastInsertId();

        // Create default status
        self::db()->prepare("INSERT INTO spacecraft_status (spacecraft_id) VALUES (?)")->execute([$id]);

        return $id;
    }

    public static function update(int $id, array $data): bool {
        $fields = [];
        $params = [];

        foreach (['name', 'nationality', 'build_year', 'max_speed', 'price', 'image'] as $field) {
            if (isset($data[$field])) {
                $fields[] = "$field = ?";
                $params[] = $data[$field];
            }
        }

        if (empty($fields)) {
            return false;
        }

        $params[] = $id;
        $sql = "UPDATE spacecrafts SET " . implode(', ', $fields) . " WHERE id = ?";
        return self::db()->prepare($sql)->execute($params);
    }

    public static function delete(int $id): bool {
        $stmt = self::db()->prepare("DELETE FROM spacecrafts WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public static function updateStatus(int $spacecraftId, string $field, $value): bool {
        $allowedFields = ['altitude', 'velocity', 'cabin_temp', 'pressure', 'co2', 'inclination', 'fuel', 'power'];

        if (!in_array($field, $allowedFields)) {
            return false;
        }

        $sql = "INSERT INTO spacecraft_status (spacecraft_id, $field)
                VALUES (?, ?)
                ON DUPLICATE KEY UPDATE $field = VALUES($field), updated_at = NOW()";

        return self::db()->prepare($sql)->execute([$spacecraftId, $value]);
    }

    public static function belongsToUser(int $id, int $userId): bool {
        $stmt = self::db()->prepare("SELECT id FROM spacecrafts WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $userId]);
        return (bool) $stmt->fetch();
    }
}

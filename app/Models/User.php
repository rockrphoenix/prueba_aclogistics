<?php
require_once __DIR__ . '/DB.php';

class User {
    private static function db(): PDO {
        return DB::connect();
    }

    public static function findByEmail(string $email): ?array {
        $stmt = self::db()->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public static function findById(int $id): ?array {
        $stmt = self::db()->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public static function findByToken(string $token): ?array {
        $stmt = self::db()->prepare("SELECT * FROM users WHERE token = ?");
        $stmt->execute([$token]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public static function create(array $data): int {
        $stmt = self::db()->prepare("
            INSERT INTO users (name, email, password, token, verified)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $data['name'],
            $data['email'],
            password_hash($data['password'], PASSWORD_BCRYPT),
            $data['token'] ?? null,
            $data['verified'] ?? 0
        ]);
        return (int) self::db()->lastInsertId();
    }

    public static function verify(int $id): bool {
        $stmt = self::db()->prepare("UPDATE users SET verified = 1, token = NULL WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public static function updateToken(int $id, ?string $token): bool {
        $stmt = self::db()->prepare("UPDATE users SET token = ? WHERE id = ?");
        return $stmt->execute([$token, $id]);
    }

    public static function updatePassword(int $id, string $password): bool {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = self::db()->prepare("UPDATE users SET password = ?, token = NULL WHERE id = ?");
        return $stmt->execute([$hash, $id]);
    }

    public static function emailExists(string $email): bool {
        $stmt = self::db()->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return (bool) $stmt->fetch();
    }

    public static function validatePassword(string $password, string $hash): bool {
        return password_verify($password, $hash);
    }

    public static function generateToken(): string {
        return bin2hex(random_bytes(32));
    }
}

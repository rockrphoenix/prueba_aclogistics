<?php
require_once __DIR__ . '/../Models/User.php';

class AuthController {

    public static function login(string $email, string $password): array {
        $result = ['success' => false, 'error' => null, 'user' => null];

        if (empty($email) || empty($password)) {
            $result['error'] = 'Please enter email and password.';
            return $result;
        }

        $user = User::findByEmail($email);

        if (!$user) {
            $result['error'] = 'Invalid email or password.';
            return $result;
        }

        if (isset($user['verified']) && !$user['verified']) {
            $result['error'] = 'Please verify your email before logging in.';
            return $result;
        }

        if (!User::validatePassword($password, $user['password'])) {
            $result['error'] = 'Invalid email or password.';
            return $result;
        }

        // Success
        $result['success'] = true;
        $result['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email']
        ];

        return $result;
    }

    public static function register(array $data): array {
        $result = ['success' => false, 'error' => null, 'token' => null];

        $name = trim($data['name'] ?? '');
        $email = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';
        $confirm = $data['confirm_password'] ?? '';

        // Validations
        if (empty($name) || empty($email) || empty($password)) {
            $result['error'] = 'All fields are required.';
            return $result;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $result['error'] = 'Please enter a valid email address.';
            return $result;
        }

        if (strlen($password) < 8) {
            $result['error'] = 'Password must be at least 8 characters long.';
            return $result;
        }

        if ($password !== $confirm) {
            $result['error'] = 'Passwords do not match.';
            return $result;
        }

        if (User::emailExists($email)) {
            $result['error'] = 'This email is already registered.';
            return $result;
        }

        // Create user
        $token = User::generateToken();
        User::create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'token' => $token,
            'verified' => 0
        ]);

        $result['success'] = true;
        $result['token'] = $token;

        return $result;
    }

    public static function confirm(string $token): array {
        $result = ['success' => false, 'error' => null, 'already_verified' => false];

        if (empty($token)) {
            $result['error'] = 'Invalid confirmation link.';
            return $result;
        }

        $user = User::findByToken($token);

        if (!$user) {
            $result['error'] = 'Invalid or expired confirmation link.';
            return $result;
        }

        if ($user['verified']) {
            $result['success'] = true;
            $result['already_verified'] = true;
            return $result;
        }

        User::verify($user['id']);
        $result['success'] = true;

        return $result;
    }

    public static function forgotPassword(string $email): array {
        $result = ['success' => false, 'error' => null, 'token' => null];

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $result['error'] = 'Please enter a valid email address.';
            return $result;
        }

        $user = User::findByEmail($email);

        if ($user) {
            $token = User::generateToken();
            User::updateToken($user['id'], $token);
            $result['token'] = $token;
        }

        // Always return success to not reveal if email exists
        $result['success'] = true;

        return $result;
    }

    public static function resetPassword(string $token, string $password, string $confirm): array {
        $result = ['success' => false, 'error' => null];

        if (empty($token)) {
            $result['error'] = 'Invalid reset link.';
            return $result;
        }

        if (strlen($password) < 8) {
            $result['error'] = 'Password must be at least 8 characters long.';
            return $result;
        }

        if ($password !== $confirm) {
            $result['error'] = 'Passwords do not match.';
            return $result;
        }

        $user = User::findByToken($token);

        if (!$user) {
            $result['error'] = 'Invalid or expired reset link.';
            return $result;
        }

        User::updatePassword($user['id'], $password);
        $result['success'] = true;

        return $result;
    }

    public static function isLoggedIn(): bool {
        return isset($_SESSION['user']);
    }

    public static function requireAuth(): void {
        if (!self::isLoggedIn()) {
            header('Location: login.php');
            exit;
        }
    }

    public static function getCurrentUser(): ?array {
        return $_SESSION['user'] ?? null;
    }

    public static function setSession(array $user): void {
        $_SESSION['user'] = $user;
    }

    public static function logout(): void {
        session_destroy();
    }
}

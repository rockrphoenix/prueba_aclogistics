<?php
session_start();
require_once __DIR__ . '/../app/Controllers/AuthController.php';

$error = '';
$success = '';
$token = $_GET['token'] ?? $_POST['token'] ?? '';

if (empty($token)) {
    $error = 'Invalid reset link.';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    $result = AuthController::resetPassword($token, $password, $confirm);

    if ($result['success']) {
        $success = 'Password updated! You can now <a href="login.php">login</a>.';
    } else {
        $error = $result['error'];
    }
}

// Render view
$title = 'Reset Password - Spacecraft Garage';
require __DIR__ . '/../app/Views/layouts/header.php';
require __DIR__ . '/../app/Views/auth/reset.php';
require __DIR__ . '/../app/Views/layouts/footer.php';

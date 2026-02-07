<?php
session_start();
require_once __DIR__ . '/../app/Controllers/AuthController.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $result = AuthController::forgotPassword($email);

    if ($result['success']) {
        if ($result['token']) {
            $success = 'Password reset link sent! (Demo: <a href="reset.php?token=' . htmlspecialchars($result['token']) . '">Reset password</a>)';
        } else {
            $success = 'If this email is registered, you will receive a password reset link.';
        }
    } else {
        $error = $result['error'];
    }
}

// Render view
$title = 'Forgot Password - Spacecraft Garage';
require __DIR__ . '/../app/Views/layouts/header.php';
require __DIR__ . '/../app/Views/auth/forgot.php';
require __DIR__ . '/../app/Views/layouts/footer.php';

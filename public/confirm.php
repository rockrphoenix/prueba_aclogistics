<?php
session_start();
require_once __DIR__ . '/../app/Controllers/AuthController.php';

$error = '';
$success = '';
$token = $_GET['token'] ?? '';

$result = AuthController::confirm($token);

if ($result['success']) {
    if ($result['already_verified']) {
        $success = 'Your account is already verified. You can <a href="login.php">login now</a>.';
    } else {
        $success = 'Your account has been verified! You can now <a href="login.php">login</a>.';
    }
} else {
    $error = $result['error'];
}

// Render view
$title = 'Confirm Account - Spacecraft Garage';
require __DIR__ . '/../app/Views/layouts/header.php';
require __DIR__ . '/../app/Views/auth/confirm.php';
require __DIR__ . '/../app/Views/layouts/footer.php';

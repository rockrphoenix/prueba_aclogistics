<?php
session_start();
require_once __DIR__ . '/../app/Controllers/AuthController.php';

$error = '';
$success = '';
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    $result = AuthController::register($_POST);

    if ($result['success']) {
        $success = 'Account created! Check your email for confirmation. (Demo: <a href="confirm.php?token=' . htmlspecialchars($result['token']) . '">Click here to confirm</a>)';
    } else {
        $error = $result['error'];
    }
}

// Render view
$title = 'Register - Spacecraft Garage';
require __DIR__ . '/../app/Views/layouts/header.php';
require __DIR__ . '/../app/Views/auth/register.php';
require __DIR__ . '/../app/Views/layouts/footer.php';

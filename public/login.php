<?php
session_start();
require_once __DIR__ . '/../app/Controllers/AuthController.php';

// Redirect if already logged in
if (AuthController::isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $result = AuthController::login($email, $password);

    if ($result['success']) {
        AuthController::setSession($result['user']);
        header('Location: dashboard.php');
        exit;
    }

    $error = $result['error'];
}

// Render view
$title = 'Login - Spacecraft Garage';
require __DIR__ . '/../app/Views/layouts/header.php';
require __DIR__ . '/../app/Views/auth/login.php';
require __DIR__ . '/../app/Views/layouts/footer.php';

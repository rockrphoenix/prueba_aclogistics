<?php
session_start();
require_once __DIR__ . '/../app/Controllers/AuthController.php';
require_once __DIR__ . '/../app/Controllers/SpacecraftController.php';

AuthController::requireAuth();

$user = AuthController::getCurrentUser();
$filters = [
    'search' => trim($_GET['search'] ?? ''),
    'nationality' => $_GET['nationality'] ?? '',
    'year_min' => $_GET['year_min'] ?? '',
    'year_max' => $_GET['year_max'] ?? ''
];

$data = SpacecraftController::index($user['id'], $filters);
$spacecrafts = $data['spacecrafts'];
$nationalities = $data['nationalities'];
$flags = SpacecraftController::getFlags();

// Render view
$title = 'Dashboard - Spacecraft Garage';
$scripts = ['assets/js/dashboard.js'];

require __DIR__ . '/../app/Views/layouts/header.php';
require __DIR__ . '/../app/Views/spacecraft/dashboard.php';
require __DIR__ . '/../app/Views/layouts/footer.php';

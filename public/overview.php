<?php
session_start();
require_once __DIR__ . '/../app/Controllers/AuthController.php';
require_once __DIR__ . '/../app/Controllers/SpacecraftController.php';

AuthController::requireAuth();

$user = AuthController::getCurrentUser();
$id = (int)($_GET['id'] ?? 0);

$craft = SpacecraftController::show($id, $user['id']);

if (!$craft) {
    header('Location: dashboard.php');
    exit;
}

$flags = SpacecraftController::getFlags();

// Default status values
$status = [
    'altitude' => $craft['altitude'] ?? 300,
    'velocity' => $craft['velocity'] ?? 7,
    'cabin_temp' => $craft['cabin_temp'] ?? 22,
    'pressure' => $craft['pressure'] ?? 10,
    'co2' => $craft['co2'] ?? 0.04,
    'inclination' => $craft['inclination'] ?? 10,
    'fuel' => $craft['fuel'] ?? 80,
    'power' => $craft['power'] ?? 90
];

// Extra styles for this page
$extraStyles = '
    .status-indicator {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 500;
    }
    .status-normal {
        background: rgba(34, 197, 94, 0.2);
        color: #22c55e;
    }
    .status-warning {
        background: rgba(249, 115, 22, 0.2);
        color: #f97316;
    }
    .status-critical {
        background: rgba(239, 68, 68, 0.2);
        color: #ef4444;
    }
    .status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: currentColor;
        animation: pulse 2s infinite;
    }
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }
';

// Render view
$title = htmlspecialchars($craft['name']) . ' - Spacecraft Garage';
$scripts = ['assets/js/overview.js'];

require __DIR__ . '/../app/Views/layouts/header.php';
require __DIR__ . '/../app/Views/spacecraft/overview.php';
require __DIR__ . '/../app/Views/layouts/footer.php';

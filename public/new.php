<?php
session_start();
require_once __DIR__ . '/../app/Controllers/AuthController.php';
require_once __DIR__ . '/../app/Controllers/SpacecraftController.php';

AuthController::requireAuth();

$user = AuthController::getCurrentUser();
$countries = SpacecraftController::getCountries();
$error = '';
$formData = $_POST;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = SpacecraftController::create(
        $user['id'],
        $_POST,
        $_FILES['image'] ?? null
    );

    if ($result['success']) {
        header('Location: dashboard.php');
        exit;
    }

    $error = $result['error'];
}

// Extra styles for this page
$extraStyles = '
    .image-preview {
        width: 100%;
        max-height: 200px;
        object-fit: cover;
        border-radius: 12px;
        margin-top: 12px;
        display: none;
    }
    .image-preview.active {
        display: block;
    }
    .file-input-wrapper {
        position: relative;
        overflow: hidden;
        display: inline-block;
        width: 100%;
    }
    .file-input-wrapper input[type=file] {
        position: absolute;
        left: 0;
        top: 0;
        opacity: 0;
        cursor: pointer;
        width: 100%;
        height: 100%;
    }
    .file-input-button {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 40px 20px;
        background: var(--bg-card);
        border: 2px dashed var(--border-color);
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.2s;
    }
    .file-input-button:hover {
        border-color: var(--accent-blue);
        background: rgba(37, 99, 235, 0.1);
    }
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }
    @media (max-width: 500px) {
        .form-row {
            grid-template-columns: 1fr;
        }
    }
';

// Render view
$title = 'New Spacecraft - Spacecraft Garage';
require __DIR__ . '/../app/Views/layouts/header.php';
require __DIR__ . '/../app/Views/spacecraft/new.php';
require __DIR__ . '/../app/Views/layouts/footer.php';

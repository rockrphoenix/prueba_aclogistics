<?php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../../app/Controllers/AuthController.php';
require_once __DIR__ . '/../../app/Controllers/SpacecraftController.php';

if (!AuthController::isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$user = AuthController::getCurrentUser();
$data = json_decode(file_get_contents('php://input'), true);

$spacecraftId = (int)($data['spacecraft_id'] ?? 0);
$field = $data['field'] ?? '';
$value = $data['value'] ?? null;

$result = SpacecraftController::updateStatus($spacecraftId, $user['id'], $field, $value);

if (!$result['success']) {
    http_response_code($result['error'] === 'Access denied' ? 403 : 400);
    echo json_encode(['error' => $result['error']]);
    exit;
}

echo json_encode(['success' => true, 'field' => $field, 'value' => $value]);

<?php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../../app/Controllers/AuthController.php';
require_once __DIR__ . '/../../app/Controllers/AIController.php';

if (!AuthController::isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$prompt = $data['prompt'] ?? '';

$result = AIController::parseScenario($prompt);

// Simulate AI processing delay
usleep(600000);

echo json_encode([
    'scenario' => $result['scenario'],
    'values' => $result['values'],
    'prompt' => $prompt
]);

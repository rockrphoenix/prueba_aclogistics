<?php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../../app/Controllers/AIController.php';

$data = json_decode(file_get_contents('php://input'), true);
$query = $data['query'] ?? '';

$filters = AIController::parseSearchQuery($query);

// Simulate AI processing delay
usleep(500000);

echo json_encode([
    'filters' => $filters,
    'original_query' => $query,
    'parsed' => true
]);

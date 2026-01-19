<?php
require_once '../db.php';
header('Content-Type: application/json');

$request_id = intval($_POST['request_id'] ?? 0);
$incident_id = intval($_POST['incident_id'] ?? 0);
$expert = trim($_POST['expert'] ?? '');

if ($request_id === 0 || $incident_id === 0 || $expert === '') {
    echo json_encode(['status' => 'error']);
    exit;
}

// Update incident
$conn->query("
UPDATE user_incidents 
SET expert_name = '$expert', admin_status = 'assigned'
WHERE id = $incident_id
");

// Update request status
$conn->query("
UPDATE expert_requests 
SET status = 'assigned'
WHERE id = $request_id
");

echo json_encode(['status' => 'success']);

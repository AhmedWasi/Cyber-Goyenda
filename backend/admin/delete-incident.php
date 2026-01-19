<?php
require_once '../db.php';
header('Content-Type: application/json');

$id = intval($_POST['id'] ?? 0);
if ($id === 0) {
    echo json_encode(['status'=>'error']);
    exit;
}

// Delete related expert requests first (FK safety)
$conn->query("
DELETE FROM expert_requests
WHERE incident_id = $id
");

// Delete incident
$conn->query("
DELETE FROM user_incidents
WHERE id = $id
");

echo json_encode(['status'=>'deleted']);

<?php
require_once '../db.php';
header('Content-Type: application/json');

$id = intval($_POST['id'] ?? 0);

if ($id === 0) {
    echo json_encode(['status' => 'error']);
    exit;
}

$delete = $conn->query("
    UPDATE expert_requests
    SET status = 'rejected'
    WHERE id = $id
");

echo json_encode(['status' => $delete ? 'success' : 'error']);

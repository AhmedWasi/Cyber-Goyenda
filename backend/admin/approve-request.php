<?php
require_once '../db.php';
header('Content-Type: application/json');

$request_id = intval($_POST['request_id'] ?? 0);

if ($request_id === 0) {
    echo json_encode(['status' => 'error']);
    exit;
}

$update = $conn->query("
    UPDATE expert_requests
    SET status = 'approved'
    WHERE id = $request_id
");

if ($update) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error']);
}

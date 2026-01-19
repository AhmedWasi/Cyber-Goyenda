<?php
require_once __DIR__ . '/db.php';
header('Content-Type: application/json');

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    echo json_encode(['status'=>'error']);
    exit;
}

$full_name     = trim($_POST['full_name'] ?? '');
$email         = trim($_POST['email'] ?? '');
$business_name = trim($_POST['business_name'] ?? '');
$reason        = trim($_POST['reason'] ?? '');
$incident_id   = intval($_POST['incident_id'] ?? 0);

if($full_name=='' || $email=='' || $business_name=='' || $reason==''){
    echo json_encode(['status'=>'error']);
    exit;
}

$stmt = $conn->prepare("
    INSERT INTO expert_requests 
    (incident_id, full_name, email, business_name, reason)
    VALUES (?, ?, ?, ?, ?)
");

$stmt->bind_param("issss",
    $incident_id,
    $full_name,
    $email,
    $business_name,
    $reason
);

if($stmt->execute()){
    echo json_encode(['status'=>'success']);
} else {
    echo json_encode(['status'=>'error']);
}

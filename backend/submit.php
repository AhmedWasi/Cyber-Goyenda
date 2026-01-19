<?php
include 'db.php';

$name = $_POST['name'];
$email = $_POST['email'];
$type = $_POST['type'];
$desc = $_POST['description'];

// Insert incident
$stmt = $conn->prepare("INSERT INTO incidents (name,email,type,description,status) VALUES (?,?,?,?,?)");
$status = "Pending";
$stmt->bind_param("sssss", $name, $email, $type, $desc, $status);
$stmt->execute();
$incident_id = $stmt->insert_id;

// Simple matching logic
$match_status = ($type === 'DDoS') ? 'Matched with pattern A' : 'Pending';

echo json_encode([
    'status'=>'success',
    'incident_id'=>$incident_id,
    'match_status'=>$match_status
]);
?>

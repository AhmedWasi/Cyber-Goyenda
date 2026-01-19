<?php
require_once '../db.php';

$id = intval($_POST['incident_id']);
$expert = $_POST['expert'];

$sql = "
UPDATE user_incidents
SET 
    expert_name = '$expert',
    admin_status = 'assigned'
WHERE id = $id
";

$conn->query($sql);

echo json_encode(['status' => 'success']);

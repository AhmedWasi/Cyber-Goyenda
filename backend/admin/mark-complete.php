<?php
require_once '../db.php';

$id = intval($_POST['id']);

$conn->query("
UPDATE user_incidents
SET admin_status = 'completed'
WHERE id = $id
");

echo json_encode(['status'=>'success']);

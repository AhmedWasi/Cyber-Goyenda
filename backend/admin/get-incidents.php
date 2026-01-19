<?php
require_once '../db.php';

$sql = "
SELECT 
    ui.id,
    ui.type,
    ui.severity,
    ui.status,
    ui.expert_name,
    ui.admin_status,
    u.username,
    u.email
FROM user_incidents ui
JOIN users u ON ui.user_id = u.id
ORDER BY ui.id DESC
";

$res = $conn->query($sql);

$data = [];
while($row = $res->fetch_assoc()){
    $data[] = $row;
}

echo json_encode($data);

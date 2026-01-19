<?php
require_once __DIR__ . '/../db.php';
header('Content-Type: application/json');

$sql = "
SELECT 
    id,
    full_name,
    email,
    reason,
    status,
    incident_id
FROM expert_requests
ORDER BY id DESC
";

$res = $conn->query($sql);

$data = [];
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $data[] = $row;
    }
}

echo json_encode($data);

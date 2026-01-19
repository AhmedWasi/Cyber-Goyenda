<?php
require_once __DIR__ . '/backend/db.php';

if(!isset($_GET['incident_id'])){
    die("Invalid request");
}

$incident_id = intval($_GET['incident_id']);

$res = $conn->query("
SELECT ui.*, it.description AS template_desc
FROM user_incidents ui
LEFT JOIN incident_templates it ON ui.matched_template_id = it.id
WHERE ui.id = '$incident_id'
");

if(!$res || $res->num_rows == 0){
    die("Incident not found");
}

$incident = $res->fetch_assoc();

header("Content-Type: application/octet-stream");
header("Content-Disposition: attachment; filename=incident_$incident_id.txt");

echo "Cyber Goyenda - Incident Report\n";
echo "------------------------------\n";
echo "Type: {$incident['type']}\n";
echo "Severity: {$incident['severity']}\n";
echo "Status: {$incident['status']}\n";
echo "Date: {$incident['timestamp']}\n\n";
echo "Description:\n{$incident['description']}\n\n";

if($incident['status']=='matched'){
    echo "Analysis:\n{$incident['template_desc']}\n";
}else{
    echo "Recommendation:\nExpert assistance required.\n";
}

<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user'])){
    die("Unauthorized access");
}

$userEmail = $_SESSION['user'];

$type = $conn->real_escape_string($_POST['type']);
$severity = $conn->real_escape_string($_POST['severity']);
$description = strtolower($conn->real_escape_string($_POST['description']));

/* Get user ID */
$userRes = $conn->query("SELECT id FROM users WHERE email='$userEmail'");
if(!$userRes || $userRes->num_rows == 0){
    die("User not found");
}
$user = $userRes->fetch_assoc();
$user_id = $user['id'];

/* Incident matching */
$templates = $conn->query("SELECT * FROM incident_templates");
$matched_id = NULL;
$status = "expert_request";

while($row = $templates->fetch_assoc()){
    $keywords = explode(',', strtolower($row['keywords']));
    foreach($keywords as $key){
        if($key && strpos($description, trim($key)) !== false){
            $matched_id = $row['id'];
            $type = $row['type'];
            $severity = $row['severity'];
            $status = "matched";
            break 2;
        }
    }
}

/* Insert incident */
$conn->query("
INSERT INTO user_incidents 
(user_id, type, severity, description, matched_template_id, status)
VALUES ('$user_id','$type','$severity','$description','$matched_id','$status')
");

/* Redirect with ID */
$incident_id = $conn->insert_id;
header("Location: ../incident-result.php?incident_id=$incident_id");
exit();

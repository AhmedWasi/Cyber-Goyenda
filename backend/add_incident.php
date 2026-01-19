<?php
include 'db.php';

$type = $_POST['type'];
$severity = $_POST['severity'];

$sql = "INSERT INTO incidents(type,severity,status) VALUES('$type','$severity','Pending')";
$conn->query($sql);
?>

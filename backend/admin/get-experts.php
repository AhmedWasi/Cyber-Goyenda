<?php
require_once 'db.php';

$res = $conn->query("SELECT name FROM experts");

$experts = [];
while($row = $res->fetch_assoc()){
    $experts[] = $row['name'];
}

echo json_encode($experts);

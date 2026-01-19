<?php
session_start();
include 'db.php';

if (!isset($_POST['admin_id'], $_POST['password'])) {
    die("Invalid Admin Login");
}

$u = trim($_POST['admin_id']);
$p = md5(trim($_POST['password'])); 

$sql = "SELECT * FROM admins WHERE username='$u' AND password='$p'";
$res = $conn->query($sql);

if ($res && $res->num_rows === 1) {
    $_SESSION['admin'] = $u;
    header("Location: ../admin-dashboard.html");
    exit;
} else {
    echo "Invalid Admin Login";
}

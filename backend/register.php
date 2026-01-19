<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    // Check existing user
    $check = $conn->query("SELECT * FROM users WHERE email='$email'");
    if($check->num_rows > 0){
        echo "<script>
                alert('Email already registered!');
                window.history.back();
              </script>";
        exit();
    }

    // Insert new user correctly
    $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";

    if($conn->query($sql)){
        $_SESSION['user'] = $email;

        echo "<script>
                alert('Registration Successful! Redirecting...');
                window.location.href = '../submit-incident.html';
              </script>";
        exit();
    } else {
        echo "Database Error: " . $conn->error;
    }
}
?>

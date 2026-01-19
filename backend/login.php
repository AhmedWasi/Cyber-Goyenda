<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];  // PLAIN TEXT

    // Check user exists
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if($result->num_rows == 1){
        $row = $result->fetch_assoc();

        if($password == $row['password']){ // PLAIN TEXT MATCH
            $_SESSION['user'] = $email;

            echo "<script>
                alert('Login Successful!');
                window.location.href='../submit-incident.html';
            </script>";
            exit();
        } else {
            echo "<script>alert('Wrong Password!'); window.history.back();</script>";
        }

    } else {
        echo "<script>alert('Email not found!'); window.history.back();</script>";
    }
}
?>

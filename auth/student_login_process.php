<?php
session_start();
include("../config/config.php");

$email = $_POST['email'];
$password = md5($_POST['password']); 

// Check if email exists and is a student
$query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND role='user'");
$user = mysqli_fetch_assoc($query);

if($user){
    if($user['password'] === $password){
        // Login success
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['role'] = $user['role'];

        header("Location: ../pages/homepage.php");
        exit();
    } else {
        // Wrong password
        header("Location: ../student_login.php?error=password");
        exit();
    }
} else {
    // Email not found or not a student
    header("Location: ../student_login.php?error=email");
    exit();
}
?>
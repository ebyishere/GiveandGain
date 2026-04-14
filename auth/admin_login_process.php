<?php
session_start();
include("../config/config.php");

$email = $_POST['email'];
$password = md5($_POST['password']); 

// Check if email exists and is an admin
$query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND role='admin'");
$user = mysqli_fetch_assoc($query);

if($user){
    if($user['password'] === $password){
        // Login success
        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['admin_name'] = $user['name'];
        $_SESSION['role'] = $user['role'];

        header("Location: ../admin/dashboard.php");
        exit();
    } else {
        // Wrong password
        header("Location: ../admin_login.php?error=password");
        exit();
    }
} else {
    // Email not found or not an admin
    header("Location: ../admin_login.php?error=email");
    exit();
}
?>
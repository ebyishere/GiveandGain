<?php
session_start();
include("../config/config.php");

$email = $_POST['email'];
$password = md5($_POST['password']);

// Check if email exists first
$sql_email = "SELECT * FROM users WHERE email='$email'";
$result_email = mysqli_query($conn, $sql_email);
$user_email = mysqli_fetch_assoc($result_email);

if(!$user_email){
    // Email not registered
    header("Location: ../login.php?error=email");
    exit();
}

// Now check password
$sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);

if($user){
    // Login success
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['name']; 
    $_SESSION['role'] = $user['role'];
    $_SESSION['name'] = $user['name'];

    if($user['role']=="admin"){
        header("Location: ../admin/dashboard.php");
    } else {
        header("Location: ../pages/homepage.php");
    }
    exit();
} else {
    // Wrong password
    header("Location: ../login.php?error=password");
    exit();
}
?>
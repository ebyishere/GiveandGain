<?php
session_start();
include("../config/config.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get POST data and sanitize
$name = mysqli_real_escape_string($conn, $_POST['name'] ?? '');
$email = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
$matric = mysqli_real_escape_string($conn, $_POST['matric'] ?? '');
$phone = mysqli_real_escape_string($conn, $_POST['phone'] ?? '');

// Basic validation (you can expand this)
if(empty($name) || empty($email)){
    $_SESSION['update_error'] = "Name and Email are required!";
    header("Location: profile.php");
    exit();
}

// Update user in database
$stmt = $conn->prepare("UPDATE users SET name=?, email=?, matric=?, phone=? WHERE id=?");
$stmt->bind_param("ssssi", $name, $email, $matric, $phone, $user_id);

if($stmt->execute()){
    $_SESSION['user_name'] = $name; // update session name
    $_SESSION['update_success'] = "Profile updated successfully!";
} else {
    $_SESSION['update_error'] = "Failed to update profile. Please try again.";
}

$stmt->close();

// Redirect back to profile
header("Location: profile.php");
exit();
?>
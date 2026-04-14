<?php
session_start();
include("../config/config.php");

// Get form inputs
$name = $_POST['name'];
$email = $_POST['registerEmail'];
$matric = $_POST['matric'];
$phone = $_POST['phone'];
$password = md5($_POST['password']); // encrypt password

// Check if email already exists
$sql_check = "SELECT * FROM users WHERE email='$email'";
$result_check = mysqli_query($conn, $sql_check);

if(mysqli_num_rows($result_check) > 0){
    // Email already registered
    header("Location: ../student_login.php?error=email");
    exit();
}

// Insert new user
$sql_insert = "INSERT INTO users (name, email, matric, phone, password, role) 
               VALUES ('$name', '$email', '$matric', '$phone', '$password', 'user')";

if(mysqli_query($conn, $sql_insert)){
    // Success: redirect to login with register=1
    header("Location: ../student_login.php?register=1");
    exit();
} else {
    // Something went wrong
    header("Location: ../student_login.php?error=register");
    exit();
}
?>
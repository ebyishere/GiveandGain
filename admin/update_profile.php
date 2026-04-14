<?php
session_start();
include("../config/config.php");

$id = $_POST['id'];
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$password = $_POST['password'];

if(!empty($password)){
$password = password_hash($password, PASSWORD_DEFAULT);
mysqli_query($conn,"UPDATE users SET name='$name', email='$email', phone='$phone', password='$password' WHERE id=$id");
}else{
mysqli_query($conn,"UPDATE users SET name='$name', email='$email', phone='$phone' WHERE id=$id");
}

$_SESSION['name'] = $name;

header("Location: profile.php");
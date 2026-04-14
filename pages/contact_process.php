<?php
session_start();
include("../config/config.php");

$user_id = $_POST['user_id'] ?? null;
$name = $_POST['name'];
$email = $_POST['email'];
$subject = $_POST['subject'];
$message = $_POST['message'];

$stmt = $conn->prepare("
    INSERT INTO contact_messages (user_id, name, email, subject, message)
    VALUES (?, ?, ?, ?, ?)
");

$stmt->bind_param("issss", $user_id, $name, $email, $subject, $message);
$stmt->execute();
$stmt->close();

header("Location: contact.php?success=1");
exit();
?>
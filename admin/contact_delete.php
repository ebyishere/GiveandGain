<?php
include("../config/config.php");

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM contact_messages WHERE id='$id'");

header("Location: contact_messages.php");
exit();
?>
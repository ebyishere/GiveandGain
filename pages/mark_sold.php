<?php
include("../config/config.php");

$id=$_GET['id'];

mysqli_query($conn,"UPDATE items SET status='sold' WHERE id='$id'");

header("Location: profile.php");
?>
<?php
include("../config/config.php");

$id=$_GET['id'];

mysqli_query($conn,"DELETE FROM items WHERE id='$id'");

header("Location: profile.php");
?>
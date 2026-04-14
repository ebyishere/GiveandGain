<?php
session_start();
include("../config/config.php");

$cat=$_GET['cat'];

$result=mysqli_query($conn,"SELECT * FROM items 
WHERE category='$cat'");
?>
<?php
session_start();
include("../config/config.php");

$keyword=$_GET['keyword'];

$result=mysqli_query($conn,"SELECT * FROM items 
WHERE title LIKE '%$keyword%'");
?>
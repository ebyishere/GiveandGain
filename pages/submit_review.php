<?php

session_start();
include("../config/config.php");

$user_id=$_SESSION['user_id'];

$seller_id=$_POST['seller_id'];
$item_id=$_POST['item_id'];
$rating=$_POST['rating'];
$comment=$_POST['comment'];

mysqli_query($conn,"
INSERT INTO reviews (item_id,seller_id,user_id,rating,comment)
VALUES('$item_id','$seller_id','$user_id','$rating','$comment')
");

header("Location: item_detail.php?id=$item_id");

?>
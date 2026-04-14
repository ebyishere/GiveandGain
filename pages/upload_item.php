<?php

session_start();
include("../config/config.php");

if(isset($_POST['submit'])){

$title=$_POST['title'];
$description=$_POST['description'];
$price=$_POST['price'];
$category=$_POST['category'];

$image=$_FILES['image']['name'];
$tmp=$_FILES['image']['tmp_name'];

move_uploaded_file($tmp,"../images/".$image);

$user=$_SESSION['user_id'];

$sql="INSERT INTO items(title,description,price,image,category,user_id)
VALUES('$title','$description','$price','$image','$category','$user')";

mysqli_query($conn,$sql);

header("Location: homepage.php");

}

?>
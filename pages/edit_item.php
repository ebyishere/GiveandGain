<?php
session_start();
include("../config/config.php");

if(!isset($_SESSION['user_id'])){
header("Location: ../auth/login.php");
exit();
}

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM items WHERE id='$id'");
$item = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

$title = $_POST['title'];
$price = $_POST['price'];
$category = $_POST['category'];
$description = $_POST['description'];
$location = $_POST['location'];

$image=$_FILES['image']['name'];
$tmp=$_FILES['image']['tmp_name'];

if($image){

move_uploaded_file($tmp,"../images/".$image);

mysqli_query($conn,"UPDATE items SET 
title='$title',
price='$price',
category='$category',
description='$description',
location='$location',
image='$image'
WHERE id='$id'");

}else{

mysqli_query($conn,"UPDATE items SET 
title='$title',
price='$price',
category='$category',
description='$description',
location='$location'
WHERE id='$id'");

}

header("Location: profile.php");

}

?>

<!DOCTYPE html>
<html>

<head>

<title>Edit Item</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<script src="https://cdn.tailwindcss.com"></script>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">

<style>

body{
font-family:'Poppins',sans-serif;
background:#F5F7F6;
}

.title{
font-family:'Playfair Display',serif;
}

.card{
background:white;
padding:40px;
border-radius:18px;
box-shadow:0 10px 30px rgba(0,0,0,0.08);
}

.input{
width:100%;
border:1px solid #ddd;
padding:12px;
border-radius:8px;
outline:none;
}

.input:focus{
border-color:#6B8E7A;
box-shadow:0 0 0 2px rgba(107,142,122,0.2);
}

.btn{
background:#6B8E7A;
color:white;
padding:12px;
border-radius:8px;
width:100%;
}

.btn:hover{
background:#587564;
}

</style>

</head>

<body>

<?php include("../components/navbar.php"); ?>

<div class="max-w-xl mx-auto px-6 py-16">

<div class="card">

<h2 class="title text-3xl mb-8">
Edit Item
</h2>

<form method="POST" enctype="multipart/form-data">

<div class="mb-4">

<label>Item Title</label>

<input name="title"
value="<?php echo $item['title']; ?>"
class="input">

</div>

<div class="mb-4">

<label>Price</label>

<input name="price"
value="<?php echo $item['price']; ?>"
class="input">

</div>

<div class="mb-4">

<label>Category</label>

<select name="category" class="input">

<option <?php if($item['category']=="Electronics") echo "selected"; ?>>Electronics</option>
<option <?php if($item['category']=="Furniture") echo "selected"; ?>>Furniture</option>
<option <?php if($item['category']=="Clothing") echo "selected"; ?>>Clothing</option>
<option <?php if($item['category']=="Books") echo "selected"; ?>>Books</option>
<option <?php if($item['category']=="Sports") echo "selected"; ?>>Sports</option>
<option <?php if($item['category']=="Others") echo "selected"; ?>>Others</option>

</select>

</div>

<div class="mb-4">

<label>Description</label>

<textarea name="description" rows="4" class="input"><?php echo $item['description']; ?></textarea>

</div>

<div class="mb-6">

<label>Location</label>

<input name="location"
value="<?php echo $item['location']; ?>"
class="input">

</div>

<div class="mb-4">

<label class="text-sm">Current Image</label>

<img src="../images/<?php echo $item['image']; ?>" 
class="w-full h-48 object-cover rounded-lg mb-3">

</div>

<div class="mb-6">

<label class="text-sm">Change Image</label>

<input type="file" name="image" class="input">

</div>

<button name="update" class="btn">
Update Item
</button>

</form>

</div>

</div>

</body>
</html>
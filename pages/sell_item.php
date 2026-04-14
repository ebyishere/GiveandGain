<?php
session_start();
include("../config/config.php");

if(!isset($_SESSION['user_id'])){
header("Location: ../auth/login.php");
exit();
}

if($_SERVER["REQUEST_METHOD"]=="POST"){

$trade_available = isset($_POST['trade_available']) ? 1 : 0;
$title=$_POST['title'];
$price=$_POST['price'];
$category=$_POST['category'];
$description=$_POST['description'];
$location=$_POST['location'];

$user_id=$_SESSION['user_id'];

$image=$_FILES['image']['name'];
$tmp=$_FILES['image']['tmp_name'];

move_uploaded_file($tmp,"../images/".$image);

mysqli_query($conn,"INSERT INTO items(title,price,category,description,location,image,user_id,trade_available)
VALUES('$title','$price','$category','$description','$location','$image','$user_id','$trade_available')");

header("Location: profile.php");

}
?>

<!DOCTYPE html>
<html>

<head>

<title>Sell Item</title>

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

/* card */

.form-card{
background:white;
padding:40px;
border-radius:18px;
box-shadow:0 10px 30px rgba(0,0,0,0.08);
}

/* input */

.input{
width:100%;
border:1px solid #ddd;
padding:12px;
border-radius:8px;
outline:none;
transition:.2s;
}

.input:focus{
border-color:#6B8E7A;
box-shadow:0 0 0 2px rgba(107,142,122,0.2);
}

/* button */

.btn{
background:#6B8E7A;
color:white;
padding:12px;
border-radius:8px;
width:100%;
transition:.3s;
}

.btn:hover{
background:#587564;
transform:translateY(-2px);
}

/* image upload box */

.upload-box{
border:2px dashed #ccc;
padding:30px;
border-radius:10px;
text-align:center;
cursor:pointer;
}

.upload-box:hover{
border-color:#6B8E7A;
}

</style>

</head>

<body>

<?php include("../components/navbar.php"); ?>

<div class="max-w-xl mx-auto px-6 py-16">

<div class="form-card">

<h2 class="title text-3xl mb-8 text-gray-800">
Create Listing
</h2>

<form method="POST" enctype="multipart/form-data">

<!-- TITLE -->

<div class="mb-4">

<label class="text-sm text-gray-600">
Item Title
</label>

<input name="title"
class="input"
placeholder="e.g. MacBook Air 2020"
required>

</div>


<!-- PRICE -->

<div class="mb-4">

<label class="text-sm text-gray-600">
Price (RM)
</label>

<input name="price"
type="number"
class="input"
required>

</div>

<!-- TRADE OPTION -->

<div class="mb-4">

<label class="text-sm text-gray-600">
Trade Option
</label>

<label class="flex items-center gap-3 mt-2">

<input type="checkbox" name="trade_available" value="1">

<span class="text-sm text-gray-600">
This item is available for trade
</span>

</label>

</div>

<!-- CATEGORY -->

<div class="mb-4">

<label class="text-sm text-gray-600">
Category
</label>

<select name="category" class="input" required>

<option value="">Select Category</option>
<option>Electronics</option>
<option>Furniture</option>
<option>Clothing</option>
<option>Books</option>
<option>Sports</option>
<option>Others</option>

</select>

</div>


<!-- DESCRIPTION -->

<div class="mb-4">

<label class="text-sm text-gray-600">
Description
</label>

<textarea
name="description"
rows="4"
class="input"
placeholder="Describe your item..."></textarea>

</div>


<!-- LOCATION -->

<div class="mb-4">

<label class="text-sm text-gray-600">
Location
</label>

<input name="location"
class="input"
placeholder="e.g. Kolej Aminuddin Baki">

</div>


<!-- IMAGE -->

<div class="mb-6">

<label class="text-sm text-gray-600">
Upload Image
</label>

<div class="upload-box">

<input type="file" name="image" id="imageInput" onchange="previewImage()" required>

<p class="text-sm text-gray-500 mt-2">
Click to upload image
</p>

<img id="preview" class="mt-4 hidden rounded-lg"/>

</div>

</div>


<button class="btn">
Post Item
</button>

</form>

</div>

</div>


<script>

/* image preview */

function previewImage(){

const file=document.getElementById("imageInput").files[0];

const preview=document.getElementById("preview");

preview.src=URL.createObjectURL(file);

preview.classList.remove("hidden");

preview.style.maxHeight="200px";

}

</script>

</body>
</html>
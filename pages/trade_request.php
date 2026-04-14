<?php
session_start();
include("../config/config.php");

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
exit();
}

$item_id = $_GET['item_id'];

if(isset($_POST['submit'])){

$offered_item = $_POST['offered_item'];
$message = $_POST['message'];
$user_id = $_SESSION['user_id'];

$query = "INSERT INTO trades(item_id,requester_id,offered_item,message)
VALUES('$item_id','$user_id','$offered_item','$message')";

mysqli_query($conn,$query);

header("Location: homepage.php");
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Trade Request</title>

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

</style>

</head>

<body>

<?php include("../components/navbar.php"); ?>


<div class="max-w-2xl mx-auto px-6 py-20">

<div class="bg-white shadow-xl rounded-2xl p-10">

<h1 class="title text-3xl mb-6 text-center">
Request Item Trade
</h1>

<p class="text-gray-500 text-center mb-8">
Offer one of your items in exchange for this product.
</p>

<form method="POST" class="space-y-6">

<!-- OFFERED ITEM -->

<div>

<label class="block text-sm font-medium text-gray-600 mb-2">
Item You Want to Offer
</label>

<input 
type="text"
name="offered_item"
required
placeholder="Example: Used Calculator, Gaming Mouse"
class="w-full border border-gray-200 p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#6B8E7A]">

</div>


<!-- MESSAGE -->

<div>

<label class="block text-sm font-medium text-gray-600 mb-2">
Message to Seller
</label>

<textarea 
name="message"
rows="4"
placeholder="Write a message to the seller..."
class="w-full border border-gray-200 p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#6B8E7A]"></textarea>

</div>


<!-- BUTTONS -->

<div class="flex gap-4">

<button 
name="submit"
class="flex-1 bg-[#6B8E7A] text-white py-3 rounded-lg hover:bg-[#587564] transition shadow">

Send Trade Request

</button>

<a href="javascript:history.back()"
class="flex-1 text-center border border-gray-300 py-3 rounded-lg hover:bg-gray-100 transition">

Cancel

</a>

</div>

</form>

</div>

</div>


<?php include("../components/footer.php"); ?>

</body>
</html>
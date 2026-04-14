<?php
session_start();
include("../config/config.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* GET ALL TRADE REQUESTS */
$trades = mysqli_query($conn,"
    SELECT trades.*, items.title, items.image
    FROM trades
    JOIN items ON trades.item_id = items.id
    WHERE items.user_id='$user_id'
    ORDER BY trades.created_at DESC
    LIMIT 10
");
?>
<!DOCTYPE html>
<html>
<head>
<title>All Trade Requests</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">
<style>
body{ font-family:'Poppins',sans-serif; background:#F5F7F6; }
.title{ font-family:'Playfair Display',serif; }
.trade-card{ background:white; border-radius:12px; padding:15px; box-shadow:0 4px 8px rgba(0,0,0,0.05); }
.trade-card + .trade-card{ margin-top:10px; }
</style>
</head>
<body>

<?php include("../components/navbar.php"); ?>

<div class="max-w-6xl mx-auto px-6 py-12">

<h1 class="title text-3xl mb-8">All Trade Requests</h1>

<div class="space-y-6">

<?php while($trade=mysqli_fetch_assoc($trades)){ ?>
<div class="trade-card flex items-center justify-between">
    <div class="flex items-center gap-6">
        <img src="../images/<?php echo $trade['image']; ?>" class="w-20 h-20 object-cover rounded-lg">
        <div>
            <p class="font-semibold text-gray-800"><?php echo $trade['title']; ?></p>
            <p class="text-sm text-gray-500">Offered Item: <?php echo $trade['offered_item']; ?></p>
            <p class="text-sm text-gray-500">Message: <?php echo $trade['message']; ?></p>
            <p class="text-xs text-gray-400">Status: <?php echo $trade['status']; ?></p>
        </div>
    </div>
    <?php if($trade['status']=="pending"){ ?>
    <div class="flex gap-3">
        <a href="trade_action.php?id=<?php echo $trade['id']; ?>&status=accepted" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Accept</a>
        <a href="trade_action.php?id=<?php echo $trade['id']; ?>&status=rejected" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">Reject</a>
    </div>
    <?php } ?>
</div>
<?php } ?>

</div>

</div>

<?php include("../components/footer.php"); ?>

</body>
</html>
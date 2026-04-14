<?php include("layout/header.php"); ?>

<?php
$total_items=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM items"))['total'];
$total_users=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM users WHERE role='user'"))['total'];
$sold_items=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM items WHERE status='sold'"))['total'];
$total_donations=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM donations"))['total'];

$total_messages=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM contact_messages"))['total'];
$unread_messages=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM contact_messages WHERE is_read=0"))['total'];
?>

<!-- HEADER -->
<div class="mb-10 flex justify-between items-center">
    <h1 class="text-3xl font-semibold">Dashboard</h1>
    <p class="text-gray-500 text-sm">Admin Overview</p>
</div>

<!-- STATS -->
<div class="grid md:grid-cols-5 gap-6 mb-12">

<div class="card p-6 border-l-4 border-[#6B8E7A]">
    <p class="text-gray-500 text-sm">Total Items</p>
    <h2 class="text-2xl font-semibold"><?php echo $total_items;?></h2>
</div>

<div class="card p-6 border-l-4 border-blue-400">
    <p class="text-gray-500 text-sm">Users</p>
    <h2 class="text-2xl font-semibold"><?php echo $total_users;?></h2>
</div>

<div class="card p-6 border-l-4 border-red-400">
    <p class="text-gray-500 text-sm">Sold Items</p>
    <h2 class="text-2xl font-semibold"><?php echo $sold_items;?></h2>
</div>

<div class="card p-6 border-l-4 border-purple-400">
    <p class="text-gray-500 text-sm">Donations</p>
    <h2 class="text-2xl font-semibold"><?php echo $total_donations;?></h2>
</div>

<div class="card p-6 border-l-4 border-yellow-400">
    <p class="text-gray-500 text-sm">Messages</p>
    <h2 class="text-2xl font-semibold"><?php echo $total_messages;?></h2>
    <p class="text-xs text-red-500"><?php echo $unread_messages; ?> unread</p>
</div>

</div>

<!-- QUICK ACTION -->
<h2 class="text-xl font-semibold mb-6">Quick Actions</h2>

<div class="grid md:grid-cols-4 gap-6">

<a href="manage_items.php" class="card p-6">
    <h3 class="font-medium">Manage Items</h3>
</a>

<a href="manage_donations.php" class="card p-6">
    <h3 class="font-medium">Manage Donations</h3>
</a>

<a href="manage_users.php" class="card p-6">
    <h3 class="font-medium">Manage Users</h3>
</a>

<a href="contact_messages.php" class="card p-6 relative">
    <h3 class="font-medium">Inbox</h3>
    
    <?php if($unread_messages > 0){ ?>
    <span class="absolute top-2 right-2 bg-red-500 text-white text-xs px-2 py-1 rounded-full">
        <?php echo $unread_messages; ?>
    </span>
    <?php } ?>
</a>

</div>

<?php include("layout/footer.php"); ?>
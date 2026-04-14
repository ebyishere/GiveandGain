<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role']!="admin"){
    header("Location: ../index.php");
    exit();
}

include("../config/config.php");

$page = basename($_SERVER['PHP_SELF']);

// SAFE SESSION (avoid undefined error)
$admin_name = $_SESSION['name'] ?? 'Admin';
$admin_email = $_SESSION['email'] ?? 'admin@upsi.edu.my';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Panel</title>

<script src="https://cdn.tailwindcss.com"></script>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

<style>
body{
    font-family:'Poppins',sans-serif;
    background:#F5F7F6;
}

/* Card style */
.card{
    background:white;
    border-radius:14px;
    box-shadow:0 10px 25px rgba(0,0,0,0.06);
    transition:0.3s;
}
.card:hover{
    box-shadow:0 15px 35px rgba(0,0,0,0.1);
    transform:translateY(-3px);
}
</style>
</head>

<body class="flex">

<!-- SIDEBAR -->
<div class="w-72 h-screen bg-gradient-to-b from-[#6B8E7A] to-[#4F6F5D] text-white p-6 flex flex-col">

    <!-- PROFILE -->
    <div class="flex items-center gap-4 mb-10">

        <!-- Avatar -->
        <div class="w-12 h-12 rounded-full bg-white/20 flex items-center justify-center text-lg font-semibold">
            <?php echo strtoupper(substr($admin_name,0,1)); ?>
        </div>

        <!-- Info -->
        <div>
            <p class="font-medium"><?php echo $admin_name; ?></p>
            <p class="text-sm text-white/70"><?php echo $admin_email; ?></p>
        </div>

    </div>

    <!-- MENU -->
    <div class="space-y-2">

        <a href="dashboard.php"
        class="flex items-center gap-3 px-4 py-3 rounded-lg transition
        <?php echo ($page=='dashboard.php') ? 'bg-white/30 font-semibold' : 'hover:bg-white/20'; ?>">
            <span class="material-icons">home</span> Dashboard
        </a>

        <a href="manage_items.php"
        class="flex items-center gap-3 px-4 py-3 rounded-lg transition
        <?php echo ($page=='manage_items.php') ? 'bg-white/30 font-semibold' : 'hover:bg-white/20'; ?>">
            <span class="material-icons">inventory_2</span> Manage Items
        </a>

        <a href="manage_donations.php"
        class="flex items-center gap-3 px-4 py-3 rounded-lg transition
        <?php echo ($page=='manage_donations.php') ? 'bg-white/30 font-semibold' : 'hover:bg-white/20'; ?>">
            <span class="material-icons">volunteer_activism</span> Manage Donations
        </a>

        <a href="manage_users.php"
        class="flex items-center gap-3 px-4 py-3 rounded-lg transition
        <?php echo ($page=='manage_users.php') ? 'bg-white/30 font-semibold' : 'hover:bg-white/20'; ?>">
            <span class="material-icons">people</span> Manage Users
        </a>

        <a href="contact_messages.php"
        class="flex items-center gap-3 px-4 py-3 rounded-lg transition
        <?php echo ($page=='manage_users.php') ? 'bg-white/30 font-semibold' : 'hover:bg-white/20'; ?>">
            <span class="material-icons">all_inbox</span> Manage Inbox
        </a>

    </div>

    <!-- BOTTOM -->
    <div class="mt-auto pt-6 border-t border-white/20 space-y-2">

        <a href="profile.php" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-white/20 transition">
            <span class="material-icons">person</span> Profile
        </a>

        <a href="../auth/logout.php" class="flex items-center gap-3 px-4 py-3 rounded-lg text-red-200 hover:bg-red-400/20 transition">
            <span class="material-icons">logout</span> Logout
        </a>

    </div>

</div>

<!-- MAIN CONTENT -->
<div class="flex-1 p-10">
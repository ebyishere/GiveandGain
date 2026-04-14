<?php 
session_start();
include("../config/config.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user = $_SESSION['user_name'] ?? "User";

/* FETCH FULL USER INFO */
$userInfo = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
$userRow = mysqli_fetch_assoc($userInfo);

/* STATS */
$total = mysqli_query($conn,"SELECT COUNT(*) as total FROM items WHERE user_id='$user_id'");
$totalRow = mysqli_fetch_assoc($total);

$sold = mysqli_query($conn,"SELECT COUNT(*) as sold FROM items WHERE user_id='$user_id' AND status='sold'");
$soldRow = mysqli_fetch_assoc($sold);

$active = $totalRow['total'] - $soldRow['sold'];

/* USER ITEMS */
$result = mysqli_query($conn,"SELECT * FROM items WHERE user_id='$user_id' ORDER BY created_at DESC");

/* TRADE REQUESTS - MAX 3 */
$trades = mysqli_query($conn,"
    SELECT trades.*, items.title, items.image
    FROM trades
    JOIN items ON trades.item_id = items.id
    WHERE items.user_id='$user_id'
    ORDER BY trades.created_at DESC
    LIMIT 3
");

/* SUCCESS/ERROR MESSAGE */
$updateMsg = '';
if(isset($_GET['update']) && $_GET['update'] == 'success'){
    $updateMsg = '<p class="bg-green-100 text-green-700 px-4 py-3 rounded-xl mb-6">Profile updated successfully!</p>';
} elseif(isset($_GET['update']) && $_GET['update'] == 'error'){
    $updateMsg = '<p class="bg-red-100 text-red-700 px-4 py-3 rounded-xl mb-6">Something went wrong. Try again.</p>';
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Seller Dashboard</title>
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
    border-radius:24px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
}
.product-card{
    transition: all 0.3s ease;
}
.product-card:hover{
    transform:translateY(-6px) scale(1.02);
    box-shadow:0 15px 25px rgba(0,0,0,0.15);
}
.main-btn{
    background:#6B8E7A;
    transition:0.3s;
}
.main-btn:hover{
    background:#587564;
}
</style>
</head>
<body>

<?php include("../components/navbar.php"); ?>

<!-- HERO HEADER -->
<div class="max-w-7xl mx-auto px-6 pt-8">
    <div class="bg-[#6B8E7A] rounded-3xl p-10 text-white shadow-lg">
        <h1 class="title text-4xl mb-3">Seller Dashboard</h1>
        <p class="opacity-90">Manage your listings, profile, and trade requests in one place.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-6 py-10">

<?php echo $updateMsg; ?>

<!-- PROFILE HEADER -->
<div class="card p-8 mb-10 flex flex-col lg:flex-row justify-between gap-6 items-start lg:items-center">
    <div class="flex items-center gap-5">
        <div class="w-20 h-20 bg-[#6B8E7A] text-white flex items-center justify-center rounded-full text-3xl font-semibold">
            <?php echo strtoupper(substr($user,0,1)); ?>
        </div>
        <div>
            <h2 class="title text-3xl text-gray-800"><?php echo htmlspecialchars($user); ?></h2>
            <p class="text-gray-500 text-sm">Student Seller Account</p>
        </div>
    </div>

    <div class="flex flex-wrap gap-3">
        <a href="sell_item.php" class="main-btn text-white px-6 py-3 rounded-xl">+ Add Item</a>
        <a href="javascript:void(0);" onclick="toggleEditProfile()" class="bg-blue-500 text-white px-5 py-3 rounded-xl hover:bg-blue-600">Edit Profile</a>
        <a href="../auth/logout.php" class="bg-red-500 text-white px-5 py-3 rounded-xl hover:bg-red-600">Logout</a>
    </div>
</div>

<!-- EDIT PROFILE -->
<div id="editProfileForm" class="card p-8 mb-10 hidden max-w-2xl">
    <h2 class="title text-2xl mb-6">Edit Profile</h2>

    <form action="update_profile.php" method="POST" class="grid md:grid-cols-2 gap-5">
        <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">

        <div>
            <label class="block mb-2 text-sm text-gray-700">Full Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($userRow['name']); ?>" class="w-full border p-3 rounded-xl" required>
        </div>

        <div>
            <label class="block mb-2 text-sm text-gray-700">Email</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($userRow['email']); ?>" class="w-full border p-3 rounded-xl" required>
        </div>

        <div>
            <label class="block mb-2 text-sm text-gray-700">Matric Number</label>
            <input type="text" name="matric" value="<?php echo htmlspecialchars($userRow['matric']); ?>" class="w-full border p-3 rounded-xl">
        </div>

        <div>
            <label class="block mb-2 text-sm text-gray-700">Phone</label>
            <input type="text" name="phone" value="<?php echo htmlspecialchars($userRow['phone']); ?>" class="w-full border p-3 rounded-xl">
        </div>

        <div class="md:col-span-2">
            <label class="block mb-2 text-sm text-gray-700">Password (leave blank to keep current)</label>
            <input type="password" name="password" placeholder="New Password" class="w-full border p-3 rounded-xl">
        </div>

        <button type="submit" class="main-btn text-white px-6 py-3 rounded-xl md:col-span-2">
            Save Changes
        </button>
    </form>
</div>

<script>
function toggleEditProfile() {
    const form = document.getElementById('editProfileForm');
    form.classList.toggle('hidden');
    window.scrollTo({ top: form.offsetTop - 20, behavior: 'smooth' });
}
</script>

<!-- STATS -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
    <div class="card p-6 text-center">
        <p class="text-4xl font-semibold text-[#6B8E7A]"><?php echo $totalRow['total']; ?></p>
        <p class="text-gray-500 text-sm mt-2">Total Listings</p>
    </div>
    <div class="card p-6 text-center">
        <p class="text-4xl font-semibold text-[#6B8E7A]"><?php echo $active; ?></p>
        <p class="text-gray-500 text-sm mt-2">Active Items</p>
    </div>
    <div class="card p-6 text-center">
        <p class="text-4xl font-semibold text-[#6B8E7A]"><?php echo $soldRow['sold']; ?></p>
        <p class="text-gray-500 text-sm mt-2">Sold Items</p>
    </div>
</div>

<!-- TRADE REQUESTS -->
<div class="card p-8 mb-12">
    <h2 class="title text-3xl mb-6">Trade Requests</h2>

    <div class="space-y-4">
    <?php while($trade=mysqli_fetch_assoc($trades)){ ?>
        <div class="flex flex-col lg:flex-row justify-between gap-5 bg-slate-50 rounded-2xl p-4">
            <div class="flex gap-4">
                <img src="../images/<?php echo $trade['image']; ?>" class="w-24 h-24 rounded-xl object-cover">
                <div>
                    <p class="font-semibold"><?php echo $trade['title']; ?></p>
                    <p class="text-sm text-gray-500">Offered: <?php echo $trade['offered_item']; ?></p>
                    <p class="text-sm text-gray-500"><?php echo $trade['message']; ?></p>
                    <p class="text-xs text-gray-400 mt-1"><?php echo ucfirst($trade['status']); ?></p>
                </div>
            </div>

            <?php if($trade['status']=="pending"){ ?>
            <div class="flex gap-3">
                <a href="trade_action.php?id=<?php echo $trade['id']; ?>&status=accepted" class="bg-green-600 text-white px-4 py-2 rounded-xl">Accept</a>
                <a href="trade_action.php?id=<?php echo $trade['id']; ?>&status=rejected" class="bg-red-600 text-white px-4 py-2 rounded-xl">Reject</a>
            </div>
            <?php } ?>
        </div>
    <?php } ?>
    </div>

    <div class="text-center mt-8">
        <a href="trade_manage.php" class="main-btn text-white px-6 py-3 rounded-xl">
            View All Trade Requests
        </a>
    </div>
</div>

<!-- MY LISTINGS -->
<h2 class="title text-3xl mb-8">My Listings</h2>
<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-8">
<?php while($row=mysqli_fetch_assoc($result)){ ?>
    <div class="bg-white rounded-2xl shadow overflow-hidden product-card">
        <img src="../images/<?php echo $row['image']; ?>" class="h-44 w-full object-cover">
        <div class="p-4">
            <p class="text-xs text-gray-500"><?php echo $row['category']; ?></p>
            <p class="text-[#6B8E7A] font-semibold text-lg">RM <?php echo $row['price']; ?></p>
            <p class="text-sm text-gray-700 mb-3"><?php echo $row['title']; ?></p>

            <div class="flex flex-wrap gap-2 text-sm">
                <a href="edit_item.php?id=<?php echo $row['id']; ?>" class="text-blue-600">Edit</a>
                <a href="delete_item.php?id=<?php echo $row['id']; ?>" class="text-red-500">Delete</a>

                <?php if($row['status']=="available"){ ?>
                    <a href="mark_sold.php?id=<?php echo $row['id']; ?>" class="bg-red-500 text-white px-3 py-1 rounded-lg">
                        Mark Sold
                    </a>
                <?php } else { ?>
                    <span class="bg-gray-400 text-white px-3 py-1 rounded-lg">Sold</span>
                <?php } ?>
            </div>
        </div>
    </div>
<?php } ?>
</div>

</div>
</body>
</html>
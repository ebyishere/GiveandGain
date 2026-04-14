<?php
session_start();
include("../config/config.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Mark notifications as read if clicked
if(isset($_GET['read'])){
    $nid = intval($_GET['read']);
    mysqli_query($conn, "UPDATE notifications SET is_read=1 WHERE id='$nid' AND user_id='$user_id'");
    header("Location: notifications.php");
    exit();
}

// Fetch notifications
$notifications = mysqli_query($conn, "
    SELECT * FROM notifications
    WHERE user_id='$user_id'
    ORDER BY created_at DESC
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Notifications</title>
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

        .notification-card{
            transition: all 0.3s ease;
        }

        .notification-card:hover{
            transform: translateY(-3px);
            box-shadow:0 10px 20px rgba(0,0,0,0.08);
        }
    </style>
</head>
<body>

<?php include("../components/navbar.php"); ?>

<!-- HERO -->
<div class="max-w-4xl mx-auto px-6 pt-8">
    <div class="bg-[#6B8E7A] rounded-3xl p-8 text-white shadow-lg">
        <h1 class="title text-4xl mb-2">Notifications</h1>
        <p class="opacity-90">Stay updated with trade requests, item activity, and marketplace alerts.</p>
    </div>
</div>

<div class="max-w-4xl mx-auto px-6 py-10">

    <div class="flex justify-between items-center mb-6">
        <h2 class="title text-3xl">Recent Updates</h2>
        <span class="text-sm text-gray-500">Latest marketplace activities</span>
    </div>

    <div class="space-y-4">
        <?php if(mysqli_num_rows($notifications) > 0): ?>
            <?php while($n = mysqli_fetch_assoc($notifications)): ?>
                <a href="notifications.php?read=<?php echo $n['id']; ?>" 
                   class="notification-card block bg-white p-5 rounded-2xl shadow-sm hover:bg-gray-50 <?php echo $n['is_read'] ? '' : 'border-l-4 border-[#6B8E7A]'; ?>">
                    
                    <div class="flex justify-between items-start gap-4">
                        <div>
                            <p class="text-gray-800 font-medium">
                                <?php echo $n['message']; ?>
                            </p>
                            <p class="text-xs text-gray-400 mt-2">
                                <?php echo date("d M Y H:i", strtotime($n['created_at'])); ?>
                            </p>
                        </div>

                        <?php if(!$n['is_read']){ ?>
                            <span class="bg-[#6B8E7A] text-white text-xs px-3 py-1 rounded-full">
                                New
                            </span>
                        <?php } ?>
                    </div>

                </a>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="bg-white rounded-2xl shadow-sm p-8 text-center text-gray-500">
                No notifications yet.
            </div>
        <?php endif; ?>
    </div>

</div>

<?php include("../components/footer.php"); ?>

</body>
</html>
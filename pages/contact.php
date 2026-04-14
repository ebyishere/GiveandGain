<?php
session_start();
include("../config/config.php");

$user_id = $_SESSION['user_id'] ?? null;
$user_name = $_SESSION['user_name'] ?? "";
$user_email = "";

// auto-fill email if logged in
if($user_id){
    $getUser = mysqli_query($conn,"SELECT email FROM users WHERE id='$user_id'");
    $userData = mysqli_fetch_assoc($getUser);
    $user_email = $userData['email'];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Contact Us</title>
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
</style>

</head>

<body>

<?php include("../components/navbar.php"); ?>

<div class="max-w-3xl mx-auto px-6 py-12">

    <div class="bg-white rounded-xl shadow p-8">

        <h1 class="title text-3xl mb-4">Contact Us</h1>
        <p class="text-gray-500 mb-8">
            Have questions, feedback, or issues? Send us a message 👇
        </p>

        <!-- SUCCESS MESSAGE -->
        <?php if(isset($_GET['success'])){ ?>
            <div class="bg-green-100 text-green-700 px-4 py-3 rounded mb-6">
                Message sent successfully!
            </div>
        <?php } ?>

        <form action="contact_process.php" method="POST" class="space-y-5">

            <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">

            <div>
                <label class="block text-sm mb-1">Name</label>
                <input type="text" name="name" required
                value="<?php echo htmlspecialchars($user_name); ?>"
                class="w-full border p-3 rounded-lg">
            </div>

            <div>
                <label class="block text-sm mb-1">Email</label>
                <input type="email" name="email" required
                value="<?php echo htmlspecialchars($user_email); ?>"
                class="w-full border p-3 rounded-lg">
            </div>

            <div>
                <label class="block text-sm mb-1">Subject</label>
                <input type="text" name="subject" required
                class="w-full border p-3 rounded-lg">
            </div>

            <div>
                <label class="block text-sm mb-1">Message</label>
                <textarea name="message" rows="5" required
                class="w-full border p-3 rounded-lg"></textarea>
            </div>

            <button class="bg-[#6B8E7A] text-white px-6 py-3 rounded-lg hover:bg-[#587564]">
                Send Message
            </button>

        </form>

    </div>

</div>

<?php include("../components/footer.php"); ?>

</body>
</html>
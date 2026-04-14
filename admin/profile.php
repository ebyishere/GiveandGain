<?php include("layout/header.php"); ?>

<?php
$id = $_SESSION['user_id'];
$user = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE id=$id"));
?>

<div class="max-w-3xl mx-auto">

<div class="card p-8">

<h2 class="text-2xl font-semibold mb-6">Admin Profile</h2>

<div class="flex items-center gap-6 mb-8">

<div class="w-20 h-20 rounded-full bg-[#6B8E7A] flex items-center justify-center text-white text-2xl font-bold">
<?php echo strtoupper(substr($user['name'],0,1)); ?>
</div>

<div>
<h3 class="text-lg font-semibold"><?php echo $user['name']; ?></h3>
<p class="text-gray-500"><?php echo $user['email']; ?></p>
</div>

</div>

<form action="update_profile.php" method="POST" class="space-y-5">

<input type="hidden" name="id" value="<?php echo $user['id']; ?>">

<div>
<label class="block mb-1 text-sm">Name</label>
<input type="text" name="name" value="<?php echo $user['name']; ?>" class="border p-3 rounded w-full">
</div>

<div>
<label class="block mb-1 text-sm">Email</label>
<input type="email" name="email" value="<?php echo $user['email']; ?>" class="border p-3 rounded w-full">
</div>

<div>
<label class="block mb-1 text-sm">Phone</label>
<input type="text" name="phone" value="<?php echo $user['phone']; ?>" class="border p-3 rounded w-full">
</div>

<div>
<label class="block mb-1 text-sm">New Password</label>
<input type="password" name="password" placeholder="Leave blank if not changing" class="border p-3 rounded w-full">
</div>

<button type="submit" class="bg-[#6B8E7A] text-white px-6 py-3 rounded-lg hover:bg-[#5a7868]">
Update Profile
</button>

</form>

</div>

</div>

<?php include("layout/footer.php"); ?>
<?php include("layout/header.php"); ?>

<?php
$id = $_GET['id'];

// mark as read
mysqli_query($conn,"UPDATE contact_messages SET is_read=1 WHERE id='$id'");

$msg = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT * FROM contact_messages WHERE id='$id'
"));
?>

<div class="max-w-3xl mx-auto bg-white p-8 rounded-xl shadow">

<h2 class="text-2xl font-semibold mb-2"><?php echo $msg['subject']; ?></h2>

<p class="text-sm text-gray-500 mb-4">
From: <?php echo $msg['name']; ?> (<?php echo $msg['email']; ?>)
</p>

<p class="text-gray-700 mb-6">
<?php echo nl2br($msg['message']); ?>
</p>

<a href="mailto:<?php echo $msg['email']; ?>
?subject=<?php echo urlencode('Reply: '.$msg['subject']); ?>
&body=<?php echo urlencode('Hi '.$msg['name'].",\n\n"); ?>"
class="bg-[#6B8E7A] text-white px-6 py-2 rounded hover:bg-[#587564] inline-block">
Reply via Email
</a>

<a href="contact_messages.php" 
class="bg-[#6B8E7A] text-white px-4 py-2 rounded">
Back
</a>

</div>

<?php include("layout/footer.php"); ?>
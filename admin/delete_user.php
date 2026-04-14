<?php if(isset($_GET['success'])){ ?>
<div class="bg-green-100 text-green-700 p-3 rounded mb-4">
Action successful!
</div>
<?php } ?>

<?php if(isset($_GET['error'])){ ?>
<div class="bg-red-100 text-red-700 p-3 rounded mb-4">
Something went wrong!
</div>
<?php } ?>

<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role']!="admin"){
header("Location: ../index.php");
exit();
}

include("../config/config.php");

/* VALIDATE ID */
if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
header("Location: manage_users.php?error=invalid_id");
exit();
}

$id = intval($_GET['id']);

/* PREVENT DELETE ADMIN */
$stmt = $conn->prepare("SELECT role FROM users WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 0){
header("Location: manage_users.php?error=not_found");
exit();
}

$user = $result->fetch_assoc();

if($user['role'] === 'admin'){
header("Location: manage_users.php?error=cannot_delete_admin");
exit();
}

/* DELETE USER */
$stmt = $conn->prepare("DELETE FROM users WHERE id=?");
$stmt->bind_param("i", $id);

if($stmt->execute()){
header("Location: manage_users.php?success=deleted");
exit();
}else{
header("Location: manage_users.php?error=delete_failed");
exit();
}
?>
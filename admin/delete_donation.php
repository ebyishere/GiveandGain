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
header("Location: manage_donations.php?error=invalid_id");
exit();
}

$id = intval($_GET['id']);

/* GET IMAGE */
$stmt = $conn->prepare("SELECT image FROM donations WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 0){
header("Location: manage_donations.php?error=not_found");
exit();
}

$data = $result->fetch_assoc();
$imagePath = "../images/" . $data['image'];

/* DELETE */
$stmt = $conn->prepare("DELETE FROM donations WHERE id=?");
$stmt->bind_param("i", $id);

if($stmt->execute()){

if(!empty($data['image']) && file_exists($imagePath)){
unlink($imagePath);
}

header("Location: manage_donations.php?success=deleted");
exit();

}else{
header("Location: manage_donations.php?error=delete_failed");
exit();
}
?>
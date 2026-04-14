<?php
include("../config/config.php");

$id = intval($_GET['id'] ?? 0);
$type = $_GET['type'] ?? 'item'; // default is item

if($type == 'user'){
    $res = mysqli_query($conn,"SELECT * FROM users WHERE id=$id");
    $user = mysqli_fetch_assoc($res);
    if($user){
        echo '<div class="space-y-4">';
        echo '<p><strong>ID:</strong> '.$user['id'].'</p>';
        echo '<p><strong>Name:</strong> '.$user['name'].'</p>';
        echo '<p><strong>Email:</strong> '.$user['email'].'</p>';
        echo '<p><strong>Phone:</strong> '.$user['phone'].'</p>';
        echo '<p><strong>Created At:</strong> '.$user['created_at'].'</p>';
        echo '</div>';
    } else {
        echo '<p class="text-red-500">User not found.</p>';
    }
    exit;
}

// Handle donations
if($type == 'donation'){
    $res = mysqli_query($conn,"SELECT * FROM donations WHERE id=$id");
    $row=mysqli_fetch_assoc($res);
    if($row){
        echo '<div class="space-y-4">';
        echo '<img src="../images/'.$row['image'].'" class="w-full object-cover rounded-lg">';
        echo '<p><strong>Title:</strong> '.$row['title'].'</p>';
        echo '<p><strong>Category:</strong> '.$row['category'].'</p>';
        echo '<p><strong>Donor:</strong> '.$row['donor_name'].'</p>';
        echo '<p><strong>Description:</strong> '.$row['description'].'</p>';
        echo '</div>';
    } else {
        echo '<p class="text-red-500">Donation not found.</p>';
    }
    exit;
}

// Default: item
$res = mysqli_query($conn,"SELECT items.*, users.name FROM items JOIN users ON items.user_id=users.id WHERE items.id=$id");
$row=mysqli_fetch_assoc($res);
if($row){
    echo '<div class="space-y-4">';
    echo '<img src="../images/'.$row['image'].'" class="w-full object-cover rounded-lg">';
    echo '<p><strong>Title:</strong> '.$row['title'].'</p>';
    echo '<p><strong>Category:</strong> '.$row['category'].'</p>';
    echo '<p><strong>Price:</strong> RM '.$row['price'].'</p>';
    echo '<p><strong>Seller:</strong> '.$row['name'].'</p>';
    echo '<p><strong>Status:</strong> '.ucfirst($row['status']).'</p>';
    echo '<p><strong>Description:</strong> '.nl2br($row['description']).'</p>';
    echo '</div>';
} else {
    echo '<p class="text-red-500">Item not found.</p>';
}
?>
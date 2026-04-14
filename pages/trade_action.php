<?php
session_start();
include("../config/config.php");

if(!isset($_GET['id']) || !isset($_GET['status'])){
    header("Location: profile.php");
    exit();
}

$trade_id = $_GET['id'];
$status = $_GET['status']; // "accepted" or "rejected"

// 1️⃣ Get trade info
$stmt = $conn->prepare("
    SELECT trades.*, items.user_id AS seller_id, items.title AS item_title
    FROM trades
    JOIN items ON trades.item_id = items.id
    WHERE trades.id = ?
");
$stmt->bind_param("i", $trade_id);
$stmt->execute();
$result = $stmt->get_result();
$trade = $result->fetch_assoc();
$stmt->close();

if(!$trade){
    die("Trade not found.");
}

// 2️⃣ Update trade status
$stmt = $conn->prepare("UPDATE trades SET status = ? WHERE id = ?");
$stmt->bind_param("si", $status, $trade_id);
$stmt->execute();
$stmt->close();

// 3️⃣ If accepted, mark item as sold
if($status === "accepted"){
    $stmt = $conn->prepare("UPDATE items SET status = 'sold' WHERE id = ?");
    $stmt->bind_param("i", $trade['item_id']);
    $stmt->execute();
    $stmt->close();
}

// 4️⃣ Insert notification for requester
$message = "Your trade for '{$trade['offered_item']}' has been $status.";
$link = "item_detail.php?id={$trade['item_id']}";

$stmt = $conn->prepare("INSERT INTO notifications (user_id, message, link) VALUES (?, ?, ?)");
$stmt->bind_param("iss", $trade['requester_id'], $message, $link);
$stmt->execute();
$stmt->close();

// 5️⃣ If accepted, redirect seller to WhatsApp to contact requester
if($status === "accepted"){
    // Get requester phone
    $requester_query = $conn->prepare("SELECT phone FROM users WHERE id = ?");
    $requester_query->bind_param("i", $trade['requester_id']);
    $requester_query->execute();
    $requester_result = $requester_query->get_result();
    $requester = $requester_result->fetch_assoc();
    $requester_query->close();

    if(!empty($requester['phone'])){
        // Make sure phone is in international format, e.g., 60123456789
        $phone = preg_replace('/[^0-9]/', '', $requester['phone']);
        $wa_message = urlencode("Hi! Your trade for '{$trade['offered_item']}' has been accepted. Please coordinate the exchange.");
        header("Location: https://wa.me/{$phone}?text={$wa_message}");
        exit();
    }
}

// 6️⃣ If rejected or no phone, redirect back to profile
header("Location: profile.php?trade_status=success");
exit();
?>
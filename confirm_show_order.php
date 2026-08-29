<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || !isset($_POST['show_id'])) {
    die("Invalid request");
}

$user_id = $_SESSION['user_id'];
$show_id = $_POST['show_id'];

$stmt = $conn->prepare("
INSERT INTO show_orders (show_id, buyer_id, status)
VALUES (?, ?, 'pending')
");
$stmt->bind_param("ii", $show_id, $user_id);
$stmt->execute();


echo "<h2 style='color:white;text-align:center;margin-top:100px'>
        🎉 Show Booking Confirmed
      </h2>
      <p style='text-align:center;color:gray'>
        Your ticket details will be shared soon.
      </p>";

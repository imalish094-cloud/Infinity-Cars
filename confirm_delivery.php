<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])){
    die("Login required");
}

$order_id = (int)$_GET['id'];
$buyer_id = $_SESSION['user_id'];

$order = $conn->query("
  SELECT id FROM orders 
  WHERE id='$order_id' 
  AND buyer_id='$buyer_id'
  AND status='processing'
")->fetch_assoc();

if(!$order){
    die("Invalid Order");
}

$conn->query("
  UPDATE orders 
  SET status='delivered',
      tracking_status='Deal Completed'
  WHERE id='$order_id'
");

header("Location: buyer-dashboard.php");
exit;
?>


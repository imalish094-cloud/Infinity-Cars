<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])) die("Login required");

$order_id      = (int)$_POST['order_id'];
$process_date  = $_POST['process_date'];
$delivery_date = $_POST['delivery_date'];

/* ===============================
   UPDATE ORDER STATUS PROPERLY
   =============================== */

$conn->query("
  UPDATE orders 
  SET  
      status='shipped',
      tracking_status='Shipped',
      delivery_date='$delivery_date'
  WHERE id='$order_id'
");

/* ===============================
   NOTIFY BUYER
   =============================== */

$order = $conn->query("
  SELECT buyer_id FROM orders WHERE id='$order_id'
")->fetch_assoc();

$buyer_id = $order['buyer_id'];

$message = "📦 Your car deal has been scheduled.
Processing Date: $process_date
Delivery Date: $delivery_date
Please confirm once the deal is completed.";

$conn->query("
  INSERT INTO buyer_notifications(buyer_id, order_id, message)
  VALUES('$buyer_id', '$order_id', '$message')
");

header("Location: seller-dashboard.php");
exit;
?>

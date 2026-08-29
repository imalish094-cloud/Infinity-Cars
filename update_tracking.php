<?php
include 'db.php';

$order_id = $_POST['order_id'];
$status = $_POST['tracking_status'];
$delivery = $_POST['delivery_date'];

$conn->query("
  UPDATE orders 
  SET tracking_status='$status',
      delivery_date='$delivery',
      sold_date = IF(sold_date IS NULL, CURDATE(), sold_date)
  WHERE id='$order_id'
");

header("Location: seller-dashboard.php");
?>

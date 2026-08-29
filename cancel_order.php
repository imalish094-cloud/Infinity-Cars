<?php
session_start();
include 'db.php';

if(!isset($_GET['order_id']) || !isset($_SESSION['user_id'])) exit;

$order_id = (int)$_GET['order_id'];

$conn->query("
UPDATE orders 
SET status='cancelled'
WHERE id='$order_id'
AND status IN ('payment_pending','advance_pending')
");

$conn->query("
UPDATE cars c
JOIN orders o ON c.id=o.car_id
SET c.status='active'
WHERE o.id='$order_id'
AND o.status='cancelled'
");
?>
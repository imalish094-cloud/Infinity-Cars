<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id']) || !isset($_GET['order_id'])) {
    die("Invalid access");
}

$user_id  = $_SESSION['user_id'];
$order_id = intval($_GET['order_id']);

/* ===== Check payment table FIRST (real source of truth) ===== */
$pay = $conn->prepare("
    SELECT status 
    FROM payments 
    WHERE order_id = ?
");
$pay->bind_param("i", $order_id);
$pay->execute();
$payment = $pay->get_result()->fetch_assoc();

if(!$payment){
    die("Payment record not found");
}

/* ===== If payment not verified yet ===== */
if($payment['status'] !== 'success'){
    header("Location: payment_wait.php?order_id=$order_id");
    exit;
}

/* ===== Fetch order details safely ===== */
$check = $conn->prepare("
    SELECT id, car_id, status 
    FROM orders 
    WHERE id = ? AND buyer_id = ?
");
$check->bind_param("ii", $order_id, $user_id);
$check->execute();
$order = $check->get_result()->fetch_assoc();

if(!$order){
    die("Order not found or unauthorized");
}

/* ===== Sync orders table if needed ===== */
if($order['status'] !== 'payment_verified'){

    $up = $conn->prepare("
        UPDATE orders 
        SET status = 'payment_verified'
        WHERE id = ?
    ");
    $up->bind_param("i", $order_id);
    $up->execute();
}

/* ========================================================= */
/* 🚫 CATALOGUE REMOVAL FEATURE REMOVED AS PER REQUEST       */
/* Car will NO LONGER be set to inactive automatically       */
/* ========================================================= */

?>
<!DOCTYPE html>
<html>
<head>
<title>Payment Successful</title>
<link rel="icon" href="favicon.ico">
</head>

<body style="background:#020617;color:white;text-align:center;padding-top:100px;font-family:Poppins">

<h1>✅ Payment Verified Successfully</h1>

<p>Your payment has been approved by admin.</p>

<p style="color:#16a34a;font-weight:bold;">
Your order has been successfully confirmed.
</p>

<br><br>

<a href="account.php?tab=orders"
   style="background:#2563eb;color:white;padding:10px 16px;border-radius:8px;text-decoration:none;margin-right:10px;">
   View Orders
</a>

<a href="index.php"
   style="background:#16a34a;color:white;padding:10px 16px;border-radius:8px;text-decoration:none;">
   Home
</a>

</body>
</html>

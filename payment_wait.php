<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])){
    die("Session expired. Please login again.");
}

$user_id  = $_SESSION['user_id'];
$order_id = (int)$_GET['order_id'];

/* ---- FIRST: Check payments table ---- */
$pay = $conn->query("
    SELECT status 
    FROM payments 
    WHERE order_id = '$order_id'
")->fetch_assoc();

if($pay && $pay['status'] === 'success'){

    // Sync orders table just in case
    $conn->query("
        UPDATE orders 
        SET status='payment_verified'
        WHERE id='$order_id'
    ");

    header("Location: payment_success.php?order_id=$order_id");
    exit;
}

if($pay && $pay['status'] === 'rejected'){
    header("Location: payment_failed.php?order_id=$order_id");
    exit;
}

/* ---- Fallback: still pending ---- */
?>

<!DOCTYPE html>
<html>
<head>
<title>Waiting for Verification</title>
<link rel="icon" href="favicon.ico">
<meta http-equiv="refresh" content="3">
<style>
body{
  background:#050510;
  color:white;
  font-family:Poppins;
  text-align:center;
  padding-top:120px;
}
.loader{
  width:40px;
  height:40px;
  border:4px solid #222;
  border-top-color:#ff1a1a;
  border-radius:50%;
  margin:auto;
  animation:spin 1s linear infinite;
}
@keyframes spin{
  to{transform:rotate(360deg);}
}
</style>
</head>
<body>

<h2>Payment Submitted</h2>
<p>Waiting for admin verification...</p>
<br>
<div class="loader"></div>
<br>
<p>This page refreshes automatically.</p>

</body>
</html>

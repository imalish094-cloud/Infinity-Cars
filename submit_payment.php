<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])) die("Login required");

// Validate inputs exist
if(!isset($_POST['order_id']) || !isset($_POST['reference_id'])){
    die("Invalid request");
}

$order_id = (int)$_POST['order_id'];
$buyer_id = $_SESSION['user_id'];

$reference_id = trim($_POST['reference_id']);

// Basic validations
if($reference_id == ""){
    die("Reference ID is required");
}

if(strlen($reference_id) < 4){
    die("Invalid reference ID");
}

if(strlen($reference_id) > 50){
    die("Reference ID too long");
}

/* ---- Prevent duplicate payments ---- */
$check = $conn->prepare("
    SELECT id FROM payments 
    WHERE order_id = ? AND user_id = ?
");
$check->bind_param("ii", $order_id, $buyer_id);
$check->execute();

if($check->get_result()->num_rows > 0){
    header("Location: payment_wait.php?order_id=$order_id");
    exit;
}

/* ---- Fetch order details ---- */
$order = $conn->query("
    SELECT o.price, c.title 
    FROM orders o
    JOIN cars c ON o.car_id = c.id
    WHERE o.id='$order_id' AND o.buyer_id='$buyer_id'
")->fetch_assoc();

if(!$order){
    die("Order not found");
}

/* ---- Insert into PAYMENTS table ---- */
$stmt = $conn->prepare("
INSERT INTO payments 
(user_id, order_id, car_name, amount, method, payment_reference, status)
VALUES (?, ?, ?, ?, 'bank', ?, 'pending')
");

$stmt->bind_param(
    "iisss",
    $buyer_id,
    $order_id,
    $order['title'],
    $order['price'],
    $reference_id
);

$stmt->execute();

if($stmt->affected_rows == 0){
    die("Payment submission failed.");
}

/* ---- Update order status safely ---- */
$up = $conn->prepare("
    UPDATE orders 
    SET status = 'payment_submitted'
    WHERE id = ?
");
$up->bind_param("i", $order_id);
$up->execute();

/* ---- Redirect to waiting page ---- */
header("Location: payment_wait.php?order_id=$order_id");
exit;
?>

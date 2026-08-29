<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die("Access denied");
}

$id = (int)$_GET['id'];

/* ===== FETCH REFUND REQUEST ===== */
$refund = $conn->query("
    SELECT * FROM refund_requests WHERE id='$id'
")->fetch_assoc();

if(!$refund){
    die("Refund request not found");
}

$order_id = $refund['order_id'];
$buyer_id = $refund['buyer_id'];

/* ===== FETCH ORDER INFO ===== */
$order = $conn->query("
    SELECT car_id, payment_method, price, advance_amount
    FROM orders
    WHERE id='$order_id'
")->fetch_assoc();

if(!$order){
    die("Order not found");
}

$car_id = $order['car_id'];

/* ===== DETERMINE REFUND AMOUNT ===== */

if($order['payment_method'] === 'cod'){
    // refund only booking deposit
    $refund_amount = $order['advance_amount'];
    $refund_note   = "Advance booking amount refunded.";
} else {
    // refund full payment
    $refund_amount = $order['price'];
    $refund_note   = "Full payment refunded.";
}

/* ===== GENERATE REFUND REFERENCE ===== */
$reference = "REF" . time() . rand(100,999);

/* ===== 1️⃣ MARK REFUND REQUEST COMPLETED ===== */
$conn->query("
    UPDATE refund_requests
    SET status='completed'
    WHERE id='$id'
");

/* ===== 2️⃣ UPDATE PAYMENT TABLE ===== */
$conn->query("
    UPDATE payments
    SET status='refunded',
        refund_reference='$reference'
    WHERE order_id='$order_id'
");

/* ===== 3️⃣ UPDATE ORDER STATUS ===== */
$conn->query("
    UPDATE orders
    SET status='refunded',
        tracking_status='Cancelled'
    WHERE id='$order_id'
");

/* ===== 4️⃣ RETURN CAR TO COLLECTION ===== */
$conn->query("
    UPDATE cars
    SET status='active'
    WHERE id='$car_id'
");

/* ===== 5️⃣ BUYER NOTIFICATION ===== */
$message = "❌ Order #$order_id Cancelled.\n";
$message .= "💸 ₹".number_format($refund_amount)." refunded.\n";
$message .= "$refund_note\n";
$message .= "Reference ID: $reference";

$conn->query("
    INSERT INTO buyer_notifications (buyer_id, order_id, message)
    VALUES ('$buyer_id', '$order_id', '$message')
");

/* ===== RETURN TO ADMIN PANEL ===== */
header("Location: admin_sellers.php?tab=tab-refunds");
exit;
?>

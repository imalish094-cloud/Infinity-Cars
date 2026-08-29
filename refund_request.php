<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'seller'){
    die("Unauthorized");
}

$seller_id = $_SESSION['user_id'];
$order_id  = (int)$_GET['order_id'];

/* ===== VERIFY ORDER BELONGS TO SELLER ===== */
$check = $conn->prepare("
    SELECT id, buyer_id, car_id, price, payment_method, advance_amount 
    FROM orders 
    WHERE id=? AND seller_id=?
");
$check->bind_param("ii", $order_id, $seller_id);
$check->execute();
$order = $check->get_result()->fetch_assoc();

if(!$order){
    die("Invalid Order");
}

/* ===== DETERMINE REFUND AMOUNT ===== */

if($order['payment_method'] === 'cod'){
    $refund_amount = $order['advance_amount']; // refund only advance
} else {
    $refund_amount = $order['price']; // full refund
}

/* ===== CHECK IF REFUND REQUEST ALREADY EXISTS ===== */
$exists = $conn->prepare("SELECT id FROM refund_requests WHERE order_id=?");
$exists->bind_param("i", $order_id);
$exists->execute();
$already = $exists->get_result()->fetch_assoc();
if(!$already){

    /* 1️⃣ Mark payment refund pending */
    $stmt = $conn->prepare("
        UPDATE payments 
        SET status='refund_pending' 
        WHERE order_id=? 
    ");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();

    /* 2️⃣ Insert refund request */
    $insert = $conn->prepare("
        INSERT INTO refund_requests(order_id, buyer_id, amount, status)
        VALUES(?,?,?, 'pending')
    ");
    $insert->bind_param(
        "iii",
        $order_id,
        $order['buyer_id'],
        $refund_amount
    );
    $insert->execute();

    /* 3️⃣ Update order */
    $update = $conn->prepare("
        UPDATE orders 
        SET status='cancelled',
            tracking_status='Refund Requested - Waiting Admin Approval'
        WHERE id=?
    ");
    $update->bind_param("i", $order_id);
    $update->execute();

    /* 4️⃣ RETURN CAR TO COLLECTION */
    $car_id = $order['car_id'];

    $carUpdate = $conn->prepare("
        UPDATE cars
        SET status='active'
        WHERE id=?
    ");
    $carUpdate->bind_param("i", $car_id);
    $carUpdate->execute();
}

header("Location: seller-dashboard.php");
exit;
?>

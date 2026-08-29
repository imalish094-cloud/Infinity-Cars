<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die("Access denied");
}
$check = $conn->prepare("
    SELECT id, buyer_id, price, car_id
    FROM orders
    WHERE id=?
");

$order_id = (int)$_GET['id'];
$action   = $_GET['action'] ?? '';

if(!$order_id || !$action){
    die("Invalid Request");
}

/* ================= CHECK ORDER EXISTS ================= */
$check = $conn->prepare("
    SELECT id, buyer_id, price 
    FROM orders 
    WHERE id=?
");
$check->bind_param("i", $order_id);
$check->execute();
$order = $check->get_result()->fetch_assoc();

if(!$order){
    die("Order not found");
}

/* ================= ACTION LOGIC ================= */

if($action === 'verified'){

    $payment_status  = 'success';
    $order_status    = 'payment_verified';
    $tracking_status = 'Payment Verified';

    /* ===== GET CAR ID ===== */
    $carQuery = $conn->prepare("SELECT car_id FROM orders WHERE id=?");
    $carQuery->bind_param("i", $order_id);
    $carQuery->execute();
    $car = $carQuery->get_result()->fetch_assoc();

    if($car){

        /* ===== MAKE CAR INACTIVE ===== */
        $updateCar = $conn->prepare("
            UPDATE cars 
            SET status='inactive'
            WHERE id=?
        ");
        $updateCar->bind_param("i", $car['car_id']);
        $updateCar->execute();
    }
}
elseif($action === 'rejected'){

    $payment_status  = 'rejected';
    $order_status    = 'cancelled';
    $tracking_status = 'Payment Rejected by Admin';

    /* ===== GET CAR ID ===== */
    $carQuery = $conn->prepare("
        SELECT car_id
        FROM orders
        WHERE id=?
    ");
    $carQuery->bind_param("i", $order_id);
    $carQuery->execute();
    $car = $carQuery->get_result()->fetch_assoc();

    if($car){

        /* ===== MAKE CAR ACTIVE AGAIN ===== */
        $updateCar = $conn->prepare("
            UPDATE cars
            SET status='active'
            WHERE id=?
        ");
        $updateCar->bind_param("i", $order['car_id']);
        $updateCar->execute();
    }
}
else{
    die("Invalid action");
}

/* ================= UPDATE PAYMENT ================= */

$stmt = $conn->prepare("
    UPDATE payments 
    SET status = ? 
    WHERE order_id = ?
");
$stmt->bind_param("si", $payment_status, $order_id);
$stmt->execute();

/* ================= UPDATE ORDER ================= */

$stmt2 = $conn->prepare("
    UPDATE orders 
    SET status = ?, tracking_status = ?
    WHERE id = ?
");
$stmt2->bind_param("ssi", $order_status, $tracking_status, $order_id);
$stmt2->execute();

/* ================= IF ADMIN REJECTED PAYMENT ================= */
/* Automatically create refund record if money was already marked */

if($action === 'rejected'){

    // Check if refund already exists
    $exists = $conn->prepare("
        SELECT id FROM refund_requests WHERE order_id=?
    ");
    $exists->bind_param("i", $order_id);
    $exists->execute();
    $already = $exists->get_result()->fetch_assoc();

    if(!$already){

        $insert = $conn->prepare("
            INSERT INTO refund_requests(order_id, buyer_id, amount, status)
            VALUES(?,?,?, 'pending')
        ");
        $insert->bind_param(
            "iii",
            $order_id,
            $order['buyer_id'],
            $order['price']
        );
        $insert->execute();
    }
}

header("Location: admin_sellers.php?updated=1");
exit;

<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'seller'){
    header("Location: index.php");
    exit;
}

$seller_id = $_SESSION['user_id'];
$order_id  = intval($_GET['id']);
$status    = $_GET['status'] ?? '';

/* ✅ Verify order belongs to seller */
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

$car_id = $order['car_id'];

/* ================= CONFIRM DEAL ================= */
if($status === 'confirmed'){

    $stmt = $conn->prepare("
        UPDATE orders
        SET status='processing',
            tracking_status='Waiting for Deal Date'
        WHERE id=?
    ");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
}


/* ================= REJECT DEAL ================= */
elseif($status === 'rejected'){

    // Determine refund amount
    if($order['payment_method'] === 'cod'){
        $refund_amount = $order['advance_amount']; // only deposit
    } else {
        $refund_amount = $order['price']; // full payment
    }

    // 1️⃣ Cancel Order
    $stmt = $conn->prepare("
        UPDATE orders
        SET status='cancelled',
            tracking_status='Refund Requested - Waiting Admin Approval'
        WHERE id=?
    ");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();

    // 2️⃣ Mark payment refund pending
    $pay = $conn->prepare("
        UPDATE payments
        SET status='refund_pending'
        WHERE order_id=?
    ");
    $pay->bind_param("i", $order_id);
    $pay->execute();

    // 3️⃣ Create refund request (avoid duplicate)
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
            $refund_amount
        );
        $insert->execute();
    }

    // 4️⃣ RETURN CAR TO COLLECTION
/* 4️⃣ RETURN CAR TO COLLECTION */
$updateCar = $conn->prepare("
    UPDATE cars
    SET status = 'active'
    WHERE id = ?
");
$updateCar->bind_param("i", $car_id);
$updateCar->execute();
}

header("Location: seller-dashboard.php");
exit;
?>

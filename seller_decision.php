<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])){
    die("Login required");
}

$seller_id = $_SESSION['user_id'];
$order_id  = (int)$_GET['id'];
$action    = $_GET['action'];

/* Verify order belongs to this seller */
$order = $conn->query("
    SELECT * FROM orders 
    WHERE id='$order_id' 
    AND seller_id='$seller_id'
")->fetch_assoc();

if(!$order){
    die("Order not found");
}

/* SELLER ACCEPTS DEAL */
if($action == 'accept'){

    $conn->query("
        UPDATE orders 
        SET status='seller_confirmed'
        WHERE id='$order_id'
    ");

    // Keep car as sold
    $conn->query("
        UPDATE cars 
        SET status='inactive'
        WHERE id='{$order['car_id']}'
    ");

    header("Location: seller_dashboard.php?msg=deal_confirmed");
    exit;
}


/* SELLER REJECTS DEAL */
if($action == 'reject'){

    // 1. Mark order rejected
    $conn->query("
        UPDATE orders 
        SET status='seller_rejected'
        WHERE id='$order_id'
    ");

    // 2. Put car back to catalogue
    $conn->query("
        UPDATE cars 
        SET status='active'
        WHERE id='{$order['car_id']}'
    ");

    // 3. Create refund request automatically
    $conn->query("
        INSERT INTO refund_requests
        (order_id, buyer_id, amount, status)
        VALUES(
            '$order_id',
            '{$order['buyer_id']}',
            '{$order['price']}',
            'pending'
        )
    ");

    // 4. Mark payment as refund_pending
    $conn->query("
        UPDATE payments 
        SET status='refund_pending'
        WHERE order_id='$order_id'
    ");

    header("Location: seller_dashboard.php?msg=deal_rejected");
    exit;
}

?>

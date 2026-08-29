<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die("Access denied");
}

$order_id = (int)$_GET['id'];
$action   = $_GET['action'] ?? '';

if(!$order_id || !$action){
    die("Invalid Request");
}

/* ================= CHECK ORDER ================= */
$check = $conn->prepare("
    SELECT id, buyer_id, car_id, price
    FROM orders 
    WHERE id=?
");
$check->bind_param("i", $order_id);
$check->execute();
$order = $check->get_result()->fetch_assoc();

if(!$order){
    die("Order not found");
}

$car_id = $order['car_id'];

/* ================= ACTION LOGIC ================= */

if($action === 'verified'){

    $payment_status  = 'success';
    $order_status    = 'payment_verified';
    $tracking_status = 'Payment Verified';

}
elseif($action === 'rejected'){

    $payment_status  = 'rejected';
    $order_status    = 'cancelled';
    $tracking_status = 'Payment Rejected by Admin';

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

/* ================= IF PAYMENT VERIFIED ================= */
/* keep car locked (already inactive) */

if($action === 'verified'){
    $conn->query("UPDATE cars SET status='inactive' WHERE id='$car_id'");
}


/* ================= IF PAYMENT REJECTED ================= */
/* return car to collection */

if($action === 'rejected'){

    // return car to inventory
    $conn->query("UPDATE cars SET status='active' WHERE id='$car_id'");

    // create refund request if needed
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
?>

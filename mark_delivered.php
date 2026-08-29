
<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location:index.php");
    exit;
}

$order_id = intval($_POST['order_id']);
$user_id  = $_SESSION['user_id'];

/* ===== GET CAR ID ===== */
$getOrder = $conn->prepare("
    SELECT car_id
    FROM orders
    WHERE id=? AND buyer_id=?
");
$getOrder->bind_param("ii", $order_id, $user_id);
$getOrder->execute();
$order = $getOrder->get_result()->fetch_assoc();

if(!$order){
    die("Order not found");
}

$car_id = $order['car_id'];

/* ===== MARK ORDER DELIVERED ===== */
$stmt = $conn->prepare("
    UPDATE orders
    SET status='delivered',
        tracking_status='delivered'
    WHERE id=? 
    AND buyer_id=? 
    AND status='shipped'
");
$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();

/* ===== MARK CAR SOLD ===== */
$carStmt = $conn->prepare("
    UPDATE cars
    SET status='sold'
    WHERE id=?
");
$carStmt->bind_param("i", $car_id);
$carStmt->execute();

/* ===== NOTIFICATION ===== */
$conn->query("
INSERT INTO buyer_notifications (buyer_id, message)
VALUES ('$user_id', '🎉 Your order has been marked delivered.')
");

header("Location: account.php?tab=orders");
exit;
?>
<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])){
    die("Login Required");
}

$buyer_id = $_SESSION['user_id'];

$order_id = intval($_POST['order_id']);
$rating   = intval($_POST['rating']);
$review   = trim($_POST['review']);

/* Get car id from order */
$order = $conn->query("
    SELECT car_id
    FROM orders
    WHERE id='$order_id'
")->fetch_assoc();

if(!$order){
    die("Invalid Order");
}

$car_id = $order['car_id'];

/* Prevent duplicate review */
$check = $conn->query("
    SELECT id
    FROM reviews
    WHERE order_id='$order_id'
");

if($check->num_rows > 0){
    die("You already reviewed this order.");
}

/* Save Review */
$stmt = $conn->prepare("
INSERT INTO reviews
(order_id,buyer_id,car_id,rating,review)
VALUES (?,?,?,?,?)
");

$stmt->bind_param(
    "iiiis",
    $order_id,
    $buyer_id,
    $car_id,
    $rating,
    $review
);

$stmt->execute();

header("Location: account.php?tab=orders");
exit;
?>
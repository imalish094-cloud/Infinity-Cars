<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])) die("Login required");

$user_id = $_SESSION['user_id'];
$car_id  = (int)$_POST['car_id'];
$txn_id  = trim($_POST['txn_id']);

/* get car + seller */
$car = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT seller_id, price FROM cars WHERE id=$car_id"));

if(!$car) die("Car not found");

/* insert order */
$stmt = $conn->prepare("
INSERT INTO orders (user_id, seller_id, car_id, price, payment_id, status)
VALUES (?, ?, ?, ?, ?, 'paid_to_admin')
");

$stmt->bind_param("iiiss",
$user_id,
$car['seller_id'],
$car_id,
$car['price'],
$txn_id
);

$stmt->execute();

header("Location: payment_success.php?payment_id=".$txn_id);
exit;
?>

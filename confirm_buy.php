<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || !isset($_POST['car_id'])) {
    die("Invalid access");
}

$user_id = $_SESSION['user_id'];
$car_id  = intval($_POST['car_id']);

/* 🔹 USER QUERY */
$userQ = mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id");
if (!$userQ) {
    die("USER SQL ERROR: " . mysqli_error($conn));
}
$user = mysqli_fetch_assoc($userQ);

/* 🔹 CAR QUERY */
$carQ = mysqli_query($conn, "SELECT * FROM cars WHERE id = $car_id");
if (!$carQ) {
    die("CAR SQL ERROR: " . mysqli_error($conn));
}
$car = mysqli_fetch_assoc($carQ);

/* 🔹 INSERT ORDER */
/* 🔹 GET SELLER ID FROM CAR */
$seller_id = $car['seller_id'];

/* 🔹 INSERT ORDER WITH SELLER_ID */
$stmt = $conn->prepare("
INSERT INTO orders 
(buyer_id, seller_id, car_id, price, name, email, phone, address, status, created_at)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW())
");

$stmt->bind_param(
    "iiidssss",
    $user_id,
    $seller_id,
    $car_id,
    $car['price'],
    $user['name'],
    $user['email'],
    $user['phone'],
    $user['address']
);

$stmt->execute();

if($stmt->affected_rows <= 0){
    die("ORDER SQL ERROR: " . $conn->error);
}


// if (!$orderQ) {
//     die("ORDER SQL ERROR: " . mysqli_error($conn));
// }

echo "Booking confirmed successfully!";

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Booking Confirmed</title>
<link rel="icon" href="favicon.ico">
<style>
body{
  background:#000;
  color:#fff;
  font-family:Segoe UI;
}
.container{
  max-width:800px;
  margin:60px auto;
  background:#111;
  padding:30px;
  border-radius:16px;
}
h1{color:#e10600;}
.row{margin:10px 0;}
.label{color:#aaa;}
img{width:100%;border-radius:12px;margin-bottom:20px;}
</style>
</head>
<body>

<div class="container">
  <h1>✅ Booking Confirmed</h1>

  <img src="uploads/<?php echo $car['images']; ?>">

  <h2><?php echo $car['title']; ?></h2>
  <p><strong>Final Price:</strong> ₹<?php echo number_format($car['price']); ?></p>

  <hr>

  <h3>User Details</h3>
  <div class="row"><span class="label">Name:</span> <?php echo $user['name']; ?></div>
  <div class="row"><span class="label">Email:</span> <?php echo $user['email']; ?></div>
  <div class="row"><span class="label">Phone:</span> <?php echo $user['phone']; ?></div>
  <div class="row"><span class="label">Address:</span> <?php echo $user['address']; ?></div>
  <div class="row"><span class="label">Booking Date:</span> <?php echo date("d M Y, h:i A"); ?></div>

  <p style="margin-top:20px;color:#aaa">
    Our team will contact you shortly for inspection and delivery.
  </p>
</div>

</body>
</html>

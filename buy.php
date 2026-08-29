<?php
session_start();
include 'db.php';

date_default_timezone_set("Asia/Kolkata");

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

if (!isset($_GET['id'])) {
    die("Invalid request");
}

$user_id = $_SESSION['user_id'];
$car_id  = intval($_GET['id']);

/* ================= CSRF TOKEN ================= */
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

/* ================= FETCH USER ================= */
$stmt = $conn->prepare("SELECT name,email,phone,street,locality,pincode FROM users WHERE id=?");
$stmt->bind_param("i",$user_id);
$stmt->execute();
$userData = $stmt->get_result()->fetch_assoc();

if(!$userData){
    die("User not found");
}

/* === PROFILE COMPLETION CHECK === */
if (
    empty($userData['phone']) ||
    empty($userData['street']) ||
    empty($userData['locality']) ||
    empty($userData['pincode'])
) {
    $_SESSION['flash_error'] = "Complete your phone & address before ordering.";
    header("Location: account.php?profile=incomplete");
    exit;
}

/* ================= FETCH CAR ================= */
$carQ = $conn->prepare("SELECT * FROM cars WHERE id=? LIMIT 1");
$carQ->bind_param("i",$car_id);
$carQ->execute();
$car = $carQ->get_result()->fetch_assoc();

if (!$car) {
    die("Car not found");
}

if($car['status'] !== 'active'){
    die("Sorry, this car has already been sold.");
}

/* ===== BOOKING DEPOSIT CALCULATION ===== */

function calculateDeposit($price) {

    if ($price <= 400000) {
        return round($price * 0.02); // 2%
    } else {
        return round($price * 0.01); // 1%
    }
}

$deposit_amount = calculateDeposit($car['price']);


/* === PREVENT DUPLICATE ORDERS === */
$check = $conn->prepare("
SELECT id
FROM orders
WHERE buyer_id=?
AND car_id=?
AND status IN (
'payment_pending',
'advance_pending',
'payment_verified',
'confirmed'
)
");

$check->bind_param("ii",$user_id,$car_id);
$check->execute();

if($check->get_result()->num_rows > 0){
    die("You already have an active order for this car.");
}

/* === FULL ADDRESS === */
$full_address = trim(
    $userData['street'].", ".
    $userData['locality']." - ".
    $userData['pincode']
);

/* ================= ORDER SUBMIT ================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if(!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])){
        die("Security validation failed");
    }

    $payment_method = $_POST['payment_method'] ?? 'full';

    // re-check availability
    $recheck = $conn->prepare("SELECT status FROM cars WHERE id=?");
    $recheck->bind_param("i",$car_id);
    $recheck->execute();
    $statusCheck = $recheck->get_result()->fetch_assoc();

    if($statusCheck['status'] !== 'active'){
        die("Car just got sold.");
    }


    /* ===== DETERMINE PAYMENT ===== */

    $advance_amount = 0;
    $remaining_amount = 0;

    if($payment_method === 'cod'){

        $advance_amount   = $deposit_amount;
        $remaining_amount = $car['price'] - $advance_amount;

        $payable_amount = $advance_amount;   // user pays only booking
        $order_status   = 'advance_pending';

    } else {

        $payable_amount = $car['price'];     // full payment
        $order_status   = 'payment_pending';
    }


    /* ===== CREATE ORDER ===== */

      $expiry_time = date("Y-m-d H:i:s", strtotime("+15 minutes"));

  $stmt = $conn->prepare("
  INSERT INTO orders
  (buyer_id,seller_id,car_id,price,payment_method,advance_amount,remaining_amount,status,name,email,phone,address,created_at)
  VALUES (?,?,?,?,?,?,?,?,?,?,?, ?, NOW())
  ");

    $stmt->bind_param(
    "iiiidddsssss",
    $user_id,
    $car['seller_id'],
    $car_id,
    $car['price'],
    $payment_method,
    $advance_amount,
    $remaining_amount,
    $order_status,
    $userData['name'],
    $userData['email'],
    $userData['phone'],
    $full_address
    );

    $stmt->execute();
    $order_id = $conn->insert_id;
    /* ===== LOCK CAR (prevent double booking) ===== */
    $conn->query("
        UPDATE cars 
        SET status='reserved'
        WHERE id='$car_id'
    ");

    /* ===== REDIRECT WITH AMOUNT TO PAY ===== */

    header("Location: payment.php?order_id=$order_id&amount=$payable_amount&method=$payment_method");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Confirm Purchase</title>
<link rel="icon" href="favicon.ico">
<link rel="stylesheet" href="buy.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body>

<div class="page">

  <!-- LEFT -->
  <section class="car-section">
    <?php
      $imgList = explode(',', $car['images']);
      $mainImage = !empty($imgList[0]) ? trim($imgList[0]) : 'default-car.jpg';
    ?>
    <img src="uploads/<?php echo htmlspecialchars($mainImage); ?>" class="main-img">

    <h1><?php echo htmlspecialchars($car['title']); ?></h1>

    <div class="specs">
      <div><span>KM</span><?php echo number_format($car['km']); ?></div>
      <div><span>Fuel</span><?php echo htmlspecialchars($car['fuel']); ?></div>
      <div><span>Year</span><?php echo $car['year']; ?></div>
    </div>
</section>

  <!-- RIGHT -->
  <aside class="buy-section">
  
  <div class="price-box">
    <div class="price">₹<?php echo number_format($car['price']); ?></div>
    <div class="emi">EMI starts @ ₹<?php echo round($car['price']/60); ?>/month</div>
  </div>

  <div class="urgency">🔥 Only 1 car available</div>

  <form method="POST">

<input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

<div class="payment-options">

  <label class="pay-box">
    <input type="radio" name="payment_method" value="full" checked>
    <div class="pay-content">
      <i class="fa-solid fa-credit-card icon blue"></i>
      <div>
        <strong>Secure Online Payment</strong>
        <small>Pay full amount & confirm instantly</small>
      </div>
    </div>
  </label>

  <label class="pay-box cod">
    <input type="radio" name="payment_method" value="cod">
    <div class="pay-content">
      <i class="fa-solid fa-hand-holding-dollar icon orange"></i>
      <div>
        <strong>Book with ₹<?php echo number_format($deposit_amount); ?> Advance</strong>
        <small>Inspect car & pay remaining on delivery</small>
      </div>
    </div>
  </label>

</div>


<label class="check">
  <input type="checkbox" required>
  I agree to inspection & open-box delivery
</label>

<button type="submit">Continue</button>

<div class="secure-bar">
  🔒 100% Secure Checkout
</div>
<div class="payment-icons">
  <i class="fa-brands fa-cc-visa"></i>
  <i class="fa-brands fa-cc-mastercard"></i>
  <i class="fa-brands fa-google-pay"></i>
  <i class="fa-brands fa-apple-pay"></i>
</div>

</form>


  <div class="trust">
    <div>✔ RC & Ownership Verified</div>
    <div>✔ 7-Day Trial</div>
    <div>✔ Money Back Guarantee</div>
  </div>
 
</aside>

</div>


</body>


</body>
</html>

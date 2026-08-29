<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

if (!isset($_GET['id'])) {
    die("Order ID missing");
}

$order_id = (int)$_GET['id'];
$user_id  = $_SESSION['user_id'];

/* Fetch order + car + buyer details */
$stmt = $conn->prepare("
SELECT 
    o.id,
    o.created_at,
    o.status,
    o.price,

    u.name   AS buyer_name,
    u.email  AS buyer_email,
    u.phone  AS buyer_phone,
    u.address AS buyer_address,
    
    c.title AS car_name,
    c.brand,
    c.year,
    c.fuel,
    c.km,
    c.images

FROM orders o
JOIN cars c   ON o.car_id = c.id
JOIN users u ON o.user_id = u.id   /* buyer */

WHERE o.id = ? 
AND c.seller_id = ?   /* logged-in seller */
");

$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Order not found");
}

$order = $result->fetch_assoc();

/* Resolve image path */
$image = $order['images'];

if (filter_var($images, FILTER_VALIDATE_URL)) {
    $imgPath = $images;
} else {
    if (file_exists("uploads/".$images)) {
        $imgPath = "uploads/".$images;
    } else {
        $imgPath = "images/".$images;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Order Details</title>
    <link rel="stylesheet" href="navbarr.css">
    <link rel="icon" href="favicon.ico">
    <style>
        body {
            background:#050510;
            font-family: Arial, sans-serif;
            color:#fff;
        }
        .order-box {
            max-width:900px;
            margin:50px auto;
            background:#0d0d1a;
            padding:30px;
            border-radius:12px;
            box-shadow:0 0 20px rgba(255,0,0,0.2);
        }
        .order-header {
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:20px;
        }
        .status {
            padding:6px 15px;
            border-radius:20px;
            font-size:14px;
            background:#222;
        }
        .status.pending { color:orange; }
        .status.confirmed { color:#00ff99; }
        .status.delivered { color:#00ccff; }
        .status.rejected { color:red; }

        .car {
            display:flex;
            gap:20px;
            margin-top:20px;
        }
        .car img {
            width:300px;
            border-radius:10px;
        }
        .details {
            flex:1;
        }
        .details h2 {
            color:#ff1a1a;
        }
        .info-grid {
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:15px;
            margin-top:20px;
        }
        .box {
            background:#141414;
            padding:12px;
            border-radius:8px;
        }
        .back {
            display:inline-block;
            margin-top:20px;
            color:#00aaff;
            text-decoration:none;
        }
    </style>
</head>
<body>

<div class="order-box">

    <div class="order-header">
        <h1>Order Details</h1>
        <span class="status <?php echo strtolower($order['status']); ?>">
            <?php echo ucfirst($order['status']); ?>
        </span>
    </div>

    <p><strong>Order ID:</strong> #<?php echo $order['id']; ?></p>
    <p><strong>Order Date:</strong> <?php echo date("d M Y, h:i A", strtotime($order['created_at'])); ?></p>
    <p><strong>Total Price:</strong> ₹<?php echo number_format($order['price']); ?></p>

    <hr style="margin:20px 0; border-color:#222;">

    <h2>Car Purchased</h2>

    <div class="car">
        <img src="<?php echo $imgPath; ?>" alt="Car Image">
        <div class="details">
            <h2><?php echo $order['car_name']; ?></h2>
            <p><strong>Brand:</strong> <?php echo $order['brand']; ?></p>
            <p><strong>Year:</strong> <?php echo $order['year']; ?></p>
            <p><strong>Fuel:</strong> <?php echo $order['fuel']; ?></p>
            <p><strong>Kilometers:</strong> <?php echo $order['km']; ?> km</p>
        </div>
    </div>

    <hr style="margin:20px 0; border-color:#222;">

    <h2>Buyer Details</h2>

    <div class="info-grid">
        <div class="box"><strong>Name:</strong> <?php echo $order['buyer_name']; ?></div>
        <div class="box"><strong>Email:</strong> <?php echo $order['buyer_email']; ?></div>
        <div class="box"><strong>Phone:</strong> <?php echo $order['buyer_phone']; ?></div>
        <div class="box"><strong>Delivery Address:</strong> <?php echo $order['buyer_address']; ?></div>
    </div>

    <a href="account.php" class="back">← Back to Account</a>

</div>

</body>
</html>

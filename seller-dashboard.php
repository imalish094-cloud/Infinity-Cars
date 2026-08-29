


<?php 
session_start();
include 'db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'seller'){
  header("Location: index.php");
  exit;
}

$seller_id = $_SESSION['user_id'];

// STRICT VERIFICATION CHECK
$verify = $conn->prepare("SELECT verification_status FROM seller_details WHERE user_id=?");
$verify->bind_param("i", $seller_id);
$verify->execute();
$v = $verify->get_result()->fetch_assoc();

if (!$v) {
    header("Location: seller_details.php");
    exit;
}

if ($v['verification_status'] !== 'verified') {
    header("Location: seller_details.php");
    exit;
}

/* ==== Seller Info ==== */
$sellerRow = $conn->query("SELECT seller_name FROM seller_details WHERE user_id='$seller_id'")->fetch_assoc();
$sellerName = $sellerRow['seller_name'] ?? "Seller";

/* ==== DASHBOARD COUNTS ==== */

// total cars
$totalCars = $conn->query("SELECT COUNT(*) total FROM cars WHERE seller_id='$seller_id'")->fetch_assoc()['total'];

// total orders
$totalOrders = $conn->query("
 SELECT COUNT(*) total 
 FROM orders 
 WHERE seller_id='$seller_id'
 AND status IN('payment_verified','processing','shipped','delivered')
")->fetch_assoc()['total'];


// pending confirmations
$pendingOrders = $conn->query("
SELECT COUNT(*) total FROM orders 
WHERE seller_id='$seller_id'AND status='payment_verified'
")->fetch_assoc()['total'];


// total revenue
$totalRevenue = $conn->query("
SELECT SUM(price) total 
FROM orders 
WHERE seller_id='$seller_id' 
AND status='delivered'
")->fetch_assoc()['total'] ?? 0;


// this month revenue
$monthRevenue = $conn->query("
SELECT SUM(price) total 
FROM orders
WHERE seller_id='$seller_id'
AND status='delivered'
AND MONTH(created_at)=MONTH(CURRENT_DATE())
AND YEAR(created_at)=YEAR(CURRENT_DATE())
")->fetch_assoc()['total'] ?? 0;


// this year revenue
$yearRevenue = $conn->query("
SELECT SUM(price) total 
FROM orders
WHERE seller_id='$seller_id'
AND status='delivered'
AND YEAR(created_at)=YEAR(CURRENT_DATE())
")->fetch_assoc()['total'] ?? 0;


// total transactions
$totalTransactions = $conn->query("SELECT COUNT(*) total FROM payments 
WHERE user_id='$seller_id'")->fetch_assoc()['total'];

// recent orders
$orders = $conn->query("
SELECT 
  o.*, 
  c.title, 
  c.images,
  o.payment_method,
  o.advance_amount,
  o.remaining_amount
FROM orders o 
JOIN cars c ON o.car_id = c.id 
WHERE o.seller_id='$seller_id'
ORDER BY o.created_at DESC
LIMIT 8
");
  
$allPayments = $conn->query("
  SELECT p.*, o.status AS order_status
  FROM payments p
  JOIN orders o ON p.order_id = o.id
  WHERE o.seller_id='$seller_id'
  ORDER BY p.created_at DESC
");


/* ===== CAR PERFORMANCE ANALYTICS ===== */

// total views on seller cars
$totalViews = $conn->query("
  SELECT SUM(views) as total
  FROM cars
  WHERE seller_id='$seller_id'
")->fetch_assoc()['total'] ?? 0;

// most viewed car
$topCar = $conn->query("
  SELECT title, views 
  FROM cars 
  WHERE seller_id='$seller_id'
  ORDER BY views DESC 
  LIMIT 1
")->fetch_assoc();

// low stock / high km cars (alert)
$lowStockCars = $conn->query("
  SELECT * FROM cars 
  WHERE seller_id='$seller_id'
  AND km > 120000
");

// notifications panel
$notifications = $conn->query("
  (SELECT CONCAT('📦 New Order Received') as message, created_at 
   FROM orders 
   WHERE seller_id='$seller_id'
   ORDER BY created_at DESC LIMIT 5)

  UNION ALL

  (SELECT CONCAT('💰 Payment Completed') as message, p.created_at 
  FROM payments p
  JOIN orders o ON p.order_id = o.id
  WHERE o.seller_id='$seller_id'
  ORDER BY p.created_at DESC LIMIT 5)

  ORDER BY created_at DESC
  LIMIT 10
");

?>

<!DOCTYPE html>
<html>
<head>
  <title>Seller Dashboard</title>
  <link rel="icon" href="favicon.ico">
  <link rel="stylesheet" href="seller-dashboard.css">
</head>
<style>
  .teal{background:#0ea5e9;}
.darkblue{background:#1e40af;}
.gray{background:#6b7280;}

.topbar{
  display:flex;
  justify-content:space-between;
  align-items:center;
  margin-bottom:20px;
}

.seller-info{
  background:#111827;
  color:white;
  padding:6px 12px;
  border-radius:8px;
  font-size:14px;
}

body{
  margin:0;
  font-family: 'Segoe UI',sans-serif;
  background:#f4f6ff;
}

.dash-container{
  display:flex;
}

.sidebar{
  width:240px;
  background:#111827;
  color:white;
  padding:20px;
  min-height: 550px;
}

.sidebar h2{margin-bottom:30px;}
.sidebar ul{list-style:none;padding:0;}
.sidebar li{padding:12px;margin-bottom:8px;border-radius:6px;}
.sidebar li.active, .sidebar li:hover{background:#2563eb;}

.sidebar a{color:white;text-decoration:none;}

.main{
  flex:1;
  padding:30px
}

header{
  display:flex;
  justify-content:space-between;
  margin-bottom:25px;
}

.stats{
  display:grid;
  grid-template-columns:repeat(4,1fr);
  gap:20px;
}

.card{
  padding:20px;
  border-radius:12px;
  color:white;
  margin:10px 0px 4px 0px;
}

.blue{background:#2563eb;}
.green{background:#10b981;}
.orange{background:#f59e0b;}
.purple{background:#7c3aed;}

.table-box{
  margin-top:30px;
  background:white;
  padding:20px;
  border-radius:12px;
}

table{
  width:100%;
  border-collapse:collapse;
}

th,td{
  padding:12px;
  text-align:left;
}

tr:nth-child(even){background:#f3f4f6;}

.car-img{
  width:60px;
  height:40px;
  object-fit:cover;
  border-radius:6px;
  margin-right:8px;
}

.status{
  padding:5px 10px;
  border-radius:6px;
  font-size:13px;
}
.status.pending{background:#fde68a;}
.status.confirmed{background:#bbf7d0;}
.status.rejected{background:#fecaca;}

.btn{
  padding:4px 12px;
  border-radius:6px;
  text-decoration:none;
  color:white;
  font-size:13px;
  border:none;
  cursor:pointer;
}

.btn.green{
  background:#16a34a;
}

.btn.red{
  background:#dc2626;
}

.home-btn{
  background:#2563eb;
  color:white;
  padding:6px 12px;
  border-radius:8px;
  text-decoration:none;
  font-size:14px;
}
.home-btn:hover{background:#1e40af;}

.status.success{ background:#bbf7d0; }
.status.refund_pending{ background:#fde68a; }
.status.refunded{ background:#fecaca; }
.status.pending{
  background:#fde68a;
  color:#7c2d12;
}

.status.confirmed{
  background:#bbf7d0;
  color:#065f46;
}

.status.rejected{
  background:#fecaca;
  color:#7f1d1d;
}


/* ===== ANALYTICS ===== */
.analytics-box{
  margin-top:30px;
  background:white;
  padding:20px;
  border-radius:12px;
}

.analytics-grid{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:20px;
  margin-top:15px;
}

.analytic-card{
  background:#f1f5ff;
  padding:15px;
  border-radius:10px;
}

/* ===== LOW STOCK ===== */
.alert-box{
  margin-top:25px;
  background:#fff5f5;
  padding:20px;
  border-radius:12px;
}

.alert-item{
  background:#fee2e2;
  padding:10px;
  margin:6px 0;
  border-radius:8px;
}

/* ===== MY CARS UI ===== */
/* ===== MY CARS CARD ===== */
.mycar-item{
  display:flex;
  gap:15px;
  margin-bottom:14px;
  background:#ffffff;
  padding:12px;
  border-radius:12px;
  align-items:center;
  transition: all .25s ease;
  border:1px solid transparent;
  box-shadow:0 2px 6px rgba(0,0,0,0.05);
  position:relative;
  overflow:hidden;
}

/* Hover Lift + Glow */
.mycar-item:hover{
  transform: translateY(-4px);
  box-shadow:0 14px 28px rgba(0,0,0,0.12);
  border:1px solid #e5e7eb;
  background:linear-gradient(90deg,#f8fbff,#ffffff);
}

/* subtle animated highlight line */
.mycar-item::before{
  content:"";
  position:absolute;
  left:0;
  top:0;
  height:100%;
  width:4px;
  background:transparent;
  transition:.25s;
}

.mycar-item:hover::before{
  background:#2563eb;
}

/* ===== CAR IMAGE ===== */
.car-img{
  width:60px;
  height:40px;
  object-fit:cover;
  border-radius:8px;
  transition: transform .3s ease;
}

/* image zoom effect */
.mycar-item:hover .car-img{
  transform: scale(1.08);
}

/* ===== TITLE STYLE ===== */
.mycar-item b{
  font-size:15px;
  transition: color .25s ease;
}

/* title hover color */
.mycar-item:hover b{
  color:#2563eb;
}

/* ===== PRICE & DETAILS ===== */
.car-data{
  flex:1;
  font-size:14px;
  color:#374151;
}

.car-data small{
  color:#6b7280;
}

/* ===== ACTION BUTTONS ===== */
.car-actions,
.mycar-item a.btn.red{
  opacity:0;
  transition:.25s;
}

/* show actions on hover */
.mycar-item:hover .car-actions,
.mycar-item:hover a.btn.red{
  opacity:1;
}

/* ===== SOLD LABEL ===== */
.mycar-item span{
  font-size:13px;
}

/* ===== MOBILE FRIENDLY ===== */
@media(max-width:600px){
  .mycar-item{
    flex-direction:column;
    align-items:flex-start;
  }

  .car-actions{
    margin-top:8px;
  }
}


/* NOTIFICATION TAB STYLING */
.notification-box{
  margin-top:20px;
  background:#fff;
  padding:20px;
  border-radius:12px;
}

.notification-box h3{
  margin-bottom:10px;
  color:#1e40af;
}

.notify-item{
  display:block;
  width:95%;
  padding:12px;
  margin:8px 0;
  border-radius:8px;
}

.notify-item.order{
  background:#e0f2fe;
  border-left:4px solid #0284c7;
}

.notify-item.payment{
  background:#dcfce7;
  border-left:4px solid #16a34a;
}

/* Blink effect */
.blink{
  animation: blink 1s infinite;
}

@keyframes blink{
  0%{ opacity:1; }
  50%{ opacity:0.3; }
  100%{ opacity:1; }
}

/* Order action area */
td form{
  display:flex;
  gap:8px;
  align-items:center;
}

td select,
td input[type=date]{
  padding:2px;
  border-radius:6px;
  border:1px solid #ccc;
}
.status.processing{background:#dbeafe;color:#1e40af;}
.status.shipped{background:#fef3c7;color:#92400e;}
.status.delivered{background:#bbf7d0;color:#065f46;}
.status.payment_verified{background:#e9d5ff;color:#6b21a8;}
.status.advance_paid { background:#bbf7d0; color:#065f46; }
.status.advance_pending { background:#fde68a; color:#92400e; }
.status.cod { background:#e0e7ff; color:#3730a3; }
</style>
<body>

<div class="dash-container">
    <!-- ===== SIDEBAR ===== -->
    <aside class="sidebar">
      <h2>Infinity Cars</h2>
      <ul>
        <li class="nav-btn active" data-tab="tab-dashboard">
        📊 Dashboard
      </li>
      <li class="nav-btn" data-tab="tab-cars">
        🚗 My Cars
      </li>
      <li class="nav-btn" data-tab="tab-transactions">
        💰 Transactions
      </li>
      <li class="nav-btn" data-tab="tab-notifications" id="notifyBtn">
        🔔 Notifications 
        <span id="notifyCount"
              style="background:red;color:white;padding:2px 6px;
              border-radius:50%;font-size:12px;margin-left:6px;">
              <?= $notifications->num_rows ?>
        </span>
      </li>
      <li class="nav-btn" data-tab="tab-verified">
        ✅ Verified Orders
      </li>
      <li class="nav-btn" data-tab="tab-processing">
        📦 Order Processing
      </li>
      <li>
        <a href="add-car.php">➕ Add Car</a>
      </li>
      <li>
        <a href="logout.php">🚪 Logout</a>
      </li>
      </ul>
    </aside>
    <!-- ===== MAIN CONTENT ===== -->
  <main class="main">
      <!-- ===== TOP BAR ===== -->
      <header class="topbar">
        <h2>Seller Dashboard</h2>
        <div style="display:flex;gap:12px;align-items:center;">
          <a href="index.php" class="home-btn">🏠 </a>
          <div class="seller-info">👤 <?= $sellerName ?></div>
        </div>
      </header>
    <!-- ================= TABS CONTAINER ================= -->

    <!-- ===== DASHBOARD TAB ===== -->
    <div id="tab-dashboard">
              <!-- ===== ANALYTICS SECTION ===== -->
      <div class="analytics-box">
        <h2>📈 Car Performance Analytics</h2>

        <div class="analytics-grid">
          <div class="analytic-card">
            <h3>Total Car Views</h3>
            <h1><?= $totalViews ?></h1>
          </div>

          <div class="analytic-card" style="text-align:center;">

            <h3>🔥 Most Viewed Car</h3>

            <h2 style="color:#1e40af;">
              <?= $topCar['title'] ?? 'No Cars Yet' ?>
            </h2>

            <div style="
                background:#dbeafe;
                padding:10px;
                border-radius:10px;
                margin-top:10px;
                font-weight:bold;">
                👁 <?= $topCar['views'] ?? 0 ?> Views
            </div>

          </div>

        </div>
      </div>
        <!-- Stats -->
        <div class="stats">
          <div class="card blue">
            <h3>Total Cars</h3>
            <h2><?= $totalCars ?></h2>
          </div>

          <div class="card green">
            <h3>Total Orders</h3>
            <h2><?= $totalOrders ?></h2>
          </div>

          <div class="card orange">
            <h3>Pending Confirmations</h3>
            <h2><?= $pendingOrders ?></h2>
          </div>

          <div class="card purple">
            <h3>Total Revenue</h3>
            <h2>₹<?= number_format($totalRevenue) ?></h2>
          </div>
        </div>

      <div class="stats">
          <div class="card teal">
            <h3>This Month Sales</h3>
            <h2>₹<?= number_format($monthRevenue) ?></h2>
          </div>

          <div class="card darkblue">
            <h3>This Year Sales</h3>
            <h2>₹<?= number_format($yearRevenue) ?></h2>
          </div>

          <div class="card gray">
            <h3>Total Transactions</h3>
            <h2><?= $totalTransactions ?></h2>
          </div>
      </div>

      <div class="alert-box">
        <h2>⚠ Low Stock / High KM Cars</h2>
        <?php if($lowStockCars->num_rows == 0): ?>
          <p>No cars need attention</p>
        <?php else: ?>
        <?php while($l = $lowStockCars->fetch_assoc()): ?>
          <div class="alert-item">
            🚗 <?= $l['title'] ?> - <?= $l['km'] ?> KM
          </div>
        <?php endwhile; ?>
        <?php endif; ?>
      </div>
    </div>

    <!-- ===== MY CARS TAB ===== -->
    <div id="tab-cars" style="display:none;">
      <h2>My Cars</h2>
      <?php
      $myCars = $conn->query("SELECT * FROM cars WHERE seller_id='$seller_id' ORDER BY id DESC");
      while($c = $myCars->fetch_assoc()):
      ?>
        <div class="mycar-item">
          <?php $img = explode(",", $c['images'])[0]; ?>
          <img src="uploads/<?= $img ?>" class="car-img">
          <div class="car-data">
            <b><?= $c['title'] ?></b>
              <?php if($c['status'] == 'inactive'): ?>
                <span style="color:red;font-weight:bold;margin-left:6px;">
                  (SOLD)
                </span>
              <?php endif; ?>
              <br>
            ₹<?= number_format($c['price']) ?> • <?= $c['km'] ?> km<br>
            <small><?= $c['fuel'] ?></small>
          </div>
            <div class="car-actions">
              <a href="edit-car.php?id=<?= $c['id'] ?>" class="btn green">
                ✏ Edit
              </a>
            </div>
            <a href="delete-car.php?id=<?= $c['id'] ?>" 
              class="btn red"
              onclick="return confirm('Delete this car?')">
              🗑 Delete
            </a>
        </div>
      <?php endwhile; ?>
    </div>



    <!-- ===== TRANSACTIONS TAB ===== -->
    <div id="tab-transactions" style="display:none;">
      <h2>Transactions</h2>
      <table>
        <tr>
        <th>Car</th><th>Amount</th><th>Status</th><th>Date</th><th>Action</th><th>Payment</th>
        </tr>
        <?php
        while($p = $allPayments->fetch_assoc()):
        ?>
       <tr>
        <td><?= $p['car_name'] ?></td>
        <td>₹<?= number_format($p['amount']) ?></td>

       <!-- status column -->
      <td>
        <?php
          $statusText = '';
          if($p['status'] === 'refunded'){
              $statusText = 'Refunded';
          }
          elseif($p['status'] === 'refund_pending'){
              $statusText = 'Refund Pending';
          }
          elseif($p['status'] === 'success' && $p['order_status'] === 'shipped'){
              $statusText = 'waiting delivery';
          }
          elseif($p['status'] === 'success' && $p['order_status'] === 'delivered'){
              $statusText = 'Sale Completed';
          }
          ;
        ?>
        <?php if($statusText): ?>
        <span class="status <?= $p['status'] ?>">
          <?= $statusText ?>
        </span>
        <?php endif; ?>
      </td>
      <td><?= date("d M Y", strtotime($p['created_at'])) ?></td>

      <!-- action column -->     
      <td>
        <?php if(
          !empty($p['order_id']) &&
          $p['status'] === 'success' &&
          $p['order_status'] === 'shipped'
        ): ?>
        <a href="refund_request.php?order_id=<?= $p['order_id'] ?>&amount=<?= $p['amount'] ?>"
          class="btn red"
          onclick="return confirm('Reject this deal and request refund?')">
          Reject Deal
        </a>
        <?php endif; ?>
      </td>

      <!-- payment column -->
      <td>
        <?php if($p['status'] === 'success'): ?>
          <span style="color:#16a34a;font-weight:bold;">
            ✔ Paid
          </span>
        <?php else: ?>
        <span style="color:#dc2626;font-weight:bold;">
          ✖ Not Paid
        </span>
        <?php endif; ?>
      </td>
       </tr>
        <?php endwhile; ?>
      </table>
    </div>


    <!-- ===== VERIFIED ORDER TAB ===== -->
    <div id="tab-verified" style="display:none;">
        <h2 style="margin-bottom:15px;color:#16a34a;">
        ✅ Active Confirmed Deals
        </h2>
      <p style="color:#555;margin-bottom:20px;">
      These orders are confirmed. You can still cancel if buyer rejects car after inspection.
      </p>
      <table>
        <tr>
          <th>Image</th>
          <th>Car</th>
          <th>Buyer</th>
          <th>Price</th>
          <th>Status</th>
          <th>Action</th>
          </tr>
        <?php
          $verifiedOrders = $conn->query("
            SELECT o.*, c.title, c.images, u.name, u.phone
            FROM orders o
            JOIN cars c ON o.car_id = c.id
            JOIN users u ON o.buyer_id = u.id
            WHERE o.seller_id='$seller_id'
            AND (o.status='payment_verified' OR o.status='advance_paid')
            ORDER BY o.id DESC
          ");
        while($row = $verifiedOrders->fetch_assoc()):
        ?>
        <tr>
          <td>
            <?php $img = explode(',', $row['images'])[0]; ?>
            <img src="uploads/<?= trim($img) ?>" class="car-img">
          </td>
          <td><?= htmlspecialchars($row['title']) ?></td>
          <td><?= $row['name'] ?></td>
         <td>
          ₹<?= number_format($row['price']) ?><br>
          <?php if($row['payment_method']=='cod'): ?>
            <small style="color:#16a34a;">
              Advance: ₹<?= number_format($row['advance_amount']) ?>
            </small><br>
            <small style="color:#dc2626;">
              Balance: ₹<?= number_format($row['remaining_amount']) ?>
            </small>
          <?php endif; ?>
          
<!-- might  be -->
          <?php if($row['payment_method']=='cod'): ?>
  <span class="status cod">COD Booking</span>
<?php else: ?>
  <span class="status confirmed">Full Payment</span>
<?php endif; ?>

          </td>
          <td>
           <?= $row['tracking_status'] ?><br>
            <!-- <small>
              Sold On: <?= $row['sold_date'] ?: 'Not Set' ?><br>
              Delivery: <?= $row['delivery_date'] ?: 'Not Set' ?>
            </small> -->
          </td>     
          <td style="display:flex; gap:8px;">
          <a href="confirm-order.php?id=<?= $row['id'] ?>&status=confirmed"
            class="btn green">
            confirm
          </a>
          <a href="confirm-order.php?id=<?= $row['id'] ?>&status=rejected"
            class="btn red">
            Reject
          </a>
          </td>
        </tr>
        <?php endwhile; ?>
      </table>
    </div>
        <!-- ===== Processing ORDER TAB ===== -->
    <div id="tab-processing" style="display:none;">
      <h2>📦 Manage Order Processing</h2>
      <table>
        <tr>
          <th>Image</th>
          <th>Car</th>
          <th>Buyer</th>
          <th>Status</th>
          <th>Processing Date</th>
          <th>Delivery Date</th>
          <th>Actions</th>
        </tr>
        <?php
        $processOrders = $conn->query("
          SELECT o.*, c.title, c.images, u.name
          FROM orders o
          JOIN cars c ON o.car_id = c.id
          JOIN users u ON o.buyer_id = u.id
          WHERE o.seller_id='$seller_id'
          AND (o.status='processing' OR o.status='advance_paid')
        ");
        while($po = $processOrders->fetch_assoc()):
        ?>

        <!-- might be -->
        <?php if($po['payment_method']=='cod'): ?>
  <br>
  <small style="color:#dc2626;font-weight:bold;">
    Collect ₹<?= number_format($po['remaining_amount']) ?> on delivery
  </small>
<?php endif; ?>

        <tr>
          <td>
          <?php $img = explode(',', $po['images'])[0]; ?>
          <img src="uploads/<?= trim($img) ?>" class="car-img">
          </td>
          <td><?= htmlspecialchars($po['title']) ?></td>
          <td><?= $po['name'] ?></td>
          <td><?= $po['tracking_status'] ?: 'Pending' ?></td>
          <form action="process_update.php" method="POST">
          <input type="hidden" name="order_id" value="<?= $po['id'] ?>">
          <td>
            <input type="date" name="process_date" required>
          </td>
          <td>
            <input type="date" name="delivery_date" required>
          </td>
          <td>
            <button class="btn green">Save</button>
            <a href="confirm-order.php?id=<?= $po['id'] ?>&status=rejected"
              class="btn red"
              onclick="return confirm('Reject this order and initiate refund?')">
              Reject 
            </a>
          </td>
          </form>
        </tr>
        <?php endwhile; ?>
      </table>
    </div>

    <!-- ===== NOTIFICATIONS TAB ===== -->
  <div id="tab-notifications" style="display:none;">
    <h2>🔔 System Notifications</h2>
    <button onclick="markAllRead()" class="btn green">
      ✔ Mark All Read
    </button>
    <!-- ORDER STATUS LIST -->
    <div class="table-box">
    <h3>All Order Status</h3>
    <table>
      <tr>
        <th>Image</th>
        <th>Car</th>
        <th>Buyer</th>
        <th>Price</th>
        <th>Status</th>
      </tr>
      <?php
      $allOrders = $conn->query("
        SELECT o.*, c.title, c.images, u.name, u.phone
        FROM orders o
        JOIN cars c ON o.car_id = c.id
        JOIN users u ON o.buyer_id = u.id
        WHERE o.seller_id='$seller_id'
        ORDER BY o.created_at DESC
      ");
      while($o = $allOrders->fetch_assoc()):
      ?>
     <tr>
      <td>
      <?php $img = explode(',', $o['images'])[0]; ?>
      <img src="uploads/<?= trim($img) ?>" class="car-img">
      </td>
      <td><?= htmlspecialchars($o['title']) ?></td>
      <td><?= $o['name'] ?></td>
      <td>₹<?= number_format($o['price']) ?></td>
      <td>
        <span class="status <?= strtolower($o['tracking_status'] ?: $o['status']) ?>">
          <?= ucfirst($o['tracking_status'] ?: $o['status']) ?>
        </span>
        <br>
        <small>
        Delivery: <?= $o['delivery_date'] ?: 'Not Set' ?>
        </small>
      </td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>

    <!-- ACTUAL NOTIFICATIONS -->
  <div class="notification-box" style="display:flex;flex-direction:column;gap:20px;">
    <h3>📦 Order Notifications</h3>
    <?php
    $orderNotes = $conn->query("
    SELECT 'order' as type, created_at 
    FROM orders
    WHERE seller_id='$seller_id'
    ORDER BY created_at DESC
    LIMIT 10
    ");
    while($o = $orderNotes->fetch_assoc()):
    ?>
     <div class="notify-item order">
        📦 Order Activity
        <small style="float:right;">
        <?= date("d M Y - h:i A", strtotime($o['created_at'])) ?>
        </small>
     </div>
    <?php endwhile; ?>
    <h3 style="margin-top:20px;">💰 Payment Notifications</h3>
    <?php
    $payNotes = $conn->query("
    SELECT 'payment' as type, created_at 
    FROM payments
    WHERE user_id='$seller_id'
    ORDER BY created_at DESC
    LIMIT 10
    ");
    while($p = $payNotes->fetch_assoc()):
    ?>
      <div class="notify-item payment">
        💰 Payment Completed
        <small style="float:right;">
          <?= date("d M Y - h:i A", strtotime($p['created_at'])) ?>
        </small>
      </div>
    <?php endwhile; ?>
  </div>
  </div> 
 </main>
</div>
 


<!-- ===== TAB SCRIPT ===== -->
<script>

// TAB SWITCHING LOGIC
document.querySelectorAll('.nav-btn').forEach(btn => {

  btn.addEventListener('click', function(){

    document.querySelectorAll('.nav-btn')
      .forEach(b => b.classList.remove('active'));

    this.classList.add('active');

    document.querySelectorAll('[id^="tab-"]')
      .forEach(tab => tab.style.display = 'none');

    const target = this.getAttribute('data-tab');
    document.getElementById(target).style.display = 'block';

    // If user opens notifications tab → stop blinking
    if(target === 'tab-notifications'){
      stopBlinking();
    }

  });

});


let notifyCount = <?= $notifications->num_rows ?>;

let storageKey = "seller_notify_seen_<?= $seller_id ?>";

// timestamp when user last opened notifications
let lastOpened = localStorage.getItem(storageKey);

// If never opened OR new notifications arrived → blink
if(!lastOpened || notifyCount > 0){
  document.getElementById("notifyBtn").classList.add("blink");
}

function stopBlinking(){

  let btn = document.getElementById("notifyBtn");

  if(btn){
    btn.classList.remove("blink");
  }

  // store current time as last seen
  localStorage.setItem(storageKey, Date.now());
}

function markAllRead(){
  stopBlinking();
  document.getElementById("notifyCount").innerText = "0";
}


</script>

</body>
</html>  


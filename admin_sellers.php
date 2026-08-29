
<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die("Access denied");
}

/* ================= DASHBOARD STATS ================= */
$stats = $conn->query("
SELECT
 (SELECT COUNT(*) FROM orders) total_orders,
 (SELECT SUM(price) FROM orders WHERE status='delivered') revenue,
 (SELECT COUNT(*) FROM payments WHERE status='pending') pending_payments,
 (SELECT COUNT(*) FROM refund_requests WHERE status='pending') refunds,
 (SELECT COUNT(*) FROM seller_details WHERE verification_status='verified') active_sellers
")->fetch_assoc();

/* ================= SELLER PERFORMANCE ================= */
$sellerPerf = $conn->query("
SELECT
 sd.seller_name,
 COUNT(o.id) sales,
 SUM(CASE WHEN o.status='delivered' THEN 1 ELSE 0 END) delivered,
 SUM(CASE WHEN o.status='cancelled' THEN 1 ELSE 0 END) cancelled
FROM seller_details sd
LEFT JOIN orders o ON sd.user_id=o.seller_id
GROUP BY sd.user_id
ORDER BY sales DESC
LIMIT 5
");

/* ================= FRAUD ALERTS ================= */
$frauds = $conn->query("
SELECT buyer_id, COUNT(*) AS refunds
FROM refund_requests
GROUP BY buyer_id
HAVING refunds >= 3
");

/* ================= RECENT LOGS ================= */
$logs = $conn->query("SELECT * FROM admin_logs ORDER BY id DESC LIMIT 6");

/* ================= ORDERS ================= */
$orders = $conn->query("
SELECT 
  o.id,
  c.title,
  o.price,
  o.payment_method,
  o.advance_amount,
  o.remaining_amount,
  o.status,
  o.created_at
FROM orders o
JOIN cars c ON o.car_id=c.id
ORDER BY o.id DESC
LIMIT 20
");


/* ==== Admin Protection ==== */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die("Access denied");
}

/* ==== Fetch Sellers ==== */
$sellers = $conn->query("
SELECT s.*, u.email 
FROM seller_details s
JOIN users u ON s.user_id = u.id
ORDER BY s.id DESC
");

/* ==== Fetch Orders waiting for payment verification ==== */
$payments = $conn->query("
SELECT 
    p.order_id,
    p.amount,
    o.payment_method,
    o.advance_amount,
    o.price AS full_price,
    p.payment_reference,
    p.created_at,
    u.name AS buyer_name,
    u.email AS buyer_email,
    u.phone AS buyer_phone,
    p.car_name AS car_title
FROM payments p
JOIN users u ON p.user_id = u.id
JOIN orders o ON p.order_id = o.id
WHERE p.status = 'pending'
ORDER BY p.id DESC
");



/* ==== Fetch Refund Requests ==== */
$refunds = $conn->query("
SELECT r.*, u.name, u.email
FROM refund_requests r
JOIN users u ON r.buyer_id = u.id
WHERE r.status='pending'
ORDER BY r.id DESC
");

$refundCount = $refunds->num_rows;
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Panel</title>
<link rel="icon" href="favicon.ico">
<style>
body{
  background:#0b0b0b;
  color:#fff;
  font-family:Segoe UI, Arial;
}
.container{
  max-width:1200px;
  margin:40px auto;
  background:#111;
  padding:25px;
  border-radius:12px;
  min-height:450px;
}
.topbar{
  display:flex;
  justify-content:space-between;
  align-items:center;
  margin-bottom:20px;
}

.btn-top{
  background:#2563eb;
  padding:6px 12px;
  border-radius:6px;
  text-decoration:none;
  color:white;
  font-size:14px;
}
.btn-top.logout{background:#dc2626;}

.stats{display:grid;grid-template-columns:repeat(5,1fr);gap:15px;margin:20px 0}
.card{
 background:linear-gradient(135deg,#111,#1f2937);
 padding:18px;
 border-radius:14px;
 text-align:center;
 box-shadow:0 0 20px rgba(0,0,0,.5);
}
.card h3{color:#ffffff;font-size:13px}
.card b{font-size:22px;color:#ffffff}

.section{
 background:#111;
 padding:20px;
 border-radius:14px;
 margin-bottom:20px;
 box-shadow:0 0 15px rgba(0,0,0,.4);
}

.nav{
  margin-bottom:20px;
}
.nav button{
  background:#1f2937;
  border:none;
  color:white;
  padding:10px 16px;
  margin-right:6px;
  border-radius:6px;
  cursor:pointer;
}
.nav button.active{background:#2563eb;}

table{
  width:100%;
  border-collapse:collapse;
}
th,td{
  padding:12px;
  border-bottom:1px solid #222;
}

table th,
table td {
  text-align: center;
}

th{color:#ff2e2e}
.status{
  padding:3px 5px;
  border-radius:6px;
  font-size:10px;
  position: relative;
  top: -1px;
}
.pending{background:#f59e0b;}
.verified{background:#10b981;}
.rejected{background:#ef4444;}
.btn{
  padding:5px 10px;
  border-radius:6px;
  text-decoration:none;
  color:#fff;
  font-size:13px;
}
.green{background:#16a34a;}
.red{background:#dc2626;}
.ref{
  background:#0f172a;
  padding:6px 10px;
  border-radius:6px;
  font-family:monospace;
  color:#7dd3fc;
}

.badge{background:red;padding:3px 8px;border-radius:10px;font-size:12px}

.alert{
 background:#3f1d1d;
 padding:10px;
 border-radius:8px;
 margin-bottom:8px;
}
.pending { background:#f59e0b; color:#000; }
.verified { background:#10b981; }
.rejected { background:#ef4444; }
.cod { background:#27810e }

</style>

</head>
<body>
  <div class="container">

  <div class="topbar">
    <h2>🚀 Admin Intelligence Center</h2>
    <div>
      <a href="index.php" class="btn-top">🏠 Home</a>
      <a href="logout.php" class="btn-top logout">Logout</a>
    </div>
  </div>

  <!-- STATS -->
  <div class="stats">
  <div class="card"><h3>Orders</h3><b><?= $stats['total_orders'] ?></b></div>
  <div class="card"><h3>Revenue</h3><b>₹<?= number_format($stats['revenue']) ?></b></div>
  <div class="card"><h3>Active Sellers</h3><b><?= $stats['active_sellers'] ?></b></div>
  <div class="card"><h3>Pending Payments</h3><b><?= $stats['pending_payments'] ?></b></div>
  <div class="card"><h3>Refund Requests</h3><b><?= $stats['refunds'] ?></b></div>
  </div>


  <!-- ===== TAB BUTTONS ===== -->
  <div class="nav">
    <button class="tabbtn active" data-tab="tab-sellers">Seller Verification</button>
    <button class="tabbtn" data-tab="tab-payments">Payment Verification</button>
    <button class="tabbtn <?= ($refundCount>0 || $frauds->num_rows>0) ? 'tab-alert' : '' ?>" data-tab="tab-refunds">
      Refund Requests
      <?php if($refundCount > 0): ?>
        <span class="badge"><?= $refundCount ?></span>
      <?php endif; ?>
    </button>
    <button class="tabbtn" data-tab="tab-order">Order Management</button>
  </div>
  <!-- ===== SELLER TAB ===== -->
  <div id="tab-sellers">
  <table>
  <tr>
    <th>Name</th><th>Email</th><th>Aadhaar</th><th>City</th><th>State</th><th>Status</th><th>Action</th>
  </tr>

  <?php while($s = $sellers->fetch_assoc()): ?>
  <tr>
  <td><?= htmlspecialchars($s['seller_name']) ?></td>
  <td><?= htmlspecialchars($s['email']) ?></td>
  <td><?= htmlspecialchars($s['aadhaar']) ?></td>
  <td><?= htmlspecialchars($s['city']) ?></td>
  <td><?= htmlspecialchars($s['state']) ?></td>
  <td>
  <span class="status <?= $s['verification_status'] ?>">
  <?= ucfirst($s['verification_status']) ?>
  </span>
  </td>
  <td>
  <?php if($s['verification_status']=='pending'): ?>
    <a class="btn green" href="verify_seller.php?id=<?= $s['id'] ?>&action=verified">Approve</a>
    <a class="btn red" href="verify_seller.php?id=<?= $s['id'] ?>&action=rejected">Reject</a>
  <?php else: ?> — <?php endif; ?>
  </td>
  </tr>
  <?php endwhile; ?>
  </table>

  </div>


    <!-- ===== PAYMENT TAB ===== -->
    <div id="tab-payments" style="display:none;" data-autorefresh="true">
  <?php 
  // Debug: shows how many rows fetched
  echo "<p style='color:yellow;font-weight:bold;'>Rows Found: " . $payments->num_rows . "</p>";
  ?>
  <table>
  <tr>
    <th>Order ID</th>
    <th>Buyer</th>
    <th>Car</th>
    <th>Amount</th>
    <th>Reference ID</th>
    <th>Submitted At</th>
    <th>Action</th>
  </tr>
   
  <?php while($p = $payments->fetch_assoc()): ?>
  <tr>
  <td>#<?= $p['order_id'] ?></td>
  <td>
  <?= htmlspecialchars($p['buyer_name']) ?><br>
  <?= htmlspecialchars($p['buyer_email']) ?><br>
  <?= htmlspecialchars($p['buyer_phone']) ?>
  </td>
  <td>
  <?= htmlspecialchars($p['car_title']) ?><br>
  <span class="status cod"><?= strtoupper($p['payment_method']) ?></span>
  
  </td>
  <td>
<?php
if($p['payment_method'] === 'cod'){
    echo "₹" . number_format($p['advance_amount']);
    echo "<br><small style='color:#9ca3af'>(Booking)</small>";
} else {
    echo "₹" . number_format($p['amount']);
}
?>
</td>

  <td>
    <span class="ref"><?= htmlspecialchars($p['payment_reference']) ?></span>
  </td>
  <td><?= date("d M Y, h:i A", strtotime($p['created_at'])) ?></td>
    <td>
    <a class="btn green" href="verify_payment_admin.php?id=<?= $p['order_id'] ?>&action=verified">Verify</a>
    <a class="btn red" href="verify_payment_admin.php?id=<?= $p['order_id'] ?>&action=rejected">Reject</a>
  </td>
  </tr>
  <?php endwhile; ?>
  </table>
   </div>
  <!-- ===== REFUND TAB ===== -->
    <div id="tab-refunds" style="display:none;" data-autorefresh="true">
      <table>
      <?php if($frauds->num_rows > 0): ?>
      <div class="section">
      <h3>🚨 Fraud Alerts</h3>

      <?php while($f=$frauds->fetch_assoc()): ?>
      <div class="alert">
      ⚠ Buyer ID <?= $f['buyer_id'] ?> requested multiple refunds
      </div>
      <?php endwhile; ?>
      </div>
      <?php endif; ?>
      </div>
      <tr>
      <th>Order ID</th><th>Buyer</th><th>Amount</th><th>Requested At</th><th>Action</th>
      </tr>
      <?php while($r = $refunds->fetch_assoc()): ?>
      <tr class="pending-row">
      <td>#<?= $r['order_id'] ?></td>
      <td><?= htmlspecialchars($r['name']) ?><br><?= htmlspecialchars($r['email']) ?></td>
      <td>₹<?= number_format($r['amount']) ?></td>
      <td><?= date("d M Y, h:i A", strtotime($r['created_at'])) ?></td>
      <td>
      <a class="btn green" href="refund_action.php?id=<?= $r['id'] ?>&action=completed">Mark Refunded</a>
      </td>
      </tr>
      <?php endwhile; ?>
      </table>
    </div>
     <!-- ===== ORDER MANAGEMENT ===== -->
    <div id="tab-order" style="display:none;" data-autorefresh="true">
      <h3>📦 Recent Orders</h3>
      <table>
     <tr><th>ID</th><th>Car</th><th>Total Price</th><th>Advance</th><th>Remaining</th><th>Method</th><th>Status</th><th>Date</th></tr>
      <?php while($o=$orders->fetch_assoc()): ?>
      <tr>
      <td>#<?= $o['id'] ?></td>
      <td><?= htmlspecialchars($o['title']) ?></td>
      <td>₹<?= number_format($o['price']) ?></td>

      <td>
      <?php if($o['advance_amount'] > 0): ?>
        ₹<?= number_format($o['advance_amount']) ?>
      <?php else: ?>
        —
      <?php endif; ?>
      </td>

      <td>
      <?php if($o['remaining_amount'] > 0): ?>
        ₹<?= number_format($o['remaining_amount']) ?>
      <?php else: ?>
        —
      <?php endif; ?>
      </td>
      <td>
      <?= strtoupper($o['payment_method']) ?>
      </td>
      <td>
      <?php
      $status = $o['status'];

      if($status=='advance_pending'){
          echo "<span class='status pending'>Advance Pending</span>";
      }
      elseif($status=='advance_paid'){
          echo "<span class='status verified'>Advance Paid</span>";
      }
      elseif($status=='payment_pending'){
          echo "<span class='status pending'>Payment Pending</span>";
      }
      elseif($status=='delivered'){
          echo "<span class='status verified'>Delivered</span>";
      }
      elseif($status=='cancelled'){
          echo "<span class='status rejected'>Cancelled</span>";
      }
      ?>
      </td>
      <td><?= date("d M Y",strtotime($o['created_at'])) ?></td>
      </tr>
      <?php endwhile; ?>
      </table>
    </div>
</div>
<script>
// TAB SWITCHING WITH MEMORY
document.querySelectorAll('.tabbtn').forEach(btn => {
  btn.onclick = function(){

    // Remove active class from all
    document.querySelectorAll('.tabbtn').forEach(b => b.classList.remove('active'));

    // Add active class to clicked
    btn.classList.add('active');

    // Hide all tabs
    document.getElementById('tab-sellers').style.display = 'none';
    document.getElementById('tab-payments').style.display = 'none';
    document.getElementById('tab-refunds').style.display = 'none';
    document.getElementById('tab-order').style.display = 'none';

    // Show selected tab
    document.getElementById(btn.dataset.tab).style.display = 'block';

    // SAVE ACTIVE TAB IN BROWSER
    localStorage.setItem("activeAdminTab", btn.dataset.tab);
  }
});


// ON PAGE LOAD – RESTORE LAST TAB
window.onload = function(){

    let lastTab = localStorage.getItem("activeAdminTab");

    if(lastTab){

        // Hide all first
        document.getElementById('tab-sellers').style.display = 'none';
        document.getElementById('tab-payments').style.display = 'none';
        document.getElementById('tab-refunds').style.display = 'none';
        document.getElementById('tab-order').style.display = 'none';

        // Remove active from all buttons
        document.querySelectorAll('.tabbtn').forEach(b => b.classList.remove('active'));

        // Show saved tab
        document.getElementById(lastTab).style.display = 'block';

        // Activate correct button
        document.querySelector(`button[data-tab='${lastTab}']`).classList.add('active');
    }
}


// SMART AUTO REFRESH SYSTEM
function autoRefresh(){

    // Random delay between 15 and 25 seconds
    let delay = Math.floor(Math.random() * 1000) + 1500;

    setTimeout(() => {

        // Reload only if payments tab is visible
        let paymentTab = document.getElementById('tab-payments');

        if(paymentTab.style.display === 'block'){
            location.reload();
        }

        // Call again recursively
        autoRefresh();

    }, delay);
}

// Start auto refresh loop
autoRefresh();

</script>


</body>
</html>



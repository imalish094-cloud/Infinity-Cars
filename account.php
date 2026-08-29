<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* ================= FETCH USER ================= */
$stmt = $conn->prepare("
    SELECT id, name, email, phone, gender, street, locality, pincode 
    FROM users WHERE id = ?
");
if(!$stmt){
    die("SQL Error (User Query): " . $conn->error);
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($id, $name, $email, $phone, $gender, $street, $locality, $pincode);
$stmt->fetch();
$stmt->close();

if(!$id){
    session_destroy();
    header("Location: index.php");
    exit;
}

$user = [
  'id' => $id,
  'name' => $name,
  'email' => $email,
  'phone' => $phone,
  'gender' => $gender,
  'street' => $street,
  'locality' => $locality,
  'pincode' => $pincode
];


/* ================= FETCH SELLER ================= */
$seller = null;

$sellerStmt = $conn->prepare("SELECT * FROM seller_details WHERE user_id = ?");
if(!$sellerStmt){
   die("SQL Error (Seller Query): " . $conn->error);
}

$sellerStmt->bind_param("i", $user_id);
$sellerStmt->execute();
$resultSeller = $sellerStmt->get_result();
if($resultSeller && $resultSeller->num_rows > 0){
    $seller = $resultSeller->fetch_assoc();
}
$sellerStmt->close();


/* ================= FETCH ORDERS ================= */
$orderStmt = $conn->prepare("
SELECT 
o.id AS order_id,
o.created_at,
o.price,
o.status,
o.tracking_status,
o.process_date,
o.delivery_date,
c.title,
sd.seller_name,
sd.city,
sd.state,
u.phone AS seller_phone
FROM orders o
JOIN cars c ON o.car_id = c.id
JOIN seller_details sd ON o.seller_id = sd.user_id
JOIN users u ON o.seller_id = u.id
WHERE o.buyer_id = ?
ORDER BY o.created_at DESC
");

if(!$orderStmt){
   die("SQL Error (Orders Query): " . $conn->error);
}

$orderStmt->bind_param("i", $user_id);
$orderStmt->execute();
$orders = $orderStmt->get_result();
$orderStmt->close();
?>
<!DOCTYPE html>
<html>
<head>
<title>My Account</title>
<link rel="stylesheet" href="account.css">
<link rel="icon" href="favicon.ico">
</head>

<body>

<?php if(isset($_SESSION['flash_error'])): ?>
<script>
alert("<?php echo $_SESSION['flash_error']; ?>");
</script>
<?php unset($_SESSION['flash_error']); endif; ?>

<div class="app">

  <!-- PROFILE CARD -->
  <aside class="profile-card">
    <div class="avatar">
      <?php echo strtoupper(substr($user['name'],0,1)); ?>
    </div>

    <h2><?php echo htmlspecialchars($user['name']); ?></h2>
    <p class="email"><?php echo $user['email']; ?></p>

    <!-- NAVIGATION -->
    <div class="nav">
      <button class="active" data-tab="overview">Overview</button>
      <button data-tab="orders">Orders</button>
      <button data-tab="notifications">Notifications</button>
      <?php if(!$seller): ?>
        <button data-tab="becomeSeller">Become Seller</button>
      <?php endif; ?>

      <?php if($seller): ?>
        <button data-tab="seller">Seller Profile</button>
      <?php endif; ?>

      <button data-tab="settings">Settings</button>
    </div>

    <a class="logout" href="logout.php">Logout</a>
  </aside>


  <!-- CONTENT -->
  <main class="content">

    <!-- OVERVIEW -->
    <section id="overview" class="tab">
      <h1>Account Overview</h1>
      <div class="info-grid">
        <div class="info">
          <span>Phone</span>
          <p><?php echo $user['phone']; ?></p>
        </div>

        <div class="info">
          <span>Gender</span>
          <p><?php echo $user['gender']; ?></p>
        </div>

        <div class="info full">
          <span>Street</span>
          <p><?php echo $user['street']; ?></p>
        </div>

        <div class="info full">
          <span>Locality</span>
          <p><?php echo $user['locality']; ?></p>
        </div>

        <div class="info">
          <span>Pincode</span>
          <p><?php echo $user['pincode']; ?></p>
        </div>
      </div>
    </section>


    <!-- ORDERS -->
    <section id="orders" class="tab">
      <h1>Order History</h1>

      <?php if (mysqli_num_rows($orders) > 0): ?>
        <div class="timeline">
        <?php while($o = mysqli_fetch_assoc($orders)): ?>
      <div class="order-card">
        <div class="order-top">
        <h3><?php echo htmlspecialchars($o['title']); ?></h3>
      <?php
          $statusRaw = strtolower(trim($o['tracking_status'] ?? ''));
          // fallback if tracking empty
          if(empty($statusRaw)){
              $statusRaw = strtolower($o['status']);
          }
          $displayStatus = "Pending";
          $statusClass   = "pending";
          /* ===== USER FRIENDLY STATUS ===== */
          if($o['status'] === "cancelled"){
              $displayStatus = "Order Cancelled";
              $statusClass   = "rejected";
          }
          elseif(strpos($statusRaw, "payment verified") !== false){
              $displayStatus = "Waiting for Seller Approval";
              $statusClass   = "review";
          }
          elseif(strpos($statusRaw, "seller approved") !== false){
              $displayStatus = "Deal Date Pending";
              $statusClass   = "accepted";
          }
          elseif($statusRaw === "shipped"){
              $displayStatus = "Out for Delivery";
              $statusClass   = "out";
          }
          elseif($statusRaw === "delivered"){
              $displayStatus = "Delivered";
              $statusClass   = "delivered";
          }
          elseif($o['status'] === "processing"){
              $displayStatus = "Order Accepted";
              $statusClass   = "accepted";
          }
          elseif($o['status'] === "payment_verified"){
              $displayStatus = "Payment Verified";
              $statusClass   = "review";
          }
          elseif(
            $o['status'] === "refunded" ||
            strtolower($o['tracking_status']) === "refunded"
          ){
              $displayStatus = "Refunded";
              $statusClass   = "refunded";
          }
          ?>
      <span class="status <?= $statusClass ?>">
          <span class="status-icon">
              <?php
              switch($statusClass){
                  case 'review': echo '⏳'; break;
                  case 'accepted': echo '✔'; break;
                  case 'out': echo '🚚'; break;
                  case 'delivered': echo '🎉'; break;
                  case 'rejected': echo '❌'; break;
                  case 'refunded': echo '↩'; break;
                  default: echo '•';
              }
              ?>
          </span>
          <?= $displayStatus; ?>
      </span>

        </div>
        <div class="order-body">
          <div>
            <p class="price">₹<?php echo number_format($o['price']); ?></p>
            <p style="margin-top:6px;font-size:14px;">
              🧑 Seller: <b><?php echo htmlspecialchars($o['seller_name']); ?></b>
            </p>
          <div style="margin-top:10px;font-size:14px;">
            <?php if(!empty($o['process_date'])): ?>
              <p>📦 Processing Date: 
                <b><?php echo date("d M Y", strtotime($o['process_date'])); ?></b>
              </p>
            <?php endif; ?>
            <?php if(!empty($o['delivery_date'])): ?>
              <p>🚚 Expected Delivery: 
                <b><?php echo date("d M Y", strtotime($o['delivery_date'])); ?></b>
              </p>
            <?php endif; ?>
            <?php
              $isShipped =
                  strtolower($o['status']) === 'shipped' ||
                  strtolower(trim($o['tracking_status'])) === 'shipped';
              ?>

              <?php if($isShipped): ?>
              <form action="mark_delivered.php" method="POST">
                <input type="hidden" name="order_id" value="<?= $o['order_id'] ?>">
                <button class="delivered-btn">Mark as Delivered</button>
              </form>
            <?php endif; ?>
            <?php
            $isDelivered =
                strtolower($o['status']) === 'delivered' ||
                strtolower(trim($o['tracking_status'])) === 'delivered';

            /* Check if review already exists */
            $reviewCheck = $conn->query("
                SELECT id
                FROM reviews
                WHERE order_id = '".$o['order_id']."'
                AND buyer_id = '".$user_id."'
                LIMIT 1
            ");

            $alreadyReviewed = ($reviewCheck && $reviewCheck->num_rows > 0);
            ?>

            <?php if($isDelivered && !$alreadyReviewed): ?>
            <a href="review.php?order_id=<?= $o['order_id'] ?>" class="review-btn">
            ⭐ Leave Review
            </a>
            <?php elseif($isDelivered && $alreadyReviewed): ?>
            <span style="color:green;font-weight:bold;">
            ✅ Review Submitted
            </span>
            <?php endif; ?>
          </div>


          <?php
            // check if payment refunded
            $pay = $conn->query("
              SELECT status, refund_reference
              FROM payments
              WHERE order_id='".$o['order_id']."'
            ")->fetch_assoc();
            if($pay && $pay['status'] == 'refunded'):
            ?>
              <div class="refund-box">
                ❌ Order Cancelled – Money Returned<br>
                Reference ID: <b><?php echo $pay['refund_reference']; ?></b>
              </div>
          <?php endif; ?>
        </div>
          <div class="date-box">
            <span class="date-day">
              <?php echo date("d", strtotime($o['created_at'])); ?>
            </span>
            <span class="date-month">
              <?php echo date("M Y", strtotime($o['created_at'])); ?>
            </span>
            <span class="date-time">
              <?php echo date("h:i A", strtotime($o['created_at'])); ?>
            </span>
          </div>
        </div>
      </div>

        <?php endwhile; ?>
        </div>
      <?php else: ?>
        <p class="muted">No orders yet.</p>
      <?php endif; ?>
    </section>


    <!-- BECOME SELLER -->
    <?php if(!$seller): ?>
    <section id="becomeSeller" class="tab">
      <h1>Become a Seller</h1>

      <form action="save-seller-details.php" method="POST" class="settings-form">
        <input type="text" name="seller_name" placeholder="Full Name" required>
        <input type="text" name="aadhaar" placeholder="Aadhaar Number" required>
        <input type="text" name="city" placeholder="City" required>
        <input type="text" name="state" placeholder="State" required>
        <button type="submit">Submit Seller Details</button>
      </form>

      <p class="muted">Aadhaar once submitted cannot be changed.</p>
    </section>
    <?php endif; ?>


    <!-- SELLER PROFILE -->
    <?php if($seller): ?>
    <section id="seller" class="tab">
      <h1>Seller Profile</h1>

      <div class="info-grid">
        <div class="info grid-1">
          <span>Aadhaar</span>
          <p><?= str_repeat("X",8).substr($seller['aadhaar'],-4); ?></p>
          <small class="muted">Locked</small>
        </div>

        <div class="info grid-1">
          <span>Verification</span>
          <?php
            $color = '#ffaa00'; // pending
            if($seller['verification_status'] == 'verified') $color = '#00ff88';
            if($seller['verification_status'] == 'rejected') $color = '#ff4444';
          ?>
            <p style="color:<?= $color ?>">
            <?= ucfirst($seller['verification_status']); ?>
            </p>
        </div>
      </div>

      <form action="update-seller.php" method="POST" class="settings-form">
        <input type="text" name="seller_name" placeholder="Seller Display Name" value="<?= htmlspecialchars($seller['seller_name']); ?>" required>
        <input type="text" name="city" placeholder="city" value="<?= htmlspecialchars($seller['city']); ?>" required>
        <input type="text" name="state" placeholder="State" value="<?= htmlspecialchars($seller['state']); ?>" required>
        <button type="submit">Update Seller Details</button>
      </form>

      <br>
    </section>
    <?php endif; ?>


    <!-- SETTINGS -->
    <section id="settings" class="tab">
      <h1>Edit Profile</h1>
      <form action="update_account.php" method="POST" class="settings-form">
        <input type="text" name="name"  placeholder="Full Name" value="<?php echo $user['name']; ?>" required>
        <input type="text" name="phone" placeholder="Phone" value="<?php echo $user['phone']; ?>" required>

        <div class="gender-toggle">
          <input type="radio" name="gender" id="male" value="Male" <?php if($user['gender']=="Male") echo "checked"; ?>>
          <label for="male">Male</label>

          <input type="radio" name="gender" id="female" value="Female" <?php if($user['gender']=="Female") echo "checked"; ?>>
          <label for="female">Female</label>
        </div>

        <input type="text" name="street" placeholder="Street" value="<?php echo $user['street']; ?>" required>
        <input type="text" name="locality" placeholder="Locality" value="<?php echo $user['locality']; ?>" required>
        <input type="text" name="pincode" placeholder="Pincode" value="<?php echo $user['pincode']; ?>" required>
        <button type="submit">Save Changes</button>
      </form>

      <h2>Change Password</h2>
      <form action="change_password.php" method="POST" class="settings-form">
        <input type="password" name="current_password" placeholder="Current Password" required>
        <input type="password" name="new_password" placeholder="New Password" required>
        <input type="password" name="confirm_password" placeholder="Confirm New Password" required>
        <button type="submit">Update Password</button>
      </form>

      <div class="danger-zone">
        <h2>Danger Zone</h2>
        <p>Deleting your account will permanently remove all your data.</p>
        <button id="deleteAccountBtn" class="delete-btn">Delete My Account</button>
      </div>
    </section>

    <!-- notifications tab -->
    <section id="notifications" class="tab">
        <h1>Notifications</h1>
          <?php
            // delete old seen notifications (20+ days)
            $conn->query("
              DELETE FROM buyer_notifications
              WHERE buyer_id = '$user_id'
              AND seen = 1
              AND created_at < NOW() - INTERVAL 20 DAY
            ");
           
            // mark notifications as seen
            $conn->query("
              UPDATE buyer_notifications
              SET seen = 1
              WHERE buyer_id = '$user_id'
            ");

            // fetch notifications
            $notes = $conn->query("
              SELECT * FROM buyer_notifications
              WHERE buyer_id='$user_id'
              ORDER BY created_at DESC
            ");
          if($notes->num_rows > 0):
            while($n = $notes->fetch_assoc()):

            $msg = strtolower($n['message']);

            $type="info";
            $icon="🔔";

            if(strpos($msg,"refund")!==false){
              $type="refund"; $icon="💰";
            }
            elseif(strpos($msg,"delivered")!==false){
              $type="success"; $icon="🎉";
            }
            elseif(strpos($msg,"cancel")!==false){
              $type="danger"; $icon="❌";
            }
          ?>
          <div class="notification-card <?= $type ?>">
              <div class="note-icon"><?= $icon ?></div>

              <div class="note-content">
                  <p><?= nl2br(htmlspecialchars($n['message'])) ?></p>
                  <span class="note-time">
                      <?= date("d M Y • h:i A", strtotime($n['created_at'])) ?>
                  </span>
              </div>
          </div>
          <?php endwhile; else: ?>
          <p class="muted">No notifications</p>
          <?php endif; ?>
        
    </section>
  </main>
</div>


<!-- ✅ WORKING SCRIPT -->
<script>
document.addEventListener("DOMContentLoaded", () => {

 function showTab(id){
   document.querySelectorAll(".tab").forEach(t=>t.style.display="none");
   const tab = document.getElementById(id);
   if(tab) tab.style.display="block";
 }

 // Default tab
 const urlTab = new URLSearchParams(window.location.search).get("tab");
 showTab(urlTab ? urlTab : "overview");

 // Tab buttons
 document.querySelectorAll("[data-tab]").forEach(btn=>{
   btn.addEventListener("click", ()=>{
     showTab(btn.dataset.tab);
     document.querySelectorAll(".nav button").forEach(b=>b.classList.remove("active"));
     btn.classList.add("active");
   });
 });

 // Delete confirmation
 const delBtn = document.getElementById("deleteAccountBtn");
 if(delBtn){
   delBtn.addEventListener("click", ()=>{
     if(confirm("Are you sure? This action cannot be undone!")){
       window.location.href="delete_account.php";
     }
   });
 }

});
</script>

</body>
</html>


<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])) die("Login required");

if(!isset($_GET['order_id'])){
   die("Order ID missing");
}

$order_id = (int)$_GET['order_id'];

/* ===== AUTO RELEASE EXPIRED BOOKINGS ===== */
$conn->query("
UPDATE cars c
JOIN orders o ON c.id = o.car_id
SET c.status='active', o.status='cancelled'
WHERE o.status IN ('payment_pending','advance_pending')
AND o.payment_expires_at IS NOT NULL
AND o.payment_expires_at < NOW()
");

/* ===== FETCH ORDER ===== */
$order = $conn->query("
SELECT o.*, c.title 
FROM orders o
JOIN cars c ON o.car_id = c.id
WHERE o.id='$order_id' AND o.buyer_id='{$_SESSION['user_id']}'
")->fetch_assoc();

if(!$order) die("Order not found");

/* ✅ STOP IF EXPIRED */
if($order['status'] == 'cancelled'){
    die("⏰ Payment time expired. Please book again.");
}

/* ===== DETERMINE PAYABLE AMOUNT ===== */

if($order['payment_method'] === 'cod'){

    if($order['status'] === 'advance_pending'){
        $payable_amount = $order['advance_amount'];
        $payment_note = "Booking advance payment";
    }
    elseif($order['status'] === 'advance_paid'){
        $payable_amount = $order['remaining_amount'];
        $payment_note = "Remaining payment after inspection";
    }
    else{
        $payable_amount = $order['price'];
        $payment_note = "Payment";
    }

}else{
    // full payment
    $payable_amount = $order['price'];
    $payment_note = "Full payment";
}

?>
<!DOCTYPE html>
<html>
<head>
<title>Complete Payment</title>
<link rel="icon" href="favicon.ico">
<meta charset="UTF-8">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

body{
    margin:0;
    font-family:Poppins, Arial;
    background:#050510;
    color:white;
    display:flex;
    align-items:center;
    justify-content:center;
    min-height:100vh;
}

/* CARD */
.card{
    width:520px;
    background:#0f172a;
    padding:35px;
    border-radius:18px;
    box-shadow:0 25px 60px rgba(0,0,0,0.6);
    text-align:center;
    border:1px solid rgba(255,255,255,0.05);
}

/* TITLE */
h1{
    color:#ff1a1a;
    margin-bottom:5px;
}

h2{
    margin-top:5px;
    margin-bottom:15px;
    font-weight:500;
}

/* PRICE */
.price{
    font-size:34px;
    color:#7dd3fc;
    font-weight:700;
    margin-bottom:6px;
}

/* NOTE */
.note{
    color:#facc15;
    margin-bottom:18px;
    font-size:14px;
    background:rgba(250,204,21,0.12);
    display:inline-block;
    padding:6px 14px;
    border-radius:8px;
}

.pay-info{
    margin:15px auto 10px;
    display:inline-flex;
    align-items:center;
    gap:8px;
    background:rgba(34,197,94,0.12);
    color:#22c55e;
    padding:8px 16px;
    border-radius:10px;
    font-size:14px;
    font-weight:600;
}

/* COD BREAKDOWN */
.cod-box{
    background:rgba(255,255,255,0.04);
    padding:14px;
    border-radius:12px;
    margin:18px 0;
    font-size:14px;
    text-align:left;
    border:1px solid rgba(255,255,255,0.06);
}

.cod-box div{
    display:flex;
    justify-content:space-between;
    padding:4px 0;
}

/* BANK DETAILS */
.bank{
    background:rgba(255,255,255,0.04);
    padding:15px;
    border-radius:12px;
    margin:18px 0;
    text-align:left;
    border:1px solid rgba(255,255,255,0.06);
    line-height:1.7;
    position: relative;
    left: 10px;
}

/* FORM */
label{
    display:block;
    margin-top:15px;
    font-size:14px;
}

label input{
    margin-right:6px;
}

/* BUTTON */
button{
    margin-top:20px;
    width:100%;
    padding:15px;
    border:none;
    border-radius:12px;
    background:linear-gradient(135deg,#2563eb,#1d4ed8);
    color:white;
    font-size:16px;
    cursor:pointer;
    font-weight:600;
    transition:.25s;
}

button:hover{
    transform:translateY(-2px);
    box-shadow:0 12px 25px rgba(37,99,235,0.4);
}

/* SECURITY */
.secure{
    margin-top:12px;
    color:#22c55e;
    font-size:14px;
}

/* ICONS */
.icons{
    margin-top:12px;
    font-size:22px;
    color:#9ca3af;
    display:flex;
    justify-content:center;
    gap:12px;
}

/* WAIT TEXT */
.wait{
    margin-top:15px;
    font-size:13px;
    color:#9ca3af;
}

.timer{
    font-weight:bold;
    color:#facc15;
}

/* INPUT */
input[type="text"]{
    background:#0b1221;
    color:white;
    border:1px solid #1e293b;
}

input[type="text"]:focus{
    outline:none;
    border-color:#2563eb;
}

</style>
</head>

<script>
window.addEventListener("beforeunload", function () {
    navigator.sendBeacon("cancel_order.php?order_id=<?= $order_id ?>");
});
</script>

<body>

<div class="card">

<h1>Complete Payment</h1>
<div class="price">₹<?= number_format($payable_amount) ?></div>

<div class="pay-info">
    <i class="fa-solid fa-circle-check"></i>
    <?= $payment_note ?>
</div>


<div class="bank">
    <b><i class="fa-solid fa-building-columns"></i> Pay to Admin Account</b><br><br>
    <i class="fa-solid fa-user"></i> Infinity Cars<br>
    <i class="fa-solid fa-hashtag"></i> 1234567890<br>
    <i class="fa-solid fa-code"></i> SBIN0001234
</div>

<form action="submit_payment.php" method="POST" onsubmit="return validateForm()">
  <input type="hidden" name="order_id" value="<?= $order_id ?>">

  <label>
    <input type="checkbox" id="paidCheck" onclick="toggleRefBox()" required>
    I have completed the payment
  </label>

  <div id="refBox" style="display:none;">
      <label>Transaction / Reference ID</label>
      <input 
          type="text" 
          name="reference_id" 
          id="reference_id"
          placeholder="Enter UPI / Bank Transaction ID"
          style="width:100%;padding:12px;border-radius:8px;border:none;margin-top:8px;"
      >
  </div>

  <button type="submit">
    <i class="fa-solid fa-check"></i> Submit Payment Confirmation
  </button>
</form>

<div class="secure">
  <i class="fa-solid fa-lock"></i> Secure Manual Verification
</div>

<div class="icons">
  <i class="fa-brands fa-google-pay"></i>
  <i class="fa-brands fa-cc-visa"></i>
  <i class="fa-brands fa-cc-mastercard"></i>
  <i class="fa-solid fa-university"></i>
</div>

<div class="wait">
Admin will verify your payment.<br>
Checking status in <span class="timer" id="counter">3m 59s</span>
</div>

</div>

<script>
function toggleRefBox(){
    let check = document.getElementById("paidCheck");
    let box = document.getElementById("refBox");

    if(check.checked){
        box.style.display = "block";
        document.getElementById("reference_id").setAttribute("required","required");
    }else{
        box.style.display = "none";
        document.getElementById("reference_id").removeAttribute("required");
    }
}

function validateForm(){
    let check = document.getElementById("paidCheck");
    let ref = document.getElementById("reference_id");

    if(check.checked && ref.value.trim() == ""){
        alert("Please enter Payment Reference ID");
        return false;
    }
    return true;
}

// countdown timer
let minutes = 3;
let seconds = 59;

setInterval(() => {
    if (seconds == 0) {
        if (minutes == 0) {
            location.reload();
            return;
        } else {
            minutes--;
            seconds = 59;
        }
    } else {
        seconds--;
    }

    document.getElementById("counter").innerText =
        minutes + "m " + seconds + "s";

}, 1000);
</script>

</body>
</html>

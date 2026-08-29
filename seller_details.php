<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'db.php';

/* Must be logged in */
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    acknowledging: exit;
}

$user_id = $_SESSION['user_id'];

/* Fetch seller details if exists */
$stmt = $conn->prepare("SELECT * FROM seller_details WHERE user_id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$seller = $stmt->get_result()->fetch_assoc();

/* If already seller AND data exists → go dashboard */
if (isset($_SESSION['role']) && $_SESSION['role']==='seller' && $seller) {

    // Only go to dashboard if seller is VERIFIED
    if ($seller['verification_status'] === 'verified') {
        header("Location: seller-dashboard.php");
        exit;
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Become a Seller</title>
<style>
*{box-sizing:border-box;font-family:Poppins,sans-serif;}
body{
    margin:0;
    min-height:100vh;
    background:linear-gradient(135deg,#0b0b0b,#141414);
    display:flex;
    align-items:center;
    justify-content:center;
    color:#fff;
}
.seller-card{
    width:100%;
    max-width:460px;
    background:#111;
    border-radius:16px;
    padding:35px;
    box-shadow:0 0 25px rgba(255,0,0,0.18);
    border:1px solid rgba(255,0,0,0.25);
}
.seller-card h2{
    text-align:center;
    color:#ff1a1a;
    margin-bottom:8px;
}
.seller-card p{
    text-align:center;
    font-size:13px;
    color:#aaa;
    margin-bottom:25px;
}
.seller-card input,
.seller-card textarea{
    width:100%;
    background:#1a1a1a;
    border:1px solid #2a2a2a;
    border-radius:10px;
    padding:12px 14px;
    margin-bottom:14px;
    color:#fff;
    font-size:14px;
    outline:none;
}
.seller-card input:focus,
.seller-card textarea:focus{
    border-color:#ff1a1a;
    box-shadow:0 0 8px rgba(255,26,26,0.4);
}
.seller-card textarea{resize:none;min-height:90px;}
.seller-card button{
    width:100%;
    background:linear-gradient(135deg,#ff1a1a,#c90000);
    border:none;
    border-radius:12px;
    padding:14px;
    font-size:15px;
    font-weight:600;
    color:#fff;
    cursor:pointer;
}
.note{
    text-align:center;
    font-size:12px;
    color:#888;
    margin-top:15px;
}
</style>
</head>
<body>

<div class="seller-card">
    <h2>Become a Seller</h2>
    <p>Enter your details to activate seller account</p>

    <form action="save-seller-details.php" method="POST">

        <input type="text" name="seller_name" placeholder="Full Name"
        value="<?php echo $seller['seller_name'] ?? ''; ?>" required>

        <input type="text" name="aadhaar" placeholder="Aadhaar Number"
        value="<?php echo $seller['aadhaar'] ?? ''; ?>" required>

        <input type="text" name="city" placeholder="City"
        value="<?php echo $seller['city'] ?? ''; ?>" required>

        <input type="text" name="state" placeholder="State"
        value="<?php echo $seller['state'] ?? ''; ?>" required>

        <button type="submit">
            <?php echo $seller ? "Update Details" : "Save & Continue"; ?>
        </button>
    </form>

    <?php if($seller): ?>
    <div class="note">
        Verification Status: 
        <b><?php echo ucfirst($seller['verification_status']); ?></b>
    </div>
    <?php else: ?>
    <div class="note">
        Your details are secure. Verification will be pending until approved.
    </div>
    <?php endif; ?>
</div>

</body>
</html>

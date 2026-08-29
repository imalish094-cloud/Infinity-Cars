<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'db.php';

$isSellerLogged = false;
$hasSellerProfile = false;
$isSellerVerified = false;

if (isset($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];

    // Fetch role from database
    $role = '';
    $stmt = $conn->prepare("SELECT role FROM users WHERE id=?");
    $stmt->bind_param("i", $uid);
    $stmt->execute();
    $stmt->bind_result($role);
    $stmt->fetch();
    $stmt->close();

    if ($role === 'seller') {
        $isSellerLogged = true;

        // Check seller profile existence and verification status
        $check = $conn->prepare("SELECT verification_status FROM seller_details WHERE user_id=?");
        $check->bind_param("i", $uid);
        $check->execute();
        $res = $check->get_result();

        if ($row = $res->fetch_assoc()) {
            $hasSellerProfile = true;

            if ($row['verification_status'] === 'verified') {
                $isSellerVerified = true;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Navbar</title>
<link rel="stylesheet" href="navbar.css">
<link rel="icon" href="favicon.ico">
</head>
<body>

<div class="navbar">
    <!-- Logo -->
    <div class="logo">
        <img src="images/logone12.png" alt="Car Logo" style="height= 12px" >
    </div>

    <!-- Nav Links -->
    <nav class="nav-links">
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="collection.php">Collections</a></li>
            <li><a href="about.php">About Us</a></li>
            <li><a href="contact.php">Contact</a></li>

            <!-- Seller Button Logic -->
        <?php if(isset($_SESSION['user_id'])): ?>
            <?php if($isSellerLogged && $hasSellerProfile && $isSellerVerified): ?>
                <li>
                    <a href="seller-dashboard.php" class="seller-btn">
                        Seller Dashboard
                    </a>
                </li>
            <?php elseif($isSellerLogged && !$hasSellerProfile): ?>
                <li>
                    <a href="seller_details.php" class="seller-btn become">
                        Complete Seller Profile
                    </a>
                </li>
            <?php elseif(!$isSellerLogged): ?>
                <li>
                    <a href="seller-auth.php" class="seller-btn become">
                        Become Seller
                    </a>
                </li>
            <?php endif; ?>
        <?php endif; ?>
        </ul>
    </nav>

    <!-- Right Actions -->
    <div class="nav-actions">
        <?php if (isset($_SESSION['user_id'])): ?>
            <div class="account-btn">
                <a href="account.php"><i class="fa fa-user-circle"></i></a>
                <span class="account-name">
                    <?= htmlspecialchars($_SESSION['user_name']) ?>
                </span>
            </div>
            <div class="cart-btn">
                <a href="logout.php">Logout</a>
            </div>
        <?php else: ?>
            <div class="cart-btn">
            <a href="main.php">Login/Register</a>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>

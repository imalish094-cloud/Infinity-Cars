<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$seller_name = trim($_POST['seller_name'] ?? '');
$aadhaar     = trim($_POST['aadhaar'] ?? '');
$city        = trim($_POST['city'] ?? '');
$state       = trim($_POST['state'] ?? '');

if ($seller_name=='' || $aadhaar=='') {
    echo "<script>alert('Required fields missing'); window.history.back();</script>";
    exit;
}

// Check if seller already exists
$check = $conn->prepare("SELECT id FROM seller_details WHERE user_id=?");
$check->bind_param("i", $user_id);
$check->execute();
$res = $check->get_result();

if ($res->num_rows > 0) {
   // UPDATE
$stmt = $conn->prepare("
    UPDATE seller_details
    SET seller_name=?, aadhaar=?, city=?, state=?
    WHERE user_id=?
");

if(!$stmt){
    die("SQL Error: " . $conn->error);
}

$stmt->bind_param("ssssi", $seller_name, $aadhaar, $city, $state, $user_id);

} else {
    // INSERT
    $stmt = $conn->prepare("
        INSERT INTO seller_details
        (user_id, seller_name, aadhaar, city, state, verification_status)
        VALUES (?, ?, ?, ?, ?, 'pending')
    ");

    if(!$stmt){
        die("SQL Error: " . $conn->error);
    }

    $stmt->bind_param("issss", $user_id, $seller_name, $aadhaar, $city, $state);

}

$stmt->execute();

// Mark user as seller
$conn->query("UPDATE users SET role='seller' WHERE id=$user_id");
$_SESSION['role'] = 'seller';

// Redirect to seller dashboard
header("Location: login.php");
exit;
?>

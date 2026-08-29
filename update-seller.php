<?php
session_start();
include 'db.php';

/* Must be logged in */
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* Collect & sanitize inputs safely */
$seller_name = trim($_POST['seller_name'] ?? '');
$city        = trim($_POST['city'] ?? '');
$state       = trim($_POST['state'] ?? '');

/* Validation */
if ($seller_name === '' || $city === '' || $state === '') {
    echo "<script>alert('All fields are required'); history.back();</script>";
    exit;
}

/* Ensure seller exists before updating */
$check = $conn->prepare("SELECT id FROM seller_details WHERE user_id=?");
$check->bind_param("i", $user_id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows === 0) {
    echo "<script>alert('Seller profile not found'); window.location='account.php';</script>";
    exit;
}

/* Update seller record */
$stmt = $conn->prepare("
    UPDATE seller_details 
    SET seller_name=?, city=?, state=? 
    WHERE user_id=?
");
$stmt->bind_param("sssi", $seller_name, $city, $state, $user_id);

if (!$stmt->execute()) {
    echo "Database Error: " . $stmt->error;
    exit;
}

/* Success → Return to Seller Tab */
header("Location: account.php?tab=seller");
exit;
?>

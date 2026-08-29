<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    die("Not logged in");
}

$id = (int)$_SESSION['user_id'];

$name      = $_POST['name'] ?? '';
$phone     = $_POST['phone'] ?? '';
$gender    = $_POST['gender'] ?? '';
$street    = $_POST['street'] ?? '';
$locality = $_POST['locality'] ?? '';
$pincode   = $_POST['pincode'] ?? '';

// Basic validation
if ($name=="" || $phone=="" || $gender=="" || $street=="" || $locality=="" || $pincode=="") {
    $_SESSION['flash_error'] = "Please fill all profile fields.";
    header("Location: account.php");
    exit;
}

$stmt = $conn->prepare("
    UPDATE users 
    SET name=?, phone=?, gender=?, street=?, locality=?, pincode=? 
    WHERE id=?
");

$stmt->bind_param("ssssssi", 
    $name, 
    $phone, 
    $gender, 
    $street, 
    $locality, 
    $pincode, 
    $id
);

if (!$stmt->execute()) {
    die("UPDATE FAILED: " . $stmt->error);
}

header("Location: account.php?updated=1");
exit;
?>

<?php
include "db.php";

$email    = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$confirm  = $_POST['confirm_password'] ?? '';

if (!$email || !$password || !$confirm) {
    die("Invalid request");
}

if ($password !== $confirm) {
    die("Passwords do not match");
}

$hash = password_hash($password, PASSWORD_DEFAULT);

$update = mysqli_prepare(
    $conn,
    "UPDATE users 
     SET password=?, reset_otp=NULL, otp_expiry=NULL 
     WHERE email=?"
);
mysqli_stmt_bind_param($update, "ss", $hash, $email);
mysqli_stmt_execute($update);

// redirect to login page after success
header("Location: login.php?reset=success");
exit;


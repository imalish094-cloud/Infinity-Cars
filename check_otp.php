<?php
include "db.php";
date_default_timezone_set('Asia/Kolkata');

$email = $_POST['email'] ?? '';
$otp   = trim((string)($_POST['otp'] ?? ''));

if (!$email || !$otp) {
    die("Invalid request");
}

$stmt = mysqli_prepare(
    $conn,
    "SELECT id 
     FROM users 
     WHERE email = ? 
       AND reset_otp = ? 
       AND otp_expiry >= NOW()"
);

mysqli_stmt_bind_param($stmt, "ss", $email, $otp);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 0) {
    die("❌ Invalid or expired OTP");
}

// ✅ OTP VALID
header("Location: reset_password.php?email=" . urlencode($email));
exit;

<?php
session_start();
include 'db.php';

if (!isset($_SESSION['verify_email']) || !isset($_SESSION['otp_type'])) {
    die("Resend OTP is only available for new unverified accounts.");
}


$email = $_SESSION['verify_email'];
$type  = $_SESSION['otp_type'];

// Reuse send_otp.php with correct type
echo "<form id='otpForm' action='send_otp.php' method='POST'>
        <input type='hidden' name='email' value='$email'>
        <input type='hidden' name='type' value='$type'>
    </form>

    <script>
        document.getElementById('otpForm').submit();
    </script>";

exit;
?>

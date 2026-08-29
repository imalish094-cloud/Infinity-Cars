<?php
session_start();
include 'db.php';

if (!isset($_SESSION['verify_email'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $otp = $_POST['otp'];
    $email = $_SESSION['verify_email'];
    $stmt = mysqli_prepare($conn, "SELECT otp, otp_expiry FROM users WHERE email=?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);

    if ($row) {

    $current_time = date("Y-m-d H:i:s");

    if ($current_time > $row['otp_expiry']) {
        echo "<script>alert('OTP Expired. Please resend OTP.');</script>";
        exit;
    }
    if ($row['otp'] == $otp) {

        mysqli_query($conn, "UPDATE users SET is_verified=1, otp=NULL, otp_expiry=NULL WHERE email='$email'");

        unset($_SESSION['verify_email']);

        // Check role of user after verification
        $user = mysqli_query($conn, "SELECT id, role FROM users WHERE email='$email'");
        $u = mysqli_fetch_assoc($user);

       
        $_SESSION['user_id'] = $u['id'];
        $_SESSION['role'] = $u['role'];

        if ($u['role'] === 'seller') {

            echo "<script>
                alert('OTP Verified! Please complete your seller profile.');
                window.location.href='seller_details.php';
            </script>";
            exit;

        } else {

            echo "<script>
                alert('Account Verified Successfully! Please Login.');
                window.location.href='main.php';
            </script>";
            exit;
        }
    }
    else {
        echo "<script>alert('Invalid OTP. Try Again');</script>";
    }
}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Verify OTP</title>
<link rel="stylesheet" href="auth.css">
</head>
<body>

<div class="blur-overlay">
<div class="auth-box">

    <h2>Verify Your Email</h2>

    <form method="POST">       
        <input type="hidden" name="email" value="<?= htmlspecialchars($email) ?>">
    <div class="otp-container">
            <input type="text" maxlength="1" class="otp-box" required>
            <input type="text" maxlength="1" class="otp-box" required>
            <input type="text" maxlength="1" class="otp-box" required>
            <input type="text" maxlength="1" class="otp-box" required>
            <input type="text" maxlength="1" class="otp-box" required>
            <input type="text" maxlength="1" class="otp-box" required>
        </div>
        <input type="hidden" name="otp" id="finalOTP">
        <button class="btn" type="submit">Verify OTP</button>
    </form>

    <!-- Resend OTP -->
    <div style="text-align:center; margin-top:10px;">
        <form action="resend_otp.php" method="POST" style="display:inline">
    <button type="submit" style="background:none;border:none;color:#243b55;cursor:pointer;">
        Resend OTP
    </button>
    </form>
    </div>

</div>
</div>

<script>
const inputs = document.querySelectorAll(".otp-box");
const finalOTP = document.getElementById("finalOTP");

inputs.forEach((input, index) => {

    input.addEventListener("input", (e) => {
        const value = e.target.value;

        if (!/^[0-9]$/.test(value)) {
            e.target.value = "";
            return;
        }

        if (index < inputs.length - 1) {
            inputs[index + 1].focus();
        }

        collectOTP();
    });

    input.addEventListener("keydown", (e) => {
        if (e.key === "Backspace" && !input.value && index > 0) {
            inputs[index - 1].focus();
        }
    });
});

function collectOTP() {
    let otp = "";
    inputs.forEach(i => otp += i.value);
    finalOTP.value = otp;
}
</script>
</body>
</html>

<?php
session_start();
include "db.php";

$email = $_GET['email'] ?? '';

// SECURITY: Ensure OTP was actually requested
if (!$email || !isset($_SESSION['verify_email']) || $_SESSION['verify_email'] !== $email) {
    die("Invalid access");
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $otp = trim($_POST['otp'] ?? '');

    if (!$otp) {
        $message = "Please enter OTP";
    } else {

        // Check OTP from database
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
            $message = "❌ Invalid or expired OTP";
        } else {

            // OTP VALID → redirect to reset password
            header("Location: reset_password.php?email=" . urlencode($email));
            exit;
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

    <h2>Verify OTP</h2>

    <?php if ($message): ?>
        <div class="error"><?= $message ?></div>
    <?php endif; ?>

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

inputs[0].focus();
</script>

</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
    <link rel="stylesheet" href="auth.css">
    <link rel="icon" href="favicon.ico">
</head>
<body>
<div class="blur-overlay">
<div class="auth-box">
    <h2>Forgot Password</h2>
    <form method="POST" action="send_otp.php">
    <input class="input" type="email" name="email" placeholder="Enter registered email" required>
    <input type="hidden" name="type" value="forgot">
    <button class="btn">Send OTP</button>
    </form>
    <div class="link">
        <a href="login.php">Back to Login</a>
    </div>
</div>
</div>
</body>
</html>

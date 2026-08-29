<?php
$email = $_GET['email'] ?? '';
if (!$email) {
    die("Invalid access");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <link rel="stylesheet" href="auth.css">
    <link rel="icon" href="favicon.ico">
</head>
<body>
<div class="blur-overlay">
<div class="auth-box">
    <h2>Reset Password</h2>

    <form method="POST" action="update_password.php">
        <input type="hidden" name="email" value="<?= htmlspecialchars($email) ?>">

        <input class="input" type="text" name="password" placeholder="New Password" required>
        <input class="input" type="text" name="confirm_password" placeholder="Confirm Password" required>

        <button class="btn">Update Password</button>
    </form>
</div>
</div>
</body>
</html>

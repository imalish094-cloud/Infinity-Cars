
<?php
include 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$name  = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$role = $_POST['role'] ?? 'buyer';

if ($name === '' || $email === '' || $password === '') {
    echo "<script>alert('Please fill all fields'); window.history.back();</script>";
    exit;
}

$check = mysqli_prepare($conn, "SELECT id, is_verified FROM users WHERE email = ?");
mysqli_stmt_bind_param($check, 's', $email);
mysqli_stmt_execute($check);
$res = mysqli_stmt_get_result($check);

if ($row = mysqli_fetch_assoc($res)) {

    // If account exists AND already verified
    if ($row['is_verified'] == 1) {
        echo "<script>alert('Email already registered. Please login.'); window.history.back();</script>";
        exit;
    }

    // If account exists BUT not verified → resend OTP instead of new signup
    $_SESSION['verify_email'] = $email;

    echo "<script>
        alert('Account already created but not verified. OTP sent again.');
    </script>";

    echo "<form id='otpForm' action='send_otp.php' method='POST'>
        <input type='hidden' name='email' value='$email'>
        <input type='hidden' name='type' value='signup'>
        </form>

        <script>
            document.getElementById('otpForm').submit();
        </script>";

    exit;
}


$hash = password_hash($password, PASSWORD_DEFAULT);

$otp = rand(100000, 999999);

$stmt = mysqli_prepare(
    $conn,
    "INSERT INTO users (name, email, password, role, otp, is_verified) 
     VALUES (?, ?, ?, ?, ?, 0)"
);

mysqli_stmt_bind_param($stmt, 'sssss', $name, $email, $hash, $role, $otp);

$ok = mysqli_stmt_execute($stmt);

if ($ok) {

    $_SESSION['verify_email'] = $email;
    $_SESSION['otp_type'] = "signup";

    echo "<form id='otpForm' action='send_otp.php' method='POST'>
            <input type='hidden' name='email' value='$email'>
            <input type='hidden' name='type' value='signup'>
        </form>

        <script>
            document.getElementById('otpForm').submit();
        </script>";

    exit;
}


echo "<script>alert('Database error. Try again later.'); window.history.back();</script>";
exit;
?>

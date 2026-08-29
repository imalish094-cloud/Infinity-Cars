
<?php
include 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    echo "<script>alert('Please fill all fields'); window.history.back();</script>";
    exit;
}

$stmt = mysqli_prepare($conn, 'SELECT id, password, name, role, is_verified FROM users WHERE email = ?');

if(!$stmt){
    die("SQL Error: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, 's', $email);

mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);

if ($row = mysqli_fetch_assoc($res)) {

    // 🔹 FIRST CHECK OTP VERIFICATION
    // If user is not verified BUT has no OTP saved (old account)
if ($row['is_verified'] == 0) {

    $checkOtp = mysqli_query($conn, "SELECT otp FROM users WHERE id=" . $row['id']);
    $otpRow = mysqli_fetch_assoc($checkOtp);

    // OLD ACCOUNT – NO OTP EXISTS
    if (empty($otpRow['otp'])) {

        // Auto mark as verified
        mysqli_query($conn, "UPDATE users SET is_verified=1 WHERE id=" . $row['id']);

    } else {

        // New account – must verify
        $_SESSION['verify_email'] = $email;
        $_SESSION['otp_type'] = "signup";

        echo "<script>
            alert('Please verify your account first. OTP sent to your email.');
            window.location.href='verify_otp_account.php';
        </script>";
        exit;
    }
}


    // 🔹 CHECK PASSWORD
    if (password_verify($password, $row['password'])) {

        $_SESSION['user_id'] = $row['id'];
        $_SESSION['user_name'] = $row['name'];
        $_SESSION['role'] = $row['role'];

        /* Redirect based on role */
        if($row['role'] === 'admin'){
            header("Location: admin_sellers.php");
        } 
        elseif($row['role'] === 'seller'){

            // Check seller details
            $checkSeller = mysqli_prepare($conn, "SELECT verification_status FROM seller_details WHERE user_id = ?");
            mysqli_stmt_bind_param($checkSeller, "i", $row['id']);
            mysqli_stmt_execute($checkSeller);
            $sellerRes = mysqli_stmt_get_result($checkSeller);

            if ($seller = mysqli_fetch_assoc($sellerRes)) {

                // If VERIFIED – allow dashboard
                if ($seller['verification_status'] === 'verified') {
                    header("Location: seller-dashboard.php");
                    exit;
                }

                // NOT VERIFIED – allow normal site access only
                echo "<script>
                    alert('Your seller account is not verified yet. You can still use the website as normal user.');
                </script>";

                header("Location: index.php");
                exit;

            } else {

                // Seller never filled details yet
                header("Location: seller_details.php");
                exit;
            }
        }
        else {
            header("Location: index.php");
        }
        exit;

    } else {
        echo "<script>alert('Incorrect Password'); window.history.back();</script>";
        exit;
    }

} else {
    echo "<script>alert('Email not found'); window.history.back();</script>";
    exit;
}
?>




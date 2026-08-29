<?php
session_start();
include_once 'db.php';
if (isset($require_login) && $require_login === true) {
    if (!isset($_SESSION['user_id'])) {
        header('Location: main.php');
        exit;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="form.css">
<link rel="icon" href="favicon.ico">
<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
<title>Infinity Cars</title>
</head>

<script>
document.addEventListener("DOMContentLoaded", function () {

    document.querySelectorAll(".toggle-password").forEach(icon => {

        icon.addEventListener("click", function () {
            const input = this.previousElementSibling;

            if (input.type === "password") {
                input.type = "text";
                this.classList.replace("bx-hide", "bx-show");
            } else {
                input.type = "password";
                this.classList.replace("bx-show", "bx-hide");
            }
        });

    });

});
</script>

<body>
  <div class="blur-overlay">
    <div class="container" id="container">
        <div class="form-container sign-up">
            <form action="signup.php" method="POST">
                <h1>Create Account</h1>
                <div class="social-icons">
                    <a href="#" class="icons"><i class='bx bxl-google'></i></a>
                    <a href="#" class="icons"><i class='bx bxl-facebook'></i></a>
                    <a href="#" class="icons"><i class='bx bxl-github'></i></a>
                    <a href="#" class="icons"><i class='bx bxl-linkedin'></i></a>
                </div>
                <span>Register with E-mail</span>
                <input type="text" name="name" placeholder="Name" required>
                <input type="email" name="email" placeholder="Enter E-mail" required>
                <div class="password-field">
                    <input type="password" name="password" placeholder="Enter Password" required>
                    <i class='bx bx-hide toggle-password'></i>
                </div> 
                 <!-- 🔹 ROLE TOGGLE -->
                <div class="role-toggle">
                    <label>
                        <input type="radio" name="role" value="buyer" checked>
                         Buyer
                    </label>
                        <label>
                        <input type="radio" name="role" value="seller">
                        Seller
                        </label>
                </div>
                <button type="submit">Sign Up</button>
            </form>
        </div>

        <div class="form-container sign-in">
            <form action="login.php" method="POST">
                <h1>Sign In</h1>
            <div class="social-icons">
                    <a href="#" class="icons"><i class='bx bxl-google'></i></a>
                    <a href="#" class="icons"><i class='bx bxl-facebook'></i></a>
                    <a href="#" class="icons"><i class='bx bxl-github'></i></a>
                    <a href="#" class="icons"><i class='bx bxl-linkedin'></i></a>
            </div>
                <span>Login With Email & Password</span>
                <input type="email" name="email" placeholder="Enter E-mail" required>
             <div class="password-field">
                <input type="password" name="password" placeholder="Enter Password" required>
                <i class='bx bx-hide toggle-password'></i>
             </div>

            <a href="forgot_password.php">Forget Password?</a>
            <button type="submit">Sign In</button>
            </form>
        </div>


     <div class="toggle-container">
        <div class="toggle">
            <div class="toggle-panel toggle-left">
                <h1>Infinity Cars</h1>
                <p>Already a rider? Log in to continue your journey.</p>
                <button class="hidden" id="login">Sign In</button>
            </div>
            <div class="toggle-panel toggle-right">
                <h1>Drive With Us</h1>
                <p>Register now and explore the world of performance & power.</p>
                <button class="hidden" id="register">Join Now</button>
            </div>
        </div>
     </div>
    </div>
  </div>
<script src="scriptt.js"></script>
</body>
</html>
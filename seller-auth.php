<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* 🔒 Must be logged in */
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

/* 🔐 Must be seller */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'seller') {
    header("Location: seller_details.php"); 
    exit;
}
?>

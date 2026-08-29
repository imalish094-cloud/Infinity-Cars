<?php
include 'db.php';
include 'seller-auth.php';

$id = intval($_GET['id']);
$status = $_GET['status'];

$allowed = ['confirmed','rejected','delivered'];
if(!in_array($status,$allowed)){
    header('Location: seller-dashboard.php');
    exit;
}

mysqli_query($conn,
"UPDATE orders SET status='$status' WHERE id=$id AND seller_id=".$_SESSION['user_id']);

header('Location: seller-dashboard.php');
exit;

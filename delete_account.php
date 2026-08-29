<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* ===== Fetch all cars of seller ===== */
$cars = $conn->query("SELECT images FROM cars WHERE seller_id='$user_id'");

if($cars){
    while($c = $cars->fetch_assoc()){

        if(!empty($c['images'])){

            $all = explode(",", $c['images']);

            foreach($all as $img){

                $imgPath = "uploads/" . trim($img);

                if(file_exists($imgPath)){
                    unlink($imgPath); // delete image file
                }
            }
        }
    }
}

/* ===== Delete cars posted by seller ===== */
$conn->query("DELETE FROM cars WHERE seller_id='$user_id'");

/* ===== Delete orders (both buyer & seller side) ===== */
$conn->query("DELETE FROM orders WHERE buyer_id='$user_id' OR seller_id='$user_id'");

/* ===== Delete seller details ===== */
$conn->query("DELETE FROM seller_details WHERE user_id='$user_id'");

/* ===== Finally delete user ===== */
$stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);

if ($stmt->execute()) {
    session_destroy();
    header("Location: index.php?account=deleted");
    exit;
} else {
    echo "Error deleting account.";
}
?>

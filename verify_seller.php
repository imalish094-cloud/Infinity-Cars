<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die("Access denied");
}

$id = intval($_GET['id']);
$action = $_GET['action'];

if(!in_array($action,['verified','rejected'])){
    die("Invalid action");
}

/* Update seller status */
$stmt = $conn->prepare("UPDATE seller_details SET verification_status=? WHERE id=?");
if(!$stmt){
    die("Prepare Error: " . $conn->error);
}
$stmt->bind_param("si", $action, $id);
if(!$stmt->execute()){
    die("Execute Error: " . $stmt->error);
}
echo "Updated rows: " . $stmt->affected_rows;


/* If verified → ensure user role seller */
if($action === 'verified'){
    $conn->query("
      UPDATE users 
      SET role='seller' 
      WHERE id = (SELECT user_id FROM seller_details WHERE id=$id)
    ");
}

header("Location: admin_sellers.php");
exit;
?>

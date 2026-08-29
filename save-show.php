<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$seller_id = $_SESSION['user_id'];

/* Collect form data */
$title       = trim($_POST['title']);
$category    = trim($_POST['category']);
$show_date   = $_POST['show_date'];
$show_time   = $_POST['show_time'];
$location    = trim($_POST['location']);
$price       = $_POST['price'];
$description = trim($_POST['description']);

/* Image upload */
$imageName = $_FILES['images']['name'];
$tmpName   = $_FILES['images']['tmp_name'];
$uploadPath = "uploads/" . time() . "_" . $imageName;
move_uploaded_file($tmpName, $uploadPath);

/* Insert show */
$stmt = $conn->prepare("
INSERT INTO shows 
(seller_id, title, category, show_date, show_time, location, price, description, images)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
 "isssssiss",
 $seller_id,
 $title,
 $category,
 $show_date,
 $show_time,
 $location,
 $price,
 $description,
 $uploadPath
);

$stmt->execute();

header("Location: main.php");
exit;
?>


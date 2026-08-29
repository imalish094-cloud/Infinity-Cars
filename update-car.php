<?php
session_start();
include 'db.php';

$id = $_POST['id'];

$title = $_POST['title'];
$brand = $_POST['brand'];
$year  = $_POST['year'];
$price = $_POST['price'];
$km    = $_POST['km'];
$fuel  = $_POST['fuel'];
$desc  = $_POST['description'];
$colors = $_POST['colors'];
$faults = $_POST['faults'];

$old_images = $_POST['old_images'] ?? [];

$uploaded = [];

if(!empty($_FILES['new_images']['name'][0])){

  for($i=0;$i<count($_FILES['new_images']['name']);$i++){

    $name = $_FILES['new_images']['name'][$i];
    $tmp  = $_FILES['new_images']['tmp_name'][$i];

    $ext = pathinfo($name, PATHINFO_EXTENSION);

    $new = time().rand(1000,9999).".".$ext;

    move_uploaded_file($tmp,"uploads/".$new);

    $uploaded[] = $new;
  }
}

// FINAL IMAGES = REORDERED OLD + NEW
$final_images = array_merge($old_images,$uploaded);

$images = implode(",",$final_images);


$conn->query("
UPDATE cars SET
title='$title',
brand='$brand',
year='$year',
price='$price',
km='$km',
fuel='$fuel',
description='$desc',
colors='$colors',
faults='$faults',
images='$images'
WHERE id='$id'
");

header("Location: seller-dashboard.php");
?>

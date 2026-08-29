<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    exit("Not logged in");
}

$seller_id = $_SESSION['user_id'];

$title = trim($_POST['title']);
$brand = trim($_POST['brand']);
$year  = intval($_POST['year']);
$price = intval($_POST['price']);
$km    = intval($_POST['km']);
$fuel  = trim($_POST['fuel']);
$desc  = trim($_POST['description']);

$colors = $_POST['colors'] ?? '';
$faults = $_POST['faults'] ?? '';

/* IMAGE UPLOAD */
$uploaded_files = $_FILES['images'];
$allowed = ['jpg','jpeg','png','webp'];
$uploaded_names = [];

if(count($uploaded_files['name']) > 4){
    die("Maximum 4 images allowed");
}

for($i=0; $i<count($uploaded_files['name']); $i++){

    if($uploaded_files['error'][$i] === 0){

        $fileName = $uploaded_files['name'][$i];
        $tmpName  = $uploaded_files['tmp_name'][$i];

        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if(!in_array($ext, $allowed)){
            die("Invalid file type");
        }

        $newName = time() . "_" . rand(1000,9999) . "." . $ext;

        move_uploaded_file($tmpName, "uploads/" . $newName);

        $uploaded_names[] = $newName;
    }
}

if(empty($uploaded_names)){
    die("At least one image required");
}

$images_string = implode(",", $uploaded_names);

$stmt = $conn->prepare("
INSERT INTO cars 
(seller_id, title, brand, year, price, km, fuel, description, colors, images, faults, status)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'active')
");

$stmt->bind_param("issiiisssss",
 $seller_id,
 $title,
 $brand,
 $year,
 $price,
 $km,
 $fuel,
 $desc,
 $colors,
 $images_string,
 $faults
);

if($stmt->execute()){
   echo "success";
} else {
   echo "DB Error";
}
?>

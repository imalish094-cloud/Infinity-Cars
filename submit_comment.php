<?php
include 'db.php';
session_start();

if(!isset($_SESSION['user_id'])){
    die("You must be logged in to comment");
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $car_id = (int)$_POST['car_id'];
    $comment = trim($_POST['comment']);

    if($comment == ""){
        die("Comment cannot be empty");
    }

    $uid = $_SESSION['user_id'];

    // Fetch name automatically from users table
    $user = $conn->query("SELECT name FROM users WHERE id='$uid'")->fetch_assoc();

    if(!$user){
        die("User not found");
    }

    $name = mysqli_real_escape_string($conn, $user['name']);
    $comment = mysqli_real_escape_string($conn, $comment);

    $sql = "INSERT INTO car_comments (car_id, name, comment) 
            VALUES ('$car_id', '$name', '$comment')";

    if($conn->query($sql)){
        header("Location: car_details.php?id=$car_id");
    } else {
        echo "Error: " . $conn->error;
    }

}
?>

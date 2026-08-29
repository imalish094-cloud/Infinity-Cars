<?php
include 'db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact.php');
    exit;
}
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');
if ($name === '' || $email === '' || $message === '') {
    echo "<script>alert('Please fill all fields'); window.history.back();</script>";
    exit;
}
$stmt = mysqli_prepare($conn, 'INSERT INTO messages (name, email, message, created_at) VALUES (?, ?, ?, NOW())');
mysqli_stmt_bind_param($stmt, 'sss', $name, $email, $message);
$ok = mysqli_stmt_execute($stmt);
if ($ok) {
    echo "<script>alert('Message sent'); window.location='contact.php';</script>";
} else {
    echo 'Database error: ' . mysqli_error($conn);
}
?>
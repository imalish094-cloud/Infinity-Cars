<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];

$current = $_POST['current_password'] ?? '';
$new     = $_POST['new_password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

if ($new !== $confirm) {
    header("Location: account.php?pwd=mismatch");
    exit;
}

/* fetch current password */
$stmt = $conn->prepare("SELECT password FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();

/* verify current password */
if (!password_verify($current, $result['password'])) {
    header("Location: account.php?pwd=wrong");
    exit;
}

/* update password */
$newHash = password_hash($new, PASSWORD_DEFAULT);

$update = $conn->prepare("UPDATE users SET password=? WHERE id=?");
$update->bind_param("si", $newHash, $user_id);
$update->execute();

header("Location: account.php?pwd=success");
exit;

<?php
session_start();
include 'config.php';

$email = trim($_POST['email']);
$new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

$stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
$stmt->bind_param("ss", $new_password, $email);
if ($stmt->execute()) {
    $conn->query("DELETE FROM password_resets WHERE email = '$email'");
    $_SESSION['login_error'] = "Password updated. Please login.";
} else {
    $_SESSION['login_error'] = "Failed to update password.";
}

$stmt->close();
header("Location: login.php");

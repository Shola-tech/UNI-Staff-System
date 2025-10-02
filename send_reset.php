<?php
session_start();
include 'config.php';
require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$email = trim($_POST['email'] ?? '');
$captcha_input = trim($_POST['captcha'] ?? '');

if ((int)$captcha_input !== ($_SESSION['captcha_answer'] ?? -1)) {
    $_SESSION['reset_msg'] = "Incorrect CAPTCHA answer.";
    header("Location: forgot_password.php");
    exit();
}

// Check if email exists in users table
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    $_SESSION['reset_msg'] = "Email not found.";
    header("Location: forgot_password.php");
    exit();
}
$stmt->bind_result($user_id);
$stmt->fetch();
$stmt->close();

// Generate reset token
$token = bin2hex(random_bytes(32));
$expires_at = date('Y-m-d H:i:s', time() + 1800); // valid for 30 mins

// Save token
$stmt = $conn->prepare("INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?) 
                        ON DUPLICATE KEY UPDATE token = ?, expires_at = ?");
$stmt->bind_param("sssss", $email, $token, $expires_at, $token, $expires_at);
$stmt->execute();
$stmt->close();

// Send reset email to user
$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'olorunmowajumarysc@gmail.com';
    $mail->Password   = 'ejhspjrakeqiwmgo';
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    $mail->setFrom('olorunmowajumarysc@gmail.com', 'University Portal');
    $mail->addAddress($email);

    $resetLink = "http://localhost/my_project/reset_password.php?token=$token";
    $mail->isHTML(true);
    $mail->Subject = 'Password Reset Request';
    $mail->Body    = "<p>You requested a password reset. Click the link below:</p>
                      <p><a href='$resetLink'>$resetLink</a></p>
                      <p>This link expires in 30 minutes.</p>";

    $mail->send();
} catch (Exception $e) {
    $_SESSION['reset_msg'] = "Failed to send email. Try again.";
    header("Location: forgot_password.php");
    exit();
}

// Admin notification
try {
    $admin_mail = new PHPMailer(true);
    $admin_mail->isSMTP();
    $admin_mail->Host = 'smtp.gmail.com';
    $admin_mail->SMTPAuth = true;
    $admin_mail->Username = 'olorunmowajumarysc@gmail.com';
    $admin_mail->Password = 'ejhspjrakeqiwmgo';
    $admin_mail->SMTPSecure = 'tls';
    $admin_mail->Port = 587;

    $admin_mail->setFrom('olorunmowajumarysc@gmail.com', 'University Portal');
    $admin_mail->addAddress('olorunmowajumarysc@gmail.com'); // admin email

    $admin_mail->isHTML(true);
    $admin_mail->Subject = 'Password Reset Alert';
    $admin_mail->Body = "Password reset requested for: <strong>$email</strong>";

    $admin_mail->send();
} catch (Exception $e) {
    // Optional: log this
}

$_SESSION['reset_msg'] = "Reset link sent to your email.";
header("Location: forgot_password.php");
exit();

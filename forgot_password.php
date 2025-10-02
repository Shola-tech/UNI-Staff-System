<?php
session_start();
include 'config.php';
require 'send_reset_email.php';

$message = '';

// Enable error reporting for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    echo "🔍 Entered email: [$email]<br>"; // Optional: Debug line

    // Case-insensitive, trimmed query
    $stmt = $conn->prepare("SELECT * FROM users WHERE TRIM(LOWER(email)) = TRIM(LOWER(?))");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows >= 1) {
        // Generate token
        $token = bin2hex(random_bytes(16));

        // Save token to DB
        $update = $conn->prepare("UPDATE users SET reset_token = ? WHERE email = ?");
        $update->bind_param("ss", $token, $email);
        $update->execute();

        // Generate reset link
        $reset_link = "http://localhost/my_project/reset_password.php?email=$email&token=$token";

        // Send email using PHPMailer
        $mailSuccess = sendResetEmail($email, $reset_link);

        if ($mailSuccess) {
            $message = "✅ Reset link sent to your email.";
        } else {
            $message = "❌ Failed to send email. Check your PHPMailer settings.";
        }
    } else {
        $message = "❌ Email not found in database.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card p-4 shadow-sm">
        <h4>Forgot Password</h4>
        <?php if ($message): ?>
            <div class="alert alert-info"><?= $message ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <label>Email address</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <button class="btn btn-primary">Send Reset Link</button>
        </form>
    </div>
</div>
</body>
</html>

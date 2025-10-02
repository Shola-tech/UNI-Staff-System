<?php
session_start();
include 'config.php';

$email = $_GET['email'] ?? '';
$token = $_GET['token'] ?? '';

if (!$email || !$token) {
    die("Invalid reset link.");
}

// Verify link
$stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND reset_token = ?");
$stmt->bind_param("ss", $email, $token);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    die("Invalid reset link.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Update password and clear token
    $update = $conn->prepare("UPDATE users SET password = ?, reset_token = NULL WHERE email = ?");
    $update->bind_param("ss", $new_password, $email);
    $update->execute();

    $_SESSION['message'] = "Password reset successful. You can now log in.";
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card p-4 shadow-sm">
        <h4>Reset Password</h4>
        <form method="POST">
            <div class="mb-3">
                <label>New Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button class="btn btn-success">Reset Password</button>
        </form>
    </div>
</div>
</body>
</html>

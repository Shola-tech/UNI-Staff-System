<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff') {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $reason = trim($_POST['rseason']);

    if ($reason !== '') {
        $stmt = $conn->prepare("INSERT INTO resignation_requests (user_id, reason) VALUES (?, ?)");
        $stmt->bind_param("is", $user_id, $reason);
        $stmt->execute();

        $_SESSION['message'] = "Resignation request submitted.";
        header("Location: apply_resignation.php");
        exit();
    } else {
        $error = "Please provide a reason.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Apply for Resignation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3>Resignation Request</h3>

    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-success"><?= $_SESSION['message']; unset($_SESSION['message']); ?></div>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label for="reason" class="form-label">Reason</label>
            <textarea name="reason" id="reason" class="form-control" required></textarea>
        </div>
        <button type="submit" class="btn btn-danger">Submit Resignation</button>
    </form>
</div>
</body>
</html>

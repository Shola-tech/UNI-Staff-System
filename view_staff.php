<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'hr'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid staff ID.");
}

$staff_id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM staff_info WHERE id = ?");
$stmt->bind_param("i", $staff_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Staff not found.");
}

$staff = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
  <title>View Staff</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-4">
  <div class="card shadow p-4">
    <h3 class="mb-4">Staff Details</h3>
    <table class="table table-bordered">
      <?php foreach ($staff as $field => $value): ?>
        <tr>
          <th><?= ucfirst(str_replace("_", " ", $field)) ?></th>
          <td><?= htmlspecialchars($value) ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
    <a href="staff.php" class="btn btn-secondary">Back to Staff List</a>
  </div>
</div>
</body>
</html>

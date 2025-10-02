<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'] ?? '';
$stmt = $conn->prepare("SELECT * FROM staff_info WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Profile not found.";
    exit();
}

$staff = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Staff Profile</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-4">
  <div class="card p-4 shadow">
    <h3 class="mb-3">Staff Profile - <?= htmlspecialchars($staff['name']) ?></h3>

    <table class="table table-bordered">
      <?php foreach ($staff as $key => $value): ?>
        <?php if ($key !== 'id'): ?>
          <tr>
            <th><?= ucfirst(str_replace('_', ' ', $key)) ?></th>
            <td><?= htmlspecialchars($value) ?></td>
          </tr>
        <?php endif; ?>
      <?php endforeach; ?>
    </table>

    <a href="nominal_roll.php" class="btn btn-secondary">Back to Nominal Roll</a>
  </div>
</div>
</body>
</html>

<?php
include 'config.php';

$id = $_GET['id'] ?? '';
$stmt = $conn->prepare("SELECT * FROM staff_info WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$staff = $result->fetch_assoc();
$stmt->close();

if (!$staff) {
  echo "Staff profile not found.";
  exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title><?= htmlspecialchars($staff['name']) ?> - Profile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <div class="card p-4">
    <div class="row">
      <div class="col-md-4">
        <img src="<?= $staff['photo'] ?: 'default.jpg' ?>" class="img-fluid rounded" alt="Photo">
      </div>
      <div class="col-md-8">
        <h3><?= htmlspecialchars($staff['name']) ?></h3>
        <p><strong>Role:</strong> <?= htmlspecialchars($staff['role']) ?></p>
        <p><strong>Department:</strong> <?= htmlspecialchars($staff['department']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($staff['email']) ?></p>
        <p><strong>Phone:</strong> <?= htmlspecialchars($staff['phone']) ?></p>
        <p><strong>Rank:</strong> <?= htmlspecialchars($staff['rank']) ?></p>
        <p><strong>Salary Scale:</strong> <?= htmlspecialchars($staff['salary_scale']) ?></p>
        <p><strong>Date of Birth:</strong> <?= htmlspecialchars($staff['date_of_birth']) ?></p>
      </div>
    </div>
  </div>
</div>
</body>
</html>

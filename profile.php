<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch staff data
$stmt = $conn->prepare("SELECT * FROM staff_info WHERE email = (SELECT email FROM users WHERE id = ?)");
$stmt->bind_param("s", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$staff = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Profile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card p-4 shadow-sm">
    <h3 class="mb-4 text-center">My Profile</h3>

    <div id="profile-section">
      <div class="text-center mb-4">
        <?php if (!empty($staff['photo'])): ?>
          <img src="<?= htmlspecialchars($staff['photo']) ?>" alt="Staff Photo" class="rounded-circle" width="120">
        <?php else: ?>
          <img src="default-avatar.png" alt="No Photo" class="rounded-circle" width="120">
        <?php endif; ?>
        <h4 class="mt-2"><?= htmlspecialchars($staff['name']) ?></h4>
        <p><strong><?= htmlspecialchars($staff['department']) ?></strong> Department</p>
      </div>

      <div class="row">
        <div class="col-md-6">
          <p><strong>Position:</strong> <?= $staff['position'] ?></p>
          <p><strong>Qualification:</strong> <?= $staff['qualification'] ?></p>
          <p><strong>Phone:</strong> <?= $staff['phone'] ?></p>
          <p><strong>Email:</strong> <?= $staff['email'] ?></p>
          <p><strong>Date of Birth:</strong> <?= $staff['date_of_birth'] ?></p>
          <p><strong>Sex:</strong> <?= $staff['sex'] ?></p>
        </div>
        <div class="col-md-6">
          <p><strong>Rank:</strong> <?= $staff['rank'] ?></p>
          <p><strong>Salary Scale:</strong> <?= $staff['salary_scale'] ?></p>
          <p><strong>First Appointment:</strong> <?= $staff['date_of_first_appointment'] ?></p>
          <p><strong>Present Appointment:</strong> <?= $staff['date_of_present_appointment'] ?></p>
          <p><strong>State of Origin:</strong> <?= $staff['state_of_origin'] ?></p>
          <p><strong>Confirmation Status:</strong> <?= $staff['confirmation_status'] ?></p>
        </div>
      </div>
    </div>

    <div class="text-end mt-4">
      <button onclick="window.print()" class="btn btn-secondary me-2"><i class="fas fa-print"></i> Print</button>
      <a href="download_profile.php" class="btn btn-primary"><i class="fas fa-download"></i> Download PDF</a>

    </div>
  </div>
</div>

<script>
function downloadProfile() {
  const content = document.getElementById('profile-section').innerHTML;
  const blob = new Blob([content], { type: 'text/html' });
  const url = URL.createObjectURL(blob);

  const link = document.createElement('a');
  link.href = url;
  link.download = 'my_profile.html';
  link.click();
  URL.revokeObjectURL(url);
}
</script>

</body>
</html>

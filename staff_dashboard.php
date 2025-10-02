<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff') {
    header("Location: login.php");
    exit();
}

// Fetch staff name using email
$name = '';
$stmt = $conn->prepare("SELECT name FROM staff_info WHERE email = ?");
$stmt->bind_param("s", $_SESSION['email']);
$stmt->execute();
$stmt->bind_result($name);
$stmt->fetch();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Staff Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    .sidebar {
      height: 100vh;
      background: #343a40;
      color: #fff;
      padding-top: 20px;
    }
    .sidebar a {
      color: #fff;
      display: block;
      padding: 10px 20px;
      text-decoration: none;
    }
    .sidebar a:hover {
      background: #495057;
    }
  </style>
</head>
<body>
<div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    <div class="col-md-2 sidebar">
      <div class="text-center mb-4">
        <h6>Welcome,<br><?= htmlspecialchars($name) ?></h6>
      </div>
      <a href="staff_dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
      <a href="profile.php"><i class="fas fa-user"></i> My Profile</a>
      <a href="apply_leave.php"><i class="fas fa-calendar-alt"></i> Leave Application</a>
      <a href="my_leave_requests.php"><i class="fas fa-clipboard-list"></i> Leave Status</a>
      <a href="apply_resignation.php"><i class="fas fa-sign-out-alt"></i> Resignation</a>
      <a href="logout.php"><i class="fas fa-power-off"></i> Logout</a>
    </div>

    <!-- Dashboard Content -->
    <div class="col-md-10 mt-4">
      <h4>Staff Dashboard</h4>
      <div class="row g-4 mt-3">
        <!-- Profile Card -->
        <div class="col-md-6">
          <div class="card shadow-sm">
            <div class="card-body">
              <h5><i class="fas fa-user"></i> View Profile</h5>
              <p>View and verify your personal staff records.</p>
              <a href="profile.php" class="btn btn-primary">Go to Profile</a>
            </div>
          </div>
        </div>

        <!-- Apply Leave Card -->
        <div class="col-md-6">
          <div class="card shadow-sm">
            <div class="card-body">
              <h5><i class="fas fa-calendar-check"></i> Apply for Leave</h5>
              <p>Submit leave requests to HR.</p>
              <a href="apply_leave.php" class="btn btn-success">Apply Leave</a>
            </div>
          </div>
        </div>

        <!-- Resignation Card -->
        <div class="col-md-6">
          <div class="card shadow-sm">
            <div class="card-body">
              <h5><i class="fas fa-sign-out-alt"></i> Resignation</h5>
              <p>Submit formal resignation request.</p>
              <a href="apply_resignation.php" class="btn btn-danger">Resign</a>
            </div>
          </div>
        </div>

        <!-- View Leave Status Card -->
        <div class="col-md-6">
          <div class="card shadow-sm">
            <div class="card-body">
              <h5><i class="fas fa-clipboard-list"></i> View Leave Status</h5>
              <p>Check status of your submitted leave requests.</p>
              <a href="view_leave.php" class="btn btn-info">View Leave</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>

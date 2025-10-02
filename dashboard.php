<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Count queries
$total_staff = $conn->query("SELECT COUNT(*) FROM staff_info")->fetch_row()[0];
$academic = $conn->query("SELECT COUNT(*) FROM staff_info WHERE functional_role = 'Academic'")->fetch_row()[0];
$non_academic = $conn->query("SELECT COUNT(*) FROM staff_info WHERE functional_role IN ('HR','Bursary','Medical','Clerical')")->fetch_row()[0];
$confirmed = $conn->query("SELECT COUNT(*) FROM staff_info WHERE confirmation_status = 'Confirmed'")->fetch_row()[0];
$not_confirmed = $conn->query("SELECT COUNT(*) FROM staff_info WHERE confirmation_status = 'Not Confirmed'")->fetch_row()[0];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    .sidebar {
      height: 100vh;
      background: #212529;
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
      background: #343a40;
    }
    .card-hover:hover {
      transform: scale(1.03);
      transition: all 0.3s ease-in-out;
    }
    .gradient-info { background: linear-gradient(45deg, #17a2b8, #138496); }
    .gradient-dark { background: linear-gradient(45deg, #343a40, #1d2124); }
    .gradient-success { background: linear-gradient(45deg, #28a745, #218838); }
    .gradient-warning { background: linear-gradient(45deg, #ffc107, #e0a800); }
  </style>
</head>
<body>
<div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    <div class="col-md-2 sidebar text-center">
      <img src="uploads/FUNAAB_Logo.jpg" class="mb-4" style="max-width: 120px; border-radius: 10%; height:100px;">
      <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
      <a href="staff.php"><i class="fas fa-users"></i> Manage Staff</a>
      <a href="nominal_roll.php"><i class="fas fa-list"></i> Nominal Roll</a>
      <a href="manage_leave.php"><i class="fas fa-calendar-check"></i> Leave Requests</a>
      <a href="manage_resignation.php"><i class="fas fa-sign-out-alt"></i> Resignations</a>
      <a href="logout.php"><i class="fas fa-power-off"></i> Logout</a>
    </div>

    <!-- Main -->
    <div class="col-md-10 mt-4">
      <h4>Welcome, <?= htmlspecialchars($_SESSION['name'] ?? '') ?> (<?= $_SESSION['role'] ?>)</h4>

      <div class="row g-3 mt-4">
        <!-- Total Staff -->
        <div class="col-md-6">
          <div class="card border-primary card-hover shadow">
            <div class="card-body text-center">
              <h5>Total Staff</h5>
              <h2 class="text-primary"><?= $total_staff ?></h2>
              <div class="d-flex justify-content-center gap-3 mt-3">
                <a href="search_staff.php" class="btn btn-outline-primary"><i class="fas fa-search"></i></a>
                <a href="upload_excel.php" class="btn btn-outline-success"><i class="fas fa-file-upload"></i></a>
                <a href="export_excel.php" class="btn btn-outline-info"><i class="fas fa-download"></i></a>
                <a href="staff.php" class="btn btn-outline-dark"><i class="fas fa-users-cog"></i></a>
              </div>
            </div>
          </div>
        </div>

        <!-- Academic Staff -->
        <div class="col-md-3">
          <a href="nominal_roll.php?functional_role=Academic" class="text-decoration-none">
            <div class="card text-white gradient-info card-hover shadow">
              <div class="card-body text-center">
                <i class="fas fa-chalkboard-teacher fa-2x mb-2"></i>
                <h5>Academic</h5>
                <h3><?= $academic ?></h3>
              </div>
            </div>
          </a>
        </div>

        <!-- Non-Academic Staff -->
        <div class="col-md-3">
          <a href="nominal_roll.php?functional_role=non_academic" class="text-decoration-none">
            <div class="card text-white gradient-dark card-hover shadow">
              <div class="card-body text-center">
                <i class="fas fa-user-tie fa-2x mb-2"></i>
                <h5>Non-Academic</h5>
                <h3><?= $non_academic ?></h3>
              </div>
            </div>
          </a>
        </div>

        <!-- Confirmed -->
        <div class="col-md-3">
          <a href="nominal_roll.php?confirmation_status=Confirmed" class="text-decoration-none">
            <div class="card text-white gradient-success card-hover shadow">
              <div class="card-body text-center">
                <i class="fas fa-check-circle fa-2x mb-2"></i>
                <h5>Confirmed</h5>
                <h3><?= $confirmed ?></h3>
              </div>
            </div>
          </a>
        </div>

        <!-- Not Confirmed -->
        <div class="col-md-3">
          <a href="nominal_roll.php?confirmation_status=Not+Confirmed" class="text-decoration-none">
            <div class="card text-white gradient-warning card-hover shadow">
              <div class="card-body text-center">
                <i class="fas fa-times-circle fa-2x mb-2"></i>
                <h5>Not Confirmed</h5>
                <h3><?= $not_confirmed ?></h3>
              </div>
            </div>
          </a>
        </div>

      </div>
    </div>
  </div>
</div>
</body>
</html>

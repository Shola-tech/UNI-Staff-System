
<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
require 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$search = $_GET['search'] ?? '';
$rank_filter = $_GET['rank'] ?? '';
$scale_filter = $_GET['salary_scale'] ?? '';
$role_filter = $_GET['functional_role'] ?? '';
$confirmation_filter = $_GET['confirmation_status'] ?? '';
$page = max(1, intval($_GET['page'] ?? 1));
$limit = 20;
$offset = ($page - 1) * $limit;

$where = "WHERE 1";
$params = [];
$types = '';

// Filters
if ($search) {
    $where .= " AND name LIKE ?";
    $params[] = "%$search%";
    $types .= 's';
}
if ($rank_filter) {
    $where .= " AND rank = ?";
    $params[] = $rank_filter;
    $types .= 's';
}
if ($scale_filter) {
    $where .= " AND salary_scale = ?";
    $params[] = $scale_filter;
    $types .= 's';
}
if ($confirmation_filter) {
    $where .= " AND confirmation_status = ?";
    $params[] = $confirmation_filter;
    $types .= 's';
}
if ($role_filter) {
    if ($role_filter === 'non_academic') {
        $where .= " AND functional_role IN ('HR','Bursary','Medical','Clerical')";
    } else {
        $where .= " AND functional_role = ?";
        $params[] = $role_filter;
        $types .= 's';
    }
}

// Total count
$count_stmt = $conn->prepare("SELECT COUNT(*) FROM staff_info $where");
if ($params) $count_stmt->bind_param($types, ...$params);
$count_stmt->execute();
$total = $count_stmt->get_result()->fetch_row()[0];
$total_pages = ceil($total / $limit);

// Fetch data
$stmt = $conn->prepare("SELECT * FROM staff_info $where LIMIT $limit OFFSET $offset");
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
?>


<!DOCTYPE html>
<html>
<head>
  <title>Nominal Roll</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .table th, .table td {
      font-size: 13px;
      vertical-align: middle;
    }
  </style>
</head>
<body class="bg-light">
<div class="container-fluid mt-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Nominal Roll (All Staff Info)</h4>
    <div>
      <a href="export_excel.php" class="btn btn-success btn-sm">Export Excel</a>
      <a href="upload_excel.php" class="btn btn-primary btn-sm">Upload Excel</a>
    </div>
  </div>

  <form class="row g-2 mb-3" method="GET">
    <div class="col-md-4">
      <input type="text" class="form-control" name="search" placeholder="Search by Name" value="<?= htmlspecialchars($search) ?>">
    </div>
    <div class="col-md-3">
      <input type="text" class="form-control" name="rank" placeholder="Filter by Rank" value="<?= htmlspecialchars($rank_filter) ?>">
    </div>
    <div class="col-md-3">
      <select class="form-select" name="salary_scale">
        <option value="">-- Filter by Salary Scale --</option>
        <option value="CONUASS" <?= $scale_filter === 'CONUASS' ? 'selected' : '' ?>>CONUASS</option>
        <option value="CONTISS" <?= $scale_filter === 'CONTISS' ? 'selected' : '' ?>>CONTISS</option>
      </select>
    </div>
    <div class="col-md-2 d-grid">
      <button class="btn btn-secondary">Apply</button>
    </div>
  </form>

  <div class="table-responsive">
    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>Serial No</th>
          <th>Name</th>
          <th>Position</th>
          <th>Qualification</th>
          <th>File No</th>
          <th>Sex</th>
          <th>Date of Birth</th>
          <th>Rank</th>
          <th>Salary Scale</th>
          <th>1st Appt</th>
          <th>Confirmation</th>
          <th>1st Appt (College)</th>
          <th>Present Appt</th>
          <th>LGA</th>
          <th>State</th>
          <th>Nature of Appt</th>
          <th>Year of Exit</th>
          <th>DOB (Official)</th>
          <th>Role</th>
          <th>Department</th>
          <th>User ID</th>
          <th>Confirmation Status</th>
        </tr>
      </thead>
      <th>Actions</th>

      <tbody>
        <?php if ($result->num_rows > 0): ?>
          <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
  <td><?= htmlspecialchars($row['serial_no'] ?? '') ?></td>
  <td><?= htmlspecialchars($row['name'] ?? '') ?></td>
  <td><?= htmlspecialchars($row['position'] ?? '') ?></td>
  <td><?= htmlspecialchars($row['qualification'] ?? '') ?></td>
  <td><?= htmlspecialchars($row['file_no'] ?? '') ?></td>
  <td><?= htmlspecialchars($row['sex'] ?? '') ?></td>
  <td><?= htmlspecialchars($row['date_of_birth'] ?? '') ?></td>
  <td><?= htmlspecialchars($row['rank'] ?? '') ?></td>
  <td><?= htmlspecialchars($row['salary_scale'] ?? '') ?></td>
  <td><?= htmlspecialchars($row['date_of_first_appointment'] ?? '') ?></td>
  <td><?= htmlspecialchars($row['date_of_confirmation'] ?? '') ?></td>
  <td><?= htmlspecialchars($row['date_of_first_appointment_college'] ?? '') ?></td>
  <td><?= htmlspecialchars($row['date_of_present_appointment'] ?? '') ?></td>
  <td><?= htmlspecialchars($row['local_govt_area'] ?? '') ?></td>
  <td><?= htmlspecialchars($row['state_of_origin'] ?? '') ?></td>
  <td><?= htmlspecialchars($row['nature_of_appointment'] ?? '') ?></td>
  <td><?= htmlspecialchars($row['year_of_exit'] ?? '') ?></td>
  <td><?= htmlspecialchars($row['dob'] ?? '') ?></td>
  <td><?= htmlspecialchars($row['functional_role'] ?? '') ?></td>


  <td><?= htmlspecialchars($row['department'] ?? '') ?></td>
  <td><?= htmlspecialchars($row['id'] ?? '') ?></td>
  <td><?= htmlspecialchars($row['confirmation_status'] ?? '') ?></td>


              <td>
                 <a href="view_profile.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-info">View</a>
                 <a href="edit_staff.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                 <a href="delete_staff.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
              </td>
           </tr>

          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="22" class="text-center">No records found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Pagination -->
  <?php if ($total_pages > 1): ?>
    <nav>
      <ul class="pagination justify-content-center">
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
          <li class="page-item <?= $i === $page ? 'active' : '' ?>">
            <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&rank=<?= urlencode($rank_filter) ?>&salary_scale=<?= urlencode($scale_filter) ?>"><?= $i ?></a>
          </li>
        <?php endfor; ?>
      </ul>
    </nav>
  <?php endif; ?>
</div>
</body>
</html>

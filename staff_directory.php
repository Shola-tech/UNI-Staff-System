<?php
session_start();
include 'config.php';

$sort = $_GET['sort'] ?? 'name';
$allowedSorts = ['name', 'department'];
$sort = in_array($sort, $allowedSorts) ? $sort : 'name';

$result = $conn->query("SELECT id, name, role, department, photo FROM staff_info ORDER BY $sort ASC");
?>

<!DOCTYPE html>
<html>
<head>
  <title>University Staff Directory</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .staff-card {
      transition: 0.3s;
    }
    .staff-card:hover {
      transform: scale(1.02);
    }
    .staff-img {
      width: 100%;
      height: 200px;
      object-fit: cover;
    }
  </style>
</head>
<body class="bg-light">
<div class="container mt-4">
  <h3 class="mb-4">University Staff Directory</h3>

  <div class="mb-3">
    <label>Sort by:</label>
    <select onchange="location.href='?sort=' + this.value" class="form-select w-auto d-inline-block">
      <option value="name" <?= $sort === 'name' ? 'selected' : '' ?>>Name</option>
      <option value="department" <?= $sort === 'department' ? 'selected' : '' ?>>Department</option>
    </select>
  </div>

  <div class="row">
    <?php while($row = $result->fetch_assoc()): ?>
      <div class="col-md-4 mb-4">
        <div class="card staff-card">
          <img src="<?= $row['photo'] ?: 'default.jpg' ?>" class="card-img-top staff-img" alt="Photo">
          <div class="card-body">
            <h5 class="card-title">
              <a href="staff_profile.php?id=<?= $row['id'] ?>"><?= htmlspecialchars($row['name']) ?></a>
            </h5>
            <p class="card-text">
              <strong>Role:</strong> <?= htmlspecialchars($row['role']) ?><br>
              <strong>Department:</strong> <?= htmlspecialchars($row['department']) ?>
            </p>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>
</body>
</html>

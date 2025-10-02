<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'hr'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("No staff ID provided.");
}

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM staff_info WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$staff = $result->fetch_assoc();

if (!$staff) {
    die("Staff not found.");
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Staff</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <div class="card p-4 shadow-sm">
    <h4>Edit Staff</h4>
    <form action="edit_staff_action.php" method="POST" enctype="multipart/form-data">
      <input type="hidden" name="id" value="<?= $staff['id'] ?>">
      <input type="hidden" name="existing_photo" value="<?= $staff['photo'] ?>">

      <div class="row">
        <?php
        function input($label, $name, $type = 'text', $col = 4) {
            global $staff;
            $value = htmlspecialchars($staff[$name] ?? '');
            echo "<div class='col-md-$col mb-3'>
                    <label>$label</label>
                    <input type='$type' name='$name' value='$value' class='form-control'>
                  </div>";
        }

        input("Serial No", "serial_no");
        input("Full Name", "name", "text", 8);
        input("Position", "position");
        input("Qualification", "qualification");
        input("File No", "file_no");

        // Sex
        ?>
        <div class="col-md-4 mb-3">
          <label>Sex</label>
          <select name="sex" class="form-control">
            <option <?= ($staff['sex'] === 'Male') ? 'selected' : '' ?>>Male</option>
            <option <?= ($staff['sex'] === 'Female') ? 'selected' : '' ?>>Female</option>
          </select>
        </div>
        <?php

        input("Date of Birth", "date_of_birth", "date");
        input("Email", "email", "email");
        input("Phone", "phone");
        input("Rank", "rank");
        input("Salary Scale", "salary_scale");
        input("Date of First Appointment", "date_of_first_appointment", "date");
        input("Date of Confirmation", "date_of_confirmation", "date");
        input("Date of First Appointment (College)", "date_of_first_appointment_college", "date");
        input("Date of Present Appointment", "date_of_present_appointment", "date");
        input("Local Govt Area", "local_govt_area");
        input("State of Origin", "state_of_origin");
        input("Nature of Appointment", "nature_of_appointment");
        input("Year of Exit", "year_of_exit");
        input("DOB (as written)", "dob");

        // Functional Role
        ?>
        <div class="col-md-4 mb-3">
          <label>Functional Role</label>
          <select name="functional_role" class="form-control">
            <?php foreach (['Academic', 'HR', 'Medical', 'Bursary', 'Clerical'] as $opt): ?>
              <option <?= ($staff['functional_role'] === $opt) ? 'selected' : '' ?>><?= $opt ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <?php
        input("Department", "department");
        ?>
        <div class="col-md-4 mb-3">
          <label>Confirmation Status</label>
          <select name="confirmation_status" class="form-control">
            <option <?= ($staff['confirmation_status'] === 'Confirmed') ? 'selected' : '' ?>>Confirmed</option>
            <option <?= ($staff['confirmation_status'] === 'Not Confirmed') ? 'selected' : '' ?>>Not Confirmed</option>
          </select>
        </div>

        <div class="col-md-4 mb-3">
          <label>Account Type</label>
          <select name="account_type" class="form-control">
            <option value="staff" <?= ($staff['role'] === 'staff') ? 'selected' : '' ?>>Staff</option>
            <option value="admin" <?= ($staff['role'] === 'admin') ? 'selected' : '' ?>>Admin</option>
          </select>
        </div>

        <div class="col-md-6 mb-3">
          <label>Photo</label>
          <input type="file" name="photo" class="form-control">
          <?php if (!empty($staff['photo']) && file_exists($staff['photo'])): ?>
            <img src="<?= $staff['photo'] ?>" alt="Current Photo" class="mt-2" style="max-width: 150px;">
          <?php endif; ?>
        </div>
      </div>

      <button type="submit" class="btn btn-primary">Update Staff</button>
      <a href="staff.php" class="btn btn-secondary">Back to Staff</a>
    </form>
  </div>
</div>
</body>
</html>

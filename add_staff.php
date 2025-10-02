<?php
session_start();
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'hr'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add New Staff</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <div class="card shadow p-4">
    <h4 class="mb-3">Add New Staff</h4>
    <form action="add_staff_action.php" method="POST" enctype="multipart/form-data">
      <div class="row">
        <div class="col-md-4 mb-3">
          <label>Serial No</label>
          <input type="text" name="serial_no" class="form-control" required>
        </div>
        <div class="col-md-8 mb-3">
          <label>Full Name</label>
          <input type="text" name="name" class="form-control" required>
        </div>
        <div class="col-md-4 mb-3">
          <label>Position</label>
          <input type="text" name="position" class="form-control">
        </div>
        <div class="col-md-4 mb-3">
          <label>Qualification</label>
          <input type="text" name="qualification" class="form-control">
        </div>
        <div class="col-md-4 mb-3">
          <label>File No</label>
          <input type="text" name="file_no" class="form-control">
        </div>
        <div class="col-md-4 mb-3">
          <label>Sex</label>
          <select name="sex" class="form-control">
            <option>Male</option>
            <option>Female</option>
          </select>
        </div>
        <div class="col-md-4 mb-3">
          <label>Date of Birth</label>
          <input type="date" name="date_of_birth" class="form-control">
        </div>
        <div class="col-md-4 mb-3">
          <label>Email</label>
          <input type="email" name="email" class="form-control" required>
        </div>
        <div class="col-md-4 mb-3">
          <label>Phone</label>
          <input type="text" name="phone" class="form-control">
        </div>
        <div class="col-md-4 mb-3">
          <label>Rank</label>
          <input type="text" name="rank" class="form-control">
        </div>
        <div class="col-md-4 mb-3">
          <label>Salary Scale</label>
          <input type="text" name="salary_scale" class="form-control">
        </div>
        <div class="col-md-4 mb-3">
          <label>Date of First Appointment</label>
          <input type="date" name="date_of_first_appointment" class="form-control">
        </div>
        <div class="col-md-4 mb-3">
          <label>Date of Confirmation</label>
          <input type="date" name="date_of_confirmation" class="form-control">
        </div>
        <div class="col-md-4 mb-3">
          <label>Date of First Appointment (College)</label>
          <input type="date" name="date_of_first_appointment_college" class="form-control">
        </div>
        <div class="col-md-4 mb-3">
          <label>Date of Present Appointment</label>
          <input type="date" name="date_of_present_appointment" class="form-control">
        </div>
        <div class="col-md-4 mb-3">
          <label>Local Govt Area</label>
          <input type="text" name="local_govt_area" class="form-control">
        </div>
        <div class="col-md-4 mb-3">
          <label>State of Origin</label>
          <input type="text" name="state_of_origin" class="form-control">
        </div>
        <div class="col-md-4 mb-3">
          <label>Nature of Appointment</label>
          <input type="text" name="nature_of_appointment" class="form-control">
        </div>
        <div class="col-md-4 mb-3">
          <label>Year of Exit</label>
          <input type="text" name="year_of_exit" class="form-control">
        </div>
        <div class="col-md-4 mb-3">
          <label>DOB (as written)</label>
          <input type="text" name="dob" class="form-control">
        </div>
        <div class="col-md-4 mb-3">
          <label>Functional Role</label>
          <select name="functional_role" class="form-control">
            <option value="academic">Academic</option>
            <option value="medical">Medical</option>
            <option value="bursary">Bursary</option>
            <option value="clerical">Clerical</option>
          </select>
        </div>
        <div class="col-md-4 mb-3">
          <label>Department</label>
          <input type="text" name="department" class="form-control">
        </div>
        <div class="col-md-4 mb-3">
          <label>Confirmation Status</label>
          <select name="confirmation_status" class="form-control">
            <option>Confirmed</option>
            <option>Not Confirmed</option>
          </select>
        </div>
        <div class="col-md-4 mb-3">
          <label>Account Type</label>
          <select name="account_type" class="form-control">
            <option value="staff">Staff</option>
            <option value="admin">Admin</option>
          </select>
        </div>
        <div class="col-md-6 mb-3">
          <label>Photo</label>
          <input type="file" name="photo" class="form-control">
        </div>
      </div>
      <button type="submit" class="btn btn-primary">Add Staff</button>
    </form>
  </div>
</div>
</body>
</html>

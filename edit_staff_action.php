<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'hr'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];

    // All fields from form
    $fields = [
        'serial_no', 'name', 'position', 'qualification', 'file_no', 'sex',
        'date_of_birth', 'email', 'phone', 'rank', 'salary_scale',
        'date_of_first_appointment', 'date_of_confirmation', 'date_of_first_appointment_college',
        'date_of_present_appointment', 'local_govt_area', 'state_of_origin',
        'nature_of_appointment', 'year_of_exit', 'dob', 'functional_role',
        'department', 'confirmation_status', 'account_type'
    ];

    foreach ($fields as $field) {
        $$field = trim($_POST[$field] ?? '');
    }

    // ✅ Ensure uploads folder exists
    $upload_dir = "uploads/";
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    // ✅ Handle photo upload
    $photo_path = $_POST['existing_photo'] ?? ''; // fallback to old photo
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
        $filename = basename($_FILES['photo']['name']);
        $photo_path = $upload_dir . time() . "_" . $filename;
        move_uploaded_file($_FILES['photo']['tmp_name'], $photo_path);
    }

    // ✅ Update staff_info table
    $stmt = $conn->prepare("UPDATE staff_info SET 
        serial_no=?, name=?, position=?, qualification=?, file_no=?, sex=?, date_of_birth=?,
        email=?, phone=?, rank=?, salary_scale=?, date_of_first_appointment=?, date_of_confirmation=?,
        date_of_first_appointment_college=?, date_of_present_appointment=?, local_govt_area=?,
        state_of_origin=?, nature_of_appointment=?, year_of_exit=?, dob=?, functional_role=?,
        department=?, confirmation_status=?, role=?, photo=? 
        WHERE id=?");

    $stmt->bind_param(
        "sssssssssssssssssssssssssi",
        $serial_no, $name, $position, $qualification, $file_no, $sex, $date_of_birth,
        $email, $phone, $rank, $salary_scale, $date_of_first_appointment, $date_of_confirmation,
        $date_of_first_appointment_college, $date_of_present_appointment, $local_govt_area,
        $state_of_origin, $nature_of_appointment, $year_of_exit, $dob, $functional_role,
        $department, $confirmation_status, $account_type, $photo_path,
        $id
    );

    if ($stmt->execute()) {
        $_SESSION['success'] = "Staff record updated successfully.";
    } else {
        $_SESSION['error'] = "Failed to update staff: " . $stmt->error;
    }

    $stmt->close();
    header("Location: staff.php");
    exit();
}
?>

<?php
session_start();
include 'config.php';
require 'vendor/autoload.php'; // PHPMailer

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function sendCredentialsMail($email, $name, $password) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'olorunmowajumarysc@gmail.com'; // your Gmail
        $mail->Password   = 'ejhspjrakeqiwmgo'; // app-specific password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->setFrom('olorunmowajumarysc@gmail.com', 'Staff Management System');
        $mail->addAddress($email, $name);
        $mail->isHTML(true);
        $mail->Subject = 'Your Staff Login Details';
        $mail->Body    = "Dear $name,<br><br>Your staff account has been created.<br>Email: <strong>$email</strong><br>Password: <strong>$password</strong><br><br><a href='http://yourdomain.com/login.php'>Click here to login</a>";

        $mail->send();
    } catch (Exception $e) {
        // silently fail
    }
}

// Process form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    function safeDate($field) {
        return isset($_POST[$field]) && $_POST[$field] !== '' ? date('Y-m-d', strtotime($_POST[$field])) : null;
    }

    // Get all inputs
    $serial_no = $_POST['serial_no'] ?? '';
    $name = $_POST['name'] ?? '';
    $position = $_POST['position'] ?? '';
    $qualification = $_POST['qualification'] ?? '';
    $file_no = $_POST['file_no'] ?? '';
    $sex = $_POST['sex'] ?? '';
    $date_of_birth = safeDate('date_of_birth');
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $rank = $_POST['rank'] ?? '';
    $salary_scale = $_POST['salary_scale'] ?? '';
    $date_of_first_appointment = safeDate('date_of_first_appointment');
    $date_of_confirmation = safeDate('date_of_confirmation');
    $date_of_first_appointment_college = safeDate('date_of_first_appointment_college');
    $date_of_present_appointment = safeDate('date_of_present_appointment');
    $local_govt_area = $_POST['local_govt_area'] ?? '';
    $state_of_origin = $_POST['state_of_origin'] ?? '';
    $nature_of_appointment = $_POST['nature_of_appointment'] ?? '';
    $year_of_exit = $_POST['year_of_exit'] ?? '';
    $dob = $_POST['dob'] ?? '';
    $functional_role = $_POST['functional_role'] ?? '';
    $department = $_POST['department'] ?? '';
    $confirmation_status = $_POST['confirmation_status'] ?? '';
    $role = $_POST['account_type'] ?? 'staff';

    // Handle photo upload
    $photo = '';
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
        $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $filename = time() . '_' . basename($_FILES['photo']['name']);
        $target = 'uploads/' . $filename;

        if (!is_dir('uploads')) mkdir('uploads');

        if (move_uploaded_file($_FILES['photo']['tmp_name'], $target)) {
            $photo = $target;
        }
    }

    // Generate and hash password
    $plain_password = substr(str_shuffle('abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 8);
    $hashed_password = password_hash($plain_password, PASSWORD_DEFAULT);

    // Insert into users
    $stmt_user = $conn->prepare("INSERT INTO users (email, password, role) VALUES (?, ?, ?)");
    $stmt_user->bind_param("sss", $email, $hashed_password, $role);
    if ($stmt_user->execute()) {
        $user_id = $stmt_user->insert_id;

        // Insert into staff_info
        $stmt = $conn->prepare("INSERT INTO staff_info (
            serial_no, name, position, qualification, file_no, sex, date_of_birth, email, phone,
            rank, salary_scale, date_of_first_appointment, date_of_confirmation, date_of_first_appointment_college,
            date_of_present_appointment, local_govt_area, state_of_origin, nature_of_appointment,
            year_of_exit, dob, functional_role, department, confirmation_status, photo, user_id
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->bind_param("ssssssssssssssssssssssssi",
            $serial_no, $name, $position, $qualification, $file_no, $sex, $date_of_birth, $email, $phone,
            $rank, $salary_scale, $date_of_first_appointment, $date_of_confirmation, $date_of_first_appointment_college,
            $date_of_present_appointment, $local_govt_area, $state_of_origin, $nature_of_appointment,
            $year_of_exit, $dob, $functional_role, $department, $confirmation_status, $photo, $user_id
        );

        if ($stmt->execute()) {
            sendCredentialsMail($email, $name, $plain_password);
            $_SESSION['message'] = "Staff added and credentials sent to email.";
        } else {
            $_SESSION['message'] = "Error inserting staff_info: " . $stmt->error;
        }

    } else {
        $_SESSION['message'] = "Error creating user: " . $stmt_user->error;
    }

    header("Location: staff.php");
    exit();
}
?>

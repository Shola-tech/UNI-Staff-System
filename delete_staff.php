<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'hr'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid staff ID.");
}

$staff_id = $_GET['id'];

// Delete the staff
$stmt = $conn->prepare("DELETE FROM staff_info WHERE id = ?");
$stmt->bind_param("i", $staff_id);

if ($stmt->execute()) {
    $_SESSION['success'] = "Staff deleted successfully.";
} else {
    $_SESSION['error'] = "Failed to delete staff: " . $stmt->error;
}

header("Location: staff.php");
exit();

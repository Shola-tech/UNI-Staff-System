<?php
session_start();
require 'vendor/autoload.php';
include 'config.php';

use Dompdf\Dompdf;
use Dompdf\Options;

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get staff info
$stmt = $conn->prepare("SELECT * FROM staff_info WHERE email = (SELECT email FROM users WHERE id = ?)");
$stmt->bind_param("s", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$staff = $result->fetch_assoc();
$stmt->close();

// PDF content
$html = '
<style>
  body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
  h2 { text-align: center; }
  .profile-section { margin-top: 20px; }
  .profile-photo { text-align: center; margin-bottom: 10px; }
  .profile-photo img { border-radius: 50%; width: 100px; height: 100px; }
  table { width: 100%; border-collapse: collapse; margin-top: 10px; }
  td { padding: 8px; vertical-align: top; }
</style>

<h2>Staff Profile</h2>
<div class="profile-section">
  <div class="profile-photo">
    <img src="' . $staff['photo'] . '" alt="Photo">
    <h3>' . htmlspecialchars($staff['name']) . '</h3>
    <p>' . htmlspecialchars($staff['department']) . ' Department</p>
  </div>

  <table>
    <tr><td><strong>Position:</strong></td><td>' . $staff['position'] . '</td></tr>
    <tr><td><strong>Qualification:</strong></td><td>' . $staff['qualification'] . '</td></tr>
    <tr><td><strong>Phone:</strong></td><td>' . $staff['phone'] . '</td></tr>
    <tr><td><strong>Email:</strong></td><td>' . $staff['email'] . '</td></tr>
    <tr><td><strong>Date of Birth:</strong></td><td>' . $staff['date_of_birth'] . '</td></tr>
    <tr><td><strong>Sex:</strong></td><td>' . $staff['sex'] . '</td></tr>
    <tr><td><strong>Rank:</strong></td><td>' . $staff['rank'] . '</td></tr>
    <tr><td><strong>Salary Scale:</strong></td><td>' . $staff['salary_scale'] . '</td></tr>
    <tr><td><strong>First Appointment:</strong></td><td>' . $staff['date_of_first_appointment'] . '</td></tr>
    <tr><td><strong>Present Appointment:</strong></td><td>' . $staff['date_of_present_appointment'] . '</td></tr>
    <tr><td><strong>State of Origin:</strong></td><td>' . $staff['state_of_origin'] . '</td></tr>
    <tr><td><strong>Confirmation Status:</strong></td><td>' . $staff['confirmation_status'] . '</td></tr>
  </table>
</div>
';

// Setup Dompdf
$options = new Options();
$options->set('isRemoteEnabled', true); // allow external image loading
$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);

// Paper size and render
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// Output file
$dompdf->stream("staff_profile.pdf", ["Attachment" => 1]); // force download
exit();

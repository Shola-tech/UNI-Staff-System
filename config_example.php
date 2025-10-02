<?php
$host = 'localhost';
$user = 'your_db_user';
$pass = 'your_db_password';
$dbname = 'nrms_db'; // example db name

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

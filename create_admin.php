<?php
include 'config.php';

$user_id = 'AD001';
$email = 'admin@example.com';
$password = 'admin123'; // Raw password
$role = 'admin';

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Check if admin already exists
$stmt = $conn->prepare("SELECT id FROM users WHERE id = ?");
$stmt->bind_param("s", $user_id);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo "Admin already exists.";
} else {
    $stmt = $conn->prepare("INSERT INTO users (id, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $user_id, $email, $hashed_password, $role);

    if ($stmt->execute()) {
        echo "Admin created successfully. <br>User ID: $user_id<br>Password: $password";
    } else {
        echo "Failed to create admin: " . $stmt->error;
    }
}

$stmt->close();
$conn->close();
?>

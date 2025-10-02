<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$search = trim($_GET['search'] ?? '');
$results = [];

if ($search !== '') {
    $stmt = $conn->prepare("SELECT * FROM staff_info 
        WHERE name LIKE ? OR email LIKE ? OR department LIKE ? OR rank LIKE ? OR user_id LIKE ?");
    $searchParam = "%" . $search . "%";
    $stmt->bind_param("sssss", $searchParam, $searchParam, $searchParam, $searchParam, $searchParam);
    $stmt->execute();
    $results = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Staff</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container py-4">
    <h2 class="mb-4">Search Staff</h2>
    <form method="GET" class="d-flex mb-4">
        <input type="text" name="search" class="form-control me-2" placeholder="Enter name, email, department..." value="<?= htmlspecialchars($search) ?>" required>
        <button type="submit" class="btn btn-primary">Search</button>
    </form>

    <?php if ($search && count($results) > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Department</th>
                        <th>Rank</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($results as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['department']) ?></td>
                        <td><?= htmlspecialchars($row['rank']) ?></td>
                        <td>
                            <a href="profile.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-info">View</a>
                            <a href="edit_staff.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="delete_staff.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure to delete this staff?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>
    <?php elseif ($search): ?>
        <div class="alert alert-warning">No matching staff found.</div>
    <?php endif ?>
</div>
</body>
</html>

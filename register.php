<!-- register.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card p-4 shadow-sm">
                <h4 class="text-center mb-4">Register Account</h4>
                <form action="register_action.php" method="POST">
                    <div class="mb-3">
                        <label>Full Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3 position-relative">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" id="password" required>
                        <span class="position-absolute top-50 end-0 translate-middle-y pe-3" onclick="togglePassword('password', 'eye1')" style="cursor: pointer;">
                            <i class="bi bi-eye-slash" id="eye1"></i>
                        </span>
                    </div>

                    <div class="mb-3 position-relative">
                        <label>Confirm Password</label>
                        <input type="password" name="confirm_password" class="form-control" id="confirm_password" required>
                        <span class="position-absolute top-50 end-0 translate-middle-y pe-3" onclick="togglePassword('confirm_password', 'eye2')" style="cursor: pointer;">
                            <i class="bi bi-eye-slash" id="eye2"></i>
                        </span>
                    </div>

                    <button type="submit" class="btn btn-success w-100">Register</button>
                </form>

                <?php
                session_start();
                if (isset($_SESSION['error'])) {
                    echo "<div class='alert alert-danger mt-3'>".$_SESSION['error']."</div>";
                    unset($_SESSION['error']);
                }
                if (isset($_SESSION['success'])) {
                    echo "<div class='alert alert-success mt-3'>".$_SESSION['success']."</div>";
                    unset($_SESSION['success']);
                }
                ?>
            </div>
        </div>
    </div>
</div>

<!-- Password Toggle Script -->
<script>
function togglePassword(fieldId, iconId) {
    const input = document.getElementById(fieldId);
    const icon = document.getElementById(iconId);

    if (input.type === "password") {
        input.type = "text";
        icon.classList.replace("bi-eye-slash", "bi-eye");
    } else {
        input.type = "password";
        icon.classList.replace("bi-eye", "bi-eye-slash");
    }
}
</script>
</body>
</html>

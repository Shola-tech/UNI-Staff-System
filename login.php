<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Staff Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .eye-icon {
      position: absolute;
      right: 15px;
      top: 35px;
      cursor: pointer;
    }
  </style>
</head>
<body class="bg-light">
<div class="container mt-5" style="max-width: 400px;">
  <div class="card shadow p-4">
    <h4 class="text-center">Staff Login</h4>
    
    <?php if (isset($_SESSION['login_error'])): ?>
      <div class="alert alert-danger"><?= $_SESSION['login_error']; unset($_SESSION['login_error']); ?></div>
    <?php endif; ?>
     <?php if (isset($_SESSION['message'])): ?>
    <div class="alert alert-success"><?= $_SESSION['message']; unset($_SESSION['message']); ?></div>
<?php endif; ?>

    <form action="login_action.php" method="POST">s
      <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="mb-3 position-relative">
        <label>Password</label>
        <input type="password" name="password" class="form-control" id="password" required>
        <span class="eye-icon" onclick="togglePassword()">
          👁️
        </span>
      </div>
      <button type="submit" class="btn btn-primary w-100">Login</button>
      <div class="text-end mt-2">
        <a href="forgot_password.php">Forgot Password?</a>
      </div>
    </form>
  </div>
</div>

<script>
function togglePassword() {
  const input = document.getElementById("password");
  input.type = input.type === "password" ? "text" : "password";
}
</script>
</body>
</html>

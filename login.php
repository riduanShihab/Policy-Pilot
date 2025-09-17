<?php
// login.php
// This file is for the display of the login form and messages.

$error = $_GET['error'] ?? '';
$registered = $_GET['registered'] ?? false;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Policy Pilot Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        background-color: #f0f2f5;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    }
    .modal-content {
        border-radius: 1rem;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
    }
    .modal-header {
        background-color: #082c16; /* Dark green for a premium feel */
        border-top-left-radius: 1rem;
        border-top-right-radius: 1rem;
        color: white;
    }
    .modal-title {
        font-weight: bold;
    }
    .btn-close {
        filter: invert(1); /* Makes the close button white */
    }
    .btn-primary {
        background-color: #17aa79; /* A vibrant green for the primary action button */
        border-color: #17aa79;
        transition: all 0.3s ease;
    }
    .btn-primary:hover {
        background-color: #138c64;
        border-color: #138c64;
        transform: translateY(-2px);
    }
    .form-control:focus {
        border-color: #17aa79;
        box-shadow: 0 0 0 0.25rem rgba(23, 170, 121, 0.25);
    }
    .btn-link {
        color: #17aa79;
        text-decoration: none;
        font-weight: 500;
    }
    .btn-link:hover {
        text-decoration: underline;
    }
</style>
</head>
<body>

<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title w-100 text-center" id="loginModalLabel">Policy Pilot</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body p-4">
        <?php if($error != '') echo "<div class='alert alert-danger'>$error</div>"; ?>
        <?php if($registered) echo "<div class='alert alert-success'>✅ Registration successful! Please log in.</div>"; ?>

        <form action="login-process.php" method="post">
          <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input type="email" id="email" name="email" required class="form-control" placeholder="name@example.com">
          </div>
          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" id="password" name="password" required class="form-control" placeholder="Password">
          </div>
          <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary btn-lg">Login</button>
          </div>
        </form>
      </div>

      <div class="modal-footer justify-content-center">
        <a href="register.php" class="btn btn-link" role="button">
            Don't have an account? Register Now
        </a>
      </div>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
        loginModal.show();
    });
</script>

</body>
</html>
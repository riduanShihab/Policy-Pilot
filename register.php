<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (!empty($name) && !empty($email) && !empty($password)) {
        // Step 1: Hash the password for security
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Step 2: Prepare the SQL query
        $stmt = $conn->prepare("INSERT INTO login (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $hashed_password);

        if ($stmt->execute()) {
            // Redirect to the login page with a success message
            header("Location: login.php?registered=true");
            exit();
        } else {
            // Check for duplicate email error
            if ($conn->errno == 1062) {
                // If a user with that email already exists
                echo "<script>alert('Error: A user with this email already exists.');</script>";
            } else {
                echo "<script>alert('Error: " . $stmt->error . "');</script>";
            }
        }

        $stmt->close();
    } else {
        echo "<script>alert('Please fill in all fields.');</script>";
    }

    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f2f5;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }
        .modal-content {
            border-radius: 1rem;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
            border: none;
        }
        .modal-header {
            background-color: #082c16; /* Dark green for header */
            border-top-left-radius: 1rem;
            border-top-right-radius: 1rem;
            color: white;
            padding: 1.5rem;
        }
        .modal-title {
            font-weight: bold;
            font-size: 1.5rem;
        }
        .btn-close {
            filter: invert(1); /* Makes the close button white */
        }
        .btn-primary {
            background-color: #17aa79; /* Vibrant green for button */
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
            font-weight: 500;
            text-decoration: none;
        }
        .btn-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title w-100 text-center" id="registerModalLabel">Policy Pilot Registration</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body p-4">
                <form action="register.php" method="post">
                    <div class="mb-3">
                        <label for="reg_name" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="reg_name" name="name" placeholder="Enter your full name" required>
                    </div>
                    <div class="mb-3">
                        <label for="reg_email" class="form-label">Email address</label>
                        <input type="email" class="form-control" id="reg_email" name="email" placeholder="name@example.com" required>
                    </div>
                    <div class="mb-3">
                        <label for="reg_password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="reg_password" name="password" placeholder="Enter password" required>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">Register</button>
                    </div>
                </form>
            </div>
            
            <div class="modal-footer justify-content-center">
                <a href="login.php" class="btn btn-link" role="button">Already have an account? Log In</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const registerModal = new bootstrap.Modal(document.getElementById('registerModal'));
        registerModal.show();
    });
</script>

</body>
</html>
<?php
session_start();
include 'db.php'; // Include the database connection file

// Check if the request method is POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and trim the input data
    $name = trim($_POST['name']);
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];

    // Input validation
    if (empty($name) || empty($email) || empty($password) || empty($cpassword)) {
        header("Location: register.php?error=" . urlencode("Please fill in all fields."));
        exit();
    } elseif ($password !== $cpassword) {
        header("Location: register.php?error=" . urlencode("Passwords do not match."));
        exit();
    }

    // Check if the email is a valid format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: register.php?error=" . urlencode("Invalid email format."));
        exit();
    }

    // Check if the email already exists in the database
    $stmt_check = $conn->prepare("SELECT email FROM login WHERE email = ?");
    $stmt_check->bind_param("s", $email);
    $stmt_check->execute();
    $stmt_check->store_result();

    if ($stmt_check->num_rows > 0) {
        // Email already registered, redirect with an error
        header("Location: register.php?error=" . urlencode("This email is already registered. Please use a different one."));
        exit();
    }
    $stmt_check->close();

    // Hash the password securely
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Prepare and execute the SQL INSERT statement
    $stmt_insert = $conn->prepare("INSERT INTO login (name, email, password) VALUES (?, ?, ?)");
    $stmt_insert->bind_param("sss", $name, $email, $hashed_password);

    if ($stmt_insert->execute()) {
        // Registration successful, redirect to login page
        header("Location: login.php?registered=true");
        exit();
    } else {
        // Handle database insertion error
        header("Location: register.php?error=" . urlencode("An error occurred during registration. Please try again later."));
        exit();
    }

    $stmt_insert->close();
    $conn->close();
} else {
    // If the request is not a POST request, redirect to the registration page
    header("Location: register.php");
    exit();
}
?>
<?php
// login-process.php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (!empty($email) && !empty($password)) {
        // Step 1: Prepare and execute the query to find the user by email
        // We select all user data, including the ID
        $stmt = $conn->prepare("SELECT id, name, email, password FROM login WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        // Step 2: Check if a user with that email exists
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            // Step 3: Verify the submitted password against the hashed password
            if (password_verify($password, $user['password'])) {
                // Login is successful
                // Store the user's ID, email, and name in the session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['name'] = $user['name'];

                header("Location: dashboard.php");
                exit();
            } else {
                // Incorrect password
                header("Location: login.php?error=" . urlencode("Invalid email or password."));
                exit();
            }
        } else {
            // User does not exist
            header("Location: login.php?error=" . urlencode("Invalid email or password."));
            exit();
        }

        $stmt->close();
    } else {
        // All fields were not filled
        header("Location: login.php?error=" . urlencode("Please fill in all fields."));
        exit();
    }
}
$conn->close();
?>
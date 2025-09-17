<?php
// process-policy-purchase.php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    // If not logged in, stop the script and show an error.
    die("You must be logged in to purchase a policy.");
}

// Database connection details
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "insurance_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data and user ID from the session
    $policyType = $_POST['policy_type'];
    $policyPeriod = $_POST['policy_period'];
    $installmentFee = $_POST['installment_fee'];
    $totalAmount = $_POST['total_amount'];
    $clientName = $_POST['client_name'];
    $clientEmail = $_POST['client_email'];
    $user_id = $_SESSION['user_id'];

    // Prepare SQL statement to insert the policy with the user_id
    $sql = "INSERT INTO purchased_policies (policy_type, policy_period, installment_fee, total_amount, client_name, client_email, user_id) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    
    // Check for statement preparation errors
    if ($stmt === false) {
        die("Error preparing statement: " . $conn->error);
    }
    
    // Bind parameters: 'siiissi' for (string, int, int, int, string, string, int)
    $stmt->bind_param("siiissi", $policyType, $policyPeriod, $installmentFee, $totalAmount, $clientName, $clientEmail, $user_id);

    // Execute the statement
    if ($stmt->execute()) {
        // Display a success page with a home button
        echo '
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Purchase Successful</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
            <style>
                body {
                    background-color: #e9ecef;
                }
                .success-card {
                    border: none;
                    border-radius: 1.5rem;
                    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
                }
                .success-icon {
                    font-size: 4rem;
                    color: #28a745;
                }
                .btn-home {
                    background-color: #007bff;
                    border-color: #007bff;
                    transition: all 0.3s ease;
                }
                .btn-home:hover {
                    background-color: #0056b3;
                    border-color: #004085;
                    transform: translateY(-2px);
                }
            </style>
        </head>
        <body>
            <div class="d-flex justify-content-center align-items-center vh-100">
                <div class="col-12 col-md-8 col-lg-6">
                    <div class="card success-card text-center p-4">
                        <div class="card-body">
                            <i class="bi bi-check-circle-fill success-icon mb-3"></i>
                            <h3 class="fw-bold">Policy Purchased Successfully!</h3>
                            <p class="text-muted">Your payment has been processed and your policy is now active. A confirmation email has been sent to your inbox.</p>
                            <hr class="my-4">
                            <a href="dashboard.php" class="btn btn-home btn-lg text-white px-5">Go to Dashboard</a>
                        </div>
                    </div>
                </div>
            </div>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
        </body>
        </html>';
    } else {
        // Display an error message if the query fails
        echo "Error: " . $stmt->error;
    }
    
    // Close statement
    $stmt->close();
}

// Close connection
$conn->close();
?>
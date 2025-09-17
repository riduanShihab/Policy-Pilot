<?php
// my-policies.php
session_start();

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

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    // If not logged in, redirect to the login page
    header("Location: login.php");
    exit();
}

// Get the user ID from the session
$user_id = $_SESSION['user_id'];

// SQL query to fetch policies for the logged-in user
// The 'user_id' in the WHERE clause links the policies to the user
$sql = "SELECT policy_type, policy_period, installment_fee, total_amount, purchase_date 
        FROM purchased_policies 
        WHERE user_id = ?";
$stmt = $conn->prepare($sql);

if ($stmt === false) {
    die("Error preparing statement: " . $conn->error);
}

// 'i' for integer type, as user_id is an integer
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Policies - Policy Pilot</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f0f2f5;
        }
        .header-bg {
            background-color: #17aa79;
        }
        .header-title {
            cursor: pointer;
            transition: color 0.3s ease;
        }
        .header-title:hover {
            color: #d1f7e3 !important;
        }
        .table-container {
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
        }
        .btn-buy-policy {
            transition: all 0.3s ease;
        }
        .btn-buy-policy:hover {
            transform: translateY(-2px);
            box-shadow: 0 0.25rem 0.5rem rgba(0, 0, 0, 0.1);
        }
        .container.main-content {
            margin-top: 3rem;
            margin-bottom: 5rem;
        }
    </style>
</head>
<body>

<header class="header-bg py-3 text-white text-center shadow-sm">
    <h1 class="my-0 header-title" onclick="home()">POLICY PILOT</h1>
</header>

<div class="container main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark mb-0">My Policies</h2>
        <a href="buy-policy.html" class="btn btn-primary btn-lg btn-buy-policy">
            <i class="bi bi-plus-circle-fill me-2"></i>Buy New Policy
        </a>
    </div>

    <?php if ($result->num_rows > 0) { ?>
    <div class="table-responsive table-container">
        <table class="table table-hover table-striped mb-0">
            <thead class="table-dark">
                <tr>
                    <th scope="col">Policy Type</th>
                    <th scope="col">Period</th>
                    <th scope="col">Installment Fee</th>
                    <th scope="col">Total Amount</th>
                    <th scope="col">Purchase Date</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><span class="badge bg-primary"><?php echo htmlspecialchars($row['policy_type']); ?></span></td>
                    <td><?php echo htmlspecialchars($row['policy_period']); ?> years</td>
                    <td>BDT <?php echo number_format($row['installment_fee'], 2); ?></td>
                    <td>BDT <?php echo number_format($row['total_amount'], 2); ?></td>
                    <td><?php echo htmlspecialchars(date("F j, Y", strtotime($row['purchase_date']))); ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <?php } else { ?>
    <div class="alert alert-info text-center p-4 shadow-sm" role="alert">
        <h4 class="alert-heading fw-bold">No Policies Found</h4>
        <p>You have not purchased any policies yet. Would you like to buy one?</p>
        <hr>
        <a href="buy-policy.html" class="btn btn-info text-white fw-bold">Buy a New Policy</a>
    </div>
    <?php } ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function home() {
        window.location.href = 'dashboard.php';
    }
</script>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
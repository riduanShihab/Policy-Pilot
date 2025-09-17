<?php
header('Content-Type: application/json');

$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "insurance_db"; 

// Establish a database connection
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed: ' . $conn->connect_error]);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get all POST data
    $userID = $_POST['userID'] ?? '';
    $policy = $_POST['policy'] ?? '';
    $method = $_POST['method'] ?? '';
    $amount = $_POST['amount'] ?? 0;

    // Sanitize input
    $userID = htmlspecialchars($userID);
    $policy = htmlspecialchars($policy);
    $method = htmlspecialchars($method);
    $amount = filter_var($amount, FILTER_VALIDATE_FLOAT);

    // Get specific payment details based on method
    $cardNumber = $_POST['cardNumber'] ?? null;
    $expiryDate = $_POST['expiryDate'] ?? null;
    $cvv = $_POST['cvv'] ?? null;
    $netBankName = $_POST['netBankName'] ?? null;
    $netUserID = $_POST['netUserID'] ?? null;
    $netPassword = $_POST['netPassword'] ?? null;
    $mobileBankingProvider = $_POST['mobileBankingProvider'] ?? null;
    $mobileNumber = $_POST['mobileNumber'] ?? null;
    $PIN = $_POST['PIN'] ?? null;

    // Check if a payment record for this user and policy exists
    $checkQuery = "SELECT amount FROM payments WHERE Id = ? AND Policy = ?";
    $stmt = $conn->prepare($checkQuery);
    $stmt->bind_param("is", $userID, $policy);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Record exists, update the amount and other details
        $row = $result->fetch_assoc();
        $existingAmount = $row['amount'];
        $newAmount = $existingAmount + $amount;

        $updateQuery = "UPDATE payments SET
            Amount = ?,
            Method = ?,
            CardNumber = ?,
            ExpiryDate = ?,
            CVV = ?,
            BankName = ?,
            NetUserID = ?,
            NetPassword = ?,
            MobileBankingProvider = ?,
            MobileNumber = ?,
            PIN = ?
            WHERE Id = ? AND Policy = ?";

        $stmt_update = $conn->prepare($updateQuery);
        $stmt_update->bind_param(
            "dsssissssssis", 
            $newAmount, 
            $method, 
            $cardNumber, 
            $expiryDate, 
            $cvv, 
            $netBankName, 
            $netUserID, 
            $netPassword, 
            $mobileBankingProvider, 
            $mobileNumber, 
            $PIN, 
            $userID, 
            $policy
        );

        if ($stmt_update->execute()) {
            $response = ['status' => 'success', 'policy' => $policy, 'amount' => $newAmount, 'userID' => $userID];
        } else {
            $response = ['status' => 'error', 'message' => "Error updating payment: " . $stmt_update->error];
        }
        $stmt_update->close();

    } else {
        // No record, insert a new one
        $insertQuery = "INSERT INTO payments (
            Id,
            Policy,
            Method,
            Amount,
            CardNumber,
            ExpiryDate,
            CVV,
            BankName,
            NetUserID,
            NetPassword,
            MobileBankingProvider,
            MobileNumber,
            PIN
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt_insert = $conn->prepare($insertQuery);
        $stmt_insert->bind_param(
            "issdssissssss", 
            $userID, 
            $policy, 
            $method, 
            $amount, 
            $cardNumber, 
            $expiryDate, 
            $cvv, 
            $netBankName, 
            $netUserID, 
            $netPassword, 
            $mobileBankingProvider, 
            $mobileNumber, 
            $PIN
        );

        if ($stmt_insert->execute()) {
            $response = ['status' => 'success', 'policy' => $policy, 'amount' => $amount, 'userID' => $userID];
        } else {
            $response = ['status' => 'error', 'message' => "Error inserting payment: " . $stmt_insert->error];
        }
        $stmt_insert->close();
    }
    
    $stmt->close();
    $conn->close();

} else {
    $response = ['status' => 'error', 'message' => 'Invalid request method.'];
}

echo json_encode($response);
?>
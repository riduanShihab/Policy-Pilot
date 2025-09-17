<?php
$servername = "localhost";
$username   = "root";
$password   = ""; // use your MySQL password if set
$dbname     = "insurance_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

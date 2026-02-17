<?php
// Database configuration - CHANGE THESE FOR YOUR ENVIRONMENT
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bookstore_db"; // Fixed: was apex_planet, now consistent

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    error_log("Connection failed: " . $conn->connect_error);
    die("Database connection failed. Please try again later.");
}

// Set charset to prevent SQL injection
$conn->set_charset("utf8mb4");
?>

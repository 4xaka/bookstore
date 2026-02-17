<?php
require "db.php";

// Return JSON response
header('Content-Type: application/json');

if(isset($_GET['email'])){
    $email = trim($_GET['email']);
    
    // Validate email format
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        echo json_encode(['status' => 'invalid']);
        exit;
    }
    
    // Check database
    $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    
    if($stmt->num_rows > 0){
        echo json_encode(['status' => 'exists']);
    } else {
        echo json_encode(['status' => 'available']);
    }
    
    $stmt->close();
} else {
    echo json_encode(['status' => 'error']);
}

$conn->close();
?>

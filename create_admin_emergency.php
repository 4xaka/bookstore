<?php
/**
 * EMERGENCY ADMIN CREATOR
 * Run this file ONCE to create working admin account
 * Then DELETE this file!
 */

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "internship_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}

echo "<h2>Creating Admin Account...</h2>";

// Delete any existing admin
$conn->query("DELETE FROM users WHERE email = 'admin@test.com'");

// Create new admin with REAL password hash
$name = "Admin User";
$email = "admin@test.com";
$password = "admin123";
$role = "admin";

// Generate fresh password hash
$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (name, email, password, role, profile_pic) VALUES (?, ?, ?, ?, ?)");
$default_pic = "assets/uploads/default-avatar.png";
$stmt->bind_param("sssss", $name, $email, $hash, $role, $default_pic);

if($stmt->execute()) {
    echo "<div style='background: #d4edda; padding: 20px; border: 2px solid green; margin: 20px;'>";
    echo "<h3 style='color: green;'>✅ SUCCESS! Admin Account Created!</h3>";
    echo "<p><strong>Email:</strong> admin@test.com</p>";
    echo "<p><strong>Password:</strong> admin123</p>";
    echo "<p><strong>Hash:</strong> " . $hash . "</p>";
    echo "<hr>";
    echo "<h4>Now do this:</h4>";
    echo "<ol>";
    echo "<li><a href='login.php' style='color: blue; font-size: 18px;'>Click here to LOGIN</a></li>";
    echo "<li>Use email: <strong>admin@test.com</strong></li>";
    echo "<li>Use password: <strong>admin123</strong></li>";
    echo "<li>After successful login, <strong>DELETE THIS FILE!</strong></li>";
    echo "</ol>";
    echo "</div>";
} else {
    echo "<div style='background: #f8d7da; padding: 20px; border: 2px solid red;'>";
    echo "<h3 style='color: red;'>❌ ERROR!</h3>";
    echo "<p>Error: " . $stmt->error . "</p>";
    echo "<p>Make sure the 'users' table exists in 'internship_db' database!</p>";
    echo "</div>";
}

// Verify it was created
echo "<hr><h3>Verification:</h3>";
$result = $conn->query("SELECT id, name, email, role FROM users WHERE email = 'admin@test.com'");
if($result && $result->num_rows > 0) {
    $user = $result->fetch_assoc();
    echo "<pre style='background: #f0f0f0; padding: 15px;'>";
    echo "Admin found in database:\n";
    print_r($user);
    echo "</pre>";
    
    // Test password verification
    $test_result = $conn->query("SELECT password FROM users WHERE email = 'admin@test.com'");
    $test_user = $test_result->fetch_assoc();
    if(password_verify('admin123', $test_user['password'])) {
        echo "<p style='color: green; font-weight: bold;'>✅ Password verification: WORKING!</p>";
    } else {
        echo "<p style='color: red; font-weight: bold;'>❌ Password verification: FAILED!</p>";
    }
} else {
    echo "<p style='color: red;'>❌ Admin not found in database!</p>";
}

$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Creator</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
        }
        .warning {
            background: #fff3cd;
            border: 2px solid #ffc107;
            padding: 20px;
            margin: 20px 0;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="warning">
        <h3>⚠️ IMPORTANT SECURITY WARNING</h3>
        <p><strong>DELETE THIS FILE IMMEDIATELY AFTER USE!</strong></p>
        <p>This file creates admin accounts and should never be accessible on a live server.</p>
    </div>
</body>
</html>

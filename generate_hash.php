<?php
/**
 * Admin Password Hash Generator
 * Use this to create a new admin password hash
 * 
 * HOW TO USE:
 * 1. Replace 'your-password-here' with your desired password
 * 2. Run this file: http://localhost/task3_user_management_system/generate_hash.php
 * 3. Copy the hash
 * 4. Update the database manually or in setup.sql
 */

// ========== CHANGE THIS PASSWORD ==========
$password = 'admin123';
// ==========================================

$hash = password_hash($password, PASSWORD_DEFAULT);

?>
<!DOCTYPE html>
<html>
<head>
    <title>Password Hash Generator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="container">
        <div class="card shadow">
            <div class="card-body">
                <h2 class="text-center mb-4">🔐 Admin Password Hash Generator</h2>
                
                <div class="alert alert-info">
                    <strong>Password:</strong> <?php echo htmlspecialchars($password); ?>
                </div>
                
                <div class="alert alert-success">
                    <strong>Hash:</strong><br>
                    <code style="word-break: break-all;"><?php echo $hash; ?></code>
                </div>
                
                <hr>
                
                <h4>How to Create Admin Account:</h4>
                
                <h5 class="mt-3">Option 1: Via phpMyAdmin (Recommended)</h5>
                <ol>
                    <li>Go to <code>http://localhost/phpmyadmin</code></li>
                    <li>Select database: <code>internship_db</code></li>
                    <li>Click on <code>users</code> table</li>
                    <li>Click "Insert" tab</li>
                    <li>Fill in:
                        <ul>
                            <li>name: Admin User</li>
                            <li>email: admin@example.com</li>
                            <li>password: <strong><?php echo $hash; ?></strong> (copy the hash above)</li>
                            <li>role: admin</li>
                        </ul>
                    </li>
                    <li>Click "Go"</li>
                </ol>
                
                <h5 class="mt-3">Option 2: Via SQL Query</h5>
                <div class="bg-dark text-light p-3 rounded">
                    <code>
INSERT INTO users (name, email, password, role) VALUES<br>
('Admin User', 'admin@example.com', '<?php echo $hash; ?>', 'admin');
                    </code>
                </div>
                
                <hr>
                
                <h4>Login Credentials:</h4>
                <div class="alert alert-warning">
                    <strong>Email:</strong> admin@example.com<br>
                    <strong>Password:</strong> <?php echo htmlspecialchars($password); ?>
                </div>
                
                <hr>
                
                <h4>⚠️ Security Warning:</h4>
                <p class="text-danger"><strong>DELETE THIS FILE after creating your admin account!</strong></p>
                <p>This file should never be accessible in production.</p>
            </div>
        </div>
        
        <div class="text-center mt-4">
            <a href="index.php" class="btn btn-primary">Go to Homepage</a>
            <a href="login.php" class="btn btn-success">Go to Login</a>
        </div>
    </div>
</body>
</html>

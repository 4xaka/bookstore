<?php
require "config.php";
require "db.php";

$error = "";
$success = "";

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    // CSRF validation
    if(!verify_csrf_token($_POST['csrf_token'] ?? '')){
        $error = "Invalid security token!";
    } else {
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $pass = $_POST['pass'];
        $confirmPass = $_POST['confirmPass'];
        
        // Server-side validation
        if(strlen($name) < 2){
            $error = "Name must be at least 2 characters!";
        } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            $error = "Invalid email format!";
        } elseif(strlen($pass) < MIN_PASSWORD_LENGTH){
            $error = "Password must be at least " . MIN_PASSWORD_LENGTH . " characters!";
        } elseif($pass !== $confirmPass){
            $error = "Passwords do not match!";
        } else {
            // Check if email exists
            $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();
            
            if($stmt->num_rows > 0){
                $error = "Email already registered!";
            } else {
                // Hash password
                $hashedPass = password_hash($pass, PASSWORD_DEFAULT);
                
                // Insert user
                $stmt = $conn->prepare("INSERT INTO users (name, email, password, role, profile_pic) VALUES (?, ?, ?, 'user', 'assets/uploads/default-avatar.png')");
                $stmt->bind_param("sss", $name, $email, $hashedPass);
                
                if($stmt->execute()){
                    $_SESSION['user_id'] = $conn->insert_id;
                    $_SESSION['role'] = 'user';
                    
                    // Regenerate session ID for security
                    session_regenerate_id(true);
                    
                    header("Location: edit_profile.php");
                    exit();
                } else {
                    $error = "Registration failed! Please try again.";
                    error_log("Registration error: " . $stmt->error);
                }
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background: linear-gradient(to right,#667eea 0%,#764ba2 100%);height:100vh;display:flex;justify-content:center;align-items:center;}
.card{width:100%;max-width:500px;border-radius:15px;animation: slide 0.8s ease;}
@keyframes slide{from{opacity:0; transform:translateY(40px);}to{opacity:1; transform:translateY(0);}}
</style>
</head>
<body>

<div class="card shadow p-4">
<h3 class="text-center mb-3">Create Account</h3>

<?php if($error): ?>
    <div class='alert alert-danger'><?php echo escape($error); ?></div>
<?php endif; ?>

<?php if($success): ?>
    <div class='alert alert-success'><?php echo escape($success); ?></div>
<?php endif; ?>

<form method="post" id="registerForm">
    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
    
    <div class="mb-3">
        <input type="text" name="name" class="form-control" placeholder="Full Name" required minlength="2">
    </div>
    
    <div class="mb-3">
        <input type="email" name="email" id="email" class="form-control" placeholder="Email" required>
        <small id="emailStatus"></small>
    </div>
    
    <div class="mb-3">
        <input type="password" name="pass" id="pass" class="form-control" placeholder="Password (min <?php echo MIN_PASSWORD_LENGTH; ?> characters)" required minlength="<?php echo MIN_PASSWORD_LENGTH; ?>">
    </div>
    
    <div class="mb-3">
        <input type="password" name="confirmPass" id="confirmPass" class="form-control" placeholder="Confirm Password" required>
        <small id="passMsg"></small>
    </div>
    
    <div class="mb-3">
        <label>
            <input type="checkbox" id="togglePass"> Show Passwords
        </label>
    </div>
    
    <button type="submit" class="btn btn-success w-100">Create Account</button>
</form>

<div class="text-center mt-3">
    <a href="login.php">Already have an account? Login</a>
</div>
</div>

<script src="auth.js"></script>
</body>
</html>

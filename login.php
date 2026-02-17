<?php
require "config.php";
require "db.php";

$error = "";

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    // CSRF validation
    if(!verify_csrf_token($_POST['csrf_token'] ?? '')){
        $error = "Invalid security token!";
    } else {
        $email = trim($_POST['email']);
        $pass = $_POST['pass'];
        
        // Validate email format
        if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            $error = "Invalid email format!";
        } else {
            $stmt = $conn->prepare("SELECT id, password, role, profile_pic, name FROM users WHERE email=?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->bind_result($id, $hash, $role, $profile_pic, $name);
            
            if($stmt->fetch() && password_verify($pass, $hash)){
                // Regenerate session ID to prevent session fixation
                session_regenerate_id(true);
                
                $_SESSION['user_id'] = $id;
                $_SESSION['role'] = $role;
                $_SESSION['user_name'] = $name;
                
                $stmt->close();
                
                // Redirect based on profile completion
                if(empty($profile_pic) || $profile_pic === 'assets/uploads/default-avatar.png'){
                    header("Location: edit_profile.php");
                } else {
                    header("Location: index.php");
                }
                exit();
            } else {
                $error = "Invalid email or password!";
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
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background: linear-gradient(to right,#0f2027,#203a43,#2c5364);height:100vh;display:flex;justify-content:center;align-items:center;}
.card{width:100%;max-width:450px;border-radius:15px;animation: slide 0.8s ease;}
@keyframes slide{from{opacity:0; transform:translateY(40px);}to{opacity:1; transform:translateY(0);}}
</style>
</head>
<body>

<div class="card shadow p-4">
<h3 class="text-center mb-3">Login</h3>

<?php if($error): ?>
    <div class='alert alert-danger'><?php echo escape($error); ?></div>
<?php endif; ?>

<form method="POST" id="loginForm">
    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
    
    <div class="mb-3">
        <input type="email" name="email" class="form-control" placeholder="Email" required>
    </div>
    
    <div class="mb-3">
        <input type="password" name="pass" id="password" class="form-control" placeholder="Password" required>
    </div>
    
    <div class="mb-3">
        <label>
            <input type="checkbox" id="togglePass"> Show Password
        </label>
    </div>
    
    <button type="submit" class="btn btn-primary w-100">Login</button>
</form>

<div class="text-center mt-3">
    <a href="register.php">Don't have an account? Register</a>
</div>
</div>

<script>
let pass = document.getElementById("password");
document.getElementById("togglePass").addEventListener("change", function(){
    pass.type = this.checked ? "text" : "password";
});
</script>

</body>
</html>

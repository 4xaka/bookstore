<?php
require "config.php";
require "db.php";

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: login.php");
    exit();
}

if(!isset($_GET['id'])){
    header("Location: admin_dashboard.php");
    exit();
}

$id = intval($_GET['id']); // Sanitize
$error = "";
$success = "";

// Fetch user data
$stmt = $conn->prepare("SELECT name, email, role FROM users WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($name, $email, $role);

if(!$stmt->fetch()){
    header("Location: admin_dashboard.php");
    exit();
}
$stmt->close();

// Handle update
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    // CSRF validation
    if(!verify_csrf_token($_POST['csrf_token'] ?? '')){
        $error = "Invalid security token!";
    } else {
        $newName = trim($_POST['name']);
        $newEmail = trim($_POST['email']);
        $newRole = $_POST['role'];
        
        // Validate
        if(strlen($newName) < 2){
            $error = "Name must be at least 2 characters!";
        } elseif(!filter_var($newEmail, FILTER_VALIDATE_EMAIL)){
            $error = "Invalid email format!";
        } elseif(!in_array($newRole, ['user', 'admin'])){
            $error = "Invalid role!";
        } else {
            // Check if email already exists for another user
            $stmt = $conn->prepare("SELECT id FROM users WHERE email=? AND id!=?");
            $stmt->bind_param("si", $newEmail, $id);
            $stmt->execute();
            $stmt->store_result();
            
            if($stmt->num_rows > 0){
                $error = "Email already exists!";
            } else {
                $stmt->close();
                
                $stmt = $conn->prepare("UPDATE users SET name=?, email=?, role=? WHERE id=?");
                $stmt->bind_param("sssi", $newName, $newEmail, $newRole, $id);
                
                if($stmt->execute()){
                    $success = "User updated successfully!";
                    $name = $newName;
                    $email = $newEmail;
                    $role = $newRole;
                } else {
                    $error = "Update failed!";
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
<title>Edit User</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#f0f2f5;padding:50px;}
.card{max-width:600px;margin:auto;}
</style>
</head>
<body>

<div class="card shadow p-4">
<h2 class="text-center mb-4">Edit User</h2>

<?php if($error): ?>
    <div class='alert alert-danger'><?php echo escape($error); ?></div>
<?php endif; ?>

<?php if($success): ?>
    <div class='alert alert-success'><?php echo escape($success); ?></div>
<?php endif; ?>

<form method="post">
    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
    
    <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control" value="<?php echo escape($name); ?>" required minlength="2">
    </div>
    
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="<?php echo escape($email); ?>" required>
    </div>
    
    <div class="mb-3">
        <label class="form-label">Role</label>
        <select name="role" class="form-control" required>
            <option value="user" <?php if($role=='user') echo 'selected'; ?>>User</option>
            <option value="admin" <?php if($role=='admin') echo 'selected'; ?>>Admin</option>
        </select>
    </div>
    
    <div class="d-grid gap-2">
        <button type="submit" class="btn btn-success">Update User</button>
        <a href="admin_dashboard.php" class="btn btn-secondary">Cancel</a>
    </div>
</form>
</div>

</body>
</html>

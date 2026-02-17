<?php
require "config.php";
require "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$stmt = $conn->prepare("SELECT name, email, profile_pic FROM users WHERE id=?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$stmt->bind_result($name, $email, $profile_pic);
$stmt->fetch();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#f0f2f5; padding:50px;}
.card{max-width:500px;margin:auto;padding:30px;border-radius:15px;box-shadow:0 0 20px rgba(0,0,0,0.1);}
.profile-img{width:120px;height:120px;border-radius:50%;margin-bottom:20px;object-fit:cover;border:4px solid #007bff;}
</style>
</head>
<body>

<div class="card text-center">
    <?php if($profile_pic && file_exists($profile_pic)): ?>
        <img src="<?php echo escape($profile_pic); ?>" alt="Profile" class="profile-img mx-auto">
    <?php else: ?>
        <img src="assets/uploads/default-avatar.png" alt="Default" class="profile-img mx-auto">
    <?php endif; ?>
    
    <h4><?php echo escape($name); ?></h4>
    <p class="text-muted"><?php echo escape($email); ?></p>
    
    <?php if($_SESSION['role'] === 'admin'): ?>
        <span class="badge bg-danger mb-3">Administrator</span>
    <?php endif; ?>
    
    <div class="d-grid gap-2">
        <a href="edit_profile.php" class="btn btn-primary">Edit Profile</a>
        
        <?php if($_SESSION['role'] === 'admin'): ?>
            <a href="admin_dashboard.php" class="btn btn-warning">Admin Panel</a>
        <?php endif; ?>
        
        <a href="index.php" class="btn btn-secondary">Back to Home</a>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
</div>

</body>
</html>

<?php
require "config.php";
require "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$id = $_SESSION['user_id'];
$error = "";
$success = "";

// Fetch user data
$stmt = $conn->prepare("SELECT name, email, profile_pic FROM users WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($name, $email, $profile_pic);
$stmt->fetch();
$stmt->close();

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    // CSRF validation
    if(!verify_csrf_token($_POST['csrf_token'] ?? '')){
        $error = "Invalid security token!";
    } else {
        $newName = trim($_POST['name']);
        
        // Validate name
        if(strlen($newName) < 2){
            $error = "Name must be at least 2 characters!";
        } else {
            $updateProfilePic = false;
            $newFile = $profile_pic;
            
            // Handle profile picture upload
            if(isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK){
                $fileSize = $_FILES['profile_pic']['size'];
                $fileTmpName = $_FILES['profile_pic']['tmp_name'];
                $fileType = $_FILES['profile_pic']['type'];
                $fileExt = strtolower(pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION));
                
                // Validate file
                if($fileSize > MAX_FILE_SIZE){
                    $error = "File size must be less than 5MB!";
                } elseif(!in_array($fileType, ALLOWED_IMAGE_TYPES)){
                    $error = "Only JPG, JPEG, and PNG files are allowed!";
                } elseif(!in_array($fileExt, ['jpg', 'jpeg', 'png'])){
                    $error = "Invalid file extension!";
                } else {
                    // Generate unique filename
                    $newFileName = uniqid('profile_', true) . '.' . $fileExt;
                    $newFile = UPLOAD_DIR . $newFileName;
                    
                    // Move uploaded file
                    if(move_uploaded_file($fileTmpName, $newFile)){
                        $updateProfilePic = true;
                        
                        // Delete old profile picture if not default
                        if($profile_pic && $profile_pic !== 'assets/uploads/default-avatar.png' && file_exists($profile_pic)){
                            unlink($profile_pic);
                        }
                    } else {
                        $error = "Failed to upload file!";
                    }
                }
            }
            
            // Update database if no errors
            if(empty($error)){
                if($updateProfilePic){
                    $stmt = $conn->prepare("UPDATE users SET name=?, profile_pic=? WHERE id=?");
                    $stmt->bind_param("ssi", $newName, $newFile, $id);
                } else {
                    $stmt = $conn->prepare("UPDATE users SET name=? WHERE id=?");
                    $stmt->bind_param("si", $newName, $id);
                }
                
                if($stmt->execute()){
                    $_SESSION['user_name'] = $newName;
                    $success = "Profile updated successfully!";
                    
                    // Refresh data
                    $name = $newName;
                    if($updateProfilePic) $profile_pic = $newFile;
                } else {
                    $error = "Update failed!";
                }
                $stmt->close();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Profile</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#f0f2f5;padding:50px;}
.card{max-width:600px;margin:auto;}
.profile-pic{width:150px;height:150px;border-radius:50%;object-fit:cover;}
</style>
</head>
<body>

<div class="card shadow p-4">
<h2 class="text-center mb-4">Edit Profile</h2>

<?php if($error): ?>
    <div class='alert alert-danger'><?php echo escape($error); ?></div>
<?php endif; ?>

<?php if($success): ?>
    <div class='alert alert-success'><?php echo escape($success); ?></div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
    
    <div class="text-center mb-3">
        <?php if($profile_pic && file_exists($profile_pic)): ?>
            <img src="<?php echo escape($profile_pic); ?>" alt="Profile Picture" class="profile-pic mb-2">
        <?php else: ?>
            <img src="assets/uploads/default-avatar.png" alt="Default Avatar" class="profile-pic mb-2">
        <?php endif; ?>
    </div>
    
    <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control" value="<?php echo escape($name); ?>" required minlength="2">
    </div>
    
    <div class="mb-3">
        <label class="form-label">Email (cannot be changed)</label>
        <input type="email" class="form-control" value="<?php echo escape($email); ?>" disabled>
    </div>
    
    <div class="mb-3">
        <label class="form-label">Profile Picture</label>
        <input type="file" name="profile_pic" class="form-control" accept="image/jpeg,image/png,image/jpg">
        <small class="text-muted">Max 5MB. JPG, JPEG, or PNG only.</small>
    </div>
    
    <div class="d-grid gap-2">
        <button type="submit" class="btn btn-success">Update Profile</button>
        <a href="index.php" class="btn btn-secondary">Back to Home</a>
    </div>
</form>
</div>

</body>
</html>

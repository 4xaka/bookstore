<?php
require "config.php";
require "db.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: login.php");
    exit;
}

// CSRF protection
if(!verify_csrf_token($_GET['csrf_token'] ?? '')){
    die("Invalid security token!");
}

if(isset($_GET['id'])){
    $id = intval($_GET['id']); // Sanitize input
    
    // Prevent admin from deleting themselves
    if($id === $_SESSION['user_id']){
        die("You cannot delete your own account!");
    }
    
    // Get profile pic to delete file
    $stmt = $conn->prepare("SELECT profile_pic FROM users WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($profile_pic);
    $stmt->fetch();
    $stmt->close();
    
    // Delete user
    $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
    $stmt->bind_param("i", $id);
    
    if($stmt->execute()){
        // Delete profile picture if not default
        if($profile_pic && $profile_pic !== 'assets/uploads/default-avatar.png' && file_exists($profile_pic)){
            unlink($profile_pic);
        }
    }
    
    $stmt->close();
}

header("Location: admin_dashboard.php");
exit;
?>

<?php
require "config.php";
require "db.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: login.php");
    exit;
}

$users = $conn->query("SELECT id, name, email, role, profile_pic FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Panel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#f0f2f5;padding:50px;}
table img{width:50px;height:50px;border-radius:50%;object-fit:cover;}
.card{box-shadow:0 0 20px rgba(0,0,0,0.1);}
</style>
</head>
<body>

<div class="container">
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Admin Panel - User Management</h2>
    <a href="logout.php" class="btn btn-danger">Logout</a>
</div>

<div class="card">
<table class="table table-hover mb-0">
<thead class="table-dark">
<tr>
<th>ID</th>
<th>Profile</th>
<th>Name</th>
<th>Email</th>
<th>Role</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php while($row = $users->fetch_assoc()): ?>
<tr>
<td><?php echo escape($row['id']); ?></td>
<td>
    <?php if($row['profile_pic'] && file_exists($row['profile_pic'])): ?>
        <img src="<?php echo escape($row['profile_pic']); ?>" alt="Profile">
    <?php else: ?>
        <img src="assets/uploads/default-avatar.png" alt="Default">
    <?php endif; ?>
</td>
<td><?php echo escape($row['name']); ?></td>
<td><?php echo escape($row['email']); ?></td>
<td><span class="badge bg-<?php echo $row['role'] === 'admin' ? 'danger' : 'primary'; ?>"><?php echo escape($row['role']); ?></span></td>
<td>
    <a href="edit_user.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
    <?php if($row['id'] != $_SESSION['user_id']): ?>
        <a href="delete_user.php?id=<?php echo $row['id']; ?>&csrf_token=<?php echo generate_csrf_token(); ?>" 
           class="btn btn-sm btn-danger" 
           onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
    <?php endif; ?>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</div>

</body>
</html>

<?php
require "../../includes/admin_auth.php";
require "../../db.php";

$result = $conn->query("SELECT id,name,email,role FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Customers</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
<h2>Registered Users</h2>

<table class="table table-bordered">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Role</th>
</tr>

<?php while($user = $result->fetch_assoc()): ?>
<tr>
    <td><?php echo $user['id']; ?></td>
    <td><?php echo $user['name']; ?></td>
    <td><?php echo $user['email']; ?></td>
    <td><?php echo $user['role']; ?></td>
</tr>
<?php endwhile; ?>

</table>
</div>
</body>
</html>
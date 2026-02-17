<?php
require "../../includes/admin_auth.php";
require "../../db.php";

$result = $conn->query("SELECT * FROM categories ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Categories</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
<h2>Categories</h2>

<a href="create.php" class="btn btn-success mb-3">+ Add Category</a>

<table class="table table-bordered">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Actions</th>
</tr>

<?php while($cat = $result->fetch_assoc()): ?>
<tr>
    <td><?php echo $cat['id']; ?></td>
    <td><?php echo $cat['name']; ?></td>
    <td>
        <a href="edit.php?id=<?php echo $cat['id']; ?>" class="btn btn-primary btn-sm">Edit</a>
        <a href="delete.php?id=<?php echo $cat['id']; ?>" class="btn btn-danger btn-sm"
           onclick="return confirm('Delete category?')">Delete</a>
    </td>
</tr>
<?php endwhile; ?>

</table>
</div>
</body>
</html>
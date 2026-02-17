<?php
require "../../includes/admin_auth.php";
require "../../db.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Books</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <div class="mb-3 d-flex justify-content-between">

    <div>
        <a href="../index.php" class="btn btn-secondary">
            ← Back to Admin Dashboard
        </a>

        <a href="../../index.php" class="btn btn-primary">
            🏠 Go to Website Home
        </a>
    </div>

</div>
</head>
<body>

<div class="container mt-5">

<h2>Manage Books</h2>
<a href="create.php" class="btn btn-success mb-3">+ Add New Book</a>

<table class="table table-bordered table-striped">
<tr>
    <th>ID</th>
    <th>Image</th>
    <th>Title</th>
    <th>Author</th>
    <th>Price</th>
    <th>Actions</th>
</tr>

<?php
$result = $conn->query("SELECT id,title,author,price,image FROM books ORDER BY id DESC");

while($book = $result->fetch_assoc()):
?>

<tr>
    <td><?php echo $book['id']; ?></td>

    <td>
        <?php if(!empty($book['image'])): ?>
            <img src="../../<?php echo $book['image']; ?>" width="60">
        <?php else: ?>
            No Image
        <?php endif; ?>
    </td>

    <td><?php echo $book['title']; ?></td>
    <td><?php echo $book['author']; ?></td>
    <td>₹<?php echo $book['price']; ?></td>

    <td>
        <a href="edit.php?id=<?php echo $book['id']; ?>" class="btn btn-primary btn-sm">Edit</a>
        <a href="delete.php?id=<?php echo $book['id']; ?>" class="btn btn-danger btn-sm"
           onclick="return confirm('Delete this book?')">Delete</a>
    </td>
</tr>

<?php endwhile; ?>

</table>

</div>

</body>
</html>
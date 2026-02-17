<?php
require "../../includes/admin_auth.php";
require "../../db.php";

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM books WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$result = $stmt->get_result();
$book = $result->fetch_assoc();

if($_SERVER["REQUEST_METHOD"] === "POST"){

    $title  = $_POST['title'];
    $author = $_POST['author'];
    $price  = $_POST['price'];
    $category_id = $_POST['category_id'];

    $imagePath = $book['image']; // keep old image

    // If new image uploaded
    if(!empty($_FILES['image']['name'])){

        $targetDir = "../../assets/uploads/";

        if(!is_dir($targetDir)){
            mkdir($targetDir, 0777, true);
        }

        $fileName = time() . "_" . basename($_FILES["image"]["name"]);
        $targetFile = $targetDir . $fileName;

        if(move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)){

            // Delete old image
            if(!empty($book['image']) && file_exists("../../".$book['image'])){
                unlink("../../".$book['image']);
            }

            $imagePath = "assets/uploads/" . $fileName;
        }
    }

    $stmt = $conn->prepare(
        "UPDATE books 
         SET title=?, author=?, price=?, category_id=?, image=? 
         WHERE id=?"
    );

    $stmt->bind_param("ssdisi", $title, $author, $price, $category_id, $imagePath, $id);
    $stmt->execute();

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Book</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
<h2>Edit Book</h2>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label>Title</label>
<input type="text" name="title" class="form-control"
value="<?php echo $book['title']; ?>" required>
</div>

<div class="mb-3">
<label>Author</label>
<input type="text" name="author" class="form-control"
value="<?php echo $book['author']; ?>" required>
</div>

<div class="mb-3">
<label>Price</label>
<input type="number" step="0.01" name="price"
class="form-control" value="<?php echo $book['price']; ?>" required>
</div>

<div class="mb-3">
<label>Category</label>
<select name="category_id" class="form-control" required>
<?php
$cats = $conn->query("SELECT id,name FROM categories");
while($cat = $cats->fetch_assoc()):
?>
<option value="<?php echo $cat['id']; ?>"
<?php if($cat['id']==$book['category_id']) echo "selected"; ?>>
<?php echo $cat['name']; ?>
</option>
<?php endwhile; ?>
</select>
</div>

<div class="mb-3">
<label>Current Cover</label><br>
<?php if(!empty($book['image'])): ?>
    <img src="../../<?php echo $book['image']; ?>" width="100"><br>
<?php else: ?>
    No Image<br>
<?php endif; ?>
</div>

<div class="mb-3">
<label>Update Book Cover</label>
<input type="file" name="image" class="form-control" accept="image/*">
</div>

<button class="btn btn-primary">Update</button>
<a href="index.php" class="btn btn-secondary">Back</a>

</form>
</div>

</body>
</html>
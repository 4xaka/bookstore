<?php
require "../../includes/admin_auth.php";
require "../../db.php";

if($_SERVER["REQUEST_METHOD"] === "POST"){

    $title  = $_POST['title'];
    $author = $_POST['author'];
    $price  = $_POST['price'];
    $category_id = $_POST['category_id'];

    $imagePath = null;

    // Image Upload
    if(!empty($_FILES['image']['name'])){
        $targetDir = "../../assets/uploads/";

        // Create folder if not exists
        if(!is_dir($targetDir)){
            mkdir($targetDir, 0777, true);
        }

        $fileName = time() . "_" . basename($_FILES["image"]["name"]);
        $targetFile = $targetDir . $fileName;

        if(move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)){
            $imagePath = "assets/uploads/" . $fileName;
        }
    }

    $stmt = $conn->prepare(
        "INSERT INTO books (title, author, price, category_id, image) 
         VALUES (?, ?, ?, ?, ?)"
    );

    $stmt->bind_param("ssdis", $title, $author, $price, $category_id, $imagePath);
    $stmt->execute();

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Book</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
<h2>Add New Book</h2>

<form method="POST" enctype="multipart/form-data">

    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Author</label>
        <input type="text" name="author" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Price</label>
        <input type="number" step="0.01" name="price" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Category</label>
        <select name="category_id" class="form-control" required>
            <option value="">Select Category</option>

            <?php
            $cats = $conn->query("SELECT id, name FROM categories");
            while($cat = $cats->fetch_assoc()):
            ?>
                <option value="<?php echo $cat['id']; ?>">
                    <?php echo $cat['name']; ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="mb-3">
        <label>Book Image</label>
        <input type="file" name="image" class="form-control" accept="image/*">
    </div>

    <button type="submit" class="btn btn-success">Save Book</button>
    <a href="index.php" class="btn btn-secondary">Back</a>

</form>

</div>

</body>
</html>
<?php
require "config.php";
require "db.php";

if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    die("Invalid book ID");
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT * FROM books WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 0){
    die("Book not found");
}

$book = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?php echo escape($book['title']); ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<header class="bg-primary text-white text-center py-4">
<h1>Book Details</h1>
</header>

<div class="container mt-5">
<div class="row">

<div class="col-md-4 text-center">
<img src="<?php echo !empty($book['image']) ? escape($book['image']) : 'assets/images/no-image.png'; ?>" class="img-fluid" style="max-height:350px;">
</div>

<div class="col-md-8">

<h2><?php echo escape($book['title']); ?></h2>
<p><strong>Author:</strong> <?php echo escape($book['author']); ?></p>
<p><strong>Price:</strong> ₹<?php echo $book['price']; ?></p>
<p><strong>Pages:</strong> <?php echo $book['pages']; ?></p>
<p><strong>Publisher:</strong> <?php echo escape($book['publisher']); ?></p>
<p><strong>Year:</strong> <?php echo $book['publish_year']; ?></p>

<p>
<strong>Status:</strong>
<?php if($book['stock'] > 0): ?>
<span class="text-success">In Stock</span>
<?php else: ?>
<span class="text-danger">Out of Stock</span>
<?php endif; ?>
</p>

<p>
<strong>Rating:</strong>
⭐ <?php echo $book['rating']; ?> / 5
(<?php echo $book['total_reviews']; ?> reviews)
</p>

<hr>

<p><?php echo nl2br(escape($book['description'])); ?></p>

<?php if($book['stock'] > 0): ?>
<button onclick="addToCart(<?php echo $book['id']; ?>)" class="btn btn-success mt-3">
Add to Cart
</button>

<?php else: ?>
<button class="btn btn-secondary mt-3" disabled>Out of Stock</button>
<?php endif; ?>

<br><br>
<a href="books.php" class="btn btn-dark">← Back to Books</a>

</div>
</div>
</div>

</body>
</html>

<script>
function addToCart(id){
    fetch("ajax/add_to_cart.php",{
        method:"POST",
        headers:{"Content-Type":"application/json"},
        body: JSON.stringify({book_id:id})
    })
    .then(res=>res.json())
    .then(data=>{
        if(data.status==="login"){
            alert("Please login first");
            window.location="login.php";
        }
        else if(data.status==="added"){
            alert("Book added to cart!");
        }
    });
}
</script>

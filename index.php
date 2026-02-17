<?php
require "config.php";
require "db.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Online Bookstore</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>

<body>

<header class="bg-primary text-white text-center py-3">
    <h2 class="mb-0">Online Bookstore</h2>
</header>

<!-- NAVBAR -->
<nav class="p-2 bg-dark text-white text-center">
    <a href="index.php" class="mx-2 text-white text-decoration-none">Home</a>
    <a href="books.php" class="mx-2 text-white text-decoration-none">Books</a>
    <a href="about.php" class="mx-2 text-white text-decoration-none">About</a>
    <a href="contact.php" class="mx-2 text-white text-decoration-none">Contact</a>

<?php if(isset($_SESSION['user_id'])): ?>
    <a href="dashboard.php" class="mx-2 text-white text-decoration-none">Dashboard</a>
    <a href="edit_profile.php" class="mx-2 text-white text-decoration-none">Profile</a>
    <a href="cart.php" class="mx-2 text-warning text-decoration-none">Cart</a>
    <a href="my_orders.php" class="mx-2 text-white text-decoration-none">My Orders</a>
    <a href="logout.php" class="mx-2 text-white text-decoration-none">Logout</a>
<?php else: ?>
    <a href="login.php" class="mx-2 text-white text-decoration-none">Login</a>
    <a href="register.php" class="mx-2 text-white text-decoration-none">Register</a>
<?php endif; ?>

<?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
    <a href="admin/index.php" class="mx-2 text-danger text-decoration-none">Admin</a>
<?php endif; ?>

</nav>

<section class="container mt-3">

    <!-- HERO -->
    <div class="text-center mb-4">
        <h2>Welcome to Our Bookstore</h2>

        <?php if(isset($_SESSION['user_id'])): ?>
            <p>
                Hello,
                <strong>
                <?php echo isset($_SESSION['user_name']) ? escape($_SESSION['user_name']) : 'User'; ?>
                </strong>!
                Browse our featured books below.
            </p>
        <?php else: ?>
            <p>Discover amazing books. Login or register to purchase.</p>
        <?php endif; ?>
    </div>
    <!-- FEATURED BOOKS -->
    <h3 class="text-center mb-4">Featured Books</h3>
    <div class="row">

    <?php
    $result = $conn->query("SELECT id,title,author,price,image FROM books WHERE featured=1 LIMIT 3");

    if($result && $result->num_rows > 0):
    while($book = $result->fetch_assoc()):
    ?>

    <div class="col-md-4 mb-4">
        <div class="card text-center p-3 shadow-sm h-100">

                <img src="<?php echo !empty($book['image']) ? $book['image'] : 'assets/images/no-image.png'; ?>"
        class="img-fluid rounded mb-2"
        style="height:220px; object-fit:cover;">

            <h5><?php echo escape($book['title']); ?></h5>
            <p><?php echo escape($book['author']); ?></p>

            <strong class="d-block mb-3">₹<?php echo $book['price']; ?></strong>

            <a href="book_details.php?id=<?php echo $book['id']; ?>"
               class="btn btn-outline-primary btn-sm w-100 mb-2">
               View Details
            </a>

            <?php if(isset($_SESSION['user_id'])): ?>
                <button class="btn btn-success btn-sm w-100"
                        onclick="addToCart(<?php echo $book['id']; ?>)">
                    Add to Cart
                </button>
            <?php else: ?>
                <a href="login.php" class="btn btn-warning btn-sm w-100">
                    Login to Buy
                </a>
            <?php endif; ?>

        </div>
    </div>

    <?php endwhile; else: echo "<p class='text-center'>No featured books available.</p>"; endif; ?>

    </div>

    <!-- CART + CHECKOUT + BROWSE -->
    <div class="mt-4 d-flex justify-content-between align-items-center">

        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="cart.php" class="btn btn-warning">
                🛒 View Cart
            </a>

            <a href="checkout.php" class="btn btn-success">
                Proceed to Checkout
            </a>
        <?php endif; ?>

        <a href="books.php" class="btn btn-primary">
            Browse All Books
        </a>

    </div>

</section>

<footer class="text-center p-3 bg-dark text-white mt-5">
    <small>&copy; 2026 Online Bookstore | All rights reserved</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
function addToCart(bookId){
    fetch("ajax/add_to_cart.php",{
        method:"POST",
        headers:{"Content-Type":"application/json"},
        body:JSON.stringify({book_id:bookId})
    })
    .then(res=>res.json())
    .then(data=>{
        if(data.status==="added"){
            alert("Book added to cart!");
        } else if(data.status==="login"){
            window.location="login.php";
        }
    });
}
</script>

</body>
</html>
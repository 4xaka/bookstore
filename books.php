<?php
require "config.php";
require "db.php";

/* ------------------ PAGINATION ------------------ */
$limit = 8;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = $page < 1 ? 1 : $page;
$offset = ($page - 1) * $limit;

/* ------------------ FILTERS ------------------ */
$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';

$sql = "FROM books 
        LEFT JOIN categories ON books.category_id = categories.id";

$conditions = [];
$params = [];
$types = "";

if(!empty($search)){
    $conditions[] = "(books.title LIKE ? OR books.author LIKE ?)";
    $like = "%{$search}%";
    $params[] = $like;
    $params[] = $like;
    $types .= "ss";
}

if(!empty($category)){
    $conditions[] = "books.category_id = ?";
    $params[] = $category;
    $types .= "i";
}

if(!empty($conditions)){
    $sql .= " WHERE " . implode(" AND ", $conditions);
}

/* ------------------ TOTAL COUNT ------------------ */
$countSql = "SELECT COUNT(*) as total " . $sql;

if(!empty($params)){
    $countStmt = $conn->prepare($countSql);
    $countStmt->bind_param($types, ...$params);
    $countStmt->execute();
    $countResult = $countStmt->get_result();
    $totalBooks = $countResult->fetch_assoc()['total'];
} else {
    $totalBooks = $conn->query($countSql)->fetch_assoc()['total'];
}

$totalPages = ceil($totalBooks / $limit);

/* ------------------ FETCH BOOKS ------------------ */
$dataSql = "SELECT books.*, categories.name AS category_name "
          . $sql .
          " ORDER BY books.id DESC LIMIT $limit OFFSET $offset";

if(!empty($params)){
    $stmt = $conn->prepare($dataSql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query($dataSql);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Browse Books</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>

<body>

<!-- HEADER -->
<header class="bg-primary text-white text-center py-3">
    <h2 class="mb-0">Online Bookstore</h2>
</header>

<!-- NAVBAR -->
<nav class="p-2 bg-dark text-white text-center">
    <a href="index.php" class="mx-2 text-white text-decoration-none">Home</a>
    <a href="books.php" class="mx-2 text-warning text-decoration-none">Books</a>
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

<section class="container mt-4">

<h2 class="text-center mb-4">Browse Books</h2>

<!-- SEARCH + FILTER -->
<form method="GET" class="row mb-4">
    <div class="col-md-5">
        <input type="text" name="search"
               value="<?php echo htmlspecialchars($search); ?>"
               class="form-control"
               placeholder="Search by title or author">
    </div>

    <div class="col-md-4">
        <select name="category" class="form-control">
            <option value="">All Categories</option>
            <?php
            $cats = $conn->query("SELECT id,name FROM categories");
            while($cat = $cats->fetch_assoc()):
            ?>
            <option value="<?php echo $cat['id']; ?>"
                <?php if($category == $cat['id']) echo "selected"; ?>>
                <?php echo $cat['name']; ?>
            </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="col-md-3">
        <button class="btn btn-primary w-100">Filter</button>
    </div>
</form>

<div class="row">

<?php if($result && $result->num_rows > 0): ?>
<?php while($book = $result->fetch_assoc()): ?>

<div class="col-md-3 mb-4">
    <div class="card h-100 shadow-sm text-center p-3">

        <img src="<?php echo !empty($book['image']) ? $book['image'] : 'assets/images/no-image.png'; ?>"
             class="img-fluid rounded mb-2"
             style="height:200px; object-fit:cover;">

        <h6><?php echo htmlspecialchars($book['title']); ?></h6>
        <p class="text-muted"><?php echo htmlspecialchars($book['author']); ?></p>

        <small class="text-secondary">
            <?php echo htmlspecialchars($book['category_name'] ?? ''); ?>
        </small>

        <strong class="d-block my-2">₹<?php echo $book['price']; ?></strong>

        <a href="book_details.php?id=<?php echo $book['id']; ?>"
           class="btn btn-outline-primary btn-sm mb-2">
            View Details
        </a>

        <?php if(isset($_SESSION['user_id'])): ?>
            <button class="btn btn-success btn-sm"
                    onclick="addToCart(<?php echo $book['id']; ?>)">
                Add to Cart
            </button>
        <?php else: ?>
            <a href="login.php" class="btn btn-warning btn-sm">
                Login to Buy
            </a>
        <?php endif; ?>

    </div>
</div>

<?php endwhile; ?>
<?php else: ?>
    <p class="text-center">No books found.</p>
<?php endif; ?>

</div>

<!-- PAGINATION -->
<?php if($totalPages > 1): ?>
<nav class="mt-4">
<ul class="pagination justify-content-center">

<?php for($i = 1; $i <= $totalPages; $i++): ?>
<li class="page-item <?php if($i == $page) echo 'active'; ?>">
<a class="page-link"
href="?search=<?php echo urlencode($search); ?>&category=<?php echo $category; ?>&page=<?php echo $i; ?>">
<?php echo $i; ?>
</a>
</li>
<?php endfor; ?>

</ul>
</nav>
<?php endif; ?>

</section>

<footer class="text-center p-3 bg-dark text-white mt-5">
    <small>&copy; 2026 Online Bookstore | All rights reserved</small>
</footer>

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
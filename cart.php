<?php
require "config.php";
require "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
SELECT cart.id, books.title, books.price, books.image, cart.quantity
FROM cart
JOIN books ON cart.book_id = books.id
WHERE cart.user_id=?
");
$stmt->bind_param("i",$user_id);
$stmt->execute();
$result = $stmt->get_result();

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Your Cart</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

<h2>Your Cart</h2>
<hr>

<?php if($result->num_rows == 0): ?>

<p>Your cart is empty.</p>
<a href="books.php" class="btn btn-primary">Browse Books</a>

<?php else: ?>

<table class="table table-bordered text-center align-middle">
<tr>
<th>Book</th>
<th>Price</th>
<th>Qty</th>
<th>Total</th>
<th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()):
$itemTotal = $row['price'] * $row['quantity'];
$total += $itemTotal;
?>

<tr>
<td>
<img src="<?php echo $row['image']; ?>" height="80"><br>
<?php echo escape($row['title']); ?>
</td>

<td>₹<?php echo $row['price']; ?></td>

<td>
<input type="number" min="1" value="<?php echo $row['quantity']; ?>" 
onchange="updateQty(<?php echo $row['id']; ?>, this.value)">
</td>

<td>₹<?php echo $itemTotal; ?></td>

<td>
<button onclick="removeItem(<?php echo $row['id']; ?>)" class="btn btn-danger btn-sm">Remove</button>
</td>
</tr>

<?php endwhile; ?>

</table>

<h4>Total: ₹<?php echo $total; ?></h4>

<a href="checkout.php" class="btn btn-success">Proceed to Checkout</a>

<?php endif; ?>

</div>

<script>

function updateQty(id,qty){
fetch("ajax/update_cart.php",{
method:"POST",
headers:{"Content-Type":"application/json"},
body:JSON.stringify({id:id,qty:qty})
}).then(()=>location.reload());
}

function removeItem(id){
fetch("ajax/remove_from_cart.php",{
method:"POST",
headers:{"Content-Type":"application/json"},
body:JSON.stringify({id:id})
}).then(()=>location.reload());
}

</script>

</body>
</html>

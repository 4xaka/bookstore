<?php
require "config.php";
require "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// fetch cart items
$stmt = $conn->prepare("
SELECT books.title, books.price, cart.quantity
FROM cart
JOIN books ON cart.book_id = books.id
WHERE cart.user_id=?
");
$stmt->bind_param("i",$user_id);
$stmt->execute();
$result = $stmt->get_result();

$total = 0;
$items = [];

while($row = $result->fetch_assoc()){
    $row['subtotal'] = $row['price'] * $row['quantity'];
    $total += $row['subtotal'];
    $items[] = $row;
}

if(empty($items)){
    die("Cart is empty");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Checkout</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

<h2>Checkout</h2>
<hr>

<h4>Order Summary</h4>

<ul class="list-group mb-3">
<?php foreach($items as $item): ?>
<li class="list-group-item d-flex justify-content-between">
<?php echo escape($item['title']); ?>
<span>₹<?php echo $item['subtotal']; ?></span>
</li>
<?php endforeach; ?>

<li class="list-group-item d-flex justify-content-between">
<strong>Total</strong>
<strong>₹<?php echo $total; ?></strong>
</li>
</ul>

<form method="POST" action="place_order.php">

<div class="mb-3">
<label>Shipping Address</label>
<textarea name="address" class="form-control" required></textarea>
</div>

<div class="mb-3">
<label>Payment Method</label>
<select name="payment" class="form-control">
<option value="cod">Cash on Delivery</option>
<option value="upi">UPI</option>
<option value="card">Card</option>
</select>
</div>

<button class="btn btn-success w-100">Place Order</button>

</form>

</div>

</body>
</html>

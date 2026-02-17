<?php
require "config.php";
require "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
SELECT * FROM orders
WHERE user_id=?
ORDER BY created_at DESC
");
$stmt->bind_param("i",$user_id);
$stmt->execute();
$orders = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<title>My Orders</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

<h2>My Orders</h2>
<hr>

<?php if($orders->num_rows == 0): ?>
<p>No orders yet.</p>
<?php else: ?>

<?php while($order = $orders->fetch_assoc()): ?>

<div class="card mb-4">
<div class="card-body">

<h5>Order #: <?php echo $order['order_number']; ?></h5>
<p>Total: ₹<?php echo $order['total_amount']; ?></p>
<p>Payment: <?php echo ucfirst($order['payment_method']); ?></p>
<p>Date: <?php echo $order['created_at']; ?></p>

<hr>

<strong>Items:</strong>

<ul>
<?php
$stmt2 = $conn->prepare("
SELECT books.title, order_items.quantity
FROM order_items
JOIN books ON order_items.book_id = books.id
WHERE order_items.order_id=?
");
$stmt2->bind_param("i",$order['id']);
$stmt2->execute();
$items = $stmt2->get_result();

while($item = $items->fetch_assoc()):
?>
<li>
<?php echo escape($item['title']); ?>
(<?php echo $item['quantity']; ?>)
</li>
<?php endwhile; ?>
</ul>

</div>
</div>

<?php endwhile; ?>
<?php endif; ?>

</div>

</body>
</html>

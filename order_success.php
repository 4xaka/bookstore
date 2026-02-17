<?php
$order = $_GET['order'] ?? '';
?>

<h2>Order Placed Successfully 🎉</h2>
<p>Your Order Number:</p>
<h3><?php echo htmlspecialchars($order); ?></h3>

<a href="books.php">Continue Shopping</a>

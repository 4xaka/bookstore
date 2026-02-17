<?php
require "../../includes/admin_auth.php";
require "../../db.php";

/* ✅ Handle Status Update */
if(isset($_POST['order_id']) && isset($_POST['status'])){
    $stmt = $conn->prepare("UPDATE orders SET status=? WHERE id=?");
    $stmt->bind_param("si", $_POST['status'], $_POST['order_id']);
    $stmt->execute();
}

/* ✅ Fetch Orders */
$result = $conn->query("
    SELECT orders.*, users.email
    FROM orders
    LEFT JOIN users ON orders.user_id = users.id
    ORDER BY orders.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Orders</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
<h2>All Orders</h2>

<table class="table table-bordered table-striped">
<tr>
    <th>ID</th>
    <th>User</th>
    <th>Total</th>
    <th>Status</th>
</tr>

<?php while($order = $result->fetch_assoc()): ?>
<tr>
    <td><?php echo $order['id']; ?></td>
    <td><?php echo $order['email']; ?></td>
    <td>₹<?php echo $order['total_amount']; ?></td>
    <td>
        <form method="POST">
            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
            <select name="status" class="form-select"
                    onchange="this.form.submit()">

                <?php
                $statuses = ['Pending','Processing','Shipped','Delivered'];
                foreach($statuses as $status):
                ?>
                <option value="<?php echo $status; ?>"
                    <?php if(($order['status'] ?? 'Pending') == $status) echo "selected"; ?>>
                    <?php echo $status; ?>
                </option>
                <?php endforeach; ?>

            </select>
        </form>
    </td>
</tr>
<?php endwhile; ?>

</table>

</div>

</body>
</html>
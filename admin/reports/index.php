<?php
require "../../includes/admin_auth.php";
require "../../db.php";

$totalBooks = $conn->query("SELECT COUNT(*) as total FROM books")->fetch_assoc()['total'];
$totalUsers = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
$totalOrders = $conn->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc()['total'];
$totalRevenue = $conn->query("SELECT SUM(total_amount) as total FROM orders")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Reports</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
<h2>Sales Report</h2>

<div class="row text-center">

<div class="col-md-3">
    <div class="card p-3 shadow-sm">
        <h4><?php echo $totalBooks; ?></h4>
        <p>Total Books</p>
    </div>
</div>

<div class="col-md-3">
    <div class="card p-3 shadow-sm">
        <h4><?php echo $totalUsers; ?></h4>
        <p>Total Users</p>
    </div>
</div>

<div class="col-md-3">
    <div class="card p-3 shadow-sm">
        <h4><?php echo $totalOrders; ?></h4>
        <p>Total Orders</p>
    </div>
</div>

<div class="col-md-3">
    <div class="card p-3 shadow-sm">
        <h4>₹<?php echo $totalRevenue ?? 0; ?></h4>
        <p>Total Revenue</p>
    </div>
</div>

</div>
</div>
</body>
</html>
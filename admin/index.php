
<?php
require "../includes/admin_auth.php";
require "../db.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

<h2>Admin Dashboard</h2>
<hr>

<div class="row">

<div class="col-md-3">
    <div class="card p-3 text-center shadow-sm">
        <h5>Manage Books</h5>
        <a href="books/index.php" class="btn btn-primary btn-sm">Open</a>
    </div>
</div>

<div class="col-md-3">
    <div class="card p-3 text-center shadow-sm">
        <h5>Orders</h5>
        <a href="orders/index.php" class="btn btn-primary btn-sm">Open</a>
    </div>
</div>

<div class="col-md-3">
    <div class="card p-3 text-center shadow-sm">
        <h5>Customers</h5>
        <a href="customers/index.php" class="btn btn-primary btn-sm">Open</a>
    </div>
</div>

<div class="col-md-3">
    <div class="card p-3 text-center shadow-sm">
        <h5>Reports</h5>
        <a href="reports/index.php" class="btn btn-primary btn-sm">Open</a>
    </div>
</div>

</div>

</div>

</body>
</html>
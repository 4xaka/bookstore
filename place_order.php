<?php
require "config.php";
require "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$address = $_POST['address'];
$payment = $_POST['payment'];

// get cart items
$stmt = $conn->prepare("
SELECT book_id, quantity, books.price
FROM cart
JOIN books ON cart.book_id = books.id
WHERE user_id=?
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
    die("Cart empty");
}

// create order number
$order_no = "ORD-" . time();

// insert order
$stmt = $conn->prepare("
INSERT INTO orders(user_id,order_number,total_amount,shipping_address,payment_method)
VALUES(?,?,?,?,?)
");
$stmt->bind_param("isdss",$user_id,$order_no,$total,$address,$payment);
$stmt->execute();

$order_id = $conn->insert_id;

// insert order items
foreach($items as $item){
$stmt = $conn->prepare("
INSERT INTO order_items(order_id,book_id,quantity,price,subtotal)
VALUES(?,?,?,?,?)
");
$stmt->bind_param("iiidd",$order_id,$item['book_id'],$item['quantity'],$item['price'],$item['subtotal']);
$stmt->execute();
}

// clear cart
$stmt = $conn->prepare("DELETE FROM cart WHERE user_id=?");
$stmt->bind_param("i",$user_id);
$stmt->execute();

header("Location: order_success.php?order=".$order_no);
exit;

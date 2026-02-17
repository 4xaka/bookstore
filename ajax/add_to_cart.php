<?php
require "../config.php";
require "../db.php";

if(!isset($_SESSION['user_id'])){
    echo json_encode(["status"=>"login"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$book_id = (int)$data['book_id'];
$user_id = $_SESSION['user_id'];

// check if already in cart
$stmt = $conn->prepare("SELECT id, quantity FROM cart WHERE user_id=? AND book_id=?");
$stmt->bind_param("ii",$user_id,$book_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows > 0){
    $row = $result->fetch_assoc();
    $newQty = $row['quantity'] + 1;

    $update = $conn->prepare("UPDATE cart SET quantity=? WHERE id=?");
    $update->bind_param("ii",$newQty,$row['id']);
    $update->execute();
} else {
    $insert = $conn->prepare("INSERT INTO cart(user_id,book_id,quantity) VALUES(?,?,1)");
    $insert->bind_param("ii",$user_id,$book_id);
    $insert->execute();
}

echo json_encode(["status"=>"added"]);

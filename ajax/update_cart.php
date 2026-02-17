<?php
require "../config.php";
require "../db.php";

$data = json_decode(file_get_contents("php://input"), true);

$id = (int)$data['id'];
$qty = (int)$data['qty'];

$stmt = $conn->prepare("UPDATE cart SET quantity=? WHERE id=?");
$stmt->bind_param("ii",$qty,$id);
$stmt->execute();

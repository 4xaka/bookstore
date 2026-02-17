<?php
require "../config.php";
require "../db.php";

$data = json_decode(file_get_contents("php://input"), true);

$id = (int)$data['id'];

$stmt = $conn->prepare("DELETE FROM cart WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();

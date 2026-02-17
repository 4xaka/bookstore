<?php
require "../../includes/admin_auth.php";
require "../../db.php";

$id = $_GET['id'] ?? 0;

$stmt = $conn->prepare("DELETE FROM books WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();

header("Location: index.php");
exit;
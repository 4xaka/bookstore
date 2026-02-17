<?php
require_once __DIR__ . "/../config.php";

if(!isset($_SESSION['user_id'])){
    header("Location: /mj/login.php");
    exit;
}

if($_SESSION['role'] !== 'admin'){
    echo "<h2>Access Denied — Admins only</h2>";
    exit;
}

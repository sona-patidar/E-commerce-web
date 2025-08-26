<?php
session_start();
include '../config/db.php';
if($_SESSION['role'] != 'admin'){ header("Location: ../public/login.php"); exit(); }

if(isset($_GET['id'])){
    $id = $_GET['id'];

    // Delete product
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: manage_products.php");
exit();
?>

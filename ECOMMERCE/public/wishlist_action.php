<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Login required']);
    exit;
}

$user_id = $_SESSION['user_id'];
$product_id = (int)($_POST['product_id'] ?? 0);

if (!$product_id) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid product']);
    exit;
}

// Check if already in wishlist
$stmt = $pdo->prepare("SELECT id FROM wishlist WHERE user_id=? AND product_id=?");
$stmt->execute([$user_id, $product_id]);

if ($stmt->rowCount() > 0) {
    // Remove
    $pdo->prepare("DELETE FROM wishlist WHERE user_id=? AND product_id=?")->execute([$user_id, $product_id]);
    echo json_encode(['status' => 'removed']);
    exit;
} else {
    // Add
    $pdo->prepare("INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)")->execute([$user_id, $product_id]);
    echo json_encode(['status' => 'added']);
    exit;
}
?>

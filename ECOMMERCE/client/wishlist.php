<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'client') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Remove from wishlist
if (isset($_GET['remove_id'])) {
    $remove_id = (int)$_GET['remove_id'];
    $stmt = $pdo->prepare("DELETE FROM wishlist WHERE user_id=? AND product_id=?");
    $stmt->execute([$user_id, $remove_id]);
    header("Location: wishlist.php");
    exit;
}

// Fetch wishlist items
$stmt = $pdo->prepare("
    SELECT w.product_id, p.name, p.price, p.image
    FROM wishlist w
    JOIN products p ON w.product_id = p.id
    WHERE w.user_id=?
");
$stmt->execute([$user_id]);
$wishlist = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>❤️ My Wishlist</title>
<style>
    body {
        font-family: 'Segoe UI', Arial, sans-serif;
        background: #f8f9fb;
        margin: 0;
        padding: 0;
    }
    .container {
        max-width: 1100px;
        margin: 40px auto;
        padding: 20px;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    h2 {
        margin: 0 0 20px;
        color: #333;
        font-weight: 600;
    }
    a.back-btn {
        display: inline-block;
        margin-bottom: 20px;
        text-decoration: none;
        background: #007bff;
        color: #fff;
        padding: 8px 14px;
        border-radius: 6px;
        font-size: 14px;
    }
    a.back-btn:hover { background:#0056b3; }
    table {
        width: 100%;
        border-collapse: collapse;
    }
    th, td {
        padding: 14px;
        text-align: left;
    }
    th {
        background: #007bff;
        color: #fff;
        font-weight: 500;
    }
    tr {
        border-bottom: 1px solid #eee;
    }
    tr:hover {
        background: #f9fcff;
    }
    img {
        width: 70px;
        height: 70px;
        object-fit: cover;
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    .product-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .btn {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 14px;
        cursor: pointer;
        text-decoration: none;
        transition: 0.2s;
    }
    .btn-remove {
        background: #dc3545;
        color: #fff;
        border: none;
    }
    .btn-remove:hover { background: #b02a37; }
    .btn-cart {
        background: #28a745;
        color: #fff;
        border: none;
    }
    .btn-cart:hover { background: #218838; }
    .empty-box {
        text-align: center;
        padding: 50px 20px;
        color: #777;
    }
    .empty-box a {
        color: #007bff;
        text-decoration: none;
        font-weight: 500;
    }
    .empty-box a:hover { text-decoration: underline; }
</style>
</head>
<body>

<div class="container">
    <h2>❤️ My Wishlist</h2>
    <a href="index.php" class="back-btn">⬅ Back to Dashboard</a>

    <?php if(empty($wishlist)): ?>
        <div class="empty-box">
            <p>Your wishlist is empty.</p>
            <p><a href="../public/products.php">Browse Products</a></p>
        </div>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th style="width:200px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($wishlist as $item): ?>
                <tr>
                    <td>
                        <div class="product-info">
                            <img src="<?= htmlspecialchars($item['image'] ? "../uploads/{$item['image']}" : "../assets/images/placeholder.jpg") ?>" alt="">
                            <span><?= htmlspecialchars($item['name']) ?></span>
                        </div>
                    </td>
                    <td>₹<?= number_format($item['price'], 2) ?></td>
                    <td>
                        <a class="btn btn-remove" href="wishlist.php?remove_id=<?= $item['product_id'] ?>">❌ Remove</a>
                        <form method="post" action="cart.php" style="display:inline;">
                            <input type="hidden" name="product_id" value="<?= $item['product_id'] ?>">
                            <input type="hidden" name="quantity" value="1">
                            <button class="btn btn-cart" type="submit" name="add_to_cart">🛒 Add to Cart</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

</body>
</html>

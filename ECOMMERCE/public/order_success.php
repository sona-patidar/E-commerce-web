<?php
session_start();
require_once __DIR__ . '/../config/db.php';

$orderId = (int)($_GET['id'] ?? 0);
if ($orderId <= 0) { header("Location: /public/index.php"); exit; }

$ord = $pdo->prepare("SELECT o.id, o.total, o.status, o.created_at, u.name FROM orders o JOIN users u ON o.user_id=u.id WHERE o.id=?");
$ord->execute([$orderId]);
$order = $ord->fetch(PDO::FETCH_ASSOC);

$itemsStmt = $pdo->prepare("SELECT oi.product_id, oi.quantity, oi.price, p.name FROM order_items oi JOIN products p ON p.id=oi.product_id WHERE oi.order_id=?");
$itemsStmt->execute([$orderId]);
$items = $itemsStmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Order Placed | MyShop</title>
  <style>
    body{font-family:system-ui,Arial;margin:0;background:#f7f7f7}
    header{padding:14px 22px;background:#111;color:#fff}
    .nav a{color:#fff;margin-right:12px;text-decoration:none}
    .container{max-width:800px;margin:30px auto;background:#fff;padding:22px;border-radius:12px;border:1px solid #eee}
    table{width:100%;border-collapse:collapse;margin-top:10px}
    th,td{padding:10px;border-bottom:1px solid #eee;text-align:left}
  </style>
</head>
<body>
<header>
  <div class="nav">
    <a href="./index.php">Home</a>
    <a href="./products.php">Products</a>
  </div>
</header>

<div class="container">
  <h2>Thank you! Your order is placed.</h2>
  <?php if($order): ?>
    <p><strong>Order #<?= (int)$order['id'] ?></strong> | Status: <?= htmlspecialchars($order['status']) ?> | Date: <?= htmlspecialchars($order['created_at']) ?></p>
    <p>Customer: <?= htmlspecialchars($order['name']) ?></p>
    <table>
      <thead><tr><th>Item</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr></thead>
      <tbody>
        <?php foreach($items as $it): ?>
          <tr>
            <td><?=htmlspecialchars($it['name'])?></td>
            <td><?= (int)$it['quantity'] ?></td>
            <td>₹<?=number_format($it['price'],2)?></td>
            <td>₹<?=number_format($it['price']*$it['quantity'],2)?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <h3 style="text-align:right;">Total: ₹<?= number_format($order['total'],2) ?></h3>
    <p><a href="./index.php">Continue shopping →</a></p>
  <?php else: ?>
    <p>Order not found.</p>
  <?php endif; ?>
</div>
</body>
</html>

<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: ./login.php");
  exit;
}
if (empty($_SESSION['cart'])) {
  header("Location: ./cart.php");
  exit;
}

// Fetch cart items
$ids = array_map('intval', array_keys($_SESSION['cart']));
$in  = implode(',', array_fill(0, count($ids), '?'));
$stmt = $pdo->prepare("SELECT id, name, price, stock FROM products WHERE id IN ($in)");
$stmt->execute($ids);
$products = [];
$total = 0.0;

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
  $pid = (int)$row['id'];
  $qty = min((int)$_SESSION['cart'][$pid], (int)$row['stock']); // ensure stock
  if ($qty <= 0) continue;
  $line = $qty * (float)$row['price'];
  $total += $line;
  $products[] = ['id'=>$pid,'name'=>$row['name'],'price'=>$row['price'],'qty'=>$qty];
}

// Handle confirm
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm'])) {
  $pdo->beginTransaction();
  try {
    // Create order
    $ins = $pdo->prepare("INSERT INTO orders (user_id, total, status) VALUES (?, ?, 'pending')");
    $ins->execute([$_SESSION['user_id'], $total]);
    $orderId = (int)$pdo->lastInsertId();

    // Items + reduce stock
    $insItem = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    $updStock = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");
    foreach ($products as $p) {
      $insItem->execute([$orderId, $p['id'], $p['qty'], $p['price']]);
      $updStock->execute([$p['qty'], $p['id'], $p['qty']]);
    }

    $pdo->commit();
    $_SESSION['cart'] = []; // clear
    header("Location: ./order_success.php?id=".$orderId);
    exit;
  } catch (Exception $e) {
    $pdo->rollBack();
    $error = "Checkout failed: " . $e->getMessage();
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Checkout | MyShop</title>
  <style>
    body{font-family:system-ui,Arial;margin:0}
    header{padding:14px 22px;background:#111;color:#fff}
    .nav a{color:#fff;margin-right:12px;text-decoration:none}
    .container{max-width:800px;margin:20px auto;padding:0 16px}
    table{width:100%;border-collapse:collapse}
    th,td{padding:10px;border-bottom:1px solid #eee;text-align:left}
    .btn{padding:10px 14px;border:1px solid #111;border-radius:8px;background:#111;color:#fff;cursor:pointer}
    .right{text-align:right}
    .error{color:#b00020;margin:8px 0}
  </style>
</head>
<body>
<header>
  <div class="nav">
    <a href="./index.php">Home</a>
    <a href="./products.php">Products</a>
    <a href="./cart.php">Cart</a>
    <a style="float:right" href="./login.php">Logout</a>
  </div>
</header>

<div class="container">
  <h2>Checkout</h2>
  <?php if(!empty($error)): ?><div class="error"><?=htmlspecialchars($error)?></div><?php endif; ?>
  <table>
    <thead><tr><th>Item</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr></thead>
    <tbody>
      <?php foreach($products as $p): ?>
        <tr>
          <td><?=htmlspecialchars($p['name'])?></td>
          <td>₹<?=number_format($p['price'],2)?></td>
          <td><?= (int)$p['qty'] ?></td>
          <td>₹<?=number_format($p['qty']*$p['price'],2)?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <div class="right" style="margin-top:12px;font-size:18px;"><strong>Total: ₹<?=number_format($total,2)?></strong></div>

  <form method="post" action="" class="right" style="margin-top:16px">
    <!-- In real app you would collect shipping + payment details -->
    <button class="btn" name="confirm" value="1" type="submit">Place Order (COD)</button>
  </form>
</div>
</body>
</html>

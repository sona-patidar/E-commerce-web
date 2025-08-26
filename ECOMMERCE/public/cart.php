<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['cart'])) { $_SESSION['cart'] = []; }

// Update quantities
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['update'])) {
    foreach ($_POST['qty'] as $pid => $qty) {
      $pid = (int)$pid; $qty = max(0,(int)$qty);
      if ($qty === 0) { unset($_SESSION['cart'][$pid]); }
      else {
        // cap to stock
        $ps = $pdo->prepare("SELECT stock FROM products WHERE id=?");
        $ps->execute([$pid]);
        $stock = (int)$ps->fetchColumn();
        $_SESSION['cart'][$pid] = min($qty, $stock);
      }
    }
  } elseif (isset($_POST['remove'])) {
    $pid = (int)$_POST['remove'];
    unset($_SESSION['cart'][$pid]);
  }
  header("Location: ./cart.php");
  exit;
}

// Load products in cart
$items = [];
$total = 0.0;
if (!empty($_SESSION['cart'])) {
  $ids = array_map('intval', array_keys($_SESSION['cart']));
  $in  = implode(',', array_fill(0, count($ids), '?'));
  $stmt = $pdo->prepare("SELECT id, name, price, image FROM products WHERE id IN ($in)");
  $stmt->execute($ids);
  $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
  foreach ($rows as $r) {
    $qty = (int)$_SESSION['cart'][$r['id']];
    $line = $qty * (float)$r['price'];
    $total += $line;
    $items[] = ['id'=>$r['id'],'name'=>$r['name'],'price'=>$r['price'],'qty'=>$qty,'image'=>$r['image'],'line'=>$line];
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>Your Cart | MyShop</title>
  <style>
   body {
  font-family: system-ui, Arial;
  margin: 0;
}
header {
  padding: 14px 22px;
  background: #111;
  color: #fff;
    width: 390px;

}
.nav a {
  color: #fff;
  margin-right: 12px;
  text-decoration: none;
}
.container {
  max-width: 1000px;
  margin: 20px auto;
  padding: 0 16px;
}
table {
  width: 100%;
  border-collapse: collapse;
}
th, td {
  padding: 10px;
  border-bottom: 1px solid #eee;
  text-align: left;
}
img {
  width: 64px;
  height: 64px;
  object-fit: cover;
  border: 1px solid #eee;
  border-radius: 6px;
}
input[type=number] {
  width: 80px;
  padding: 6px;
  border: 1px solid #ddd;
  border-radius: 8px;
}
.btn {
  padding: 8px 12px;
  border: 1px solid #111;
  border-radius: 8px;
  background: #111;
  color: #fff;
  cursor: pointer;
}
.btn-link {
  border: 1px solid #ddd;
  background: #fff;
  color: #111;
  text-decoration: none;
  padding: 8px 12px;
  border-radius: 8px;
}
.right {
  text-align: right;
}

/* ✅ Responsive for mobile */
@media (max-width: 768px) {
  table, thead, tbody, th, td, tr {
    display: block;
    width: 100%;
  }

  thead {
    display: none; /* hide table headers */
  }

  tr {
    margin-bottom: 16px;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 10px;
    background: #fafafa;
  }

  td {
    padding: 8px 0;
    border: none;
  }

  td::before {
    content: attr(data-label);
    font-weight: bold;
    display: inline-block;
    width: 110px;
  }

  .right {
    text-align: left;
  }

  input[type=number] {
    width: 100%;
    max-width: 100px;
  }

  .btn, .btn-link {
    width: 100%;
    text-align: center;
    margin-top: 6px;
  }
}

  </style>
</head>
<body>
<header>
  <div class="nav">
    <a href="./index.php">Home</a>
    <a href="./products.php">Products</a>
    <a href="./cart.php">Cart</a>
    <?php if(isset($_SESSION['user_id'])): ?>
      <a style="float:right" href="/public/logout.php">Logout</a>
    <?php else: ?>
      <a style="float:right" href="/public/login.php">Login</a>
    <?php endif; ?>
  </div>
</header>

<div class="container">
  <h2>Your Cart</h2>

  <?php if(empty($items)): ?>
    <p>Your cart is empty. <a class="btn-link" href="./products.php">Browse products</a></p>
  <?php else: ?>
    <form method="post" action="">
      <table>
        <thead>
          <tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th><th></th></tr>
        </thead>
        <tbody>
          <?php foreach($items as $it): ?>
            <tr>
              <td>
                <div style="display:flex;gap:10px;align-items:center">
<img class="cart-img" src="../uploads/<?= htmlspecialchars($it['image']) ?>" alt="">
                  <div><?=htmlspecialchars($it['name'])?></div>
                </div>
              </td>
              <td>₹<?=number_format($it['price'],2)?></td>
              <td>
                <input type="number" name="qty[<?= (int)$it['id'] ?>]" value="<?= (int)$it['qty'] ?>" min="0">
              </td>
              <td>₹<?=number_format($it['line'],2)?></td>
              <td class="right">
                <button class="btn" name="remove" value="<?= (int)$it['id'] ?>" type="submit">Remove</button>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    

      <div class="right" style="margin-top:12px;font-size:18px;">
    <strong>Total: ₹<?=number_format($total,2)?></strong>
  </div>
  <div class="right" style="margin-top:12px;">
    <button class="btn" name="update" value="1" type="submit">Update Cart</button>
  </div>
</form>

<div class="right" style="margin-top:12px;">
  <a class="btn-link" href="./checkout.php">Proceed to Checkout →</a>
</div>
    </form>
  <?php endif; ?>
</div>
</body>
</html>

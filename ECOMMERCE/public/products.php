<?php
session_start();
require_once __DIR__ . '/../config/db.php';
$user_id = $_SESSION['user_id'] ?? null;

if (!isset($_SESSION['cart'])) { $_SESSION['cart'] = []; }

// Handle Add to Cart (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
  $pid = (int)($_POST['product_id'] ?? 0);
  $qty = max(1, (int)($_POST['quantity'] ?? 1));

  $ps = $pdo->prepare("SELECT id, stock FROM products WHERE id=?");
  $ps->execute([$pid]);
  $prod = $ps->fetch(PDO::FETCH_ASSOC);
  if ($prod) {
    $current = $_SESSION['cart'][$pid] ?? 0;
    $_SESSION['cart'][$pid] = min($current + $qty, (int)$prod['stock']);
    header("Location: ./cart.php");
    exit;
  }
}

// Single product
$single = null;
if (isset($_GET['id'])) {
  $ps = $pdo->prepare("SELECT * FROM products WHERE id=?");
  $ps->execute([(int)$_GET['id']]);
  $single = $ps->fetch(PDO::FETCH_ASSOC);
}

$search = trim($_GET['q'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 12;
$offset = ($page - 1) * $perPage;

if (!$single) {
  if ($search !== '') {
    $count = $pdo->prepare("SELECT COUNT(*) FROM products WHERE name LIKE ?");
    $count->execute(['%'.$search.'%']);
    $total = (int)$count->fetchColumn();

    $stmt = $pdo->prepare("SELECT id, name, price, image FROM products WHERE name LIKE ? ORDER BY created_at DESC LIMIT $perPage OFFSET $offset");
    $stmt->execute(['%'.$search.'%']);
  } else {
    $total = (int)$pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
    $stmt = $pdo->query("SELECT id, name, price, image FROM products ORDER BY created_at DESC LIMIT $perPage OFFSET $offset");
  }
  $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
  $pages = max(1, ceil($total / $perPage));
  
}
if (!isset($_SESSION['wishlist'])) { 
  $_SESSION['wishlist'] = []; 
}


// Logged-in user ki wishlist ke product_ids laao
$wishlist_ids = [];
if ($user_id) {
    $stmt = $pdo->prepare("SELECT product_id FROM wishlist WHERE user_id=?");
    $stmt->execute([$user_id]);
    $wishlist_ids = $stmt->fetchAll(PDO::FETCH_COLUMN);
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Products | MyShop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">

  <style>
    body { font-family: system-ui, Arial; background: #f9f9f9; }

    .navbar { background:#343a40;
          height:100px;
    }

    header { padding:14px 22px;background:#111;color:#fff }
    .nav a { color:#fff;margin-right:12px;text-decoration:none }
    .product-card { border-radius:15px;overflow:hidden;box-shadow:0 2px 6px rgba(0,0,0,0.1);transition:0.3s; }
    .product-card:hover { transform:translateY(-5px); }
    .product-card img { height:200px;object-fit:cover; }
    .card-body { text-align:center; }
    .price { font-weight:700;margin:8px 0; }
    .btn-custom { padding:6px 12px;border-radius:8px; }
    .wishlist-btn {
  position: absolute;
  top: 10px;
  right: 10px;
  background: white;
  border-radius: 50%;
  padding: 6px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.2);
  cursor: pointer;
  transition: 0.3s;
}
.wishlist-btn:hover {
  transform: scale(1.1);
}
.wishlist-btn i {
  font-size: 20px;
  color: #e74c3c;
}

  </style>
</head>
<body>
<header>
  <div class="nav">
    <a href="./index.php">Home</a>
    <a href="./products.php">Products</a>
    <a href="./cart.php">Cart (<?=array_sum($_SESSION['cart'])?>)</a>
    <?php if(isset($_SESSION['user_id'])): ?>
      <span style="margin-left:8px;">Hi, <?=htmlspecialchars($_SESSION['name'] ?? 'User')?>!</span>
      <a style="float:right" href="./logout.php">Logout</a>
    <?php else: ?>
      <a style="float:right" href="./login.php">Login</a>
    <?php endif; ?>
  </div>
</header>

<div class="container-fluid my-4 px-3">
  <?php if($single): ?>
    <div class="row">
      <div class="col-md-6">
        <img src="<?= "../uploads/".htmlspecialchars($single['image'] ?: 'placeholder.jpg') ?>" alt="" class="img-fluid rounded shadow">
      </div>
      <div class="col-md-6">
        <h2><?= htmlspecialchars($single['name']) ?></h2>
        <p><?= nl2br(htmlspecialchars($single['description'])) ?></p>
        <div class="price fs-4">₹<?= number_format($single['price'],2) ?></div>
        <form method="post" action="">
          <input type="hidden" name="product_id" value="<?= (int)$single['id'] ?>">
          <label>Qty</label>
          <input type="number" name="quantity" value="1" min="1" max="<?= (int)$single['stock'] ?>">
          <button class="btn btn-dark btn-custom" name="add_to_cart" value="1" type="submit">Add to Cart</button>
        </form>
        <p class="mt-3"><a href="./products.php">← Back to all products</a></p>
      </div>
    </div>
  <?php else: ?>
    <form method="get" action="" class="row mb-4">
      <div class="col-md-10">
        <input type="text" class="form-control" name="q" placeholder="Search products..." value="<?=htmlspecialchars($search)?>">
      </div>
      <div class="col-md-2">
        <button class="btn btn-dark w-100" type="submit">Search</button>
      </div>
    </form>

    <div class="row">
      <?php foreach($products as $p): ?>
        <div class="col-md-3 mb-4">
          <div class="card product-card">
            <button 
  class="btn btn-light position-absolute top-0 end-0 m-2 rounded-circle shadow-sm wishlist-btn"
  data-product="<?= $p['id'] ?>"
>
  <i class="fa <?= in_array($p['id'], $wishlist_ids) ? 'fa-heart' : 'fa-heart-o' ?>"></i>
</button>

            <img src="<?= "../uploads/".htmlspecialchars($p['image'] ?: 'placeholder.jpg') ?>" class="card-img-top" alt="">
           
            <div class="card-body">
              <h5 class="card-title"><?= htmlspecialchars($p['name']) ?></h5>
              <div class="price">₹<?= number_format($p['price'], 2) ?></div>
              <form method="post" action="">
                <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
                <button class="btn btn-dark btn-custom w-100 mb-2" name="add_to_cart" value="1" type="submit">Add to Cart</button>
                <a class="btn btn-outline-dark btn-custom w-100" href="./products.php?id=<?= (int)$p['id'] ?>">View</a>
              </form>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <?php if(($pages ?? 1) > 1): ?>
      <div class="d-flex justify-content-center mt-3">
        <?php for($i=1;$i<=$pages;$i++): ?>
          <a href="?<?= http_build_query(['q'=>$search,'page'=>$i]) ?>" class="btn btn-sm <?= $i===$page ? 'btn-dark' : 'btn-outline-dark' ?> mx-1"><?= $i ?></a>
        <?php endfor; ?>
      </div>
    <?php endif; ?>
  <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll(".wishlist-btn").forEach(btn => {
    btn.addEventListener("click", function() {
      let productId = this.dataset.product;
      let icon = this.querySelector("i");

      fetch("wishlist_action.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "product_id=" + productId
      })
      .then(res => res.json())
      .then(data => {
        if (data.status === "added") {
          icon.classList.remove("fa-heart-o");
          icon.classList.add("fa-heart");
        } else if (data.status === "removed") {
          icon.classList.remove("fa-heart");
          icon.classList.add("fa-heart-o");
        }
      });
    });
  });
});

</script>
<?php include '../includes/footer.php'; ?>

</body>
</html>

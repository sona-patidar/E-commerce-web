<?php
// index.php
session_start();
require_once __DIR__ . '/../config/db.php';

$user_id = $_SESSION['user_id'] ?? null;

// Products
if (!empty($_GET['search'])) {
    $keyword = '%' . $_GET['search'] . '%';
    $stmt = $pdo->prepare("SELECT * FROM products WHERE name LIKE ? ORDER BY id DESC");
    $stmt->execute([$keyword]);
    $products = $stmt->fetchAll();
} else {
    $products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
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
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ShopCart</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome (for heart icon) -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">

  <style>
    
    .product-card .btn-light {
      border: none;
    }
    .product-card .fa-heart-o {
      color: #dc3545;
      font-size: 18px;
    }
    .product-card .fa-heart {
      color: #dc3545;
      font-size: 18px;
    }

    body { background:#f8f9fa; }
    .navbar { background:#343a40;
          height:100px;
    }
    .navbar-brand { color:#fff !important; font-weight:bold; font-size:24px; }
    .nav-link { color:#fff !important; }
    .category-card img { height:120px; object-fit:cover; }
.card-img-top {
  width: 100%;
  height: auto;
  object-fit: cover;
}

/* Mobile responsive height */
@media (max-width: 576px) {
  .card-img-top {
    height: 180px !important;
  }
}


    .banner-img {
  height: 400px;  
  margin-top:20px; 
}
@media (max-width: 768px) {
  .banner-img {
    height: 180px;   /* Mobile ke liye chhota */
  }
}
.addcard:hover{
  background-color:blue;
}
/* ✅ Navbar */
@media (max-width: 768px) {
  .navbar .container {
    flex-direction: column;
    align-items: flex-start;
  }
  .navbar .d-flex {
    width: 100%;
    margin: 10px 0;
  }
  .navbar .form-control {
    flex: 1;
  }
  .navbar .btn {
    width: auto;
  }
  .navbar-nav {
    flex-direction: column;
    gap: 10px;
  }
}

/* ✅ Banner Slider */
@media (max-width: 576px) {
  .banner-img {
    height: auto !important;
  }
}


/* ✅ Categories Grid */
@media (max-width: 768px) {
  .category-card img {
    height: 80px !important;
  }
  .card-body h6 {
    font-size: 14px;
  }
}

/* ✅ Product Cards */
@media (max-width: 576px) {
  .product-card img {
    height: 160px !important;
  }
  .product-card .card-body h5 {
    font-size: 16px;
  }
  .product-card .btn {
    font-size: 14px;
    padding: 6px;
  }
}

/* ✅ Footer */
@media (max-width: 768px) {
  footer .row > div {
    width: 100%;
    text-align: center;
  }
}

  </style>
</head>

<body>

<!-- Header -->
<!-- ✅ Navbar with Sidebar Hamburger -->
<nav class="navbar navbar-dark bg-dark">
  <div class="container-fluid">

     <!-- Logo Left -->
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="../uploads/logoshop.png" alt="ShopCart Logo" height="40" class="me-2">
      <span class="fw-bold">ShopCart</span>
    </a>

    <!-- Search (Desktop ke liye visible) -->
    <form class="d-none d-lg-flex mx-auto" method="GET" action="index.php">
      <input class="form-control me-2" type="search" name="search" placeholder="Search products..." 
             value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
      <button class="btn btn-outline-light" type="submit">Search</button>
    </form>
  <!-- ✅ Desktop Menu -->
    <ul class="d-none d-lg-flex align-items-center ms-auto gap-3">
      <li class="nav-item"><a class="nav-link text-white" href="cart.php">🛒 Cart</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="login.php">Login</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="register.php">Register</a></li>
    </ul>
    <!-- ✅ Hamburger Top Right -->
    <button class="navbar-toggler position-absolute top-50 end-0 mt-2 me-2 d-lg-none" 
            type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
</nav>

<!-- ✅ Sidebar Menu -->
<div class="offcanvas offcanvas-end bg-dark text-white" tabindex="-1" id="offcanvasMenu">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title">Menu</h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body">

    <!-- Search (Mobile ke liye yaha show hoga) -->
    <form class="d-flex mb-3 d-lg-none" method="GET" action="index.php">
      <input class="form-control me-2" type="search" name="search" placeholder="Search products..." 
             value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
      <button class="btn btn-outline-light" type="submit">Search</button>
    </form>

    <!-- Menu Items -->
    <ul class="navbar-nav">
      <li class="nav-item"><a class="nav-link text-white" href="cart.php">🛒 Cart</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="login.php">Login</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="register.php">Register</a></li>
    </ul>
  </div>
</div>



<!-- Banner Slider -->
<div id="bannerCarousel" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="../uploads/9742750.jpg" class="d-block w-100 banner-img" alt="Discount Banner 1">
    </div>
    <div class="carousel-item">
      <img src="../uploads/ban2.jpg" class="d-block w-100 banner-img" alt="Discount Banner 2">
    </div>
    <div class="carousel-item">
      <img src="../uploads/ban3.jpg" class="d-block w-100 banner-img" alt="Discount Banner 3">
    </div>
  </div>

  <!-- Controls -->
  <button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>


<div class=" container-fluid my-4 px-3">
  <!-- Top Categories -->

  <h3 class="mb-3">Shop Our Top Categories</h3>
<div class="row g-3">
  <div class="col-6 col-md-2">
    <div class="card text-center border-0 shadow-sm" style="border-radius:16px; background:#d8f0e1;">
      <img src="../uploads/Furniture.jpg" class="card-img-top p-0" alt="Furniture" style="height:100px; width:100px object-fit:contain;">
      <div class="card-body p-2">
        <h6 class="mb-0">Furniture</h6>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-2">
    <div class="card text-center border-0 shadow-sm" style="border-radius:16px; background:#ffe5d1;">
      <img src="../uploads/Hand Bag.jpg" class="card-img-top p-0" alt="Hand Bag" style="height:100px; width:100px object-fit:contain;"
>
      <div class="card-body p-2">
        <h6 class="mb-0">Hand Bag</h6>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-2">
    <div class="card text-center border-0 shadow-sm" style="border-radius:16px; background:#f8d7da;">
      <img src="../uploads/Books.jpg" class="card-img-top p-0" alt="Books" style="height:100px; width:100px object-fit:contain;">
      <div class="card-body p-2">
        <h6 class="mb-0">Books</h6>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-2">
    <div class="card text-center border-0 shadow-sm" style="border-radius:16px; background:#d1ecf1;">
      <img src="../uploads/Tech.jpg" class="card-img-top p-0" alt="Tech" style="height:100px; width:100px object-fit:contain;">
      <div class="card-body p-2">
        <h6 class="mb-0">Tech</h6>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-2">
    <div class="card text-center border-0 shadow-sm" style="border-radius:16px; background:#fce5f0;">
      <img src="../uploads/Sneakers.jpg" class="card-img-top p-0" alt="Sneakers" style="height:100px; width:100px object-fit:contain;">
      <div class="card-body p-2">
        <h6 class="mb-0">Sneakers</h6>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-2">
    <div class="card text-center border-0 shadow-sm" style="border-radius:16px; background:#ffeeba;">
      <img src="../uploads/travel.jpg" class="card-img-top p-0" alt="Travel" style="height:100px; width:100px object-fit:contain;">
      <div class="card-body p-2">
        <h6 class="mb-0">Travel</h6>
      </div>
    </div>
  </div>
</div>


  <!-- Products -->
  <h3 class="mt-5 mb-3">Latest Products</h3>
  <div class="row g-4">
    <?php foreach ($products as $p): ?>
<div class="col-6 col-sm-6 col-md-4 col-lg-3">
  <div class="card product-card h-100 position-relative">
    
    <!-- Wishlist Heart -->
<!-- Wishlist Heart -->
<button 
  class="btn btn-light position-absolute top-0 end-0 m-2 rounded-circle shadow-sm wishlist-btn"
  data-product="<?= $p['id'] ?>"
>
  <i class="fa <?= in_array($p['id'], $wishlist_ids) ? 'fa-heart' : 'fa-heart-o' ?>"></i>
</button>

    <!-- Product Image -->
   <img src="../uploads/<?= htmlspecialchars($p['image']) ?>" 
     class="card-img-top" 
     alt="<?= htmlspecialchars($p['name']) ?>">


    <div class="card-body ">
      <h5 class="card-title"><?= htmlspecialchars($p['name']) ?></h5>
      <p class="text-muted mb-1">₹<?= number_format($p['price'], 2) ?></p>

      <!-- Rating -->
      <div class="mb-2 text-warning">
        ★★★★☆ <span class="text-dark small">(4.0)</span>
      </div>

      <form method="post" action="products.php">
        <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
        <button type="submit" class="addcard btn btn-primary w-100">Add to Cart</button>
      </form>
    </div>
  </div>
</div>
<?php if (!empty($_GET['search'])): ?>
  <h5 class="text-muted">Results for "<strong><?= htmlspecialchars($_GET['search']) ?></strong>"</h5>
<?php endif; ?>

    <?php endforeach; ?>
  </div>
</div>


<footer class="bg-dark text-white mt-5 pt-4 pb-3">
  <div class="container">
    <div class="row">

      <!-- About Us -->
      <div class="col-md-3">
        <h6 class="text-uppercase fw-bold">ABOUT US</h6>
        <ul class="list-unstyled">
          <li><a href="#" class="text-white text-decoration-none">Our Story</a></li>
          <li><a href="#" class="text-white text-decoration-none">Affiliate Program</a></li>
          <li><a href="#" class="text-white text-decoration-none">Wholesale Program</a></li>
          <li><a href="#" class="text-white text-decoration-none">Press Inquiries</a></li>
          <li><a href="#" class="text-white text-decoration-none">Careers</a></li>
        </ul>
      </div>

      <!-- Customer Support -->
      <div class="col-md-3">
        <h6 class="text-uppercase fw-bold">CUSTOMER SUPPORT</h6>
        <ul class="list-unstyled">
          <li><a href="#" class="text-white text-decoration-none">Returns & Exchanges</a></li>
          <li><a href="#" class="text-white text-decoration-none">Shipping Information</a></li>
          <li><a href="#" class="text-white text-decoration-none">Track Your Order</a></li>
          <li><a href="#" class="text-white text-decoration-none">Promo Code Lookup</a></li>
          <li><a href="#" class="text-white text-decoration-none">Gift Card Lookup</a></li>
        </ul>
      </div>

      <!-- Rewards, Payment -->
      <div class="col-md-3">
        <h6 class="text-uppercase fw-bold">&nbsp;</h6>
        <ul class="list-unstyled mt-4">
          <li><a href="#" class="text-white text-decoration-none">Earn Rewards</a></li>
          <li><a href="#" class="text-white text-decoration-none">Payment Plans</a></li>
          <li><a href="#" class="text-white text-decoration-none">Retail Store Locator</a></li>
          <li><a href="#" class="text-white text-decoration-none">Help Center</a></li>
          <li><a href="#" class="text-white text-decoration-none">Contact Us</a></li>
        </ul>
      </div>

      <!-- Social & Newsletter -->
      <div class="col-md-3">
        <h6 class="text-uppercase fw-bold">CONNECT WITH US</h6>
        <div class="mb-3">
          <a href="#" class="text-white me-2"><i class="fa fa-facebook"></i></a>
          <a href="#" class="text-white me-2"><i class="fa fa-instagram"></i></a>
          <a href="#" class="text-white me-2"><i class="fa fa-youtube"></i></a>
          <a href="#" class="text-white me-2"><i class="fa fa-twitter"></i></a>
          <a href="#" class="text-white me-2"><i class="fa fa-pinterest"></i></a>
          <a href="#" class="text-white me-2"><i class="fa fa-tiktok"></i></a>
        </div>
        <p>Want $20 Off? Sign up for our Newsletter.<br>Be the first to know about SMS alerts!</p>
        <a href="#" class="btn btn-danger btn-sm">📧 Get in the loop!</a>
      </div>
    </div>

    <hr class="bg-white">

    <div class="d-flex justify-content-between align-items-center small">
      <div>
        <img src="../uploads/accredited-badge.png" alt="Accredited" style="height:30px;">
      </div>
      <div>
        <a href="#" class="text-white me-2">Privacy Policy</a> |
        <a href="#" class="text-white mx-2">Terms & Conditions</a> |
        <a href="#" class="text-white ms-2">Accessibility Statement</a>
      </div>
      <div>
        &copy; <?= date("Y") ?> ShopCart. All Rights Reserved.
      </div>
    </div>
  </div>
</footer>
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
</body>
</html>

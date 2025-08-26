<?php
session_start();
include '../config/db.php';
if($_SESSION['role'] != 'admin'){ header("Location: ../public/login.php"); exit(); }

$products = $pdo->query("SELECT p.*, u.name as vendor 
                         FROM products p 
                         JOIN users u ON p.vendor_id=u.id")->fetchAll();

      

// Search handling
$search = "";
if(isset($_GET['search'])){
  $search = trim($_GET['search']);
}

if($search != ""){
    $stmt = $pdo->prepare("SELECT p.*, u.name as vendor 
                           FROM products p 
                           JOIN users u ON p.vendor_id=u.id
                           WHERE p.name LIKE :search OR u.name LIKE :search");
    $stmt->execute(['search' => "%$search%"]);
    $products = $stmt->fetchAll();
} else {
    $products = $pdo->query("SELECT p.*, u.name as vendor 
                             FROM products p 
                             JOIN users u ON p.vendor_id=u.id")->fetchAll();
}
?>


<!DOCTYPE html>
<html>
<head>
  <title>Manage Products</title>
    <meta name="viewport" content="width=device-width, initial-scale=1"> <!-- Important for responsiveness -->

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #f9fafb; }
    .page-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 10px;
      margin-bottom: 20px;
    }
    .status-badge {
      padding: 4px 10px;
      border-radius: 12px;
      font-size: 0.8rem;
      font-weight: 600;
    }
    .Active { background: #d1e7dd; color: #0f5132; }
    .Inactive { background: #f8d7da; color: #842029; }
    .back-link {
      display: inline-block;
      margin-top: 20px;
      color: #0d6efd;
      text-decoration: none;
    }
    .back-link:hover {
      text-decoration: underline;
    }
    @media (max-width: 576px) {
      .page-header h2 {
        font-size: 1.4rem;
      }
    }
  </style>
</head>
<body class="p-4">

  <div class="container-fluid">
    <!-- Header -->
    <div class="page-header">
      <h2 class="fw-bold">Products</h2>
      <div>
        <a href="./add_product.php" class="btn btn-primary">+ Add Product</a>
      </div>
    </div>

    <!-- Filters -->
    <div class="d-flex gap-2 mb-3">
      <button class="btn btn-outline-secondary btn-sm">All Products</button>
      <button class="btn btn-outline-success btn-sm">Active</button>
      <button class="btn btn-outline-danger btn-sm">Inactive</button>
      <button class="btn btn-outline-warning btn-sm">Out of Stock</button>
    </div>

     <!-- Search -->
    <form method="get" class="d-flex justify-content-between mb-3">
      <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" class="form-control w-25" placeholder="Search Products">
      <button class="btn btn-secondary ms-2">Search</button>
    </form>

    <!-- Products Table -->
    <div class="card p-3 shadow-sm">
      <div class="table-responsive">
        <table class="table align-middle table-hover">
          <thead class="table-light">
            <tr>
              <th>ID</th>
              <th>Product Name</th>
              <th>Vendor</th>
              <th>Price</th>
              <th>Stock</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($products as $p): ?>
            <tr>
              <td><?= $p['id'] ?></td>
              <td><?= $p['name'] ?></td>
              <td><?= $p['vendor'] ?></td>
              <td>$<?= $p['price'] ?></td>
              <td><?= $p['stock'] ?> in stock</td>
              <td>
                <?php if($p['stock'] > 0): ?>
                  <span class="status-badge Active">Active</span>
                <?php else: ?>
                  <span class="status-badge Inactive">Out of Stock</span>
                <?php endif; ?>
              </td>
              <td>
                <a href="edit_product.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                <a href="delete_product.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger">Delete</a>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      
    </div>

  </div>
    <a href="./index.php" class="back-link">⬅ Back </a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

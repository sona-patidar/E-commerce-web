<?php
session_start();
include '../config/db.php';
if($_SESSION['role'] != 'admin'){ header("Location: ../public/login.php"); exit(); }

// Product ID from URL
if(!isset($_GET['id'])) {
    header("Location: manage_product.php");
    exit();
}

$id = $_GET['id'];

// Fetch product details
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if(!$product){
    echo "Product not found!";
    exit();
}

// Update product
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    $update = $pdo->prepare("UPDATE products SET name=?, price=?, stock=? WHERE id=?");
    $update->execute([$name, $price, $stock, $id]);

    header("Location: manage_products.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Product</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <div class="container">
    <h2>Edit Product</h2>
    <form method="post">
      <div class="mb-3">
        <label>Product Name</label>
        <input type="text" name="name" class="form-control" value="<?= $product['name'] ?>" required>
      </div>
      <div class="mb-3">
        <label>Price</label>
        <input type="number" name="price" class="form-control" value="<?= $product['price'] ?>" required>
      </div>
      <div class="mb-3">
        <label>Stock</label>
        <input type="number" name="stock" class="form-control" value="<?= $product['stock'] ?>" required>
      </div>
      <button type="submit" class="btn btn-primary">Update</button>
      <a href="manage_products.php" class="btn btn-secondary">Cancel</a>
    </form>
  </div>
</body>
</html>

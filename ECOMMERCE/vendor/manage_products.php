<?php
session_start();
if(!isset($_SESSION['vendor_id'])) {
    header("Location: ../login.php");
    exit;
}
include '../config/db.php';

$vendor_id = $_SESSION['vendor_id'];
$products = $pdo->prepare("SELECT * FROM products WHERE vendor_id=?");
$products->execute([$vendor_id]);

if(isset($_GET['delete'])) {
    $id = $_GET['delete'];

    // First delete related order_items
    $pdo->prepare("DELETE FROM order_items WHERE product_id=?")->execute([$id]);

    // Then delete product
    $pdo->prepare("DELETE FROM products WHERE id=? AND vendor_id=?")->execute([$id, $vendor_id]);

    $success = "✅ Product permanently deleted!";
    header("Location: manage_products.php");
    exit;
}
?>


<?php include '../includes/header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Products</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f9f9f9;
            font-family: 'Poppins', sans-serif;
        }
        .page-header {
            background: #000;
            color: #fff;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            margin-bottom: 25px;
        }
        .table-container {
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .btn-add {
            background: #000;
            color: #fff;
            border-radius: 8px;
            padding: 10px 16px;
            text-decoration: none;
            transition: 0.3s;
        }
        .btn-add:hover {
            background: #444;
            color: #fff;
        }
        .action-btn {
            margin: 0 3px;
            text-decoration: none;
            font-size: 14px;
            padding: 6px 12px;
            border-radius: 6px;
        }
        .btn-edit {
            background: #007bff;
            color: #fff;
        }
        .btn-edit:hover {
            background: #0056b3;
        }
        .btn-delete {
            background: #dc3545;
            color: #fff;
        }
        .btn-delete:hover {
            background: #a71d2a;
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 18px;
            background: #000;
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
            transition: 0.3s;
        }
        .back-link:hover {
            background: #444;
        }
    </style>
</head>
<body>

<div class="container my-5">
    <div class="page-header">
        <h1>My Products</h1>
    </div>

    <div class="mb-3 text-end">
        <a href="add_product.php" class="btn-add">+ Add New Product</a>
    </div>

    <div class="table-container"  >
        <table class="table table-hover table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Product</th>
                    <th>Price</th>
                    <th style="width: 160px;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($products as $p): ?>
                <tr>
                    <td><?= $p['id'] ?></td>
                    <td><?= htmlspecialchars($p['name']) ?></td>
                    <td>$<?= number_format($p['price'], 2) ?></td>
                    <td >
  <div class="d-flex gap-2">
        <a href="edit_product.php?id=<?= $p['id'] ?>" class="btn btn-primary btn-sm">
            ✏️ Edit
        </a>
        <a href="?delete=<?= $p['id'] ?>" 
           onclick="return confirm('Delete product?')" 
           class="btn btn-danger btn-sm">
            🗑️ Delete
        </a>
    </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="text-center">
        <a href="index.php" class="back-link">⬅ Back to Dashboard</a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
include '../includes/auth.php';         
checkRole('vendor');
include '../includes/header.php';

// session_start();
if(!isset($_SESSION['vendor_id'])) {
    header("Location: ../public/login.php");
    exit;
}
include '../config/db.php';
$vendor_id = $_SESSION['vendor_id'];

// Get total products
$stmt = $pdo->prepare("SELECT COUNT(*) FROM products WHERE vendor_id=?");
$stmt->execute([$vendor_id]);
$total_products = $stmt->fetchColumn();

// Get total orders (join through order_items)
$stmt = $pdo->prepare("SELECT COUNT(DISTINCT o.id) 
                       FROM orders o
                       JOIN order_items oi ON o.id = oi.order_id
                       JOIN products p ON oi.product_id = p.id
                       WHERE p.vendor_id=?");
$stmt->execute([$vendor_id]);
$total_orders = $stmt->fetchColumn();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor Dashboard</title>
    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f9f9f9;
            font-family: 'Poppins', sans-serif;
        }
        .dashboard-header {
            background: #000;
            color: #fff;
            padding: 20px;
            border-radius: 10px;
        }
        .stat-card {
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            transition: 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-card h3 {
            font-size: 28px;
            font-weight: bold;
        }
        .links a {
            margin: 8px;
            padding: 12px 20px;
            border-radius: 8px;
            background: #000;
            color: #fff;
            text-decoration: none;
            transition: 0.3s;
        }
        .links a:hover {
            background: #444;
        }
    </style>
</head>
<body>

<div class="container my-5">
    <div class="dashboard-header text-center">
        <h1>Welcome Vendor</h1>
        <p class="mb-0">Manage your products, orders & profile easily</p>
    </div>

    <div class="row text-center mt-5">
        <div class="col-md-6 mb-4">
            <div class="stat-card">
                <h3><?= $total_products ?></h3>
                <p>Total Products</p>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="stat-card">
                <h3><?= $total_orders ?></h3>
                <p>Total Orders</p>
            </div>
        </div>
    </div>

    <div class="text-center links mt-4">
        <a href="add_product.php">➕ Add Product</a>
        <a href="manage_products.php">📦 Manage Products</a>
        <a href="view_orders.php">🛒 View Orders</a>
        <a href="profile.php">👤 Profile</a>
        <a href="../public/login.php">🚪 Logout</a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

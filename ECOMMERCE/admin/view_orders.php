<?php
session_start();
if(!isset($_SESSION['vendor_id'])) {
    header("Location: ../login.php");
    exit;
}
include '../config/db.php';

$stmt = $pdo->prepare("SELECT o.id, u.name AS customer_name, o.total, o.status
                       FROM orders o
                       JOIN users u ON o.user_id = u.id
                       ORDER BY o.id DESC");
$stmt->execute();
$orders = $stmt->fetchAll();
?>
<?php include '../includes/header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Vendor Orders</title>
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
            margin-bottom: 30px;
        }
        .table-container {
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 500;
        }
        .status-pending {
            background: #ffeeba;
            color: #856404;
        }
        .status-completed {
            background: #d4edda;
            color: #155724;
        }
        .status-cancelled {
            background: #f8d7da;
            color: #721c24;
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
        <h1>Orders for My Products</h1>
    </div>

    <div class="table-container">
        <table class="table table-hover table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($orders as $o): ?>
                    <tr>
                        <td>#<?= $o['id'] ?></td>
                        <td><?= htmlspecialchars($o['customer_name']) ?></td>
                        <td>$<?= number_format($o['total'], 2) ?></td>
                        <td>
                            <?php 
                                $statusClass = "status-pending";
                                if($o['status'] == "Completed") $statusClass = "status-completed";
                                elseif($o['status'] == "Cancelled") $statusClass = "status-cancelled";
                            ?>
                            <span class="status-badge <?= $statusClass ?>">
                                <?= $o['status'] ?>
                            </span>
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

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php include '../includes/footer.php'; ?>

</body>
</html>

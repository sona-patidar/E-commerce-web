<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'client') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
// Fetch all orders
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id=? ORDER BY id DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// For each order, fetch products
foreach ($orders as &$order) {
    $stmt2 = $pdo->prepare("
        SELECT oi.quantity, oi.price, p.name 
        FROM order_items oi
        JOIN products p ON oi.product_id = p.id
        WHERE oi.order_id = ?
    ");
    $stmt2->execute([$order['id']]);
    $order['items'] = $stmt2->fetchAll(PDO::FETCH_ASSOC);
}
unset($order); // break reference
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Orders</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f7f8fa;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 90%;
            max-width: 1000px;
            margin: 30px auto;
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        h2 {
            margin-bottom: 20px;
            color: #333;
        }
        a.back-btn {
            display: inline-block;
            margin-bottom: 20px;
            text-decoration: none;
            color: #fff;
            background: #007bff;
            padding: 8px 14px;
            border-radius: 6px;
            font-size: 14px;
        }
        a.back-btn:hover {
            background: #0056b3;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
        }
        th {
            background: #007bff;
            color: #fff;
        }
        tr:nth-child(even) {
            background: #f2f6fc;
        }
        tr:hover {
            background: #e6f0ff;
        }
        .status {
            padding: 5px 10px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: bold;
        }
        .status.pending { background: #fff3cd; color: #856404; }
        .status.completed { background: #d4edda; color: #155724; }
        .status.cancelled { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <div class="container">
        <h2>📦 My Orders</h2>
        <a href="index.php" class="back-btn">⬅ Back to Dashboard</a>
        <table>
            <tr>
                <th>Order ID</th>
                <th>Products</th>
                <th>Date</th>
                <th>Status</th>
            </tr>
            <?php foreach ($orders as $order): ?>
            <tr>
                <td>#<?= $order['id'] ?></td>
                <td>
                    <?php foreach ($order['items'] as $item): ?>
                        <?= htmlspecialchars($item['name']) ?> (x<?= $item['quantity'] ?>)<br>
                    <?php endforeach; ?>
                </td>
                <td><?= date("d M Y, H:i", strtotime($order['created_at'])) ?></td>
                <td>
                    <span class="status <?= strtolower($order['status']) ?>">
                        <?= ucfirst($order['status']) ?>
                    </span>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>

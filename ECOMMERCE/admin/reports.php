<?php
session_start();
include '../config/db.php';
if($_SESSION['role'] != 'admin'){ header("Location: ../public/login.php"); exit(); }

// Daily Sales Report
$dailySales = $pdo->query("SELECT DATE(created_at) as day, SUM(total) as sales 
                           FROM orders GROUP BY DATE(created_at)")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Sales Reports</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; }
    .page-header {
      display: flex; justify-content: space-between; align-items: center;
      margin-bottom: 20px;
    }
    .card {
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    table th {
      background: #f1f3f5;
    }
  </style>
</head>
<body class="p-4">

  <div class="container">
    <!-- Header -->
    <div class="page-header">
      <h2 class="fw-bold text-primary">📊 Sales Reports</h2>
      <a href="index.php" class="btn btn-outline-secondary btn-sm">← Back to Dashboard</a>
    </div>

    <!-- Report Card -->
    <div class="card p-3">
      <h5 class="mb-3">Daily Sales Summary</h5>
      <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
          <thead class="table-light">
            <tr>
              <th>Date</th>
              <th>Total Sales</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($dailySales as $d): ?>
            <tr>
              <td><?= htmlspecialchars($d['day']) ?></td>
              <td><span class="fw-bold text-success">$<?= number_format($d['sales'],2) ?></span></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

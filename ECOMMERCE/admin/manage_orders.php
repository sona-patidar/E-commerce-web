<?php
session_start();
include '../config/db.php';
if($_SESSION['role'] != 'admin'){ 
    header("Location: ../public/login.php"); 
    exit(); 
}

$orders = $pdo->query("SELECT o.*, u.name as customer 
                       FROM orders o 
                       JOIN users u ON o.user_id=u.id")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Manage Orders</title>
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
    .badge-pending { background-color: #ffc107; color: #212529; }
    .badge-completed { background-color: #198754; }
    .badge-cancelled { background-color: #dc3545; }
  </style>
</head>
<body class="p-4">
  <div class="container">
    <div class="page-header">
      <h2 class="fw-bold text-primary">📦 Manage Orders</h2>
      <a href="index.php" class="btn btn-outline-secondary btn-sm">← Back to Dashboard</a>
    </div>

    <div class="card p-3">
      <h5 class="mb-3">Order List</h5>
      <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
          <thead class="table-light">
            <tr>
              <th>ID</th>
              <th>Customer</th>
              <th>Total</th>
              <th>Status</th>
              <th>Date</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($orders as $o): ?>
            <tr>
              <td><?= $o['id'] ?></td>
              <td><?= htmlspecialchars($o['customer']) ?></td>
              <td>$<?= number_format($o['total'], 2) ?></td>
              <td>
                <?php
                  if($o['status'] == 'pending') echo '<span class="badge badge-pending">Pending</span>';
                  elseif($o['status'] == 'completed') echo '<span class="badge badge-completed">Completed</span>';
                  elseif($o['status'] == 'cancelled') echo '<span class="badge badge-cancelled">Cancelled</span>';
                  else echo '<span class="badge bg-secondary">'.htmlspecialchars($o['status']).'</span>';
                ?>
              </td>
              <td><?= date('d M Y, H:i', strtotime($o['created_at'])) ?></td>
              <td>
                <a href="view_orders.php?id=<?= $o['id'] ?>" class="btn btn-sm btn-outline-primary">View</a>
              </td>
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

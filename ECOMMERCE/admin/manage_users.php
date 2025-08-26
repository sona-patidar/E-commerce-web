<?php
session_start();
include '../config/db.php';
if ($_SESSION['role'] != 'admin') {
    header("Location: ../public/login.php");
    exit();
}

$users = $pdo->query("SELECT * FROM users")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Manage Users</title>
  <meta name="viewport" content="width=device-width, initial-scale=1"> <!-- Important for responsiveness -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .page-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 10px;
      margin-bottom: 20px;
    }
    .card {
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    table th {
      background: #f1f3f5;
    }
    .badge-admin { background-color: #0d6efd; }
    .badge-vendor { background-color: #198754; }
    .badge-user { background-color: #6c757d; }
    @media (max-width: 576px) {
      .page-header h2 {
        font-size: 1.3rem;
      }
    }
  </style>
</head>

<body class="p-3 p-md-4">

<div class="container">
  <!-- Header -->
  <div class="page-header">
    <h2 class="fw-bold text-primary">👥 Manage Users</h2>
    <a href="index.php" class="btn btn-outline-secondary btn-sm">← Back to Dashboard</a>
  </div>

  <!-- Users Table -->
  <div class="card p-3 p-md-4">
    <h5 class="mb-3">User List</h5>
    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th scope="col">ID</th>
            <th scope="col">Name</th>
            <th scope="col">Email</th>
            <th scope="col">Role</th>
            <th scope="col">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $u): ?>
            <tr>
              <td><?= $u['id'] ?></td>
              <td class="text-break"><?= htmlspecialchars($u['name']) ?></td>
              <td class="text-break"><?= htmlspecialchars($u['email']) ?></td>
              <td>
                <?php if ($u['role'] == 'admin'): ?>
                  <span class="badge badge-admin">Admin</span>
                <?php elseif ($u['role'] == 'vendor'): ?>
                  <span class="badge badge-vendor">Vendor</span>
                <?php else: ?>
                  <span class="badge badge-user">User</span>
                <?php endif; ?>
              </td>
              <td>
                <a href="edit_user.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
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

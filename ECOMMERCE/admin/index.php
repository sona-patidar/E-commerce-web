<?php

include '../config/db.php';
include '../includes/auth.php';
checkRole('admin'); // Only admin can access

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../public/login.php");
    exit();
}

// Fetch stats
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalOrders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalSales = $pdo->query("SELECT SUM(total) FROM orders")->fetchColumn();
?>


<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f9fafb;
      font-family: Arial, sans-serif;
    }
    .sidebar {
      background: #ff6b35;
      color: #fff;
      min-height: 100vh;
      padding: 20px;
    }
    .sidebar a {
      display: block;
      color: #fff;
      text-decoration: none;
      padding: 10px;
      margin-bottom: 8px;
      border-radius: 5px;
    }
    .sidebar a:hover {
      background: #ff8659;
    }
    .card-custom {
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      padding: 20px;
      text-align: center;
    }
    .card-custom h3 {
      font-size: 1.8rem;
      margin: 0;
    }
    @media (max-width: 768px) {
      .sidebar {
        min-height: auto;
        padding: 15px;
      }
    }
  </style>
</head>

<body>
  <nav class="navbar navbar-dark bg-dark d-md-none">
  <div class="container-fluid">
    <button class="btn btn-outline-light" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
      ☰ Menu
    </button>
    <span class="navbar-brand mb-0 h1">Admin Panel</span>
  </div>
</nav>
<!-- Offcanvas Sidebar for Mobile -->
<div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="mobileSidebar">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title">Admin Panel</h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body sidebar">
    <a href="index.php">Dashboard</a>
    <a href="manage_users.php">Manage Users</a>
    <a href="manage_products.php">Manage Products</a>
    <a href="manage_orders.php">Manage Orders</a>
    <a href="reports.php">Reports</a>
    <a href="../public/login.php">Logout</a>
  </div>
</div>

<div class="container-fluid">
  <div class="row">
   
 <!-- Sidebar for Desktop -->
    <div class="col-md-2 d-none d-md-block sidebar">
      <h3 class="text-center mb-4">Admin Panel</h3>
      <a href="index.php">Dashboard</a>
      <a href="manage_users.php">Manage Users</a>
      <a href="manage_products.php">Manage Products</a>
      <a href="manage_orders.php">Manage Orders</a>
      <a href="reports.php">Reports</a>
      <a href="../public/login.php">Logout</a>
    </div>
    
    <!-- Main Dashboard -->
    <div class="col-md-10 p-4">
      <h1 class="mb-4">Admin Dashboard</h1>
      <div class="row g-4 mb-4">
        <div class="col-md-3">
          <div class="card-custom bg-primary text-white">
            <h5>Total Users</h5>
            <h3><?= $totalUsers ?></h3>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card-custom bg-success text-white">
            <h5>Total Products</h5>
            <h3><?= $totalProducts ?></h3>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card-custom bg-warning text-dark">
            <h5>Total Orders</h5>
            <h3><?= $totalOrders ?></h3>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card-custom bg-danger text-white">
            <h5>Total Sales</h5>
            <h3>$<?= number_format($totalSales,2) ?></h3>
          </div>
        </div>
      </div>

      <!-- Chart Section -->
      <div class="card p-4">
        <h5>User Statistics</h5>
        <canvas id="userChart" height="100"></canvas>
        <div class="row text-center mt-3">
          <div class="col-md-4">
            <h6>Weekly Users</h6>
            <p><strong>324,222</strong></p>
          </div>
          <div class="col-md-4">
            <h6>Monthly Users</h6>
            <p><strong>123,432</strong></p>
          </div>
          <div class="col-md-4">
            <h6>Trend</h6>
            <p class="text-success">📈 Growing</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('userChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"],
        datasets: [
          {
            label: 'Active Users',
            data: [50,120,130,100,150,200,180,220,90,480,300,150],
            borderColor: '#ff6384',
            backgroundColor: 'transparent',
            borderWidth: 2,
            tension: 0.3
          },
          {
            label: 'New Signups',
            data: [30,100,110,140,170,190,160,200,60,400,250,120],
            borderColor: '#ffce56',
            backgroundColor: 'transparent',
            borderWidth: 2,
            tension: 0.3
          },
          {
            label: 'Returning Users',
            data: [20,90,100,95,120,150,140,170,80,300,200,100],
            borderColor: '#36a2eb',
            backgroundColor: 'transparent',
            borderWidth: 2,
            tension: 0.3
          }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom',
            }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>
</body>
</html>

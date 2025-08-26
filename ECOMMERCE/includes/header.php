<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Commerce Website</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">E-Shop</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <?php if(isset($_SESSION['role'])): ?>
                        <?php if($_SESSION['role'] === 'admin'): ?>
                            <li class="nav-item"><a class="nav-link" href="../admin/index.php">Admin</a></li>
                        <?php elseif($_SESSION['role'] === 'vendor'): ?>
                            <li class="nav-item"><a class="nav-link" href="../vendor/index.php">Vendor</a></li>
                        <?php elseif($_SESSION['role'] === 'client'): ?>
                            <li class="nav-item"><a class="nav-link" href="../client/index.php">Dashboard</a></li>
                        <?php endif; ?>
                        <li class="nav-item"><a class="nav-link" href="../public/logout.php">Logout</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="../public/login.php">Login</a></li>
                        <li class="nav-item"><a class="nav-link" href="../public/register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container my-4">

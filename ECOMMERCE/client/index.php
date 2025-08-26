<?php
include '../includes/auth.php';
checkRole('client'); // Only client can access
include '../includes/header.php';

include '../config/db.php';

// Check if logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'client') {
    header("Location: ../public/login.php");
    exit();
}

// Fetch user data
$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT name FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Client Dashboard</title>
    <link rel="stylesheet" href="../assets/style.css">
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
       
        /* .container {
            flex: 1;
            max-width: 900px;
            margin: 20px auto;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            text-align: center;
        } */
        h1 {
            margin: 0 0 20px;
            font-size: 24px;
            color: #333;
        }
        nav {
            display: flex;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        nav a {
            text-decoration: none;
            background: #007bff;
            color: #fff;
            padding: 8px 14px;
            border-radius: 6px;
            transition: 0.2s;
            font-size: 14px;
            font-weight: 500;
        }
        nav a:hover { background: #0056b3; }
        .logout {
            background: #dc3545 !important;
        }
        .logout:hover { background: #b02a37 !important; }
        footer {
            background: #f1f1f1;
            text-align: center;
            padding: 10px;
            font-size: 13px;
            color: #555;
            margin-top: auto; /* ✅ Pushes footer to bottom */
        }
    </style>
</head>
<body>
  
    <div class="container">
        <h1>Welcome, <?php echo htmlspecialchars($user['name']); ?> 👋</h1>
        <nav>
            <a href="my_orders.php">📦 My Orders</a>
            <a href="wishlist.php">❤️ Wishlist</a>
            <a href="profile.php">👤 Profile</a>
            <a href="../public/login.php" class="logout">🚪 Logout</a>
        </nav>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>

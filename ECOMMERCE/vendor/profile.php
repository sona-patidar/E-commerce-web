<?php
session_start();
if(!isset($_SESSION['vendor_id'])) {
    header("Location: ../login.php");
    exit;
}
include '../config/db.php';

$vendor_id = $_SESSION['vendor_id'];

// Vendor data users table से लाओ
$stmt = $pdo->prepare("SELECT * FROM users WHERE id=? AND role='vendor'");
$stmt->execute([$vendor_id]);
$vendor = $stmt->fetch();

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];

    $pdo->prepare("UPDATE users SET name=?, email=? WHERE id=? AND role='vendor'")
        ->execute([$name, $email, $vendor_id]);

    $msg = "✅ Profile updated successfully!";
}
?>
<?php include '../includes/header.php'; ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Vendor Profile</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f9f9f9;
            font-family: 'Poppins', sans-serif;
        }
        .profile-container {
            max-width: 600px;
            margin: 50px auto;
            background: #fff;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .profile-container h1 {
            text-align: center;
            margin-bottom: 25px;
            font-size: 28px;
            font-weight: 600;
        }
        .btn-custom {
            background: #000;
            color: #fff;
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            transition: 0.3s;
        }
        .btn-custom:hover {
            background: #444;
        }
        .back-link {
            display: block;
            margin-top: 20px;
            text-align: center;
            text-decoration: none;
            color: #000;
            font-weight: 500;
        }
        .alert {
            font-size: 14px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="profile-container">
    <h1>My Profile</h1>

    <?php if(!empty($msg)) echo "<div class='alert alert-success'>$msg</div>"; ?>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($vendor['name']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($vendor['email']) ?>" required>
        </div>

        <button type="submit" class="btn btn-custom">Update Profile</button>
    </form>

    <a href="index.php" class="back-link">⬅ Back to Dashboard</a>
</div>


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php include '../includes/footer.php'; ?>

</body>
</html>

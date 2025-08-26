<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'client') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Update Profile
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $address = $_POST['address'];
    $stmt = $pdo->prepare("UPDATE users SET name=?, address=? WHERE id=?");
    $stmt->execute([$name, $address, $user_id]);
    $msg = "✅ Profile updated successfully!";
}

// Fetch user
$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 40px auto;
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        h2 {
            margin-top: 0;
            font-size: 24px;
            color: #333;
        }
        a.back-btn {
            display: inline-block;
            margin-bottom: 20px;
            text-decoration: none;
            background: #007bff;
            color: #fff;
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 14px;
        }
        a.back-btn:hover { background:#0056b3; }
        .msg {
            padding: 10px;
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        form label {
            display: block;
            margin-bottom: 6px;
            font-weight: 500;
            color: #444;
        }
        form input, form textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            margin-bottom: 15px;
        }
        form input:disabled {
            background: #f1f1f1;
            color: #666;
        }
        form button {
            background: #28a745;
            color: #fff;
            border: none;
            padding: 10px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
        }
        form button:hover {
            background: #218838;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>👤 My Profile</h2>
        <a href="index.php" class="back-btn">⬅ Back to Dashboard</a>

        <?php if (!empty($msg)) echo "<div class='msg'>$msg</div>"; ?>

        <form method="post">
            <label>Name:</label>
            <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>

            <label>Email:</label>
            <input type="email" value="<?= htmlspecialchars($user['email']) ?>" disabled>

            <label>Address:</label>
            <textarea name="address" rows="3"><?= htmlspecialchars($user['address']) ?></textarea>

            <button type="submit">💾 Update Profile</button>
        </form>
    </div>
</body>
</html>

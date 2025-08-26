<?php
session_start();
require_once __DIR__ . '/../config/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name  = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $pass  = $_POST['password'] ?? '';
  $cpass = $_POST['confirm_password'] ?? '';
  $role = $_POST['role'];
  
  if ($pass !== $cpass) {
    $error = "Passwords do not match.";
  } else {
    try {
      $hash = password_hash($pass, PASSWORD_BCRYPT);
      $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
      $stmt->execute([$name, $email, $hash, $role]);
      $success = "Registration successful. Please login.";
    } catch (PDOException $e) {
      if (strpos($e->getMessage(), 'Duplicate') !== false) {
        $error = "Email already registered.";
      } else {
        $error = "Error: " . $e->getMessage();
      }
    }
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Register | MyShop</title>
  <style>
    body{font-family:system-ui,Arial;margin:0;background:#f7f7f7}
    .container{max-width:480px;margin:60px auto;background:#fff;padding:22px;border-radius:12px;border:1px solid #eee}
    label{display:block;margin:8px 0 4px}
    input, select{width:100%;padding:10px;border:1px solid #ddd;border-radius:8px}
    .btn{margin-top:12px;width:100%;padding:10px;border:none;border-radius:8px;background:#111;color:#fff}
    .error{color:#b00020;margin:8px 0}
    .success{color:#0a8a0a;margin:8px 0}
  </style>
</head>
<body>
  <div class="container">
    <h2>Create Account</h2>
    <?php if($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if($success): ?><div class="success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
    <form method="post" action="">
      <label>Full Name</label>
      <input type="text" name="name" required>
      <label>Email</label>
      <input type="email" name="email" required>
      <label>Password</label>
      <input type="password" name="password" minlength="6" required>
      <label>Confirm Password</label>
      <input type="password" name="confirm_password" minlength="6" required>

      <!-- 👇 Role select -->
      <label>Register As</label>
      <select name="role" required>
        <option value="vendor">Vendor</option>
        <option value="admin">Admin</option>
        <option value="client">Client</option>

      </select>

      <button class="btn" type="submit">Register</button>
    </form>
    <p style="margin-top:12px;">Already have an account? <a href="./login.php">Login</a></p>
  </div>
</body>
</html>

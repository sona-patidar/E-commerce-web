<?php
session_start();
require_once __DIR__ . '/../config/db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';

  $stmt = $pdo->prepare("SELECT id, name, email, password, role FROM users WHERE email = ?");
  $stmt->execute([$email]);
  $user = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user_id'] = (int)$user['id'];
    $_SESSION['role']    = $user['role'];
    $_SESSION['name']    = $user['name'];

    // ✅ Role ke hisaab se redirect
    if ($user['role'] === 'admin') {
        header("Location: ../admin/index.php");
    } 
    
    elseif ($user['role'] === 'vendor') {
    $_SESSION['vendor_id'] = (int)$user['id'];  // ✅ Add this line
    header("Location: ../vendor/index.php");
    } 
    
    else {
        header("Location: ../client/index.php");
    }
    exit;
  } else {
    $error = "Invalid email or password.";
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Login | MyShop</title>
  <style>
  <style>
  * {
    box-sizing: border-box;
  }

  body {
    margin: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(-45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
    background-size: 400% 400%;
    animation: gradientBG 12s ease infinite;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 100vh;
  }

  @keyframes gradientBG {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
  }

  .container {
    background: rgba(255, 255, 255, 0.95);
    padding: 30px 25px;
    max-width: 400px;
    width: 90%;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    animation: fadeIn 1s ease;
  }

  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
  }

  h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #333;
  }

  label {
    display: block;
    margin: 10px 0 5px;
    color: #333;
    font-weight: 500;
  }

  input {
    width: 100%;
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 16px;
  }

  .btn {
    width: 100%;
    padding: 12px;
    background-color: #111;
    color: #fff;
    font-size: 16px;
    font-weight: bold;
    border: none;
    border-radius: 8px;
    margin-top: 16px;
    cursor: pointer;
    transition: background-color 0.3s;
  }

  .btn:hover {
    background-color: #333;
  }

  .error {
    color: #b00020;
    margin-top: 10px;
    background: #ffe6e6;
    padding: 8px;
    border-radius: 6px;
    font-size: 14px;
  }

  .bottom-text {
    text-align: center;
    margin-top: 14px;
    font-size: 14px;
  }

  .bottom-text a {
    color: #007bff;
    text-decoration: none;
  }

  .bottom-text a:hover {
    text-decoration: underline;
  }
</style>

  </style>
</head>
<body>
  <div class="container">
    <h2>Login</h2>
    <?php if($error): ?>
      <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="post" action="">
      <label for="email">Email</label>
      <input type="email" name="email" id="email" required>

      <label for="password">Password</label>
      <input type="password" name="password" id="password" required>

      <button class="btn" type="submit">Login</button>
    </form>
    <div class="bottom-text">
      New here? <a href="./register.php">Create an account</a>
    </div>
  </div>
</body>

</html>

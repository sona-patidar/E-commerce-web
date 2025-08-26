<?php
session_start();
include '../config/db.php';
if($_SESSION['role'] != 'admin'){ header("Location: ../public/login.php"); exit(); }

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();

if(!$user){
  die("User not found");
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
  $name = $_POST['name'];
  $email = $_POST['email'];
  $role = $_POST['role'];

  $update = $pdo->prepare("UPDATE users SET name=?, email=?, role=? WHERE id=?");
  $update->execute([$name, $email, $role, $id]);

  header("Location: manage_users.php");
  exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit User</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
  <h2 class="fw-bold text-primary mb-3">✏️ Edit User</h2>
  <form method="post" class="card p-3">
    <div class="mb-3">
      <label class="form-label">Name</label>
      <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Role</label>
      <select name="role" class="form-select">
        <option value="admin" <?= $user['role']=="admin"?"selected":"" ?>>Admin</option>
        <option value="vendor" <?= $user['role']=="vendor"?"selected":"" ?>>Vendor</option>
        <option value="user" <?= $user['role']=="user"?"selected":"" ?>>User</option>
      </select>
    </div>
    <button type="submit" class="btn btn-success">Update</button>
    <a href="manage_users.php" class="btn btn-secondary">Cancel</a>
  </form>
</div>
</body>
</html>

<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../public/login.php");
    exit;
}

include '../config/db.php'; // 👈 path check karna

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $vendor_id = $_SESSION['vendor_id'];

    

    // Image upload
    $imageName = null;
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $targetDir = "../uploads/";
        if(!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $imageName = time() . "_" . basename($_FILES["image"]["name"]);
        $targetFile = $targetDir . $imageName;

        $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        if(in_array($imageFileType, ["jpg","jpeg","png"])) {
            if(!move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
                $error = "Image upload failed!";
            }
        } else {
            $error = "Only JPG, JPEG, PNG formats are allowed!";
        }
    }

    if(empty($error)) {
        $stmt = $pdo->prepare("INSERT INTO products (vendor_id, name, description, price, stock, image) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$vendor_id, $name, $description, $price, $stock, $imageName]);
        $success = "✅ Product added successfully!";
    }
}
?>
<?php include '../includes/header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f9f9f9;
            font-family: 'Poppins', sans-serif;
        }
        .form-container {
            max-width: 650px;
            margin: 40px auto;
            background: #fff;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .form-container h1 {
            text-align: center;
            font-size: 28px;
            margin-bottom: 25px;
            color: #333;
        }
        .btn-custom {
            background: #000;
            color: #fff;
            padding: 12px;
            border-radius: 10px;
            font-weight: 500;
            transition: 0.3s;
            width: 100%;
        }
        .btn-custom:hover {
            background: #444;
        }
        .back-link {
            display: block;
            margin-top: 15px;
            text-align: center;
            text-decoration: none;
            color: #000;
        }
        .alert {
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h1>Add New Product</h1>

    <?php if(!empty($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
    <?php if(!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text" class="form-control" name="name" placeholder="Enter product name" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea class="form-control" name="description" rows="4" placeholder="Enter product description" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Price ($)</label>
            <input type="number" class="form-control" name="price" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Stock</label>
            <input type="number" class="form-control" name="stock" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Upload Image</label>
            <input type="file" class="form-control" name="image" accept="image/*" required>
        </div>

        <button type="submit" class="btn btn-custom">Add Product</button>
    </form>

    <a href="./manage_products.php" class="back-link">⬅ Back </a>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php include '../includes/footer.php'; ?>

</body>
</html>

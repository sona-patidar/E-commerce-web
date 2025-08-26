<?php
session_start();
if(!isset($_SESSION['vendor_id'])) {
    header("Location: ../login.php");
    exit;
}
include '../config/db.php';

$vendor_id = $_SESSION['vendor_id'];

// ✅ Get product details
if(!isset($_GET['id'])) {
    header("Location: manage_products.php");
    exit;
}
$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM products WHERE id=? AND vendor_id=?");
$stmt->execute([$id, $vendor_id]);
$product = $stmt->fetch();

if(!$product) {
    die("❌ Product not found or not authorized.");
}

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    // ✅ Image upload (optional)
    $imageName = $product['image']; // default = old image
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $targetDir = "../assets/images/";
        if(!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $newImageName = time() . "_" . basename($_FILES["image"]["name"]);
        $targetFile = $targetDir . $newImageName;

        $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        if(in_array($imageFileType, ["jpg","jpeg","png"])) {
            if(move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
                // ✅ Purani image delete karna (agar exist karti ho)
                if(!empty($product['image']) && file_exists("../assets/images/".$product['image'])) {
                    unlink("../assets/images/".$product['image']);
                }
                $imageName = $newImageName;
            }
        }
    }

    $pdo->prepare("UPDATE products SET name=?, description=?, price=?, stock=?, image=? WHERE id=? AND vendor_id=?")
        ->execute([$name, $description, $price, $stock, $imageName, $id, $vendor_id]);

    header("Location: manage_products.php?msg=updated");
    exit;
}
?>

<?php include '../includes/header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f9f9f9; font-family: 'Poppins', sans-serif; }
        .form-container { background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .page-header { background: #000; color: #fff; padding: 15px; border-radius: 10px; text-align: center; margin-bottom: 25px; }
        img.preview { max-width: 150px; border-radius: 10px; margin-top: 10px; }
    </style>
</head>
<body>
<div class="container my-5">
    <div class="page-header">
        <h2>Edit Product</h2>
    </div>

    <div class="form-container">
        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Product Name</label>
                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($product['name']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" required><?= htmlspecialchars($product['description']) ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Price ($)</label>
                <input type="number" step="0.01" name="price" class="form-control" value="<?= $product['price'] ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Stock</label>
                <input type="number" name="stock" class="form-control" value="<?= $product['stock'] ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Current Image</label><br>
                <?php if(!empty($product['image'])): ?>
                    <img src="../uploads/<?= $product['image'] ?>" class="preview">
                <?php else: ?>
                    <p>No image uploaded</p>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label class="form-label">Upload New Image (optional)</label>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>

            <button type="submit" class="btn btn-dark">Update Product</button>
            <a href="manage_products.php" class="btn btn-outline-dark">Cancel</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

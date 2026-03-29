<?php
require_once 'includes/auth.php';
$base = dirname(__DIR__);
require_once $base . '/includes/db.php';
require_once $base . '/includes/config.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: products.php'); exit; }

$product = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$product->execute([$id]);
$p = $product->fetch();
if (!$p) { header('Location: products.php'); exit; }

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price       = (float)($_POST['price'] ?? 0);
    $category    = $_POST['category'] ?? 'other';
    $status      = $_POST['status'] === 'sold' ? 'sold' : 'available';
    $featured    = isset($_POST['featured']) ? 1 : 0;
    $image_name  = $p['image']; // keep existing

    if (!$name)  $errors[] = 'Product name is required.';
    if (!$price) $errors[] = 'Price must be greater than 0.';

    if (!empty($_FILES['image']['name'])) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp','gif'];
        if (!in_array($ext, $allowed)) {
            $errors[] = 'Image must be JPG, PNG, WebP or GIF.';
        } else {
            $image_name = uniqid('prod_', true) . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], UPLOAD_DIR . $image_name);
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE products SET name=?, description=?, price=?, category=?, image=?, status=?, featured=? WHERE id=?");
        $stmt->execute([$name, $description, $price, $category, $image_name, $status, $featured, $id]);
        $_SESSION['flash'] = "Product \"$name\" updated successfully!";
        header('Location: products.php'); exit;
    }
    // Re-populate $p for form
    $p = array_merge($p, compact('name','description','price','category','status','featured'));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product | Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>

<div class="admin-sidebar">
    <a href="dashboard.php" class="sidebar-brand"><i class="fa-solid fa-couch"></i> Revive Admin</a>
    <nav class="sidebar-nav">
        <a href="dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="products.php" class="active"><i class="fa-solid fa-boxes-stacked"></i> Products</a>
        <a href="product_add.php"><i class="fa-solid fa-plus-circle"></i> Add Product</a>
        <div class="divider"></div>
        <a href="messages.php"><i class="fa-solid fa-envelope"></i> Messages</a>
        <a href="settings.php"><i class="fa-solid fa-gear"></i> Settings</a>
        <div class="divider"></div>
        <a href="../index.php" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square"></i> View Website</a>
        <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </nav>
</div>

<div class="admin-main">
    <div class="admin-topbar">
        <h5 class="page-heading"><i class="fa-solid fa-pen-to-square me-2 text-muted"></i> Edit Product</h5>
        <a href="products.php" class="text-muted small text-decoration-none"><i class="fa-solid fa-arrow-left me-1"></i>Back to Products</a>
    </div>
    <div class="admin-content">

        <?php if (!empty($errors)): ?>
        <div class="alert alert-danger rounded-3 mb-4">
            <ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
        </div>
        <?php endif; ?>

        <div class="admin-card" style="max-width:700px;">
            <form method="POST" enctype="multipart/form-data">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-medium">Product Name *</label>
                        <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($p['name']) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Category</label>
                        <select name="category" class="form-select">
                            <?php foreach (['living'=>'Living Room','bedroom'=>'Bedroom','dining'=>'Dining & Kitchen','storage'=>'Storage','other'=>'Other'] as $k=>$v): ?>
                            <option value="<?= $k ?>" <?= $p['category']===$k?'selected':'' ?>><?= $v ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Price (TZS)</label>
                        <input type="number" name="price" class="form-control" required value="<?= htmlspecialchars($p['price']) ?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-medium">Description</label>
                        <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($p['description']) ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Status</label>
                        <select name="status" class="form-select">
                            <option value="available" <?= $p['status']==='available'?'selected':'' ?>>Available</option>
                            <option value="sold"      <?= $p['status']==='sold'?'selected':'' ?>>Sold</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Replace Image</label>
                        <div class="d-flex gap-3 align-items-center">
                            <img src="../uploads/<?= htmlspecialchars($p['image']) ?>" style="width:60px;height:60px;object-fit:cover;border-radius:8px;">
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="featured" id="featured" <?= $p['featured']?'checked':'' ?>>
                            <label class="form-check-label" for="featured">Feature this item on the Home page</label>
                        </div>
                    </div>
                    <div class="col-12 mt-2">
                        <button type="submit" class="btn-admin-primary"><i class="fa-solid fa-floppy-disk me-2"></i>Save Changes</button>
                        <a href="products.php" class="ms-3 text-muted text-decoration-none">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

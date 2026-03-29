<?php
require_once 'includes/auth.php';
$base = dirname(__DIR__);
require_once $base . '/includes/db.php';

// Handle status toggle
if (isset($_GET['toggle'])) {
    $id  = (int)$_GET['toggle'];
    $cur = $pdo->prepare("SELECT status FROM products WHERE id = ?");
    $cur->execute([$id]);
    $row = $cur->fetch();
    if ($row) {
        $new = $row['status'] === 'available' ? 'sold' : 'available';
        $pdo->prepare("UPDATE products SET status = ? WHERE id = ?")->execute([$new, $id]);
    }
    header('Location: products.php'); exit;
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$products = $pdo->query("SELECT * FROM products ORDER BY created_at DESC")->fetchAll();
$categories = ['living'=>'Living Room','bedroom'=>'Bedroom','dining'=>'Dining','storage'=>'Storage','other'=>'Other'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products | Admin</title>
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
        <h5 class="page-heading"><i class="fa-solid fa-boxes-stacked me-2 text-muted"></i> Products</h5>
        <a href="product_add.php" class="btn-admin-primary"><i class="fa-solid fa-plus me-1"></i> Add Product</a>
    </div>
    <div class="admin-content">

        <?php if ($flash): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4"><i class="fa-solid fa-circle-check me-2"></i><?= htmlspecialchars($flash) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>

        <div class="admin-table">
            <table class="table table-hover mb-0">
                <thead>
                    <tr><th style="width:70px;">Image</th><th>Name</th><th>Category</th><th>Price (TZS)</th><th>Status</th><th>Featured</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($products)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">No products yet. <a href="product_add.php">Add one now</a>.</td></tr>
                    <?php else: foreach ($products as $p): ?>
                    <tr>
                        <td><img src="../uploads/<?= htmlspecialchars($p['image']) ?>" alt="" style="width:54px;height:54px;object-fit:cover;border-radius:8px;"></td>
                        <td class="fw-medium"><?= htmlspecialchars($p['name']) ?></td>
                        <td class="text-muted small"><?= $categories[$p['category']] ?? $p['category'] ?></td>
                        <td><?= number_format($p['price'], 0) ?></td>
                        <td>
                            <a href="?toggle=<?= $p['id'] ?>" class="<?= $p['status']==='available' ? 'badge-available' : 'badge-sold' ?>" style="text-decoration:none;cursor:pointer;" title="Click to toggle">
                                <?= $p['status'] === 'available' ? 'Available' : 'Sold' ?>
                            </a>
                        </td>
                        <td><?= $p['featured'] ? '<span style="color:#856404;">⭐ Yes</span>' : '<span class="text-muted">No</span>' ?></td>
                        <td>
                            <a href="product_edit.php?id=<?= $p['id'] ?>" class="btn-sm-icon me-1" style="background:#fff3cd;color:#856404;" title="Edit"><i class="fa-solid fa-pen-to-square fa-sm"></i></a>
                            <a href="product_delete.php?id=<?= $p['id'] ?>" onclick="return confirm('Delete this product?')" class="btn-sm-icon" style="background:#f8d7da;color:#721c24;" title="Delete"><i class="fa-solid fa-trash fa-sm"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

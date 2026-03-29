<?php
require_once 'includes/auth.php';
$base = dirname(__DIR__);
require_once $base . '/includes/db.php';

$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $row = $pdo->prepare("SELECT image FROM products WHERE id = ?");
    $row->execute([$id]);
    $p = $row->fetch();
    // Delete image file if it's not the default
    if ($p && $p['image'] !== 'default.jpg' && $p['image'] !== 'featured-1.jpg' && $p['image'] !== 'featured-2.jpg' && $p['image'] !== 'featured-3.jpg') {
        $path = dirname(__DIR__) . '/uploads/' . $p['image'];
        if (file_exists($path)) unlink($path);
    }
    $pdo->prepare("DELETE FROM products WHERE id = ?")->execute([$id]);
    $_SESSION['flash'] = 'Product deleted successfully.';
}
header('Location: products.php');
exit;

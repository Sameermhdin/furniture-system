<?php
require_once 'includes/auth.php';
$base = dirname(__DIR__);
require_once $base . '/includes/db.php';

// Mark a specific message as read
if (isset($_GET['read'])) {
    $pdo->prepare("UPDATE messages SET is_read = 1 WHERE id = ?")->execute([(int)$_GET['read']]);
    header('Location: messages.php'); exit;
}
// Delete message
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM messages WHERE id = ?")->execute([(int)$_GET['delete']]);
    header('Location: messages.php'); exit;
}
// Mark all as read
if (isset($_GET['readall'])) {
    $pdo->query("UPDATE messages SET is_read = 1");
    header('Location: messages.php'); exit;
}

$messages = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC")->fetchAll();
$unread   = $pdo->query("SELECT COUNT(*) FROM messages WHERE is_read=0")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages | Admin</title>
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
        <a href="products.php"><i class="fa-solid fa-boxes-stacked"></i> Products</a>
        <a href="product_add.php"><i class="fa-solid fa-plus-circle"></i> Add Product</a>
        <div class="divider"></div>
        <a href="messages.php" class="active"><i class="fa-solid fa-envelope"></i> Messages <?php if($unread > 0): ?><span class="badge bg-warning text-dark ms-1"><?= $unread ?></span><?php endif; ?></a>
        <a href="settings.php"><i class="fa-solid fa-gear"></i> Settings</a>
        <div class="divider"></div>
        <a href="../index.php" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square"></i> View Website</a>
        <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </nav>
</div>

<div class="admin-main">
    <div class="admin-topbar">
        <h5 class="page-heading"><i class="fa-solid fa-envelope me-2 text-muted"></i> Customer Messages</h5>
        <?php if ($unread > 0): ?>
        <a href="?readall=1" class="btn-admin-primary" style="font-size:.85rem;"><i class="fa-solid fa-check-double me-1"></i>Mark All Read</a>
        <?php endif; ?>
    </div>
    <div class="admin-content">

        <div class="admin-table">
            <table class="table table-hover mb-0">
                <thead><tr><th>From</th><th>Email</th><th>Message</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php if (empty($messages)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">No messages yet.</td></tr>
                    <?php else: foreach ($messages as $m): ?>
                    <tr class="<?= !$m['is_read'] ? 'fw-medium' : '' ?>">
                        <td><?= htmlspecialchars($m['name']) ?></td>
                        <td>
                            <a href="<?= htmlspecialchars('mailto:' . $m['email']) ?>" class="text-muted text-decoration-none">
                                <?= htmlspecialchars($m['email']) ?>
                            </a>
                        </td>
                        <td style="max-width:300px;">
                            <div style="white-space:pre-line;font-size:.875rem;"><?= htmlspecialchars($m['message']) ?></div>
                        </td>
                        <td class="text-muted small"><?= date('d M Y, H:i', strtotime($m['created_at'])) ?></td>
                        <td><span class="<?= $m['is_read'] ? 'badge-available' : 'badge-unread' ?>"><?= $m['is_read'] ? 'Read' : 'Unread' ?></span></td>
                        <td class="d-flex gap-2">
                            <?php if (!$m['is_read']): ?>
                            <a href="?read=<?= $m['id'] ?>" class="btn-sm-icon" style="background:#d4edda;color:#155724;" title="Mark as Read"><i class="fa-solid fa-check fa-sm"></i></a>
                            <?php endif; ?>
                            <a href="?delete=<?= $m['id'] ?>" onclick="return confirm('Delete this message?')" class="btn-sm-icon" style="background:#f8d7da;color:#721c24;" title="Delete"><i class="fa-solid fa-trash fa-sm"></i></a>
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

<?php
require_once 'includes/auth.php';
$base = dirname(__DIR__);
require_once $base . '/includes/db.php';

// Stats
$total     = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$available = $pdo->query("SELECT COUNT(*) FROM products WHERE status='available'")->fetchColumn();
$sold      = $pdo->query("SELECT COUNT(*) FROM products WHERE status='sold'")->fetchColumn();
$unread    = $pdo->query("SELECT COUNT(*) FROM messages WHERE is_read=0")->fetchColumn();
$recent_msgs = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC LIMIT 5")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>

<div class="admin-sidebar">
    <a href="dashboard.php" class="sidebar-brand"><i class="fa-solid fa-couch"></i> Revive Admin</a>
    <nav class="sidebar-nav">
        <a href="dashboard.php" class="active"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="products.php"><i class="fa-solid fa-boxes-stacked"></i> Products</a>
        <a href="product_add.php"><i class="fa-solid fa-plus-circle"></i> Add Product</a>
        <div class="divider"></div>
        <a href="messages.php"><i class="fa-solid fa-envelope"></i> Messages <?php if($unread > 0): ?><span class="badge bg-warning text-dark ms-1"><?= $unread ?></span><?php endif; ?></a>
        <a href="settings.php"><i class="fa-solid fa-gear"></i> Settings</a>
        <div class="divider"></div>
        <a href="../index.php" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square"></i> View Website</a>
        <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </nav>
</div>

<div class="admin-main">
    <div class="admin-topbar">
        <h5 class="page-heading"><i class="fa-solid fa-gauge me-2 text-muted"></i> Dashboard</h5>
        <span class="text-muted small">Welcome, <strong><?= htmlspecialchars($_SESSION['admin_username']) ?></strong></span>
    </div>
    <div class="admin-content">

        <!-- Stat Cards -->
        <div class="row g-3 mb-5">
            <div class="col-sm-6 col-xl-3">
                <a href="products.php" class="stat-card d-flex align-items-center gap-4 text-decoration-none text-dark" style="cursor:pointer;">
                    <div class="stat-icon" style="background:#f5ede4;"><i class="fa-solid fa-boxes-stacked" style="color:#8B5E3C;"></i></div>
                    <div>
                        <div style="font-size:2rem;font-weight:700;line-height:1;"><?= $total ?></div>
                        <div class="text-muted small">Total Products</div>
                    </div>
                </a>
            </div>
            <div class="col-sm-6 col-xl-3">
                <a href="products.php?status=available" class="stat-card d-flex align-items-center gap-4 text-decoration-none text-dark" style="cursor:pointer;">
                    <div class="stat-icon" style="background:#d4edda;"><i class="fa-solid fa-circle-check" style="color:#155724;"></i></div>
                    <div>
                        <div style="font-size:2rem;font-weight:700;line-height:1;"><?= $available ?></div>
                        <div class="text-muted small">Available</div>
                    </div>
                </a>
            </div>
            <div class="col-sm-6 col-xl-3">
                <a href="products.php?status=sold" class="stat-card d-flex align-items-center gap-4 text-decoration-none text-dark" style="cursor:pointer;">
                    <div class="stat-icon" style="background:#f8d7da;"><i class="fa-solid fa-tag" style="color:#721c24;"></i></div>
                    <div>
                        <div style="font-size:2rem;font-weight:700;line-height:1;"><?= $sold ?></div>
                        <div class="text-muted small">Sold Items</div>
                    </div>
                </a>
            </div>
            <div class="col-sm-6 col-xl-3">
                <a href="messages.php?unread=1" class="stat-card d-flex align-items-center gap-4 text-decoration-none text-dark" style="cursor:pointer;">
                    <div class="stat-icon" style="background:#fff3cd;"><i class="fa-solid fa-envelope" style="color:#856404;"></i></div>
                    <div>
                        <div style="font-size:2rem;font-weight:700;line-height:1;"><?= $unread ?></div>
                        <div class="text-muted small">Unread Messages</div>
                    </div>
                </a>
            </div>
        </div>

        <!-- Recent Messages -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Recent Messages</h5>
            <a href="messages.php" class="btn-admin-primary" style="font-size:.85rem;">View All</a>
        </div>
        <div class="admin-table">
            <table class="table table-hover mb-0">
                <thead><tr><th>From</th><th>Email</th><th>Message</th><th>Date</th><th>Status</th></tr></thead>
                <tbody>
                    <?php if (empty($recent_msgs)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">No messages yet.</td></tr>
                    <?php else: foreach ($recent_msgs as $m): ?>
                    <tr>
                        <td class="fw-medium"><?= htmlspecialchars($m['name']) ?></td>
                        <td><?= htmlspecialchars($m['email']) ?></td>
                        <td class="text-muted" style="max-width:260px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= htmlspecialchars($m['message']) ?></td>
                        <td class="text-muted small"><?= date('d M Y', strtotime($m['created_at'])) ?></td>
                        <td><span class="<?= $m['is_read'] ? 'badge-available' : 'badge-unread' ?>"><?= $m['is_read'] ? 'Read' : 'Unread' ?></span></td>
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

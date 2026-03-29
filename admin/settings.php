<?php
require_once 'includes/auth.php';
$base = dirname(__DIR__);
require_once $base . '/includes/db.php';

$success = false;
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fields = ['business_name', 'tagline', 'whatsapp', 'email', 'location', 'facebook', 'instagram'];
    $stmt   = $pdo->prepare("INSERT INTO settings (setting_key, setting_val) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_val = VALUES(setting_val)");
    foreach ($fields as $key) {
        $val = trim($_POST[$key] ?? '');
        $stmt->execute([$key, $val]);
    }

    // Handle password change
    $new_pass = $_POST['new_password'] ?? '';
    if ($new_pass) {
        if (strlen($new_pass) < 6) {
            $error = 'New password must be at least 6 characters.';
        } else {
            $hash = password_hash($new_pass, PASSWORD_DEFAULT);
            $pdo->prepare("UPDATE admin_users SET password = ? WHERE username = ?")->execute([$hash, $_SESSION['admin_username']]);
        }
    }

    if (!$error) $success = true;
}

// Re-load settings
$rows = $pdo->query("SELECT setting_key, setting_val FROM settings")->fetchAll();
$cfg  = [];
foreach ($rows as $r) $cfg[$r['setting_key']] = $r['setting_val'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings | Admin</title>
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
        <a href="messages.php"><i class="fa-solid fa-envelope"></i> Messages</a>
        <a href="settings.php" class="active"><i class="fa-solid fa-gear"></i> Settings</a>
        <div class="divider"></div>
        <a href="../index.php" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square"></i> View Website</a>
        <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </nav>
</div>

<div class="admin-main">
    <div class="admin-topbar">
        <h5 class="page-heading"><i class="fa-solid fa-gear me-2 text-muted"></i> Settings</h5>
    </div>
    <div class="admin-content">

        <?php if ($success): ?>
        <div class="alert alert-success rounded-3 mb-4"><i class="fa-solid fa-circle-check me-2"></i>Settings saved successfully!</div>
        <?php endif; ?>
        <?php if ($error): ?>
        <div class="alert alert-danger rounded-3 mb-4"><i class="fa-solid fa-triangle-exclamation me-2"></i><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="row g-4">

                <!-- Business Info -->
                <div class="col-lg-6">
                    <div class="admin-card">
                        <h6 class="fw-bold mb-4" style="color:var(--dark);"><i class="fa-solid fa-store me-2 text-muted"></i>Business Information</h6>
                        <div class="mb-3">
                            <label class="form-label fw-medium">Business Name</label>
                            <input type="text" name="business_name" class="form-control" value="<?= htmlspecialchars($cfg['business_name'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium">Tagline</label>
                            <input type="text" name="tagline" class="form-control" value="<?= htmlspecialchars($cfg['tagline'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium">Location</label>
                            <input type="text" name="location" class="form-control" value="<?= htmlspecialchars($cfg['location'] ?? '') ?>">
                        </div>
                    </div>
                </div>

                <!-- Contact Settings -->
                <div class="col-lg-6">
                    <div class="admin-card">
                        <h6 class="fw-bold mb-4" style="color:var(--dark);"><i class="fa-solid fa-address-book me-2 text-muted"></i>Contact Settings</h6>
                        <div class="mb-3">
                            <label class="form-label fw-medium">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-envelope text-muted"></i></span>
                                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($cfg['email'] ?? '') ?>">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium">WhatsApp Number <small class="text-muted">(with country code, no +)</small></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-brands fa-whatsapp text-muted"></i></span>
                                <input type="text" name="whatsapp" class="form-control" placeholder="255700000000" value="<?= htmlspecialchars($cfg['whatsapp'] ?? '') ?>">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium">Facebook URL <small class="text-muted">(optional)</small></label>
                            <input type="url" name="facebook" class="form-control" value="<?= htmlspecialchars($cfg['facebook'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium">Instagram URL <small class="text-muted">(optional)</small></label>
                            <input type="url" name="instagram" class="form-control" value="<?= htmlspecialchars($cfg['instagram'] ?? '') ?>">
                        </div>
                    </div>
                </div>

                <!-- Change Password -->
                <div class="col-lg-6">
                    <div class="admin-card">
                        <h6 class="fw-bold mb-4" style="color:var(--dark);"><i class="fa-solid fa-lock me-2 text-muted"></i>Change Password</h6>
                        <div class="mb-3">
                            <label class="form-label fw-medium">New Password <small class="text-muted">(leave blank to keep current)</small></label>
                            <input type="password" name="new_password" class="form-control" placeholder="Min. 6 characters">
                        </div>
                    </div>
                </div>

            </div>

            <div class="mt-4">
                <button type="submit" class="btn-admin-primary"><i class="fa-solid fa-floppy-disk me-2"></i>Save All Settings</button>
            </div>
        </form>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

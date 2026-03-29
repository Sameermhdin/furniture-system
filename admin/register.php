<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!empty($_SESSION['admin_logged_in'])) {
    header('Location: dashboard.php'); exit;
}

$base = dirname(__DIR__);
require_once $base . '/includes/db.php';

$errors  = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username  = trim($_POST['username'] ?? '');
    $password  = $_POST['password'] ?? '';
    $confirm   = $_POST['confirm_password'] ?? '';

    if (!$username)                         $errors[] = 'Username is required.';
    if (strlen($username) < 3)              $errors[] = 'Username must be at least 3 characters.';
    if (!$password)                         $errors[] = 'Password is required.';
    if (strlen($password) < 6)             $errors[] = 'Password must be at least 6 characters.';
    if ($password !== $confirm)             $errors[] = 'Passwords do not match.';

    // Check if username already taken
    if (empty($errors)) {
        $check = $pdo->prepare("SELECT id FROM admin_users WHERE username = ?");
        $check->execute([$username]);
        if ($check->fetch()) $errors[] = 'That username is already taken. Please choose another.';
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $pdo->prepare("INSERT INTO admin_users (username, password) VALUES (?, ?)")->execute([$username, $hash]);
        $success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
<div class="login-wrapper">
    <div class="login-card" style="max-width:460px;">
        <div class="text-center mb-4">
            <div style="width:72px;height:72px;border-radius:50%;background:#f5ede4;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                <i class="fa-solid fa-user-plus fa-2x" style="color:#8B5E3C;"></i>
            </div>
            <h3 style="font-weight:700;color:#2C1E16;">Create Admin Account</h3>
            <p class="text-muted small">Register a new admin user for this system</p>
        </div>

        <?php if ($success): ?>
        <div class="alert alert-success rounded-3 text-center">
            <i class="fa-solid fa-circle-check me-2"></i>
            Account <strong><?= htmlspecialchars($_POST['username']) ?></strong> created successfully!<br>
            <a href="login.php" class="fw-medium text-success">Click here to sign in &rarr;</a>
        </div>
        <?php else: ?>

        <?php if (!empty($errors)): ?>
        <div class="alert alert-danger rounded-3 py-2 small">
            <ul class="mb-0 ps-3"><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
        </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label fw-medium">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-user text-muted"></i></span>
                    <input type="text" name="username" class="form-control" required placeholder="Choose a username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-medium">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-lock text-muted"></i></span>
                    <input type="password" name="password" class="form-control" required placeholder="At least 6 characters">
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label fw-medium">Confirm Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-lock text-muted"></i></span>
                    <input type="password" name="confirm_password" class="form-control" required placeholder="Repeat your password">
                </div>
            </div>
            <button type="submit" class="btn w-100 py-3" style="background:#8B5E3C;color:#fff;border-radius:30px;font-weight:600;font-size:1rem;">
                <i class="fa-solid fa-user-plus me-2"></i>Create Account
            </button>
        </form>

        <?php endif; ?>

        <div class="text-center mt-4">
            <a href="login.php" class="text-muted small text-decoration-none"><i class="fa-solid fa-arrow-left me-1"></i>Back to Sign In</a>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

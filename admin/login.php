<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!empty($_SESSION['admin_logged_in'])) {
    header('Location: dashboard.php'); exit;
}

// Include DB
$base = dirname(__DIR__);
require_once $base . '/includes/db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ? LIMIT 1");
    $stmt->execute([$user]);
    $admin = $stmt->fetch();
    if ($admin && password_verify($pass, $admin['password'])) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username']  = $admin['username'];
        header('Location: dashboard.php'); exit;
    } else {
        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Revive Home</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/admin.css">
    <style>
        body {
            background: linear-gradient(rgba(44,30,22,.70), rgba(44,30,22,.70)), url('../../uploads/hero-bg.jpg') center/cover no-repeat fixed;
            min-height: 100vh;
        }
        
        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .login-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,.2);
            padding: 40px;
            max-width: 420px;
            width: 100%;
        }
        
        @media (max-width: 576px) {
            body { background-attachment: scroll; }
            .login-wrapper { padding: 20px; }
            .login-card { padding: 20px; }
            h3 { font-size: 1.3rem !important; }
            .form-label { font-size: 0.9rem; }
            .form-control, .input-group-text { font-size: 0.95rem; }
            .btn { font-size: 0.95rem !important; padding: 0.6rem !important; }
            .text-muted.small { font-size: 0.8rem; }
            div[style*="width:72px"] { width: 60px !important; height: 60px !important; }
            .fa-2x { font-size: 1.5em !important; }
        }
    </style>
</head>
<body>
<div class="login-wrapper">
    <div class="login-card">
        <div class="text-center mb-4">
            <div style="width:72px;height:72px;border-radius:50%;background:#f5ede4;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                <i class="fa-solid fa-couch fa-2x" style="color:#8B5E3C;"></i>
            </div>
            <h3 style="font-weight:700;color:#2C1E16;">Admin Panel</h3>
            <p class="text-muted small">Sign in to manage your business</p>
        </div>
        <?php if ($error): ?>
        <div class="alert alert-danger rounded-3 py-2 small"><i class="fa-solid fa-triangle-exclamation me-2"></i><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label fw-medium">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-user text-muted"></i></span>
                    <input type="text" name="username" class="form-control" required placeholder="Enter username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label fw-medium">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-lock text-muted"></i></span>
                    <input type="password" name="password" class="form-control" required placeholder="Enter password">
                </div>
            </div>
            <button type="submit" class="btn w-100 py-3" style="background:#8B5E3C;color:#fff;border-radius:30px;font-weight:600;font-size:1rem;">Sign In</button>
        </form>
        <div class="text-center mt-4">
            <a href="../index.php" class="text-muted small text-decoration-none"><i class="fa-solid fa-arrow-left me-1"></i>Back to website</a>
            <span class="text-muted small mx-2">·</span>
            <a href="register.php" class="text-decoration-none small" style="color:#8B5E3C;font-weight:500;"><i class="fa-solid fa-user-plus me-1"></i>Create Account</a>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

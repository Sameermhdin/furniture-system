<?php
// This partial requires $config to already be loaded via config.php
$page_title = $page_title ?? setting('business_name');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= $page_meta ?? setting('tagline') ?>">
    <title><?= htmlspecialchars($page_title) ?> | <?= setting('business_name') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="fa-solid fa-couch me-2"></i><?= setting('business_name') ?>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link <?= ($active_page ?? '') === 'home' ? 'active' : '' ?>" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($active_page ?? '') === 'products' ? 'active' : '' ?>" href="products.php">Products</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($active_page ?? '') === 'contact' ? 'active' : '' ?>" href="contact.php">Contact</a>
                </li>
                <li class="nav-item ms-lg-3">
                    <a href="<?= wa_link('Hello! I\'d like to know more about your furniture.') ?>" target="_blank" class="btn btn-wa-sm">
                        <i class="fa-brands fa-whatsapp me-1"></i> WhatsApp
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<?php
require_once 'includes/config.php';
$active_page = 'home';
$page_title  = 'Home';

// Load 3 featured products
$featured = $pdo->query("SELECT * FROM products WHERE featured = 1 AND status = 'available' ORDER BY created_at DESC LIMIT 3")->fetchAll();
if (count($featured) < 3) {
    // Fall back to any available products if not enough featured
    $featured = $pdo->query("SELECT * FROM products WHERE status = 'available' ORDER BY featured DESC, created_at DESC LIMIT 3")->fetchAll();
}

require_once 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h1 class="hero-title">Affordable Quality Used Furniture</h1>
                <p class="hero-subtitle">Discover affordable, high-quality pre-loved furniture to make your house a home. Sustainable,
                    stylish, and budget-friendly.</p>
                <div class="d-flex flex-wrap gap-2 justify-content-center mt-4">
                    <a href="<?= wa_link("Chat on WhatsApp", '0776223322') ?>" class="btn btn-outline-custom text-white border-white btn-sm"><i
                            class="fa-brands fa-whatsapp me-2"></i>Chat on WhatsApp</a>
                    <a href="<?= mail_link('Furniture Inquiry') ?>" class="btn btn-email-sm btn-sm"><i
                            class="fa-solid fa-envelope me-2"></i>Email Us</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Intro -->
<section class="py-5 bg-white">
    <div class="container py-4">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <img src="uploads/intro-img.jpg" alt="Quality used furniture" class="img-fluid rounded-4 shadow-sm" style="width:100%;height:400px;object-fit:cover;">
            </div>
            <div class="col-lg-6 ps-lg-5">
                <h2 style="color:var(--primary);font-weight:700;" class="mb-4">Welcome to <?= setting('business_name') ?></h2>
                <p class="text-muted mb-4">We believe that beautiful furniture doesn't have to cost the earth. Our carefully curated selection of second-hand furniture offers character, durability, and unbeatable value for homes in Zanzibar.</p>
                <div class="row mt-4">
                    <div class="col-sm-6 mb-3">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fa-solid fa-tags text-success fs-5 me-2"></i>
                            <h5 class="mb-0">Affordable Prices</h5>
                        </div>
                        <p class="text-muted small">Premium quality at a fraction of the cost.</p>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fa-solid fa-shield-halved text-success fs-5 me-2"></i>
                            <h5 class="mb-0">Quality Checked</h5>
                        </div>
                        <p class="text-muted small">Every item is inspected before listing.</p>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fa-brands fa-whatsapp text-success fs-5 me-2"></i>
                            <h5 class="mb-0">Easy Contact</h5>
                        </div>
                        <p class="text-muted small">Reach us via WhatsApp or Email instantly.</p>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fa-solid fa-location-dot text-success fs-5 me-2"></i>
                            <h5 class="mb-0">Zanzibar</h5>
                        </div>
                        <p class="text-muted small"><?= setting('location') ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-5 bg-light">
    <div class="container py-4">
        <div class="section-title">
            <h2>Featured Items</h2>
            <p class="text-muted mt-3">Some of our best available pieces</p>
        </div>

        <div class="row g-4 mt-2">
            <?php foreach ($featured as $p): ?>
            <div class="col-md-4 col-sm-6">
                <div class="product-card card">
                    <div style="overflow:hidden;">
                        <img src="<?= UPLOAD_URL . htmlspecialchars($p['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($p['name']) ?>">
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title mb-0"><?= htmlspecialchars($p['name']) ?></h5>
                            <span class="badge-available ms-2">Available</span>
                        </div>
                        <p class="text-muted small mb-3"><?= htmlspecialchars(substr($p['description'], 0, 90)) ?>...</p>
                        <div class="d-flex justify-content-between align-items-center border-top pt-3">
                            <span class="product-price">TZS <?= number_format($p['price'], 0) ?></span>
                            <a href="<?= wa_link("Hello, I'm interested in the " . $p['name'] . '. Is it still available?', '0776223322') ?>" target="_blank" class="btn-wa-sm" style="padding:6px 14px;font-size:.85rem;">
                                <i class="fa-brands fa-whatsapp me-1"></i>Ask
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-5">
            <a href="products.php" class="btn-primary-custom">View All Products</a>
        </div>
    </div>
</section>

<!-- Contact CTA -->
<section class="py-5 bg-white">
    <div class="container py-4 text-center">
        <h2 style="color:var(--primary);font-weight:700;" class="mb-3">Ready to Furnish Your Home?</h2>
        <p class="text-muted mb-5 col-md-6 mx-auto">Get in touch with us directly — no accounts, no complicated checkout. Just message or email and we'll sort everything out.</p>
        <div class="d-flex flex-wrap gap-3 justify-content-center">
            <a href="<?= mail_link('Furniture Inquiry') ?>" class="btn-email-sm fs-6 px-4 py-3">
                <i class="fa-solid fa-envelope me-2"></i>Email Us
            </a>
            <a href="<?= wa_link("Hi! I saw your website and I'd like to ask about your furniture.", '0776223322') ?>" target="_blank" class="btn-wa-sm fs-6 px-4 py-3">
                <i class="fa-brands fa-whatsapp me-2"></i>Chat on WhatsApp
            </a>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

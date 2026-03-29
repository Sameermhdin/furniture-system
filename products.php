<?php
require_once 'includes/config.php';
$active_page = 'products';
$page_title  = 'Our Products';

// Allowed categories
$categories = ['living' => 'Living Room', 'bedroom' => 'Bedroom', 'dining' => 'Dining & Kitchen', 'storage' => 'Storage & Wardrobes', 'other' => 'Other'];

// Build query with optional filters
$cat    = $_GET['category'] ?? 'all';
$search = trim($_GET['search'] ?? '');
$where  = ['1=1'];
$params = [];

if ($cat !== 'all' && array_key_exists($cat, $categories)) {
    $where[] = 'category = :cat';
    $params[':cat'] = $cat;
}
if ($search !== '') {
    $where[] = '(name LIKE :s OR description LIKE :s2)';
    $params[':s']  = "%$search%";
    $params[':s2'] = "%$search%";
}

$sql  = "SELECT * FROM products WHERE " . implode(' AND ', $where) . " ORDER BY status ASC, created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

require_once 'includes/header.php';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>Our Collection</h1>
        <p class="lead">Find the perfect piece for your home.</p>
    </div>
</section>

<section class="py-5 bg-white">
    <div class="container">

        <!-- Search & Filters -->
        <div class="row mb-4 g-3 align-items-center">
            <div class="col-md-6">
                <form method="GET" class="input-group">
                    <input type="hidden" name="category" value="<?= htmlspecialchars($cat) ?>">
                    <input type="text" name="search" class="form-control" placeholder="Search products…" value="<?= htmlspecialchars($search) ?>">
                    <button class="btn btn-outline-secondary" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
                    <?php if ($search): ?><a href="?category=<?= htmlspecialchars($cat) ?>" class="btn btn-outline-danger"><i class="fa-solid fa-xmark"></i></a><?php endif; ?>
                </form>
            </div>
            <div class="col-md-6">
                <div class="d-flex flex-wrap gap-2">
                    <a href="products.php" class="btn btn-sm <?= $cat === 'all' ? 'btn-primary-custom' : 'btn-outline-custom' ?>" style="border-radius:20px;padding:5px 16px;">All</a>
                    <?php foreach ($categories as $key => $label): ?>
                        <a href="?category=<?= $key ?><?= $search ? '&search='.urlencode($search) : '' ?>" class="btn btn-sm <?= $cat === $key ? 'btn-primary-custom' : 'btn-outline-custom' ?>" style="border-radius:20px;padding:5px 16px;"><?= $label ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Products Grid -->
        <?php if (empty($products)): ?>
        <div class="text-center py-5">
            <i class="fa-solid fa-box-open fa-3x text-muted mb-3"></i>
            <h4 class="text-muted">No products found</h4>
            <p class="text-muted">Try adjusting your search or filter.</p>
            <a href="products.php" class="btn-primary-custom">View All Items</a>
        </div>
        <?php else: ?>
        <div class="row g-4">
            <?php foreach ($products as $p): ?>
            <div class="col-lg-4 col-md-6">
                <div class="product-card card <?= $p['status'] === 'sold' ? 'opacity-75' : '' ?>">
                    <div style="overflow:hidden;position:relative;">
                        <img src="<?= UPLOAD_URL . htmlspecialchars($p['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($p['name']) ?>">
                        <?php if ($p['status'] === 'sold'): ?>
                        <div style="position:absolute;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,.35);display:flex;align-items:center;justify-content:center;">
                            <span style="background:#c0392b;color:#fff;font-size:1.4rem;font-weight:700;padding:8px 30px;border-radius:6px;transform:rotate(-15deg);">SOLD</span>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title mb-0"><?= htmlspecialchars($p['name']) ?></h5>
                            <span class="<?= $p['status'] === 'available' ? 'badge-available' : 'badge-sold' ?> ms-2">
                                <?= $p['status'] === 'available' ? 'Available' : 'Sold' ?>
                            </span>
                        </div>
                        <p class="text-muted small mb-1"><?= $categories[$p['category']] ?? ucfirst($p['category']) ?></p>
                        <p class="card-text small text-muted mb-3"><?= htmlspecialchars($p['description']) ?></p>
                        <div class="border-top pt-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="product-price">TZS <?= number_format($p['price'], 0) ?></span>
                            </div>
                            <?php if ($p['status'] === 'available'): ?>
                            <div class="d-flex gap-2 flex-wrap">
                                <a href="<?= wa_link("Hello, I'm interested in the " . $p['name'] . '. Is it still available?') ?>" target="_blank" class="btn-wa-sm flex-fill text-center" style="padding:7px 10px;font-size:.82rem;">
                                    <i class="fa-brands fa-whatsapp me-1"></i>Ask on WhatsApp
                                </a>
                                <a href="<?= mail_link('Inquiry: ' . $p['name'], "Hello,\n\nI am interested in the " . $p['name'] . " listed at TZS " . number_format($p['price'], 0) . ".\n\nPlease let me know if it is still available.\n\nThank you.") ?>" class="btn-email-sm flex-fill text-center" style="padding:7px 10px;font-size:.82rem;">
                                    <i class="fa-solid fa-envelope me-1"></i>Send Email
                                </a>
                            </div>
                            <?php else: ?>
                            <p class="text-muted small mb-0"><i class="fa-solid fa-circle-info me-1"></i>This item has been sold. <a href="<?= wa_link("Do you have similar items like " . $p['name'] . " available?") ?>" target="_blank" class="text-success">Ask for similar.</a></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

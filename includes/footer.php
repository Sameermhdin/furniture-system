<footer>
    <div class="container">
        <div class="row pb-4 border-bottom border-secondary mb-4">
            <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                <h4 class="text-white mb-3"><i class="fa-solid fa-couch me-2"></i><?= setting('business_name') ?></h4>
                <p class="text-muted small pe-4"><?= setting('tagline') ?></p>
                <div class="social-icons mt-3">
                    <?php if (setting('facebook')): ?>
                        <a href="<?= setting('facebook') ?>" target="_blank"><i class="fa-brands fa-facebook-f"></i></a>
                    <?php endif; ?>
                    <?php if (setting('instagram')): ?>
                        <a href="<?= setting('instagram') ?>" target="_blank"><i class="fa-brands fa-instagram"></i></a>
                    <?php endif; ?>
                    <a href="<?= wa_link() ?>" target="_blank"><i class="fa-brands fa-whatsapp"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-md-6 mb-4 mb-lg-0 footer-links">
                <h5 class="footer-title">Quick Links</h5>
                <a href="index.php">Home</a>
                <a href="products.php">Products</a>
                <a href="contact.php">Contact Us</a>
            </div>
            <div class="col-lg-3 col-md-6 mb-4 mb-lg-0 footer-links">
                <h5 class="footer-title">Categories</h5>
                <a href="products.php?category=living">Living Room</a>
                <a href="products.php?category=bedroom">Bedroom</a>
                <a href="products.php?category=dining">Dining Room</a>
                <a href="products.php?category=storage">Storage</a>
            </div>
            <div class="col-lg-3 col-md-6">
                <h5 class="footer-title">Contact Us</h5>
                <ul class="list-unstyled text-muted small">
                    <li class="mb-2"><i class="fa-solid fa-location-dot me-2 text-white"></i><?= setting('location') ?></li>
                    <li class="mb-2"><i class="fa-brands fa-whatsapp me-2 text-white"></i>
                        <a href="<?= wa_link() ?>" target="_blank" class="text-muted text-decoration-none">+<?= setting('whatsapp') ?></a>
                    </li>
                    <li class="mb-2"><i class="fa-solid fa-envelope me-2 text-white"></i>
                        <a href="<?= mail_link() ?>" class="text-muted text-decoration-none"><?= setting('email') ?></a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="text-center text-muted small">
            <p class="mb-0">&copy; <?= date('Y') ?> <?= setting('business_name') ?>. All Rights Reserved.</p>
        </div>
    </div>
</footer>

<!-- Floating WhatsApp Button -->
<a href="<?= wa_link('Hello! I\'d like to enquire about your furniture.') ?>" class="whatsapp-float" target="_blank" title="Chat with us on WhatsApp">
    <i class="fa-brands fa-whatsapp"></i>
</a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

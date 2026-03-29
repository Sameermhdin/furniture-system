<?php
require_once 'includes/config.php';
$active_page = 'contact';
$page_title  = 'Contact Us';

$success = false;
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']    ?? '');
    $email   = trim($_POST['email']   ?? '');
    $message = trim($_POST['message'] ?? '');

    if (!$name || !$email || !$message) {
        $error = 'Please fill in all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, $message]);
        $success = true;
    }
}

require_once 'includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Contact Us</h1>
        <p class="lead">We'd love to hear from you.</p>
    </div>
</section>

<section class="py-5 bg-white">
    <div class="container py-4">
        <div class="row g-5">

            <!-- Contact Info -->
            <div class="col-lg-5">
                <h3 style="color:var(--primary);font-weight:700;" class="mb-4">Get In Touch</h3>
                <p class="text-muted mb-5">No phone calls needed — just send us an email or drop a message on WhatsApp. Our team will respond as soon as possible.</p>

                <div class="d-flex align-items-start mb-4">
                    <div class="contact-icon-box"><i class="fa-brands fa-whatsapp fa-xl" style="color:#25D366;"></i></div>
                    <div class="ms-4">
                        <h5 class="fw-bold mb-2">WhatsApp</h5>
                        <a href="<?= wa_link("Hello! I visit your website and I'd like to ask about your furniture.") ?>" target="_blank" class="btn-wa-sm">
                            <i class="fa-brands fa-whatsapp me-1"></i>Chat with us — +<?= setting('whatsapp') ?>
                        </a>
                    </div>
                </div>

                <div class="d-flex align-items-start mb-4">
                    <div class="contact-icon-box"><i class="fa-solid fa-envelope fa-xl" style="color:var(--accent);"></i></div>
                    <div class="ms-4">
                        <h5 class="fw-bold mb-2">Email</h5>
                        <a href="<?= mail_link('Furniture Inquiry') ?>" class="btn-email-sm">
                            <i class="fa-solid fa-envelope me-1"></i><?= setting('email') ?>
                        </a>
                    </div>
                </div>

                <div class="d-flex align-items-start">
                    <div class="contact-icon-box"><i class="fa-solid fa-location-dot fa-xl" style="color:var(--primary);"></i></div>
                    <div class="ms-4">
                        <h5 class="fw-bold mb-1">Our Location</h5>
                        <p class="text-muted mb-0"><?= setting('location') ?></p>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-light">
                    <h4 class="fw-bold mb-4">Send Us a Message</h4>

                    <?php if ($success): ?>
                    <div class="alert alert-success rounded-3">
                        <i class="fa-solid fa-circle-check me-2"></i>
                        Thank you, <strong><?= htmlspecialchars($name) ?></strong>! Your message has been received. We will reply to <strong><?= htmlspecialchars($email) ?></strong> shortly.
                    </div>
                    <?php elseif ($error): ?>
                    <div class="alert alert-danger rounded-3">
                        <i class="fa-solid fa-triangle-exclamation me-2"></i><?= htmlspecialchars($error) ?>
                    </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Your Name</label>
                                <input type="text" name="name" class="form-control bg-white" required placeholder="Enter your name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Email Address</label>
                                <input type="email" name="email" class="form-control bg-white" required placeholder="your@email.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-medium">Message</label>
                                <textarea name="message" class="form-control bg-white" rows="5" required placeholder="Hello, I'm interested in…"><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
                            </div>
                            <div class="col-12 mt-2">
                                <button type="submit" class="btn-primary-custom w-100 py-3 border-0" style="border-radius:30px;font-size:1rem;cursor:pointer;">
                                    <i class="fa-solid fa-paper-plane me-2"></i>Send Message
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

<?php
/**
 * SHOEHUB PK - Contact us
 */

require_once __DIR__ . '/config/config.php';
require_once INCLUDES_PATH . '/auth.php';

set_page_meta([
    'title'     => 'Contact Us | ' . site_name(),
    'description' => 'Get in touch with ' . site_name() . ' - call, WhatsApp, email or send us a message.',
    'canonical' => url('contact.php'),
]);

$formErrors = [];
$formSent   = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'contact') {
    require_csrf();
    $name    = sanitize_text($_POST['name'] ?? '', 100);
    $email   = strtolower(clean_input($_POST['email'] ?? ''));
    $phone   = clean_input($_POST['phone'] ?? '');
    $subject = sanitize_text($_POST['subject'] ?? '', 200);
    $message = sanitize_text($_POST['message'] ?? '', 5000);

    if (mb_strlen($name) < 2) $formErrors[] = 'Please enter your name.';
    if (!validate_email($email)) $formErrors[] = 'Please enter a valid email address.';
    if ($phone !== '' && !validate_phone($phone)) $formErrors[] = 'Please enter a valid phone number.';
    if (mb_strlen($message) < 10) $formErrors[] = 'Your message must be at least 10 characters long.';

    if (empty($formErrors)) {
        run_insert('contacts', [
            'name'    => $name,
            'email'   => $email,
            'phone'   => $phone !== '' ? $phone : null,
            'subject' => $subject !== '' ? $subject : null,
            'message' => $message,
        ]);
        $formSent = true;
        flash('success', 'Thank you! Your message has been received. We will get back to you shortly.');
        redirect('contact.php');
    }
}

include INCLUDES_PATH . '/header.php';
show_flash();
?>

<section class="page-hero" style="padding:60px 0">
    <div class="container">
        <div class="info-hero">
            <span class="section-eyebrow" style="color:var(--accent)">We are here to help</span>
            <h1>Contact Us</h1>
            <p>Questions about an order, a product or delivery? Reach out - we usually reply within a few hours.</p>
        </div>
    </div>
</section>

<section class="section-sm">
    <div class="container">
        <div class="contact-grid">
            <div class="contact-info-card">
                <h3>Get in touch</h3>
                <p>Choose the easiest way to reach our support team.</p>

                <div class="contact-method">
                    <i class="fa-solid fa-phone"></i>
                    <div>
                        <strong>Call Us</strong>
                        <span><?= e(setting('store_phone', '0300 0000000')) ?></span>
                    </div>
                </div>
                <div class="contact-method">
                    <i class="fa-brands fa-whatsapp"></i>
                    <div>
                        <strong>WhatsApp</strong>
                        <span><?= e(setting('store_phone', '0300 0000000')) ?></span>
                    </div>
                </div>
                <div class="contact-method">
                    <i class="fa-solid fa-envelope"></i>
                    <div>
                        <strong>Email</strong>
                        <span><?= e(setting('store_email', 'support@shoehub.pk')) ?></span>
                    </div>
                </div>
                <div class="contact-method">
                    <i class="fa-solid fa-location-dot"></i>
                    <div>
                        <strong>Store</strong>
                        <span><?= e(setting('store_address', 'Lahore, Pakistan')) ?></span>
                    </div>
                </div>

                <p style="margin-top:24px; font-size:13px; color:rgba(255,255,255,0.6)">Support hours: Mon - Sat, 10am - 7pm PKT</p>
            </div>

            <div class="checkout-panel">
                <h2>Send a message</h2>

                <?php if (!empty($formErrors)): foreach ($formErrors as $fe): ?>
                    <div class="flash-alert flash-error" data-toast style="position:static; margin-bottom:12px; animation:none; box-shadow:none"><i class="fa-solid fa-circle-exclamation"></i> <?= e($fe) ?></div>
                <?php endforeach; endif; ?>

                <form method="post">
                    <input type="hidden" name="action" value="contact">
                    <?= csrf_field() ?>
                    <div class="form-grid-2">
                        <div class="form-group">
                            <label class="form-label" for="c_name">Your Name</label>
                            <input type="text" id="c_name" name="name" class="form-control" value="<?= e($_POST['name'] ?? '') ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="c_email">Email</label>
                            <input type="email" id="c_email" name="email" class="form-control" value="<?= e($_POST['email'] ?? '') ?>" required>
                        </div>
                    </div>
                    <div class="form-grid-2">
                        <div class="form-group">
                            <label class="form-label" for="c_phone">Phone (optional)</label>
                            <input type="tel" id="c_phone" name="phone" class="form-control" value="<?= e($_POST['phone'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="c_subject">Subject (optional)</label>
                            <input type="text" id="c_subject" name="subject" class="form-control" value="<?= e($_POST['subject'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="c_message">Message</label>
                        <textarea id="c_message" name="message" class="form-control" rows="5" required><?= e($_POST['message'] ?? '') ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block"><i class="fa-solid fa-paper-plane"></i> Send Message</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php include INCLUDES_PATH . '/footer.php'; ?>

<?php
/**
 * SHOEHUB PK - Privacy policy
 */

require_once __DIR__ . '/config/config.php';
require_once INCLUDES_PATH . '/auth.php';

set_page_meta([
    'title'       => 'Privacy Policy | ' . site_name(),
    'description' => 'How ' . site_name() . ' collects, uses and protects your personal information.',
    'canonical'   => url('privacy-policy.php'),
]);

include INCLUDES_PATH . '/header.php';
show_flash();
?>

<section class="page-hero" style="padding:60px 0">
    <div class="container">
        <div class="info-hero">
            <span class="section-eyebrow" style="color:var(--accent)">Your data, protected</span>
            <h1>Privacy Policy</h1>
            <p>Last updated: January 2026</p>
        </div>
    </div>
</section>

<section class="section-sm">
    <div class="container">
        <div class="prose">
            <p>At <?= site_name() ?>, we respect your privacy and are committed to protecting your personal information. This policy explains what we collect, how we use it, and the choices you have.</p>

            <h2>1. Information We Collect</h2>
            <ul>
                <li><strong>Account details</strong> - name, email, phone number and password (stored encrypted) when you register.</li>
                <li><strong>Order details</strong> - delivery address, phone and order history so we can fulfil your purchases.</li>
                <li><strong>Contact messages</strong> - when you contact us, we keep your message so we can help you.</li>
                <li><strong>Newsletter subscriptions</strong> - your email address if you opt in to our newsletter.</li>
            </ul>

            <h2>2. How We Use Your Information</h2>
            <ul>
                <li>Process and deliver your orders.</li>
                <li>Confirm orders by phone and provide order updates.</li>
                <li>Provide customer support and resolve issues.</li>
                <li>Send you marketing emails, only if you opted in - you can unsubscribe any time.</li>
                <li>Improve our website, products and services.</li>
            </ul>

            <h2>3. Sharing Your Information</h2>
            <p>We only share the minimum information needed with delivery partners (to ship your order) and payment processors. We never sell, rent or trade your personal data to third parties.</p>

            <h2>4. Data Security</h2>
            <p>Passwords are hashed and never stored in plain text. We use HTTPS encryption on our site and limit access to personal data to authorised staff only. While no system is 100% secure, we take reasonable measures to protect your information.</p>

            <h2>5. Cookies</h2>
            <p>We use cookies and similar technologies to keep you signed in and remember your cart. You can disable cookies in your browser, but some parts of the site may not work properly.</p>

            <h2>6. Your Rights</h2>
            <ul>
                <li>Access a copy of the personal data we hold about you.</li>
                <li>Ask us to correct inaccurate information.</li>
                <li>Request deletion of your account and personal data.</li>
                <li>Opt out of marketing communications at any time.</li>
            </ul>

            <h2>7. Contact</h2>
            <p>For any privacy-related questions, contact us at <?= e(site_email()) ?> or via our <a href="<?= url('contact.php') ?>">contact page</a>.</p>
        </div>
    </div>
</section>

<?php include INCLUDES_PATH . '/footer.php'; ?>

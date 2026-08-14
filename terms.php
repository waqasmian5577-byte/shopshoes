<?php
/**
 * SHOEHUB PK - Terms & conditions
 */

require_once __DIR__ . '/config/config.php';
require_once INCLUDES_PATH . '/auth.php';

set_page_meta([
    'title'       => 'Terms &amp; Conditions | ' . site_name(),
    'description' => 'The terms and conditions that apply to your use of ' . site_name() . '.',
    'canonical'   => url('terms.php'),
]);

include INCLUDES_PATH . '/header.php';
show_flash();
?>

<section class="page-hero" style="padding:60px 0">
    <div class="container">
        <div class="info-hero">
            <span class="section-eyebrow" style="color:var(--accent)">The fine print</span>
            <h1>Terms &amp; Conditions</h1>
            <p>Last updated: January 2026</p>
        </div>
    </div>
</section>

<section class="section-sm">
    <div class="container">
        <div class="prose">
            <p>By using <?= site_name() ?>, you agree to the following terms and conditions. Please read them carefully before placing an order.</p>

            <h2>1. Use of the Website</h2>
            <p>This website is for your personal, non-commercial use. You agree not to misuse the site, attempt to gain unauthorised access, or interfere with its operation.</p>

            <h2>2. Products &amp; Pricing</h2>
            <ul>
                <li>We make every effort to display accurate product information, colours and prices.</li>
                <li>Colours may vary slightly due to screen settings and photography.</li>
                <li>Prices are listed in Pakistani Rupees (PKR) and include applicable taxes unless stated otherwise.</li>
                <li>We reserve the right to change prices, discontinue products, or correct pricing errors at any time.</li>
            </ul>

            <h2>3. Orders &amp; Payment</h2>
            <ul>
                <li>An order is confirmed once we confirm it with you by phone (for COD orders) or receive payment.</li>
                <li>We may cancel orders that appear fraudulent, error-priced, or out of stock, and will refund any amount paid.</li>
                <li>Cash on Delivery payments must be settled in full at the time of delivery.</li>
            </ul>

            <h2>4. Delivery</h2>
            <p>We aim to deliver within the timeframes shown on our <a href="<?= url('shipping.php') ?>">shipping page</a>. Delivery times are estimates and may be affected by circumstances beyond our control. Risk in the goods passes to you on delivery.</p>

            <h2>5. Returns &amp; Refunds</h2>
            <p>Returns and exchanges are handled as described in our <a href="<?= url('returns.php') ?>">Returns Policy</a>. Unless goods are defective, return shipping costs are the customer's responsibility.</p>

            <h2>6. Intellectual Property</h2>
            <p>All content on this website - including logos, text, images and code - is the property of <?= site_name() ?> or its licensors and may not be reproduced without written permission.</p>

            <h2>7. Limitation of Liability</h2>
            <p>To the maximum extent permitted by law, <?= site_name() ?> is not liable for indirect or consequential losses arising from the use of this website or our products.</p>

            <h2>8. Changes to These Terms</h2>
            <p>We may update these terms from time to time. Continued use of the website after changes are posted constitutes acceptance of the revised terms.</p>

            <h2>9. Contact</h2>
            <p>Questions about these terms? Contact us at <?= e(site_email()) ?> or via our <a href="<?= url('contact.php') ?>">contact page</a>.</p>
        </div>
    </div>
</section>

<?php include INCLUDES_PATH . '/footer.php'; ?>

<?php
/**
 * SHOEHUB PK - Returns & exchange policy
 */

require_once __DIR__ . '/config/config.php';
require_once INCLUDES_PATH . '/auth.php';

set_page_meta([
    'title'       => 'Returns &amp; Exchanges | ' . site_name(),
    'description' => 'Our returns and exchange policy for ' . site_name() . '. Easy returns within 7 days.',
    'canonical'   => url('returns.php'),
]);

include INCLUDES_PATH . '/header.php';
show_flash();
?>

<section class="page-hero" style="padding:60px 0">
    <div class="container">
        <div class="info-hero">
            <span class="section-eyebrow" style="color:var(--accent)">Changed your mind?</span>
            <h1>Returns &amp; Exchanges</h1>
            <p>We want you to love your shoes. If they are not right, we make it easy to fix.</p>
        </div>
    </div>
</section>

<section class="section-sm">
    <div class="container">
        <div class="prose">
            <h2>Our Promise</h2>
            <p>If you are not 100% happy with your purchase, you can <strong>return or exchange within 7 days</strong> of delivery. We want every pair to fit perfectly.</p>

            <h2>What You Can Return</h2>
            <ul>
                <li><strong>Wrong size or wrong fit</strong> - exchange for another size, subject to availability.</li>
                <li><strong>Changed your mind</strong> - return for a refund (store credit or original payment method).</li>
                <li><strong>Damaged or defective product</strong> - full refund or free replacement, including return shipping.</li>
                <li><strong>Wrong item delivered</strong> - full refund or replacement, including return shipping.</li>
            </ul>

            <h2>Return Conditions</h2>
            <ul>
                <li>The product must be <strong>unused, unworn and in original condition</strong> with tags and packaging intact.</li>
                <li>Return requests must be raised <strong>within 7 days</strong> of delivery.</li>
                <li>Please include the original box, invoice or order number with your return.</li>
                <li>For hygiene reasons, socks and other undergarments cannot be returned unless defective.</li>
            </ul>

            <h2>How to Start a Return</h2>
            <ol>
                <li>Contact us on phone, WhatsApp or email within 7 days of delivery.</li>
                <li>Quote your <strong>order number</strong> and the reason for return.</li>
                <li>Our team will guide you on the return courier process.</li>
                <li>Once we receive and inspect the item, we process the exchange or refund within 3-5 working days.</li>
            </ol>

            <h2>Refunds</h2>
            <p>For Cash on Delivery orders, refunds are issued as <strong>store credit</strong> or via <strong>Bank Transfer</strong> to your account within 3-5 working days of inspection. Bank transfer refunds may take an additional 2-4 working days depending on your bank.</p>

            <h2>Non-Returnable Items</h2>
            <ul>
                <li>Items returned after the 7-day window.</li>
                <li>Products that are worn, washed or damaged by the customer.</li>
                <li>Customized or made-to-order items.</li>
            </ul>

            <div class="cta-banner" style="margin-top:34px">
                <div>
                    <h2>Need to start a return?</h2>
                    <p>Get in touch and we will sort it out quickly.</p>
                </div>
                <a href="<?= url('contact.php') ?>" class="btn">Contact Us</a>
            </div>
        </div>
    </div>
</section>

<?php include INCLUDES_PATH . '/footer.php'; ?>

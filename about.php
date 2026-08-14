<?php
/**
 * SHOEHUB PK - About us
 */

require_once __DIR__ . '/config/config.php';
require_once INCLUDES_PATH . '/auth.php';

set_page_meta([
    'title'     => 'About Us | ' . site_name(),
    'description' => 'Learn about ' . site_name() . ' - your trusted footwear store in Pakistan.',
    'canonical' => url('about.php'),
]);

include INCLUDES_PATH . '/header.php';
show_flash();
?>

<section class="page-hero" style="padding:70px 0">
    <div class="container">
        <div class="info-hero">
            <span class="section-eyebrow" style="color:var(--accent)">Our Story</span>
            <h1>Walk With Confidence</h1>
            <p><?= site_name() ?> is a Pakistani footwear brand built around one simple promise - premium quality shoes at honest prices, delivered to every corner of the country.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="prose" style="margin-bottom:10px">
            <h2>Who We Are</h2>
            <p>Founded in Lahore, <?= site_name() ?> started with a small collection of sneakers and a big ambition: to make quality footwear accessible to everyone in Pakistan. Today we stock hundreds of styles - from sporty sneakers and formal shoes to classic khussa and modern heels - for men, women and kids.</p>
            <p>Every pair in our catalogue is hand-picked by our team. We travel to suppliers, we wear-test the products, and we only bring in shoes we would proudly wear ourselves. That is the standard we hold, and we never compromise on it.</p>

            <h2>Why Shop With Us</h2>
            <ul>
                <li><strong>Genuine quality</strong> - We source only original, durable footwear from trusted brands.</li>
                <li><strong>Cash on Delivery</strong> - Pay only when your order reaches your doorstep.</li>
                <li><strong>Fast nationwide delivery</strong> - Lahore in 1-2 days, other cities in 3-7 days.</li>
                <li><strong>Easy returns</strong> - Changed your mind? You have time to send it back.</li>
                <li><strong>Real support</strong> - Real humans answer your calls, texts and emails.</li>
            </ul>
        </div>
    </div>
</section>

<section class="section-sm">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="section-eyebrow">What drives us</span>
                <h2 style="font-size:clamp(24px,3.4vw,38px)">The SHOEHUB Difference</h2>
            </div>
        </div>
        <div class="about-features">
            <div class="about-feature">
                <i class="fa-solid fa-shoe-prints"></i>
                <h3>Curated Collections</h3>
                <p>Only the best styles make it to our store - every drop is hand-picked.</p>
            </div>
            <div class="about-feature">
                <i class="fa-solid fa-truck-fast"></i>
                <h3>Fast Delivery</h3>
                <p>Quick dispatch and trackable shipping across all major Pakistani cities.</p>
            </div>
            <div class="about-feature">
                <i class="fa-solid fa-rotate-left"></i>
                <h3>Easy Returns</h3>
                <p>Not the right fit? Return or exchange within our returns window.</p>
            </div>
            <div class="about-feature">
                <i class="fa-solid fa-headset"></i>
                <h3>Local Support</h3>
                <p>Talk to our Lahore-based team over call, WhatsApp or email.</p>
            </div>
        </div>
    </div>
</section>

<section class="section-sm">
    <div class="container">
        <div class="cta-banner">
            <div>
                <h2>Ready to find your pair?</h2>
                <p>Browse the collection and let us handle the rest.</p>
            </div>
            <div class="mt-2" style="display:flex; gap:12px; flex-wrap:wrap">
                <a href="<?= url('shop.php') ?>" class="btn">Shop Now</a>
                <a href="<?= url('contact.php') ?>" class="btn" style="background:transparent; color:#fff; border:2px solid rgba(255,255,255,0.6)">Contact Us</a>
            </div>
        </div>
    </div>
</section>

<?php include INCLUDES_PATH . '/footer.php'; ?>

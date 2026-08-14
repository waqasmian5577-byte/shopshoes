<?php
/**
 * SHOEHUB PK - Shipping policy
 */

require_once __DIR__ . '/config/config.php';
require_once INCLUDES_PATH . '/auth.php';

set_page_meta([
    'title'       => 'Shipping Policy | ' . site_name(),
    'description' => 'Delivery times and shipping charges across Pakistan for ' . site_name() . '.',
    'canonical'   => url('shipping.php'),
]);

$zones = run_all("SELECT * FROM shipping_zones WHERE status = 1 ORDER BY city");

include INCLUDES_PATH . '/header.php';
show_flash();
?>

<section class="page-hero" style="padding:60px 0">
    <div class="container">
        <div class="info-hero">
            <span class="section-eyebrow" style="color:var(--accent)">Delivery nationwide</span>
            <h1>Shipping Policy</h1>
            <p>Fast, reliable delivery to every corner of Pakistan. Cash on Delivery available everywhere.</p>
        </div>
    </div>
</section>

<section class="section-sm">
    <div class="container">
        <div class="prose">
            <h2>Delivery Charges</h2>
            <p>Delivery charge is <strong><?= format_price(shipping_fee()) ?></strong> for most cities. Orders above <strong><?= format_price(free_shipping_threshold()) ?></strong> qualify for <strong>FREE shipping</strong>. A standard delivery charge of <?= format_price(shipping_fee()) ?> applies to remote areas that are not covered by our delivery partners.</p>

            <?php if (!empty($zones)): ?>
                <h2>Estimated Delivery Times</h2>
                <table>
                    <thead>
                        <tr><th>City</th><th>Delivery Charge</th><th>Estimated Time</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($zones as $z): ?>
                            <tr>
                                <td><strong><?= e($z['city']) ?></strong></td>
                                <td><?= (float) $z['charge'] > 0 ? format_price((float) $z['charge']) : 'FREE' ?></td>
                                <td><?= e($z['delivery_days']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>

            <h2>Dispatch &amp; Processing</h2>
            <ul>
                <li>Orders are processed and dispatched within <strong>24-48 hours</strong> after confirmation.</li>
                <li>On public holidays and heavy sale periods, dispatch may take up to 72 hours.</li>
                <li>You will receive an order number and our team will call you to confirm your order before dispatch.</li>
            </ul>

            <h2>Delivery Guidelines</h2>
            <ul>
                <li>Our courier partner will call you on your registered phone number before delivering.</li>
                <li>Please keep your phone reachable to avoid failed delivery attempts. Three failed attempts may result in the order being cancelled.</li>
                <li>For Cash on Delivery, please keep the exact amount ready or pay online if supported.</li>
                <li>Delivery times are estimates and may vary for remote areas.</li>
            </ul>

            <h2>Order Tracking</h2>
            <p>Track your order any time from <a href="<?= url('account.php') ?>">My Account</a> &gt; My Orders, or contact our support team and quote your order number.</p>

            <div class="cta-banner" style="margin-top:34px">
                <div>
                    <h2>Have a question about delivery?</h2>
                    <p>Our support team is happy to help.</p>
                </div>
                <a href="<?= url('contact.php') ?>" class="btn">Contact Us</a>
            </div>
        </div>
    </div>
</section>

<?php include INCLUDES_PATH . '/footer.php'; ?>

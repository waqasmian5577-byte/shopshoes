<?php
/**
 * SHOEHUB PK - Order success / thank you page
 */

require_once __DIR__ . '/config/config.php';
require_once INCLUDES_PATH . '/auth.php';

$orderNumber = clean_input($_GET['order'] ?? '');
$order = $orderNumber !== '' ? run_one("SELECT * FROM orders WHERE order_number = ?", [$orderNumber]) : null;

if (!$order) {
    flash('error', 'Order not found.');
    redirect('shop.php');
}

$items = run_all("SELECT * FROM order_items WHERE order_id = ?", [(int) $order['id']]);

set_page_meta([
    'title'       => 'Order Confirmed | ' . site_name(),
    'canonical'   => url('order-success.php?order=' . $order['order_number']),
    'robots'      => 'noindex',
]);

include INCLUDES_PATH . '/header.php';
show_flash();
?>

<section class="section-sm">
    <div class="container">
        <div class="order-success">
            <div class="os-icon"><i class="fa-solid fa-circle-check"></i></div>
            <h1>Thank you! Your order is placed.</h1>
            <p class="sub">Your order <strong>#<?= e($order['order_number']) ?></strong> has been received.
                <?= $order['payment_method'] === 'cod' ? 'Please keep your phone ready for confirmation.' : '' ?></p>

            <div class="os-meta">
                <div class="os-meta-item">
                    <span>Order Number</span>
                    <strong>#<?= e($order['order_number']) ?></strong>
                </div>
                <div class="os-meta-item">
                    <span>Status</span>
                    <strong><?= order_status_badge($order['status']) ?></strong>
                </div>
                <div class="os-meta-item">
                    <span>Payment</span>
                    <strong><?= ucfirst(str_replace('_', ' ', $order['payment_method'])) ?></strong>
                </div>
                <div class="os-meta-item">
                    <span>Total</span>
                    <strong><?= format_price((float) $order['grand_total']) ?></strong>
                </div>
            </div>

            <div class="os-details">
                <div class="checkout-panel">
                    <h2>Items</h2>
                    <?php foreach ($items as $it): ?>
                        <div class="checkout-mini-item">
                            <img src="<?= $it['product_image'] ? e(upload_url($it['product_image'])) : asset('images/placeholder.svg') ?>" alt="<?= e($it['product_name']) ?>" loading="lazy">
                            <div class="cmi-info">
                                <h4><?= e($it['product_name']) ?></h4>
                                <small>
                                    <?php if ($it['size']): ?>Size: <?= e($it['size']) ?> | <?php endif; ?>
                                    <?php if ($it['color']): ?>Color: <?= e($it['color']) ?> | <?php endif; ?>
                                    Qty: <?= (int) $it['quantity'] ?>
                                </small>
                            </div>
                            <span class="cmi-price"><?= format_price((float) $it['subtotal']) ?></span>
                        </div>
                    <?php endforeach; ?>

                    <div class="summary-row"><span>Subtotal</span><strong><?= format_price((float) $order['subtotal']) ?></strong></div>
                    <?php if ((float) $order['discount'] > 0): ?>
                        <div class="summary-row"><span>Discount</span><strong style="color:var(--success)">- <?= format_price((float) $order['discount']) ?></strong></div>
                    <?php endif; ?>
                    <?php if ((float) $order['coupon_discount'] > 0): ?>
                        <div class="summary-row"><span>Coupon (<?= e($order['coupon_code']) ?>)</span><strong style="color:var(--success)">- <?= format_price((float) $order['coupon_discount']) ?></strong></div>
                    <?php endif; ?>
                    <div class="summary-row"><span>Shipping</span><strong><?= (float) $order['shipping'] > 0 ? format_price((float) $order['shipping']) : 'FREE' ?></strong></div>
                    <div class="summary-row total"><span>Grand Total</span><strong><?= format_price((float) $order['grand_total']) ?></strong></div>
                </div>

                <div class="checkout-panel">
                    <h2>Delivery Address</h2>
                    <p class="mb-2"><strong><?= e($order['full_name']) ?></strong><br>
                        <?= e($order['address']) ?><br>
                        <?= e($order['area']) ?><?= $order['area'] ? ', ' : '' ?><?= e($order['city']) ?><?= $order['postal_code'] ? ' - ' . e($order['postal_code']) : '' ?></p>
                    <p class="muted mb-2"><i class="fa-solid fa-phone"></i> <?= e($order['phone']) ?></p>
                    <?php if ($order['email']): ?>
                        <p class="muted mb-2"><i class="fa-solid fa-envelope"></i> <?= e($order['email']) ?></p>
                    <?php endif; ?>
                    <?php if ($order['notes']): ?>
                        <p class="muted mb-2"><i class="fa-solid fa-note-sticky"></i> <?= e($order['notes']) ?></p>
                    <?php endif; ?>

                    <hr class="divider">
                    <h3 class="mb-2">What happens next?</h3>
                    <ol class="os-next">
                        <li>Our team confirms your order within a few hours.</li>
                        <li>We pack your shoes carefully.</li>
                        <li><?= e($order['city']) ?> delivery in 1-5 working days.</li>
                        <li><?= $order['payment_method'] === 'cod' ? 'Pay cash when your order arrives.' : 'Payment via ' . str_replace('_', ' ', $order['payment_method']) . '.' ?></li>
                    </ol>
                </div>
            </div>

            <div class="os-cta">
                <a href="<?= url('shop.php') ?>" class="btn btn-primary"><i class="fa-solid fa-bag-shopping"></i> Continue Shopping</a>
                <?php if (is_logged_in()): ?>
                    <a href="<?= url('order-details.php?order=' . e($order['order_number'])) ?>" class="btn btn-outline"><i class="fa-solid fa-box"></i> Track / View Order</a>
                <?php endif; ?>
                <a href="<?= url('contact.php') ?>" class="btn btn-ghost"><i class="fa-solid fa-headset"></i> Need help?</a>
            </div>
        </div>
    </div>
</section>

<?php include INCLUDES_PATH . '/footer.php'; ?>

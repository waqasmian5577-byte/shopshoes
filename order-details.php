<?php
/**
 * SHOEHUB PK - Order details / tracking
 */

require_once __DIR__ . '/config/config.php';
require_once INCLUDES_PATH . '/auth.php';
require_login();

$orderNumber = clean_input($_GET['order'] ?? '');
$user        = current_user();
$order       = $orderNumber !== '' ? run_one("SELECT * FROM orders WHERE order_number = ?", [$orderNumber]) : null;

if (!$order || (int) $order['user_id'] !== (int) $user['id']) {
    flash('error', 'Order not found.');
    redirect('orders.php');
}

$items = run_all(
    "SELECT oi.*, p.slug AS product_slug FROM order_items oi
     LEFT JOIN products p ON p.id = oi.product_id
     WHERE oi.order_id = ?",
    [(int) $order['id']]
);
$itemCount = (int) ($items ? array_sum(array_column($items, 'quantity')) : 0);

$flow = ['pending', 'confirmed', 'processing', 'shipped', 'delivered'];
$step = array_search($order['status'], $flow, true);
$isTerminal = in_array($order['status'], ['cancelled', 'returned'], true);

set_page_meta([
    'title'   => 'Order #' . $order['order_number'] . ' | ' . site_name(),
    'robots'  => 'noindex',
]);

include INCLUDES_PATH . '/header.php';
show_flash();
?>

<nav class="breadcrumb">
    <div class="container">
        <ol>
            <li><a href="<?= url('index.php') ?>"><i class="fa-solid fa-house"></i> Home</a></li>
            <li><a href="<?= url('account.php') ?>">My Account</a></li>
            <li><a href="<?= url('orders.php') ?>">My Orders</a></li>
            <li class="active">#<?= e($order['order_number']) ?></li>
        </ol>
    </div>
</nav>

<section class="section-sm">
    <div class="container">
        <div class="account-layout">
            <?php include INCLUDES_PATH . '/account-nav.php'; ?>

            <div class="account-panel">
                <div class="od-head">
                    <div>
                        <h1>Order #<?= e($order['order_number']) ?></h1>
                        <p class="panel-sub">Placed on <?= date('M j, Y h:i A', strtotime($order['created_at'])) ?> &middot; <?= (int) $itemCount ?> item<?= $itemCount === 1 ? '' : 's' ?></p>
                    </div>
                    <div class="od-badges">
                        <?= order_status_badge($order['status']) ?>
                        <span class="badge <?= $order['payment_status'] === 'paid' ? 'badge-success' : 'badge-warn' ?>">
                            Payment: <?= payment_status_label($order['payment_status']) ?>
                        </span>
                    </div>
                </div>

                <?php if ($isTerminal): ?>
                    <div class="flash-alert flash-error" style="position:static; animation:none; box-shadow:none; margin-bottom:18px">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        This order is <strong><?= order_status_label($order['status']) ?></strong>. Contact us if you need help.
                    </div>
                <?php else: ?>
                    <div class="od-timeline">
                        <?php foreach ($flow as $i => $state):
                            $done = $step !== false && $i < $step;
                            $active = $step !== false && $i === $step;
                            ?>
                            <div class="od-step <?= $done ? 'done' : '' ?> <?= $active ? 'active' : '' ?>">
                                <div class="od-step-dot">
                                    <?= $done ? '<i class="fa-solid fa-check"></i>' : ($i + 1) ?>
                                </div>
                                <span><?= order_status_label($state) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <h3 class="mb-2">Items</h3>
                <div class="od-items">
                    <?php foreach ($items as $it): ?>
                        <div class="od-item">
                            <img src="<?= $it['product_image'] ? e(upload_url($it['product_image'])) : asset('images/placeholder.svg') ?>" alt="<?= e($it['product_name']) ?>" loading="lazy" width="64" height="64">
                            <div class="od-item-info">
                                <h4>
                                    <?php if ($it['product_slug']): ?>
                                        <a href="<?= url('product.php?slug=' . e($it['product_slug'])) ?>"><?= e($it['product_name']) ?></a>
                                    <?php else: ?>
                                        <?= e($it['product_name']) ?>
                                    <?php endif; ?>
                                </h4>
                                <small>
                                    <?php if ($it['size']): ?>Size: <?= e($it['size']) ?><?php endif; ?>
                                    <?php if ($it['color']): ?><?= $it['size'] ? ' &middot; ' : '' ?>Color: <?= e($it['color']) ?><?php endif; ?>
                                    &middot; Qty: <?= (int) $it['quantity'] ?>
                                </small>
                            </div>
                            <span class="od-item-price"><?= format_price((float) $it['subtotal']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="od-grid">
                    <div class="checkout-panel">
                        <h3 class="mb-2">Delivery Address</h3>
                        <p class="mb-2"><strong><?= e($order['full_name']) ?></strong><br>
                            <?= e($order['address']) ?><br>
                            <?= e($order['area']) ?><?= $order['area'] ? ', ' : '' ?><?= e($order['city']) ?><?= $order['postal_code'] ? ' - ' . e($order['postal_code']) : '' ?></p>
                        <p class="muted mb-1"><i class="fa-solid fa-phone"></i> <?= e($order['phone']) ?></p>
                        <?php if ($order['email']): ?><p class="muted mb-1"><i class="fa-solid fa-envelope"></i> <?= e($order['email']) ?></p><?php endif; ?>
                        <?php if ($order['notes']): ?><p class="muted mb-1"><i class="fa-solid fa-note-sticky"></i> <?= e($order['notes']) ?></p><?php endif; ?>
                    </div>

                    <div class="checkout-panel">
                        <h3 class="mb-2">Order Summary</h3>
                        <div class="summary-row"><span>Subtotal</span><strong><?= format_price((float) $order['subtotal']) ?></strong></div>
                        <?php if ((float) $order['discount'] > 0): ?>
                            <div class="summary-row"><span>Sale Discount</span><strong style="color:var(--success)">- <?= format_price((float) $order['discount']) ?></strong></div>
                        <?php endif; ?>
                        <?php if ((float) $order['coupon_discount'] > 0): ?>
                            <div class="summary-row"><span>Coupon (<?= e($order['coupon_code']) ?>)</span><strong style="color:var(--success)">- <?= format_price((float) $order['coupon_discount']) ?></strong></div>
                        <?php endif; ?>
                        <div class="summary-row"><span>Shipping</span><strong><?= (float) $order['shipping'] > 0 ? format_price((float) $order['shipping']) : 'FREE' ?></strong></div>
                        <div class="summary-row total"><span>Grand Total</span><strong><?= format_price((float) $order['grand_total']) ?></strong></div>
                        <p class="muted mt-2" style="font-size:13px"><i class="fa-solid fa-circle-info"></i> Payment: <?= ucfirst(str_replace('_', ' ', $order['payment_method'])) ?> (<?= payment_status_label($order['payment_status']) ?>)</p>
                    </div>
                </div>

                <div class="od-cta">
                    <a href="<?= url('orders.php') ?>" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> Back to Orders</a>
                    <a href="<?= url('shop.php') ?>" class="btn btn-primary"><i class="fa-solid fa-bag-shopping"></i> Shop Again</a>
                    <a href="<?= url('contact.php') ?>" class="btn btn-ghost"><i class="fa-solid fa-headset"></i> Get Help</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include INCLUDES_PATH . '/footer.php'; ?>

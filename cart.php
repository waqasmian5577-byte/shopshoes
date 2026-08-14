<?php
/**
 * SHOEHUB PK - Shopping cart
 */

require_once __DIR__ . '/config/config.php';
require_once INCLUDES_PATH . '/auth.php';

set_page_meta([
    'title'     => 'Your Cart | ' . site_name(),
    'canonical' => url('cart.php'),
]);

$totals = cart_totals();
$items  = $totals['items'];

include INCLUDES_PATH . '/header.php';
show_flash();
?>

<nav class="breadcrumb">
    <div class="container">
        <ol>
            <li><a href="<?= url('index.php') ?>"><i class="fa-solid fa-house"></i> Home</a></li>
            <li class="active">Cart</li>
        </ol>
    </div>
</nav>

<section class="section-sm">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="section-eyebrow">Your Selection</span>
                <h1 style="font-size:clamp(24px,3.4vw,38px)">Shopping Cart</h1>
            </div>
        </div>

        <?php if (empty($items)): ?>
            <div class="shop-empty">
                <i class="fa-solid fa-cart-shopping"></i>
                <h3>Your cart is empty</h3>
                <p>Looks like you have not added anything yet. Let us fix that.</p>
                <a href="<?= url('shop.php') ?>" class="btn btn-primary"><i class="fa-solid fa-arrow-left"></i> Continue Shopping</a>
            </div>
        <?php else: ?>
        <div class="cart-layout">
            <div class="cart-table">
                <div class="cart-head">
                    <span>Product</span>
                    <span>Price</span>
                    <span>Quantity</span>
                    <span>Total</span>
                    <span></span>
                </div>

                <?php foreach ($items as $item): ?>
                <div class="cart-row" data-key="<?= e($item['key']) ?>">
                    <div class="cart-product">
                        <img src="<?= e(upload_url($item['image'])) ?>" alt="<?= e($item['name']) ?>" loading="lazy" width="78" height="78">
                        <div class="cart-product-info">
                            <h4><a href="<?= e($item['url']) ?>"><?= e($item['name']) ?></a></h4>
                            <div class="cart-variants">
                                <?php if ($item['size']): ?><span><i class="fa-solid fa-ruler-combined"></i> Size: <?= e($item['size']) ?></span><?php endif; ?>
                                <?php if ($item['color']): ?><span><i class="fa-solid fa-palette"></i> Color: <?= e($item['color']) ?></span><?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="cart-price">
                        <span class="cur-price" data-price="<?= $item['sale_price'] ?? $item['price'] ?>"><?= format_price($item['sale_price'] ?? $item['price']) ?></span>
                        <?php if ($item['sale_price'] !== null && $item['sale_price'] < $item['price']): ?>
                            <del><?= format_price($item['price']) ?></del>
                        <?php endif; ?>
                    </div>
                    <div class="cart-cell">
                        <div class="qty-control">
                            <button type="button" class="qty-btn qty-dec" aria-label="Decrease"><i class="fa-solid fa-minus"></i></button>
                            <input type="number" class="qty-input" value="<?= $item['quantity'] ?>" min="1" max="20" aria-label="Quantity">
                            <button type="button" class="qty-btn qty-inc" aria-label="Increase"><i class="fa-solid fa-plus"></i></button>
                        </div>
                    </div>
                    <div class="cart-subtotal" data-line-total><?= format_price(($item['sale_price'] ?? $item['price']) * $item['quantity']) ?></div>
                    <div class="cart-remove-cell">
                        <button type="button" class="cart-remove" aria-label="Remove item" title="Remove"><i class="fa-solid fa-trash-can"></i></button>
                    </div>
                </div>
                <?php endforeach; ?>

                <div style="padding:18px 22px; display:flex; gap:12px; flex-wrap:wrap">
                    <a href="<?= url('shop.php') ?>" class="btn btn-outline btn-sm"><i class="fa-solid fa-arrow-left"></i> Continue Shopping</a>
                    <a href="<?= url('shop.php?filter=sale') ?>" class="btn btn-ghost btn-sm"><i class="fa-solid fa-tag"></i> Shop Sale</a>
                </div>
            </div>

            <aside class="cart-summary">
                <h3>Order Summary</h3>

                <div class="coupon-box">
                    <input type="text" class="form-control" id="cartCouponInput" placeholder="Coupon code (e.g. WELCOME10)" value="<?= e($totals['coupon']) ?>">
                    <button type="button" class="btn btn-primary btn-sm" id="cartCouponApply">Apply</button>
                </div>
                <?php if ($totals['coupon']): ?>
                    <p class="muted" style="font-size:13px; margin-bottom:14px; display:flex; align-items:center; gap:8px">
                        <span class="a-badge" style="background:var(--success-soft);color:var(--success)"><?= e($totals['coupon']) ?></span>
                        <button type="button" id="cartCouponRemove" style="color:var(--danger);font-size:12.5px;font-weight:700"><i class="fa-solid fa-xmark"></i> Remove</button>
                    </p>
                <?php endif; ?>

                <div class="ship-progress"><span style="width:<?= min(100, ($totals['subtotal'] / max(1, free_shipping_threshold())) * 100) ?>%"></span></div>
                <?php if ($totals['subtotal'] < free_shipping_threshold()): ?>
                    <p class="free-ship-note" data-free-ship-note>
                        Add <?= format_price(free_shipping_threshold() - $totals['subtotal']) ?> more for <strong>FREE shipping</strong>
                    </p>
                <?php else: ?>
                    <p class="free-ship-note" data-free-ship-note><i class="fa-solid fa-circle-check"></i> You unlocked FREE shipping!</p>
                <?php endif; ?>

                <div class="summary-row">
                    <span>Subtotal</span><strong data-cart-subtotal><?= format_price($totals['subtotal']) ?></strong>
                </div>
                <div class="summary-row">
                    <span>Discount</span><strong style="color:var(--success)" data-cart-discount>- <?= format_price($totals['discount'] + $totals['coupon_discount']) ?></strong>
                </div>
                <div class="summary-row">
                    <span>Shipping</span><strong data-cart-shipping><?= $totals['shipping'] > 0 ? format_price($totals['shipping']) : 'FREE' ?></strong>
                </div>
                <div class="summary-row total">
                    <span>Grand Total</span><strong data-cart-grand><?= format_price($totals['grand']) ?></strong>
                </div>

                <a href="<?= url('checkout.php') ?>" class="btn btn-accent btn-block mt-3">
                    <i class="fa-solid fa-lock"></i> Proceed to Checkout
                </a>
                <p class="muted text-center mt-1" style="font-size:12.5px"><i class="fa-solid fa-shield-halved"></i> Secure checkout, Cash on Delivery available</p>
            </aside>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include INCLUDES_PATH . '/footer.php'; ?>

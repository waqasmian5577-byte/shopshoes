<?php
/**
 * SHOEHUB PK - Checkout
 */

require_once __DIR__ . '/config/config.php';
require_once INCLUDES_PATH . '/auth.php';

set_page_meta([
    'title'     => 'Checkout | ' . site_name(),
    'canonical' => url('checkout.php'),
]);

$totals = cart_totals();
if (empty($totals['items'])) {
    flash('error', 'Your cart is empty. Add some shoes first.');
    redirect('shop.php');
}

$zones = run_all("SELECT * FROM shipping_zones WHERE status = 1 ORDER BY charge ASC, city ASC");
$user  = current_user();
$coupon = cart_coupon();

// Preselect from URL or user
$preset = [
    'full_name' => $user['name'] ?? '',
    'phone'     => $user['phone'] ?? '',
    'email'     => $user['email'] ?? '',
    'city'      => $_GET['city'] ?? '',
    'area'      => '',
    'address'   => '',
    'postal_code' => '',
];

include INCLUDES_PATH . '/header.php';
show_flash();
?>

<nav class="breadcrumb">
    <div class="container">
        <ol>
            <li><a href="<?= url('index.php') ?>"><i class="fa-solid fa-house"></i> Home</a></li>
            <li><a href="<?= url('cart.php') ?>">Cart</a></li>
            <li class="active">Checkout</li>
        </ol>
    </div>
</nav>

<section class="section-sm">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="section-eyebrow">Almost there</span>
                <h1 style="font-size:clamp(24px,3.4vw,38px)">Checkout</h1>
                <p class="sub">Provide your delivery details below. Cash on Delivery available across Pakistan.</p>
            </div>
        </div>

        <form id="checkoutForm" class="checkout-layout" novalidate>

            <div>
                <!-- Delivery details -->
                <div class="checkout-panel">
                    <h2><span class="step-num">1</span> Delivery Details</h2>
                    <div class="form-grid-2">
                        <div class="form-group">
                            <label class="form-label" for="full_name">Full Name *</label>
                            <input type="text" id="full_name" name="full_name" class="form-control" value="<?= e($preset['full_name']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="phone">Phone Number *</label>
                            <input type="tel" id="phone" name="phone" class="form-control" value="<?= e($preset['phone']) ?>" placeholder="03XX-XXXXXXX" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="email">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control" value="<?= e($preset['email']) ?>">
                    </div>
                    <div class="form-grid-2">
                        <div class="form-group">
                            <label class="form-label" for="city">City *</label>
                            <select id="city" name="city" class="form-select form-control" required>
                                <option value="">Select your city</option>
                                <?php foreach ($zones as $z): ?>
                                    <option value="<?= e($z['city']) ?>" data-charge="<?= (float) $z['charge'] ?>" <?= $preset['city'] === $z['city'] ? 'selected' : '' ?>>
                                        <?= e($z['city']) ?> (<?= e($z['delivery_days']) ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="area">Area / Colony</label>
                            <input type="text" id="area" name="area" class="form-control" value="<?= e($preset['area']) ?>" placeholder="e.g. Gulberg, DHA, F-7">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="address">Complete Address *</label>
                        <textarea id="address" name="address" class="form-control" rows="3" required placeholder="House #, Street #, Block, Area, City"><?= e($preset['address']) ?></textarea>
                    </div>
                    <div class="form-grid-2">
                        <div class="form-group">
                            <label class="form-label" for="postal_code">Postal Code</label>
                            <input type="text" id="postal_code" name="postal_code" class="form-control" value="<?= e($preset['postal_code']) ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="notes">Order Notes</label>
                            <input type="text" id="notes" name="notes" class="form-control" placeholder="Any special instructions...">
                        </div>
                    </div>
                </div>

                <!-- Payment method -->
                <div class="checkout-panel">
                    <h2><span class="step-num">2</span> Payment Method</h2>
                    <div class="payment-options">
                        <label class="payment-option active">
                            <input type="radio" name="payment_method" value="cod" checked>
                            <i class="fa-solid fa-money-bill-wave"></i>
                            <span><strong>Cash on Delivery</strong><small>Pay in cash when your order arrives.</small></span>
                        </label>
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="bank_transfer">
                            <i class="fa-solid fa-building-columns"></i>
                            <span><strong>Bank Transfer</strong><small>Advance payment via bank transfer / IBFT.</small></span>
                        </label>
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="card">
                            <i class="fa-solid fa-credit-card"></i>
                            <span><strong>Card Payment</strong><small>Debit / credit card (coming soon).</small></span>
                        </label>
                    </div>
                    <div class="bank-details" id="bankDetails" style="display:none">
                        <p><strong>Bank:</strong> Meezan Bank Limited</p>
                        <p><strong>Account Title:</strong> SHOEHUB PK</p>
                        <p><strong>IBAN:</strong> PK36MEZN0000000000000000</p>
                        <p><strong>Reference:</strong> Please send your transaction screenshot on WhatsApp at <?= e(setting('whatsapp', '')) ?> with your Order ID after placing the order.</p>
                    </div>
                </div>
            </div>

            <!-- Order summary -->
            <aside>
                <div class="checkout-panel" style="position:sticky; top:calc(var(--header-h) + 18px)">
                    <h2>Your Order</h2>
                    <div class="checkout-mini-items">
                        <?php foreach ($totals['items'] as $item): ?>
                        <div class="checkout-mini-item">
                            <img src="<?= e(upload_url($item['image'])) ?>" alt="<?= e($item['name']) ?>" loading="lazy">
                            <div class="cmi-info">
                                <h4><?= e($item['name']) ?></h4>
                                <small>
                                    <?php if ($item['size']): ?>Size: <?= e($item['size']) ?> | <?php endif; ?>
                                    <?php if ($item['color']): ?>Color: <?= e($item['color']) ?> | <?php endif; ?>
                                    Qty: <?= $item['quantity'] ?>
                                </small>
                            </div>
                            <span class="cmi-price"><?= format_price(($item['sale_price'] ?? $item['price']) * $item['quantity']) ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="summary-row">
                        <span>Subtotal</span>
                        <strong id="checkoutSubtotal" data-value="<?= $totals['subtotal'] ?>"><?= format_price($totals['subtotal']) ?></strong>
                    </div>
                    <?php if ($totals['discount'] > 0): ?>
                    <div class="summary-row">
                        <span>Discount</span>
                        <strong style="color:var(--success)">- <?= format_price($totals['discount']) ?></strong>
                    </div>
                    <?php endif; ?>
                    <div class="summary-row" id="couponAppliedBox" style="<?= $coupon ? 'display:flex' : 'display:none' ?>">
                        <span>Coupon (<?= e($coupon['code'] ?? '') ?>)</span>
                        <strong style="color:var(--success)">- <?= format_price($totals['coupon_discount']) ?></strong>
                        <button type="button" id="removeCoupon" style="color:var(--danger);font-size:12px"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                    <div class="summary-row" id="shippingRow" style="<?= $totals['subtotal'] >= free_shipping_threshold() ? 'display:none' : 'display:flex' ?>">
                        <span>Shipping</span>
                        <strong id="shippingValue" data-value="<?= $totals['shipping'] ?>">
                            <?= $totals['shipping'] > 0 ? format_price($totals['shipping']) : 'FREE' ?>
                        </strong>
                    </div>
                    <div class="summary-row total">
                        <span>Grand Total</span>
                        <strong id="grandTotalValue"><?= format_price($totals['grand']) ?></strong>
                    </div>

                    <?php if (!is_logged_in()): ?>
                        <p class="muted" style="font-size:13px; margin:14px 0">
                            <i class="fa-solid fa-user-plus"></i> Have an account?
                            <a href="<?= url('login.php?redirect=checkout.php') ?>" style="font-weight:700;color:var(--accent-dark)">Login</a> to track your order easily.
                        </p>
                    <?php endif; ?>

                    <button type="button" class="btn btn-accent btn-block" id="placeOrderBtn">
                        <i class="fa-solid fa-lock"></i> <span>Place Order &bull; <?= format_price($totals['grand']) ?></span>
                    </button>
                    <p class="muted text-center mt-1" style="font-size:12px">
                        <i class="fa-solid fa-shield-halved"></i> Your information is safe with us.
                    </p>
                </div>
            </aside>
        </form>
    </div>
</section>

<?php include INCLUDES_PATH . '/footer.php'; ?>

<?php
/**
 * SHOEHUB PK - FAQs
 */

require_once __DIR__ . '/config/config.php';
require_once INCLUDES_PATH . '/auth.php';

set_page_meta([
    'title'       => 'FAQs | ' . site_name(),
    'description' => 'Frequently asked questions about ordering, delivery, returns and more from ' . site_name() . '.',
    'canonical'   => url('faqs.php'),
]);

$faqs = [
    ['How do I place an order?', 'Browse the shop, pick a product, choose your size and color, add it to cart and proceed to checkout. Enter your delivery details, confirm, and you are done. If you are not logged in, you can still order as a guest using your phone number.'],
    ['What payment methods do you accept?', 'We support Cash on Delivery (COD) across Pakistan, plus online payment via Bank Transfer. COD lets you inspect your parcel and pay only when it arrives.'],
    ['How much is delivery?', 'Delivery is ' . format_price(shipping_fee()) . ' across most of Pakistan. Shipping is <strong>FREE on orders above ' . format_price(free_shipping_threshold()) . '</strong>. Delivery charges may vary for remote areas based on your city.'],
    ['How long does delivery take?', 'Orders are dispatched within 24-48 hours. Typical delivery times are 1-2 days for Lahore, 2-4 days for major cities like Karachi, Islamabad, and 4-7 days for other areas. You can check estimated delivery for your city at checkout.'],
    ['Can I track my order?', 'Yes. Once your order is placed, you can track its status from <a href="' . url('account.php') . '">My Account</a> &gt; My Orders. We also send you updates by phone and SMS.'],
    ['How do returns and exchanges work?', 'If your shoes do not fit or you changed your mind, you can request a return or exchange within 7 days of delivery, provided the product is unused with tags attached. See our <a href="' . url('returns.php') . '">Returns Policy</a> for full details.'],
    ['How do I choose the right size?', 'Use our <a href="' . url('size-guide.php') . '">Size Guide</a>. For half sizes, we generally recommend sizing up. If you are between sizes, order the larger one - especially for closed shoes and boots.'],
    ['Do you ship internationally?', 'Currently we only deliver within Pakistan. International shipping is coming soon.'],
    ['Can I cancel my order?', 'Yes, you can cancel an order before it is dispatched. Contact us on phone or WhatsApp as soon as possible and we will process the cancellation and refund where applicable.'],
    ['How do I apply a coupon?', 'At checkout (or on the cart page) enter your coupon code in the coupon box and click Apply. The discount is calculated instantly. Only one coupon can be used per order.'],
    ['What if I receive a damaged or wrong product?', 'Please contact us within 24 hours of delivery with your order number and a photo of the issue. We will arrange a replacement or refund right away.'],
    ['How do I contact support?', 'You can reach us via phone, WhatsApp or email any time - see the <a href="' . url('contact.php') . '">Contact page</a>. Our support hours are Mon-Sat, 10am to 7pm PKT.'],
];

include INCLUDES_PATH . '/header.php';
show_flash();
?>

<section class="page-hero" style="padding:60px 0">
    <div class="container">
        <div class="info-hero">
            <span class="section-eyebrow" style="color:var(--accent)">Got questions?</span>
            <h1>Frequently Asked Questions</h1>
            <p>Everything you need to know about ordering, delivery, returns and more. Still stuck? <a href="<?= url('contact.php') ?>" style="color:var(--accent); text-decoration:underline">Contact us</a>.</p>
        </div>
    </div>
</section>

<section class="section-sm">
    <div class="container">
        <div class="faq-list" id="faqList">
            <?php foreach ($faqs as $i => $faq): ?>
                <div class="faq-item">
                    <button type="button" class="faq-q">
                        <?= $faq[0] ?>
                        <i class="fa-solid fa-chevron-down"></i>
                    </button>
                    <div class="faq-a"><div class="faq-a-inner"><?= $faq[1] ?></div></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include INCLUDES_PATH . '/footer.php'; ?>

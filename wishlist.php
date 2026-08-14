<?php
/**
 * SHOEHUB PK - Wishlist
 */

require_once __DIR__ . '/config/config.php';
require_once INCLUDES_PATH . '/auth.php';

set_page_meta([
    'title'     => 'My Wishlist | ' . site_name(),
    'canonical' => url('wishlist.php'),
]);

$items = wishlist_items();
$sizesMap = products_sizes_map(array_column($items, 'id'));

include INCLUDES_PATH . '/header.php';
show_flash();
?>

<nav class="breadcrumb">
    <div class="container">
        <ol>
            <li><a href="<?= url('index.php') ?>"><i class="fa-solid fa-house"></i> Home</a></li>
            <li class="active">Wishlist</li>
        </ol>
    </div>
</nav>

<section class="section-sm">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="section-eyebrow"><i class="fa-regular fa-heart"></i> Saved for later</span>
                <h1 style="font-size:clamp(24px,3.4vw,38px)">My Wishlist</h1>
                <p class="sub"><?= count($items) ?> item<?= count($items) === 1 ? '' : 's' ?> you love.</p>
            </div>
        </div>

        <?php if (empty($items)): ?>
            <div class="shop-empty">
                <i class="fa-regular fa-heart"></i>
                <h3>Your wishlist is empty</h3>
                <p>Tap the heart on any product to save it here for later.</p>
                <a href="<?= url('shop.php') ?>" class="btn btn-primary"><i class="fa-solid fa-arrow-left"></i> Browse Products</a>
            </div>
        <?php else: ?>
            <div class="product-grid">
                <?php foreach ($items as $i => $p):
                    $product = $p; $sizesMap = $sizesMap; $index = $i;
                    include INCLUDES_PATH . '/product-card.php';
                endforeach; ?>
            </div>
            <div class="mt-4 text-center">
                <a href="<?= url('shop.php') ?>" class="btn btn-outline">Continue Shopping</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include INCLUDES_PATH . '/footer.php'; ?>

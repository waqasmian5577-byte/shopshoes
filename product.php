<?php
/**
 * SHOEHUB PK - Product details page
 */

require_once __DIR__ . '/config/config.php';
require_once INCLUDES_PATH . '/auth.php';

$slug = clean_input($_GET['slug'] ?? '');
$product = $slug !== '' ? get_product_by_slug($slug) : null;

if (!$product) {
    http_response_code(404);
    include INCLUDES_PATH . '/header.php';
    echo '<section class="error-page"><div class="container"><div class="error-code">404</div><h1>Product not found</h1><p>The product you are looking for does not exist or has been removed.</p><a href="' . url('shop.php') . '" class="btn btn-primary">Back to Shop</a></div></section>';
    include INCLUDES_PATH . '/footer.php';
    exit;
}

$pId       = (int) $product['id'];
$gallery   = product_images_by_product($pId);
$sizes     = product_sizes($pId);
$colors    = product_colors($pId);
$brand     = $product['brand_id'] ? run_one("SELECT * FROM brands WHERE id = ?", [(int) $product['brand_id']]) : null;
$category  = get_category($product['category_id']);
$related   = product_related($pId, $product['category_id'], $product['gender']);
$relatedSizes = products_sizes_map(array_column($related, 'id'));
$approvedReviews = run_all(
    "SELECT r.*, COALESCE(u.name, r.name) AS reviewer FROM reviews r
     LEFT JOIN users u ON u.id = r.user_id
     WHERE r.product_id = ? AND r.status = 'approved'
     ORDER BY r.created_at DESC", [$pId]
);
$discount = product_discount_percent((float) $product['price'], $product['sale_price'] !== null ? (float) $product['sale_price'] : null);
$stock    = (int) $product['stock'];
$stockClass = $stock <= 0 ? 'stock-out' : ($stock <= 10 ? 'stock-low' : 'stock-in');
$stockText  = $stock <= 0 ? 'Out of Stock' : ($stock <= 10 ? 'Only ' . $stock . ' left in stock' : 'In Stock');
$effective = $product['sale_price'] !== null ? (float) $product['sale_price'] : (float) $product['price'];
$wished    = is_wishlisted($pId);

$mainImage = $product['main_image'] ? upload_url($product['main_image']) : asset('images/placeholder.svg');

set_page_meta([
    'title'       => $product['name'] . ' | ' . site_name(),
    'description' => $product['short_description'] ?: mb_substr(strip_tags($product['description'] ?? ''), 0, 150),
    'canonical'   => url('product.php?slug=' . $product['slug']),
    'og_type'     => 'product',
    'og_image'    => $mainImage,
]);

include INCLUDES_PATH . '/header.php';
show_flash();

$jsonLd = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'Product',
            'name' => $product['name'],
            'sku' => $product['sku'],
            'description' => $product['short_description'] ?: $product['description'],
            'image' => $mainImage,
            'brand' => $brand ? ['@type' => 'Brand', 'name' => $brand['name']] : null,
            'offers' => [
                '@type' => 'Offer',
                'price' => number_format($effective, 2, '.', ''),
                'priceCurrency' => 'PKR',
                'availability' => $stock > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
                'url' => url('product.php?slug=' . $product['slug']),
            ],
            'aggregateRating' => $product['review_count'] > 0 ? [
                '@type' => 'AggregateRating',
                'ratingValue' => number_format((float) $product['rating'], 1, '.', ''),
                'reviewCount' => (int) $product['review_count'],
            ] : null,
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('index.php')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Shop', 'item' => url('shop.php')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $product['name']],
            ],
        ],
    ],
];
?>
<script type="application/ld+json"><?= safe_json($jsonLd) ?></script>

<nav class="breadcrumb">
    <div class="container">
        <ol>
            <li><a href="<?= url('index.php') ?>"><i class="fa-solid fa-house"></i> Home</a></li>
            <li><a href="<?= url('shop.php') ?>">Shop</a></li>
            <?php if ($category): ?>
            <li><a href="<?= url('shop.php?category=' . e($category['slug'])) ?>"><?= e($category['name']) ?></a></li>
            <?php endif; ?>
            <li class="active"><?= e($product['name']) ?></li>
        </ol>
    </div>
</nav>

<section class="product-page">
    <div class="container">
        <div class="product-layout">

            <!-- GALLERY -->
            <div class="gallery reveal">
                <div class="gallery-main" id="galleryMain">
                    <?php if ($discount > 0): ?>
                        <span class="p-badge badge-sale">SALE -<?= $discount ?>%</span>
                    <?php endif; ?>
                    <img src="<?= e($mainImage) ?>" alt="<?= e($product['name']) ?>" id="galleryMainImg" width="600" height="600">
                    <span class="gallery-zoom-hint"><i class="fa-solid fa-magnifying-glass-plus"></i> Click to zoom</span>
                </div>
                <?php if (count($gallery) > 1): ?>
                <div class="gallery-thumbs" id="galleryThumbs">
                    <?php foreach ($gallery as $gi => $g): ?>
                    <button type="button" class="gallery-thumb <?= $gi === 0 ? 'active' : '' ?>"
                            data-src="<?= e(upload_url($g['image'])) ?>"
                            data-alt="<?= e($product['name']) ?>" aria-label="Product image <?= $gi + 1 ?>">
                        <img src="<?= e(upload_url($g['image'])) ?>" alt="<?= e($product['name']) ?>" loading="lazy" width="82" height="82">
                    </button>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <!-- INFO -->
            <div class="pd-info reveal" style="--d:80ms">
                <?php if ($brand): ?>
                    <span class="pd-brand"><?= e($brand['name']) ?></span>
                <?php endif; ?>

                <h1 class="pd-title"><?= e($product['name']) ?></h1>

                <div class="pd-rating">
                    <?= star_rating_html((float) $product['rating']) ?>
                    <span class="rating-num"><?= number_format((float) $product['rating'], 1) ?></span>
                    <a href="#reviews" class="rating-count"><?= number_format($product['review_count']) ?> reviews</a>
                </div>

                <p class="pd-code"><i class="fa-solid fa-barcode"></i> Product Code: <?= e($product['sku']) ?></p>

                <div class="pd-price">
                    <?php if ($product['sale_price'] !== null): ?>
                        <span class="price-sale"><?= format_price((float) $product['sale_price']) ?></span>
                        <del class="price-old"><?= format_price((float) $product['price']) ?></del>
                        <?php if ($discount > 0): ?>
                            <span class="pd-discount-tag"><?= $discount ?>% OFF</span>
                        <?php endif; ?>
                    <?php else: ?>
                        <span class="price-sale"><?= format_price((float) $product['price']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="pd-stock <?= $stockClass ?>">
                    <span class="stock-dot"></span> <?= e($stockText) ?>
                </div>

                <?php if ($product['short_description']): ?>
                <p class="pd-short muted"><?= e($product['short_description']) ?></p>
                <?php endif; ?>

                <!-- COLOR -->
                <?php if (count($colors) > 0): ?>
                <div class="pd-picker">
                    <div class="pd-picker-head">
                        <span class="form-label">Color: <strong id="colorLabel"><?= e($colors[0]['name']) ?></strong></span>
                    </div>
                    <div class="pd-colors">
                        <?php foreach ($colors as $ci => $col): ?>
                        <button type="button" class="color-opt <?= $ci === 0 ? 'active' : '' ?>"
                                data-color="<?= e($col['name']) ?>"
                                style="background:<?= e($col['code']) ?>"
                                title="<?= e($col['name']) ?>" aria-label="Color <?= e($col['name']) ?>"></button>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- SIZE -->
                <div class="pd-picker">
                    <div class="pd-picker-head">
                        <span class="form-label">Select Size</span>
                        <button type="button" class="size-guide-link" data-size-guide="<?= e($product['gender']) ?>">
                            <i class="fa-solid fa-ruler"></i> Size Guide
                        </button>
                    </div>
                    <div class="pd-sizes" id="pdSizes">
                        <?php if (count($sizes) > 0):
                            foreach ($sizes as $si => $sz): ?>
                            <button type="button" class="size-opt <?= $si === 0 ? 'active' : '' ?>" data-size="<?= e($sz['size_value']) ?>">
                                <?= e($sz['size_value']) ?>
                            </button>
                            <?php endforeach;
                        else: ?>
                            <span class="muted">One size</span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- QUANTITY + CTA -->
                <div class="pd-qty">
                    <div class="qty-control">
                        <button type="button" class="qty-btn qty-dec" aria-label="Decrease quantity"><i class="fa-solid fa-minus"></i></button>
                        <input type="number" class="qty-input" id="pdQty" value="1" min="1" max="10" aria-label="Quantity">
                        <button type="button" class="qty-btn qty-inc" aria-label="Increase quantity"><i class="fa-solid fa-plus"></i></button>
                    </div>
                </div>

                <div class="pd-cta">
                    <button type="button" class="btn btn-primary" id="pdAddCart" data-product-id="<?= $pId ?>" <?= $stock <= 0 ? 'disabled' : '' ?>>
                        <i class="fa-solid fa-bag-shopping"></i> <span>Add to Cart</span>
                    </button>
                    <button type="button" class="btn btn-buy-now" id="pdBuyNow" data-product-id="<?= $pId ?>" <?= $stock <= 0 ? 'disabled' : '' ?>>
                        <i class="fa-solid fa-bolt"></i> <span>Buy Now</span>
                    </button>
                </div>

                <button type="button" class="pd-wishlist-link <?= $wished ? 'active' : '' ?>" id="pdWishlist" data-product-id="<?= $pId ?>">
                    <i class="fa-<?= $wished ? 'solid' : 'regular' ?> fa-heart"></i>
                    <span id="pdWishlistText"><?= $wished ? 'Added to Wishlist' : 'Add to Wishlist' ?></span>
                </button>

                <div class="pd-perks">
                    <div class="pd-perk"><i class="fa-solid fa-truck-fast"></i> Fast Delivery</div>
                    <div class="pd-perk"><i class="fa-solid fa-money-bill-wave"></i> Cash on Delivery</div>
                    <div class="pd-perk"><i class="fa-solid fa-rotate-left"></i> 7-Day Returns</div>
                </div>
            </div>
        </div>

        <!-- TABS -->
        <div class="pd-tabs reveal">
            <div class="pd-tab-btns">
                <button type="button" class="pd-tab-btn active" data-tab="description">Description</button>
                <button type="button" class="pd-tab-btn" data-tab="specs">Specifications</button>
                <button type="button" class="pd-tab-btn" data-tab="sizes">Available Sizes</button>
                <button type="button" class="pd-tab-btn" data-tab="shipping">Shipping &amp; Returns</button>
                <button type="button" class="pd-tab-btn" data-tab="reviews">Reviews (<?= count($approvedReviews) ?>)</button>
            </div>

            <div class="pd-tab-panel active" data-panel="description">
                <div class="pd-description">
                    <?= nl2br(e($product['description'])) ?>
                </div>
            </div>

            <div class="pd-tab-panel" data-panel="specs">
                <table class="spec-table">
                    <tbody>
                        <tr><td>Brand</td><td><?= e($brand['name'] ?? 'SHOEHUB PK') ?></td></tr>
                        <tr><td>Product Code</td><td><?= e($product['sku']) ?></td></tr>
                        <tr><td>Category</td><td><?= e($category['name'] ?? '') ?></td></tr>
                        <tr><td>Gender</td><td><?= ucfirst(e($product['gender'])) ?></td></tr>
                        <tr><td>Color</td><td><?php foreach ($colors as $col) { echo e($col['name']) . ' '; } ?></td></tr>
                        <tr><td>Material</td><td>Premium quality material, tested for durability</td></tr>
                        <tr><td>Stock</td><td><?= $stock ?> units</td></tr>
                    </tbody>
                </table>
            </div>

            <div class="pd-tab-panel" data-panel="sizes">
                <div class="size-grid-table">
                    <p class="muted mb-2">Available sizes for this product:</p>
                    <?php foreach ($sizes as $sz): ?>
                        <span class="size-chip"><?= e($sz['size_value']) ?></span>
                    <?php endforeach; ?>
                    <?php if (empty($sizes)): ?><p class="muted">One size fits most.</p><?php endif; ?>
                    <p class="mt-2"><a href="<?= url('size-guide.php') ?>" class="btn btn-outline btn-sm">View Full Size Guide</a></p>
                </div>
            </div>

            <div class="pd-tab-panel" data-panel="shipping">
                <h3 class="mb-2"><i class="fa-solid fa-truck-fast"></i> Shipping Information</h3>
                <p class="muted mb-2">We deliver all over Pakistan within 1-5 working days. Cash on Delivery is available nationwide. Shipping charges vary by city; orders above <?= format_price(free_shipping_threshold()) ?> ship FREE.</p>
                <h3 class="mb-2 mt-3"><i class="fa-solid fa-rotate-left"></i> Return Policy</h3>
                <p class="muted mb-2">Not happy? You can request a return within 7 days of delivery, provided the shoes are unworn and in original packaging. Refunds are issued after quality inspection.</p>
            </div>

            <div class="pd-tab-panel" data-panel="reviews" id="reviews">
                <?php if (count($approvedReviews) > 0): ?>
                <div class="review-summary">
                    <div class="review-score">
                        <strong><?= number_format((float) $product['rating'], 1) ?></strong>
                        <?= star_rating_html((float) $product['rating']) ?>
                        <p class="muted" style="font-size:13px"><?= count($approvedReviews) ?> reviews</p>
                    </div>
                    <div style="flex:1; max-width:420px">
                        <?php foreach ([5, 4, 3, 2, 1] as $star):
                            $count = 0;
                            foreach ($approvedReviews as $rv) if ((int) $rv['rating'] === $star) $count++;
                            $pct = $count > 0 ? round(($count / count($approvedReviews)) * 100) : 0; ?>
                        <div class="review-bar-row">
                            <span><?= $star ?>★</span>
                            <div class="review-bar"><span style="width:<?= $pct ?>%"></span></div>
                            <span><?= $count ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <div class="review-list">
                    <?php foreach ($approvedReviews as $rv):
                        $initial = mb_strtoupper(mb_substr((string) $rv['reviewer'], 0, 1)); ?>
                    <div class="review-item">
                        <div class="review-head">
                            <span class="review-avatar"><?= e($initial) ?></span>
                            <div>
                                <strong><?= e($rv['reviewer']) ?></strong>
                                <div style="display:flex;gap:8px;align-items:center">
                                    <?= star_rating_html((int) $rv['rating']) ?>
                                    <span class="review-date"><?= e(time_ago($rv['created_at'])) ?></span>
                                </div>
                            </div>
                        </div>
                        <p>&ldquo;<?= e($rv['comment']) ?>&rdquo;</p>
                    </div>
                    <?php endforeach; ?>
                    <?php if (empty($approvedReviews)): ?>
                        <p class="muted">No reviews yet. Be the first to review this product!</p>
                    <?php endif; ?>
                </div>

                <!-- Review form -->
                <?php if (is_logged_in()): ?>
                <div class="review-form mt-4" style="max-width:560px">
                    <h3 class="mb-2">Write a Review</h3>
                    <form id="reviewForm" action="<?= url('ajax/review.php') ?>" method="post">
                        <input type="hidden" name="product_id" value="<?= $pId ?>">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <div class="form-group">
                            <span class="form-label">Your Rating</span>
                            <?= stars_input_html(5) ?>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="reviewComment">Your Review</label>
                            <textarea class="form-control" id="reviewComment" name="comment" rows="4" placeholder="Tell others what you think about this product..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Submit Review</button>
                    </form>
                </div>
                <?php else: ?>
                    <p class="mt-4"><a href="<?= url('login.php') ?>" class="btn btn-outline">Login to write a review</a></p>
                <?php endif; ?>
            </div>
        </div>

        <!-- RELATED -->
        <?php if (count($related) > 0): ?>
        <div class="related-products mt-4" style="margin-top:60px">
            <div class="section-head">
                <div>
                    <span class="section-eyebrow">You may also like</span>
                    <h2 style="font-size:26px">Related Products</h2>
                </div>
            </div>
            <div class="product-grid">
                <?php foreach ($related as $i => $rp):
                    $product = $rp; $sizesMap = $relatedSizes; $index = $i;
                    include INCLUDES_PATH . '/product-card.php';
                endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include INCLUDES_PATH . '/footer.php'; ?>


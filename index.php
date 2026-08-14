<?php
/**
 * SHOEHUB PK - Homepage
 */

require_once __DIR__ . '/config/config.php';
require_once INCLUDES_PATH . '/auth.php';

set_page_meta([
    'title'       => setting('meta_title', 'SHOEHUB PK | Premium Footwear Store in Pakistan'),
    'description' => setting('meta_description', 'Shop sneakers, sports, formal, casual, boots, sandals, khussa, heels and more for Men, Women and Kids. Cash on Delivery across Pakistan.'),
    'canonical'   => url('index.php'),
    'og_type'     => 'website',
    'og_image'    => asset('images/shoes/sneaker.jpg'),
]);

// ---------- Data ----------
$categories = get_categories();
$brands     = get_brands();

$featured = run_all(
    "SELECT p.*, b.name AS brand_name FROM products p
     LEFT JOIN brands b ON b.id = p.brand_id
     WHERE p.status = 1 AND p.featured = 1
     ORDER BY p.rating DESC LIMIT 8"
);
$featuredSizes = products_sizes_map(array_column($featured, 'id'));

$newArrivals = run_all(
    "SELECT p.*, b.name AS brand_name FROM products p
     LEFT JOIN brands b ON b.id = p.brand_id
     WHERE p.status = 1 AND p.new_arrival = 1
     ORDER BY p.created_at DESC LIMIT 8"
);
$newSizes = products_sizes_map(array_column($newArrivals, 'id'));

$bestSellers = run_all(
    "SELECT p.*, b.name AS brand_name FROM products p
     LEFT JOIN brands b ON b.id = p.brand_id
     WHERE p.status = 1 AND p.best_seller = 1
     ORDER BY p.review_count DESC, p.rating DESC LIMIT 8"
);
$bestSizes = products_sizes_map(array_column($bestSellers, 'id'));

// Sale products for promo strip
$saleProducts = run_all(
    "SELECT p.*, b.name AS brand_name FROM products p
     LEFT JOIN brands b ON b.id = p.brand_id
     WHERE p.status = 1 AND p.sale_price IS NOT NULL AND p.sale_price < p.price
     ORDER BY p.discount DESC LIMIT 4"
);

$heroProduct = run_all("SELECT * FROM products WHERE status = 1 AND featured = 1 ORDER BY id LIMIT 1");

include INCLUDES_PATH . '/header.php';
show_flash();
?>

<!-- ============ HERO ============ -->
<section class="hero">
    <div class="hero-bg-pattern"></div>
    <div class="hero-grid-lines"></div>
    <div class="container hero-inner">
        <div class="hero-content">
            <span class="hero-eyebrow"><i class="fa-solid fa-bolt"></i> New Season Drop</span>
            <h1>Step Into<br>Your <span class="accent-line">Style</span></h1>
            <p class="lead">Premium footwear for every step, every style, and every occasion. Delivered across Pakistan with Cash on Delivery.</p>
            <div class="hero-cta">
                <a href="<?= url('shop.php?gender=men') ?>" class="btn btn-accent"><i class="fa-solid fa-arrow-right"></i> Shop Men</a>
                <a href="<?= url('shop.php?gender=women') ?>" class="btn btn-light"><i class="fa-solid fa-arrow-right"></i> Shop Women</a>
            </div>
            <div class="hero-stats">
                <div class="hero-stat"><strong>500+</strong><span>Styles</span></div>
                <div class="hero-stat"><strong>50k+</strong><span>Happy Customers</span></div>
                <div class="hero-stat"><strong>100%</strong><span>COD Available</span></div>
            </div>
        </div>
        <div class="hero-visual">
            <div class="hero-glow"></div>
            <div class="hero-shoe-wrap">
                <img src="<?= asset('images/shoes/sneaker.jpg') ?>" alt="Featured sneaker" width="460" height="460" fetchpriority="high">
            </div>
            <div class="hero-chip chip-1"><i class="fa-solid fa-truck-fast"></i> Free Shipping over <?= format_price(free_shipping_threshold()) ?></div>
            <div class="hero-chip chip-2"><i class="fa-solid fa-shield-halved"></i> 7-Day Easy Returns</div>
        </div>
    </div>
</section>

<!-- ============ TRUST BAR ============ -->
<section class="trust-bar">
    <div class="container trust-grid">
        <div class="trust-item reveal">
            <div class="trust-icon"><i class="fa-solid fa-truck-fast"></i></div>
            <div><h4>Fast Nationwide Delivery</h4><p>1-5 days to any city in Pakistan</p></div>
        </div>
        <div class="trust-item reveal" style="--d:80ms">
            <div class="trust-icon"><i class="fa-solid fa-money-bill-wave"></i></div>
            <div><h4>Cash on Delivery</h4><p>Pay when your shoes arrive</p></div>
        </div>
        <div class="trust-item reveal" style="--d:160ms">
            <div class="trust-icon"><i class="fa-solid fa-rotate-left"></i></div>
            <div><h4>7-Day Easy Returns</h4><p>Change your mind? Send it back</p></div>
        </div>
        <div class="trust-item reveal" style="--d:240ms">
            <div class="trust-icon"><i class="fa-solid fa-headset"></i></div>
            <div><h4>Support 7 Days</h4><p>We are here to help, anytime</p></div>
        </div>
    </div>
</section>

<!-- ============ CATEGORIES ============ -->
<section class="section">
    <div class="container">
        <div class="section-head reveal">
            <div>
                <span class="section-eyebrow">Browse Collections</span>
                <h2>Shop by Category</h2>
                <p class="sub">From sneakers to peshawari chappal — find exactly what your feet need.</p>
            </div>
            <a href="<?= url('shop.php') ?>" class="section-link">View All <i class="fa-solid fa-arrow-right"></i></a>
        </div>

        <div class="cat-grid">
            <?php $ci = 0;
            foreach ($categories as $cat): ?>
            <a href="<?= url('shop.php?category=' . e($cat['slug'])) ?>" class="cat-card reveal" style="--d:<?= ($ci++ % 6) * 60 ?>ms">
                <div class="cat-card-media">
                    <img src="<?= $cat['image'] ? upload_url($cat['image']) : asset('images/placeholder.svg') ?>"
                         alt="<?= e($cat['name']) ?>" loading="lazy" width="300" height="300">
                </div>
                <div class="cat-card-body">
                    <h3><?= e($cat['name']) ?></h3>
                    <p><?= (int) $cat['product_count'] ?> products</p>
                    <span class="cat-card-cta">Shop now <i class="fa-solid fa-arrow-right"></i></span>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============ FEATURED ============ -->
<section class="section bg-soft">
    <div class="container">
        <div class="section-head reveal">
            <div>
                <span class="section-eyebrow">Handpicked For You</span>
                <h2>Featured Picks</h2>
                <p class="sub">Our most loved styles, rated and reviewed by real customers.</p>
            </div>
            <a href="<?= url('shop.php') ?>" class="section-link">View All <i class="fa-solid fa-arrow-right"></i></a>
        </div>

        <div class="product-grid">
            <?php foreach ($featured as $i => $p):
                $product = $p; $sizesMap = $featuredSizes; $index = $i;
                include INCLUDES_PATH . '/product-card.php';
            endforeach; ?>
        </div>
    </div>
</section>

<!-- ============ PROMO BANNERS ============ -->
<section class="section-sm">
    <div class="container promo-grid">
        <div class="promo-card dark reveal">
            <div class="promo-bg"><img src="<?= asset('images/shoes/boot.jpg') ?>" alt="Men's collection" loading="lazy"></div>
            <div class="promo-content">
                <span class="section-eyebrow">Men</span>
                <h3>Bold. Built. Ready.</h3>
                <p>Sneakers, boots, formal and traditional. Upgrade your rotation today.</p>
                <a href="<?= url('shop.php?gender=men') ?>" class="btn btn-accent">Shop Men <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
        <div class="promo-card orange reveal" style="--d:100ms">
            <div class="promo-bg"><img src="<?= asset('images/shoes/heel.jpg') ?>" alt="Women's collection" loading="lazy"></div>
            <div class="promo-content">
                <span class="section-eyebrow">Women</span>
                <h3>Style that walks with you</h3>
                <p>Heels, flats, sandals and bridal — made for every moment.</p>
                <a href="<?= url('shop.php?gender=women') ?>" class="btn btn-light">Shop Women <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>

<!-- ============ NEW ARRIVALS ============ -->
<section class="section">
    <div class="container">
        <div class="section-head reveal">
            <div>
                <span class="section-eyebrow">Just Dropped</span>
                <h2>New Arrivals</h2>
                <p class="sub">Fresh styles added weekly — be first to wear them.</p>
            </div>
            <a href="<?= url('shop.php?filter=new') ?>" class="section-link">View All <i class="fa-solid fa-arrow-right"></i></a>
        </div>

        <div class="product-grid">
            <?php foreach ($newArrivals as $i => $p):
                $product = $p; $sizesMap = $newSizes; $index = $i;
                include INCLUDES_PATH . '/product-card.php';
            endforeach; ?>
        </div>
    </div>
</section>

<!-- ============ SALE BANNER ============ -->
<section class="section-sm">
    <div class="container">
        <div class="cta-banner reveal">
            <div>
                <h2>Big Sale — Up to 33% Off</h2>
                <p>Limited time. Grab the hottest deals before they are gone.</p>
            </div>
            <a href="<?= url('shop.php?filter=sale') ?>" class="btn"><i class="fa-solid fa-tag"></i> Shop the Sale</a>
        </div>
    </div>
</section>

<!-- ============ BEST SELLERS ============ -->
<section class="section bg-soft">
    <div class="container">
        <div class="section-head reveal">
            <div>
                <span class="section-eyebrow">Customer Favourites</span>
                <h2>Best Sellers</h2>
                <p class="sub">The shoes Pakistan keeps buying again and again.</p>
            </div>
            <a href="<?= url('shop.php') ?>" class="section-link">View All <i class="fa-solid fa-arrow-right"></i></a>
        </div>

        <div class="product-grid">
            <?php foreach ($bestSellers as $i => $p):
                $product = $p; $sizesMap = $bestSizes; $index = $i;
                include INCLUDES_PATH . '/product-card.php';
            endforeach; ?>
        </div>
    </div>
</section>

<!-- ============ BRANDS ============ -->
<section class="section-sm">
    <div class="container">
        <div class="section-head reveal">
            <div>
                <span class="section-eyebrow">Trusted Names</span>
                <h2>Shop Top Brands</h2>
            </div>
        </div>
        <div class="brand-strip">
            <?php foreach ($brands as $b): ?>
                <a href="<?= url('shop.php?brand=' . e($b['slug'])) ?>" class="brand-chip reveal" style="--d:<?= min((($b['id'] - 1) % 7) * 50, 300) ?>ms">
                    <span><?= e($b['name']) ?></span>
                    <small><?= (int) $b['product_count'] ?> products</small>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include INCLUDES_PATH . '/footer.php'; ?>

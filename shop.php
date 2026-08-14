<?php
/**
 * SHOEHUB PK - Shop / Category page with filters, sorting & pagination
 */

require_once __DIR__ . '/config/config.php';
require_once INCLUDES_PATH . '/auth.php';

// ---------- Parse filters from URL ----------
$selected = [
    'gender'    => isset($_GET['gender']) && in_array($_GET['gender'], ['men', 'women', 'kids']) ? $_GET['gender'] : '',
    'category'  => clean_input($_GET['category'] ?? ''),
    'brand'     => clean_input($_GET['brand'] ?? ''),
    'size'      => clean_input($_GET['size'] ?? ''),
    'color'     => clean_input($_GET['color'] ?? ''),
    'price'     => clean_input($_GET['price'] ?? ''),
    'rating'    => clean_input($_GET['rating'] ?? ''),
    'q'         => clean_input($_GET['q'] ?? ($_GET['search'] ?? '')),
    'filter'    => clean_input($_GET['filter'] ?? ''),
    'sort'      => clean_input($_GET['sort'] ?? 'newest'),
    'page'      => (int) ($_GET['page'] ?? 1),
];

$result = filter_products($selected);

// Page title based on context
$title = 'Shop';
$desc  = 'Shop the latest shoes for men, women and kids. Sneakers, sports, formal, khussa, heels and more.';
if ($selected['q']) {
    $title = 'Search results for "' . $selected['q'] . '"';
}
if ($selected['filter'] === 'sale') {
    $title = 'Sale';
    $desc  = 'Grab amazing discounts on premium footwear across Pakistan. Limited time offers.';
}
if ($selected['filter'] === 'new') {
    $title = 'New Arrivals';
}
$catInfo = $selected['category'] ? get_category_by_slug($selected['category']) : null;
if ($catInfo) {
    $title = $catInfo['name'];
    $desc  = $catInfo['description'] ?? $desc;
}

set_page_meta([
    'title'       => $title . ' | ' . site_name(),
    'description' => $desc,
    'canonical'   => url('shop.php'),
    'og_type'     => 'website',
]);

$categories = get_categories();
$brands     = get_brands();
$colors     = run_all("SELECT * FROM colors WHERE status = 1 ORDER BY name");
$sizes      = run_all("SELECT * FROM sizes WHERE status = 1 ORDER BY gender, sort_order");

$sizesMap = products_sizes_map(array_column($result['products'], 'id'));

// ---------- AJAX fragment (filters.js) ----------
if (($_GET['ajax'] ?? '') === '1') {
    header('Content-Type: text/html; charset=utf-8');
    echo '<div class="shop-result-count">Showing <strong data-shop-count>' . number_format($result['total']) . '</strong> product' . ($result['total'] === 1 ? '' : 's') . '</div>';
    echo '<div class="product-grid shop-grid" data-shop-grid>';
    if ($result['total'] === 0) {
        echo '<div class="shop-empty" style="grid-column:1/-1"><i class="fa-solid fa-box-open"></i><h3>No products found</h3><p>Try adjusting or removing some filters.</p><a href="' . url('shop.php') . '" class="btn btn-primary">Clear Filters</a></div>';
    } else {
        foreach ($result['products'] as $i => $p) {
            $product = $p; $sizesMap = $sizesMap; $index = $i;
            include INCLUDES_PATH . '/product-card.php';
        }
    }
    echo '</div>';
    if ($result['pages'] > 1) {
        echo pagination_html($result['page'], $result['pages']);
    }
    exit;
}

include INCLUDES_PATH . '/header.php';
show_flash();
?>

<nav class="breadcrumb">
    <div class="container">
        <ol>
            <li><a href="<?= url('index.php') ?>"><i class="fa-solid fa-house"></i> Home</a></li>
            <?php if ($catInfo): ?>
                <li><a href="<?= url('shop.php') ?>">Shop</a></li>
                <li class="active"><?= e($catInfo['name']) ?></li>
            <?php elseif ($selected['filter'] === 'sale'): ?>
                <li><a href="<?= url('shop.php') ?>">Shop</a></li>
                <li class="active">Sale</li>
            <?php else: ?>
                <li class="active"><?= e($title) ?></li>
            <?php endif; ?>
        </ol>
    </div>
</nav>

<section class="section-sm">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="section-eyebrow"><?= $selected['filter'] === 'sale' ? 'Limited Time' : ($selected['filter'] === 'new' ? 'Fresh Styles' : 'Explore') ?></span>
                <h1 style="font-size:clamp(24px,3.4vw,38px)"><?= e($title) ?></h1>
                <?php if ($selected['q']): ?>
                    <p class="sub">Results for &ldquo;<?= e($selected['q']) ?>&rdquo;</p>
                <?php else: ?>
                    <p class="sub"><?= e($desc) ?></p>
                <?php endif; ?>
            </div>
        </div>

        <div class="shop-layout" data-shop-wrap>
            <div class="shop-sidebar-backdrop"></div>

            <!-- ============ FILTER SIDEBAR ============ -->
            <aside class="shop-sidebar">
                <div class="filter-group-title" style="justify-content:space-between; margin-bottom:6px">
                    <span><i class="fa-solid fa-filter"></i> Filters</span>
                    <button class="shop-sidebar-close" type="button" aria-label="Close filters"><i class="fa-solid fa-xmark"></i></button>
                </div>

                <div class="filter-group <?= $selected['gender'] ? '' : '' ?>">
                    <h4 class="filter-group-title">Gender <i class="fa-solid fa-chevron-down"></i></h4>
                    <div class="filter-group-body filter-options">
                        <?php foreach (['men' => 'Men', 'women' => 'Women', 'kids' => 'Kids'] as $gkey => $glabel): ?>
                        <label class="filter-option">
                            <input type="checkbox" data-filter="gender" value="<?= $gkey ?>" <?= $selected['gender'] === $gkey ? 'checked' : '' ?>>
                            <span><?= $glabel ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="filter-group">
                    <h4 class="filter-group-title">Category <i class="fa-solid fa-chevron-down"></i></h4>
                    <div class="filter-group-body filter-options" style="max-height:230px; overflow:auto">
                        <?php foreach ($categories as $c): ?>
                        <label class="filter-option">
                            <input type="checkbox" data-filter="category" value="<?= e($c['slug']) ?>" <?= $selected['category'] === $c['slug'] ? 'checked' : '' ?>>
                            <span><?= e($c['name']) ?></span>
                            <span class="count"><?= (int) $c['product_count'] ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="filter-group">
                    <h4 class="filter-group-title">Size <i class="fa-solid fa-chevron-down"></i></h4>
                    <div class="filter-group-body" style="display:flex; flex-wrap:wrap; gap:6px">
                        <?php $seen = [];
                        foreach ($sizes as $s):
                            if (isset($seen[$s['size_value']])) continue;
                            $seen[$s['size_value']] = true; ?>
                        <label class="filter-option" style="gap:6px">
                            <input type="checkbox" data-filter="size" value="<?= e($s['size_value']) ?>" <?= $selected['size'] === $s['size_value'] ? 'checked' : '' ?>>
                            <span style="font-weight:700"><?= e($s['size_value']) ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="filter-group">
                    <h4 class="filter-group-title">Price <i class="fa-solid fa-chevron-down"></i></h4>
                    <div class="filter-group-body filter-options">
                        <?php foreach (SHOP_PRICE_RANGES as $range): ?>
                        <label class="filter-option">
                            <input type="radio" name="price-filter" data-filter="price" value="<?= e($range[0]) ?>" <?= $selected['price'] === $range[0] ? 'checked' : '' ?>>
                            <span><?= e($range[1]) ?></span>
                        </label>
                        <?php endforeach; ?>
                        <div class="filter-price">
                            <div class="form-grid-2">
                                <div>
                                    <input type="number" id="priceMin" class="form-control" placeholder="Min" min="0" value="">
                                </div>
                                <div>
                                    <input type="number" id="priceMax" class="form-control" placeholder="Max" min="0" value="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="filter-group">
                    <h4 class="filter-group-title">Brand <i class="fa-solid fa-chevron-down"></i></h4>
                    <div class="filter-group-body filter-options" style="max-height:220px; overflow:auto">
                        <?php foreach ($brands as $b): ?>
                        <label class="filter-option">
                            <input type="checkbox" data-filter="brand" value="<?= e($b['slug']) ?>" <?= $selected['brand'] === $b['slug'] ? 'checked' : '' ?>>
                            <span><?= e($b['name']) ?></span>
                            <span class="count"><?= (int) $b['product_count'] ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="filter-group">
                    <h4 class="filter-group-title">Color <i class="fa-solid fa-chevron-down"></i></h4>
                    <div class="filter-group-body filter-options">
                        <?php foreach ($colors as $co): ?>
                        <label class="filter-option filter-color-swatch">
                            <input type="checkbox" data-filter="color" value="<?= e($co['name']) ?>" <?= $selected['color'] === $co['name'] ? 'checked' : '' ?>>
                            <span class="color-dot" style="background:<?= e($co['code']) ?>"></span>
                            <span><?= e($co['name']) ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="filter-group">
                    <h4 class="filter-group-title">Rating <i class="fa-solid fa-chevron-down"></i></h4>
                    <div class="filter-group-body filter-options">
                        <label class="filter-option">
                            <input type="radio" name="rating-filter" data-filter="rating" value="4" <?= $selected['rating'] === '4' ? 'checked' : '' ?>>
                            <span><?= star_rating_html(4) ?> &amp; up</span>
                        </label>
                        <label class="filter-option">
                            <input type="radio" name="rating-filter" data-filter="rating" value="3" <?= $selected['rating'] === '3' ? 'checked' : '' ?>>
                            <span><?= star_rating_html(3) ?> &amp; up</span>
                        </label>
                    </div>
                </div>

                <button type="button" class="btn btn-accent filter-apply-btn">Apply Filters</button>
            </aside>

            <!-- ============ PRODUCTS ============ -->
            <div data-shop-results>
                <div class="shop-toolbar">
                    <div class="shop-result-count">
                        Showing <strong data-shop-count><?= number_format($result['total']) ?></strong> product<?= $result['total'] === 1 ? '' : 's' ?> <span class="muted" data-shop-total></span>
                    </div>
                    <div class="shop-toolbar-actions">
                        <button class="btn btn-outline btn-sm btn-filter-toggle"><i class="fa-solid fa-sliders"></i> Filter</button>
                        <div class="shop-sort">
                            <label for="sortSelect"><i class="fa-solid fa-arrow-up-wide-short"></i></label>
                            <select id="sortSelect">
                                <option value="newest" <?= $selected['sort'] === 'newest' ? 'selected' : '' ?>>Newest</option>
                                <option value="popular" <?= $selected['sort'] === 'popular' ? 'selected' : '' ?>>Popular</option>
                                <option value="best" <?= $selected['sort'] === 'best' ? 'selected' : '' ?>>Best Selling</option>
                                <option value="price_asc" <?= $selected['sort'] === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
                                <option value="price_desc" <?= $selected['sort'] === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
                                <option value="rating" <?= $selected['sort'] === 'rating' ? 'selected' : '' ?>>Highest Rated</option>
                                <option value="discount" <?= $selected['sort'] === 'discount' ? 'selected' : '' ?>>Biggest Discount</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="product-grid shop-grid" data-shop-grid>
                    <?php if ($result['total'] === 0): ?>
                        <div class="shop-empty" style="grid-column:1/-1">
                            <i class="fa-solid fa-box-open"></i>
                            <h3>No products found</h3>
                            <p>Try adjusting or removing some filters.</p>
                            <a href="<?= url('shop.php') ?>" class="btn btn-primary">Clear Filters</a>
                        </div>
                    <?php else:
                        foreach ($result['products'] as $i => $p):
                            $product = $p; $sizesMap = $sizesMap; $index = $i;
                            include INCLUDES_PATH . '/product-card.php';
                        endforeach;
                    endif; ?>
                </div>

                <?php if ($result['pages'] > 1):
                    echo pagination_html($result['page'], $result['pages']);
                endif; ?>
            </div>
        </div>
    </div>
</section>

<?php include INCLUDES_PATH . '/footer.php'; ?>

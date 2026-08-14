<?php
/**
 * SHOEHUB PK - 404 error page
 */

http_response_code(404);

require_once __DIR__ . '/config/config.php';
require_once INCLUDES_PATH . '/auth.php';

set_page_meta([
    'title'    => 'Page Not Found | ' . site_name(),
    'robots'   => 'noindex',
    'canonical' => url('404.php'),
]);

include INCLUDES_PATH . '/header.php';
show_flash();
?>

<section class="error-page">
    <div class="container">
        <div class="error-code">404</div>
        <h1>Page Not Found</h1>
        <p>The page you are looking for does not exist, has been moved, or is no longer available.</p>
        <div style="display:flex; gap:12px; justify-content:center; flex-wrap:wrap">
            <a href="<?= url('index.php') ?>" class="btn btn-primary"><i class="fa-solid fa-house"></i> Back to Home</a>
            <a href="<?= url('shop.php') ?>" class="btn btn-outline"><i class="fa-solid fa-bag-shopping"></i> Browse Products</a>
        </div>
    </div>
</section>

<?php include INCLUDES_PATH . '/footer.php'; ?>

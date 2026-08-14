<?php
/**
 * SHOEHUB PK - 500 error page
 */

http_response_code(500);

require_once __DIR__ . '/config/config.php';
require_once INCLUDES_PATH . '/auth.php';

set_page_meta([
    'title'    => 'Something Went Wrong | ' . site_name(),
    'robots'   => 'noindex',
]);

include INCLUDES_PATH . '/header.php';
show_flash();
?>

<section class="error-page">
    <div class="container">
        <div class="error-code">500</div>
        <h1>Something Went Wrong</h1>
        <p>An unexpected error occurred on our end. Please try again in a moment, or contact support if the problem persists.</p>
        <div style="display:flex; gap:12px; justify-content:center; flex-wrap:wrap">
            <a href="<?= url('index.php') ?>" class="btn btn-primary"><i class="fa-solid fa-house"></i> Back to Home</a>
            <a href="<?= url('contact.php') ?>" class="btn btn-outline"><i class="fa-solid fa-headset"></i> Contact Support</a>
        </div>
    </div>
</section>

<?php include INCLUDES_PATH . '/footer.php'; ?>

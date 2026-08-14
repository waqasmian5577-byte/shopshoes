<?php
/**
 * SHOEHUB PK - My Orders
 */

require_once __DIR__ . '/config/config.php';
require_once INCLUDES_PATH . '/auth.php';
require_login();

set_page_meta([
    'title'     => 'My Orders | ' . site_name(),
    'canonical' => url('orders.php'),
]);

$user  = current_user();
$tab   = 'orders';

$perPage = 10;
$page    = max(1, (int) ($_GET['page'] ?? 1));

$total  = (int) (run_one("SELECT COUNT(*) AS c FROM orders WHERE user_id = ?", [$user['id']])['c'] ?? 0);
$pages  = max(1, (int) ceil($total / $perPage));
$page   = min($page, $pages);

$orders = run_all(
    "SELECT o.*, (SELECT COUNT(*) FROM order_items oi WHERE oi.order_id = o.id) AS item_count
     FROM orders o WHERE o.user_id = ? ORDER BY o.created_at DESC LIMIT ? OFFSET ?",
    [$user['id'], $perPage, ($page - 1) * $perPage]
);

include INCLUDES_PATH . '/header.php';
show_flash();
?>

<nav class="breadcrumb">
    <div class="container">
        <ol>
            <li><a href="<?= url('index.php') ?>"><i class="fa-solid fa-house"></i> Home</a></li>
            <li><a href="<?= url('account.php') ?>">My Account</a></li>
            <li class="active">My Orders</li>
        </ol>
    </div>
</nav>

<section class="section-sm">
    <div class="container">
        <div class="account-layout">
            <?php include INCLUDES_PATH . '/account-nav.php'; ?>

            <div class="account-panel">
                <h1>My Orders</h1>
                <p class="panel-sub"><?= (int) $total ?> order<?= $total === 1 ? '' : 's' ?> placed on your account.</p>

                <?php if (empty($orders)): ?>
                    <div class="shop-empty">
                        <i class="fa-solid fa-box-open"></i>
                        <h3>No orders yet</h3>
                        <p>When you place an order it will show up here with live status updates.</p>
                        <a href="<?= url('shop.php') ?>" class="btn btn-primary">Start Shopping</a>
                    </div>
                <?php else: ?>
                    <div class="order-list">
                        <?php foreach ($orders as $o): ?>
                            <div class="order-card">
                                <div class="order-card-head">
                                    <div>
                                        <strong>Order #<?= e($o['order_number']) ?></strong>
                                        <div class="oc-sub">
                                            <?= date('M j, Y h:i A', strtotime($o['created_at'])) ?> &middot;
                                            <?= (int) $o['item_count'] ?> item<?= (int) $o['item_count'] === 1 ? '' : 's' ?> &middot;
                                            <?= ucfirst(str_replace('_', ' ', $o['payment_method'])) ?>
                                        </div>
                                    </div>
                                    <?= order_status_badge($o['status']) ?>
                                </div>
                                <div class="order-card-foot">
                                    <div>
                                        <span class="order-total"><?= format_price((float) $o['grand_total']) ?></span>
                                        <?php if ($o['status'] === 'cancelled'): ?>
                                            <span class="oc-sub" style="margin-left:10px">Cancelled</span>
                                        <?php elseif ($o['status'] === 'delivered'): ?>
                                            <span class="oc-sub" style="margin-left:10px">Delivered <?= $o['updated_at'] ? 'on ' . date('M j, Y', strtotime($o['updated_at'])) : '' ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <a href="<?= url('order-details.php?order=' . e($o['order_number'])) ?>" class="btn btn-outline btn-sm">View Details</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <?php if ($pages > 1): ?>
                        <nav class="pagination" aria-label="Orders pagination">
                            <?php if ($page > 1): ?>
                                <a class="page-link" href="?page=<?= $page - 1 ?>"><i class="fa-solid fa-chevron-left"></i></a>
                            <?php else: ?>
                                <span class="page-link disabled"><i class="fa-solid fa-chevron-left"></i></span>
                            <?php endif; ?>
                            <?php for ($i = 1; $i <= $pages; $i++): ?>
                                <a class="page-link <?= $i === $page ? 'active' : '' ?>" href="?page=<?= $i ?>"><?= $i ?></a>
                            <?php endfor; ?>
                            <?php if ($page < $pages): ?>
                                <a class="page-link" href="?page=<?= $page + 1 ?>"><i class="fa-solid fa-chevron-right"></i></a>
                            <?php else: ?>
                                <span class="page-link disabled"><i class="fa-solid fa-chevron-right"></i></span>
                            <?php endif; ?>
                        </nav>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php include INCLUDES_PATH . '/footer.php'; ?>

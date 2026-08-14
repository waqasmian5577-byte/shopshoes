<?php
/**
 * SHOEHUB PK - Account dashboard
 */

require_once __DIR__ . '/config/config.php';
require_once INCLUDES_PATH . '/auth.php';
require_login();

set_page_meta([
    'title'     => 'My Account | ' . site_name(),
    'canonical' => url('account.php'),
]);

$user = current_user();
$tab = clean_input($_GET['tab'] ?? 'dashboard');

// Profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_profile') {
    require_csrf();
    $name  = sanitize_text($_POST['name'] ?? '', 100);
    $phone = clean_input($_POST['phone'] ?? '');
    $email = strtolower(clean_input($_POST['email'] ?? ''));

    $updErrors = [];
    if (mb_strlen($name) < 3) $updErrors[] = 'Name must be at least 3 characters.';
    if (!validate_email($email)) $updErrors[] = 'Please enter a valid email.';
    if ($phone !== '' && !validate_phone($phone)) $updErrors[] = 'Please enter a valid phone number.';

    $exists = run_one("SELECT id FROM users WHERE email = ? AND id != ?", [$email, $user['id']]);
    if ($exists) $updErrors[] = 'This email is already in use.';

    if (empty($updErrors)) {
        run_stmt("UPDATE users SET name = ?, email = ?, phone = ? WHERE id = ?", [$name, $email, $phone !== '' ? $phone : null, $user['id']]);
        flash('success', 'Profile updated successfully.');
        redirect('account.php?tab=profile');
    }
    $profileErrors = $updErrors;
}

// Password change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'change_password') {
    require_csrf();
    $current = (string) ($_POST['current_password'] ?? '');
    $new     = (string) ($_POST['new_password'] ?? '');
    $confirm = (string) ($_POST['new_password_confirmation'] ?? '');

    $pwErrors = [];
    if (!password_verify($current, $user['password'])) $pwErrors[] = 'Current password is incorrect.';
    if (!validate_password_strength($new, 6)) $pwErrors[] = 'New password must be at least 6 characters.';
    if ($new !== $confirm) $pwErrors[] = 'New passwords do not match.';

    if (empty($pwErrors)) {
        $hash = password_hash($new, PASSWORD_DEFAULT);
        run_stmt("UPDATE users SET password = ? WHERE id = ?", [$hash, $user['id']]);
        flash('success', 'Password changed successfully.');
        redirect('account.php?tab=profile');
    }
    $passwordErrors = $pwErrors;
}

// Recent orders
$recentOrders = run_all(
    "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC LIMIT 5",
    [$user['id']]
);

$orderCount = run_one("SELECT COUNT(*) AS c FROM orders WHERE user_id = ?", [$user['id']])['c'] ?? 0;
$pendingCount = run_one("SELECT COUNT(*) AS c FROM orders WHERE user_id = ? AND status IN ('pending','confirmed','processing')", [$user['id']])['c'] ?? 0;
$wishCount = count(wishlist_product_ids());

include INCLUDES_PATH . '/header.php';
show_flash();
?>

<nav class="breadcrumb">
    <div class="container">
        <ol>
            <li><a href="<?= url('index.php') ?>"><i class="fa-solid fa-house"></i> Home</a></li>
            <li class="active">My Account</li>
        </ol>
    </div>
</nav>

<section class="section-sm">
    <div class="container">
        <div class="account-layout">
            <?php include INCLUDES_PATH . '/account-nav.php'; ?>

            <div class="account-panel">
                <?php if ($tab === 'profile'): ?>
                    <h1>Profile Settings</h1>
                    <p class="panel-sub">Update your personal information and password.</p>

                    <?php if (!empty($profileErrors)): foreach ($profileErrors as $pe): ?>
                        <div class="flash-alert flash-error" data-toast style="position:static; margin-bottom:12px; animation:none; box-shadow:none"><i class="fa-solid fa-circle-exclamation"></i> <?= e($pe) ?></div>
                    <?php endforeach; endif; ?>

                    <form method="post" style="max-width:520px">
                        <input type="hidden" name="action" value="update_profile">
                        <?= csrf_field() ?>
                        <div class="form-group">
                            <label class="form-label" for="name">Full Name</label>
                            <input type="text" id="name" name="name" class="form-control" value="<?= e($user['name']) ?>" required>
                        </div>
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label class="form-label" for="email">Email</label>
                                <input type="email" id="email" name="email" class="form-control" value="<?= e($user['email']) ?>" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="phone">Phone</label>
                                <input type="tel" id="phone" name="phone" class="form-control" value="<?= e($user['phone']) ?>">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save Changes</button>
                    </form>

                    <hr class="divider">

                    <h3 class="mb-2">Change Password</h3>
                    <?php if (!empty($passwordErrors)): foreach ($passwordErrors as $pe2): ?>
                        <div class="flash-alert flash-error" data-toast style="position:static; margin-bottom:12px; animation:none; box-shadow:none"><i class="fa-solid fa-circle-exclamation"></i> <?= e($pe2) ?></div>
                    <?php endforeach; endif; ?>
                    <form method="post" style="max-width:520px">
                        <input type="hidden" name="action" value="change_password">
                        <?= csrf_field() ?>
                        <div class="form-group">
                            <label class="form-label" for="current_password">Current Password</label>
                            <input type="password" id="current_password" name="current_password" class="form-control" required>
                        </div>
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label class="form-label" for="new_password">New Password</label>
                                <input type="password" id="new_password" name="new_password" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="new_password_confirmation">Confirm New Password</label>
                                <input type="password" id="new_password_confirmation" name="new_password_confirmation" class="form-control" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-outline"><i class="fa-solid fa-key"></i> Update Password</button>
                    </form>

                <?php else: ?>
                    <h1>Welcome, <?= e(explode(' ', $user['name'])[0]) ?>!</h1>
                    <p class="panel-sub">Here is what is happening with your account.</p>

                    <div class="dash-cards">
                        <div class="dash-card"><i class="fa-solid fa-bag-shopping"></i><strong><?= (int) $orderCount ?></strong><span>Total Orders</span></div>
                        <div class="dash-card"><i class="fa-solid fa-spinner"></i><strong><?= (int) $pendingCount ?></strong><span>Pending Orders</span></div>
                        <div class="dash-card"><i class="fa-regular fa-heart"></i><strong><?= (int) $wishCount ?></strong><span>Wishlist Items</span></div>
                        <div class="dash-card"><i class="fa-solid fa-user"></i><strong style="font-size:15px"><?= e($user['email']) ?></strong><span>Account Email</span></div>
                    </div>

                    <h3 class="mb-2">Recent Orders</h3>
                    <?php if (empty($recentOrders)): ?>
                        <div class="shop-empty" style="padding:40px 20px">
                            <i class="fa-solid fa-box-open"></i>
                            <h3>No orders yet</h3>
                            <p>Your orders will appear here once you place them.</p>
                            <a href="<?= url('shop.php') ?>" class="btn btn-primary">Start Shopping</a>
                        </div>
                    <?php else: ?>
                        <?php foreach ($recentOrders as $o): ?>
                        <div class="order-card">
                            <div class="order-card-head">
                                <div>
                                    <strong>Order #<?= e($o['order_number']) ?></strong>
                                    <div class="oc-sub"><?= date('M j, Y', strtotime($o['created_at'])) ?></div>
                                </div>
                                <?= order_status_badge($o['status']) ?>
                            </div>
                            <div class="order-card-foot">
                                <span class="order-total"><?= format_price((float) $o['grand_total']) ?></span>
                                <a href="<?= url('order-details.php?order=' . e($o['order_number'])) ?>" class="btn btn-outline btn-sm">View Details</a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <a href="<?= url('orders.php') ?>" class="btn btn-ghost btn-sm">View All Orders</a>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php include INCLUDES_PATH . '/footer.php'; ?>

<?php
/**
 * SHOEHUB PK - Customer registration
 */

require_once __DIR__ . '/config/config.php';
require_once INCLUDES_PATH . '/auth.php';

if (is_logged_in()) {
    redirect('account.php');
}

set_page_meta([
    'title'     => 'Create Account | ' . site_name(),
    'canonical' => url('register.php'),
]);

$result = ['success' => false, 'errors' => [], 'old' => ['name' => '', 'email' => '', 'phone' => '']];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    if (rate_limit('register', 5, 600)) {
        $result = auth_register($_POST);
        if ($result['success']) {
            flash('success', 'Account created successfully. Welcome to SHOEHUB PK!');
            $redirect = $_SESSION['redirect_after_login'] ?? 'account.php';
            unset($_SESSION['redirect_after_login']);
            redirect_url($redirect);
        }
    } else {
        $result['errors']['form'] = 'Too many attempts. Please try again later.';
        $result['old'] = ['name' => $_POST['name'] ?? '', 'email' => $_POST['email'] ?? '', 'phone' => $_POST['phone'] ?? ''];
    }
}

$errors = $result['errors'];
$old    = $result['old'];

include INCLUDES_PATH . '/header.php';
?>

<section class="auth-page">
    <div class="container">
        <div class="auth-card reveal">
            <div style="text-align:center; margin-bottom:22px">
                <a href="<?= url('index.php') ?>" class="brand" style="justify-content:center">
                    <span class="brand-icon"><i class="fa-solid fa-shoe-prints"></i></span>
                    <span class="brand-text">SHOE<span>HUB</span><em>PK</em></span>
                </a>
            </div>
            <h1>Create account</h1>
            <p class="auth-sub">Join SHOEHUB PK for faster checkout and order tracking.</p>

            <?php show_flash(); ?>

            <?php if (!empty($errors['form'])): ?>
                <div class="flash-alert flash-error" data-toast style="position:static; margin-bottom:16px; animation:none; box-shadow:none"><?= e($errors['form']) ?></div>
            <?php endif; ?>

            <form method="post" action="<?= url('register.php') ?>" autocomplete="on">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label class="form-label" for="name">Full Name *</label>
                    <input type="text" id="name" name="name" class="form-control <?= isset($errors['name']) ? 'field-error' : '' ?>" value="<?= e($old['name']) ?>" required>
                    <?php if (isset($errors['name'])): ?><p class="form-error"><i class="fa-solid fa-circle-exclamation"></i> <?= e($errors['name']) ?></p><?php endif; ?>
                </div>
                <div class="form-group">
                    <label class="form-label" for="email">Email Address *</label>
                    <input type="email" id="email" name="email" class="form-control <?= isset($errors['email']) ? 'field-error' : '' ?>" value="<?= e($old['email']) ?>" required>
                    <?php if (isset($errors['email'])): ?><p class="form-error"><i class="fa-solid fa-circle-exclamation"></i> <?= e($errors['email']) ?></p><?php endif; ?>
                </div>
                <div class="form-group">
                    <label class="form-label" for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" class="form-control <?= isset($errors['phone']) ? 'field-error' : '' ?>" value="<?= e($old['phone']) ?>" placeholder="03XX-XXXXXXX">
                    <?php if (isset($errors['phone'])): ?><p class="form-error"><i class="fa-solid fa-circle-exclamation"></i> <?= e($errors['phone']) ?></p><?php endif; ?>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="password">Password *</label>
                        <input type="password" id="password" name="password" class="form-control <?= isset($errors['password']) ? 'field-error' : '' ?>" required>
                        <?php if (isset($errors['password'])): ?><p class="form-error"><i class="fa-solid fa-circle-exclamation"></i> <?= e($errors['password']) ?></p><?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="password_confirmation">Confirm Password *</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control <?= isset($errors['password_confirmation']) ? 'field-error' : '' ?>" required>
                        <?php if (isset($errors['password_confirmation'])): ?><p class="form-error"><i class="fa-solid fa-circle-exclamation"></i> <?= e($errors['password_confirmation']) ?></p><?php endif; ?>
                    </div>
                </div>
                <p class="form-hint mb-2">By creating an account you agree to our terms and privacy policy.</p>
                <button type="submit" class="btn btn-primary btn-block"><i class="fa-solid fa-user-plus"></i> Create Account</button>
            </form>

            <div class="auth-footer">
                Already have an account? <a href="<?= url('login.php') ?>">Login</a>
            </div>
        </div>
    </div>
</section>

<?php include INCLUDES_PATH . '/footer.php'; ?>

<?php
/**
 * SHOEHUB PK - Customer login
 */

require_once __DIR__ . '/config/config.php';
require_once INCLUDES_PATH . '/auth.php';

if (is_logged_in()) {
    redirect('account.php');
}

set_page_meta([
    'title'     => 'Login | ' . site_name(),
    'canonical' => url('login.php'),
]);

$errors = [];
$old    = ['email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();

    $email = strtolower(clean_input($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $remember = isset($_POST['remember']);

    if (!validate_email($email) || $password === '') {
        $errors['form'] = 'Please enter a valid email and password.';
    } elseif (!rate_limit('login', 15, 300)) {
        $errors['form'] = 'Too many attempts. Please try again in a few minutes.';
    } else {
        if (auth_attempt_login($email, $password)) {
            if ($remember) {
                set_remember_cookie((int) user_id());
            }
            flash('success', 'Welcome back, ' . (current_user()['name'] ?? '') . '!');
            $redirect = $_SESSION['redirect_after_login'] ?? 'account.php';
            unset($_SESSION['redirect_after_login']);
            if (strpos($redirect, 'http') === 0 && strpos($redirect, BASE_URL) !== 0) {
                $redirect = 'account.php';
            }
            redirect_url($redirect);
        } else {
            $errors['form'] = 'Invalid email or password.';
        }
    }
    $old['email'] = $email;
}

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
            <h1>Welcome back</h1>
            <p class="auth-sub">Login to track your orders, manage your wishlist and checkout faster.</p>

            <?php show_flash(); ?>

            <?php if (!empty($errors['form'])): ?>
                <div class="flash-alert flash-error" data-toast style="position:static; margin-bottom:16px; animation:none; box-shadow:none"><?= e($errors['form']) ?></div>
            <?php endif; ?>

            <form method="post" action="<?= url('login.php') ?>" autocomplete="on">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label class="form-label" for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="form-control" value="<?= e($old['email']) ?>" required autofocus>
                </div>
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>
                <div class="form-group" style="display:flex; align-items:center; justify-content:space-between; gap:10px">
                    <label class="form-check">
                        <input type="checkbox" name="remember" value="1">
                        <span>Remember me</span>
                    </label>
                    <a href="#" style="font-size:13px; font-weight:700; color:var(--accent-dark)">Forgot password?</a>
                </div>
                <button type="submit" class="btn btn-primary btn-block"><i class="fa-solid fa-right-to-bracket"></i> Login</button>
            </form>

            <div class="auth-footer">
                New to SHOEHUB PK? <a href="<?= url('register.php') ?>">Create an account</a>
            </div>
        </div>
    </div>
</section>

<?php include INCLUDES_PATH . '/footer.php'; ?>

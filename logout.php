<?php
/**
 * SHOEHUB PK - Logout
 */

require_once __DIR__ . '/config/config.php';
require_once INCLUDES_PATH . '/auth.php';

if (is_logged_in()) {
    clear_remember_cookie();
    logout_user();
}

flash('info', 'You have been logged out.');
redirect('login.php');

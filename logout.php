<?php
require __DIR__ . '/includes/bootstrap.php';

if (is_post() && csrf_ok()) {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
    session_start();                 
    session_regenerate_id(true);
    flash('success', 'You have been logged out.');
}
redirect('index.php');

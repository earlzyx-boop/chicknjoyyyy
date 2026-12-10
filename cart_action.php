<?php
require __DIR__ . '/includes/bootstrap.php';

if (!is_post()) {
    redirect('cart.php');
}
$back = safe_next($_POST['return'] ?? '', 'cart.php');

if (!csrf_ok()) {
    redirect($back);
}

$action = (string) ($_POST['action'] ?? '');

switch ($action) {
    case 'add':
        $options = isset($_POST['options']) && is_array($_POST['options']) ? array_filter($_POST['options'], 'is_string') : [];
        $error   = cart_add((int) ($_POST['item_id'] ?? 0), (int) ($_POST['qty'] ?? 1), $options);
        if ($error !== null) {
            flash('error', $error);
        } else {
            flash('success', 'Added to cart ✓');
        }
        break;

    case 'update':
        cart_set_qty((int) ($_POST['index'] ?? -1), (int) ($_POST['qty'] ?? 0));
        break;

    case 'remove':
        cart_remove((int) ($_POST['index'] ?? -1));
        break;

    case 'clear':
        cart_clear();
        break;
}

redirect($back);

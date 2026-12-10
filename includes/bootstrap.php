<?php

require_once __DIR__ . '/../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function db()
{
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET,
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        } catch (PDOException $e) {
            error_log('[chicknjoy] ' . $e->getMessage());
            http_response_code(500);
            exit('Cannot connect to the database. Start MySQL, import database/chicknjoy.sql and check config/db.php.');
        }
    }
    return $pdo;
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function money($pesos)
{
    return '₱' . number_format((int) $pesos);
}

function name_html($display)
{
    return implode('<br>', array_map('e', explode('|', (string) $display)));
}

function redirect($to)
{
    header('Location: ' . $to);
    exit;
}

function is_post()
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}


function safe_next($next, $default = 'index.php')
{
    $next = (string) $next;
    if (preg_match('~^[a-z0-9_\-/]+\.php(\?[a-z0-9_=&\-]*)?(#[a-z0-9_\-]*)?$~i', $next)) {
        return $next;
    }
    return $default;
}

function flash($type, $message)
{
    $_SESSION['flash'][] = ['type' => $type, 'msg' => $message];
}

function take_flashes()
{
    $all = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $all;
}

function csrf_token()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field()
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}


function csrf_ok()
{
    $sent = (string) ($_POST['csrf'] ?? '');
    if ($sent !== '' && hash_equals(csrf_token(), $sent)) {
        return true;
    }
    flash('error', 'Your session expired. Please try again.');
    return false;
}

function current_user()
{
    static $user = false;
    if ($user === false) {
        $user = null;
        if (!empty($_SESSION['user_id'])) {
            $stmt = db()->prepare('SELECT id, email, role, points FROM users WHERE id = ?');
            $stmt->execute([$_SESSION['user_id']]);
            $user = $stmt->fetch() ?: null;
            if ($user === null) {
                unset($_SESSION['user_id']);
            }
        }
    }
    return $user;
}

function require_login($backTo = '')
{
    $user = current_user();
    if ($user === null) {
        flash('error', 'Please log in first.');
        redirect('login.php' . ($backTo !== '' ? '?next=' . urlencode($backTo) : ''));
    }
    return $user;
}

function require_admin()
{
    $user = current_user();
    if ($user === null || $user['role'] !== 'admin') {
        flash('error', 'Admins only.');
        redirect('../login.php?next=' . urlencode('admin/index.php'));
    }
    return $user;
}

function points_for_total($totalPesos)
{
    return intdiv((int) $totalPesos, PESOS_PER_POINT);
}

require_once __DIR__ . '/cart.php';
require_once __DIR__ . '/menu.php';
require_once __DIR__ . '/orders.php';

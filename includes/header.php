<?php

$page = ($page ?? []) + [
    'title'      => "Chick n' Joy",
    'desc'       => '',
    'css'        => [],
    'body_class' => '',
    'nav'        => '',
    'js'         => [],
];
$user      = current_user();
$cartCount = cart_count();
$greeting  = $user ? explode('@', $user['email'])[0] : '';
$navLink   = function ($key, $href, $label) use ($page) {
    $active = ($page['nav'] === $key) ? ' class="is-active" aria-current="page"' : '';
    return '<li><a href="' . $href . '"' . $active . '>' . $label . '</a></li>';
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($page['title']) ?></title>
  <meta name="description" content="<?= e($page['desc']) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poetsen+One&family=Gelasio:wght@400;500&family=Inter:wght@400;500;600;700&family=Montserrat:wght@400;500;600&family=Outfit:wght@300;400;500;600&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css?v=<?= filemtime(__DIR__ . '/../css/style.css') ?>">
<?php foreach ($page['css'] as $css): ?>
  <link rel="stylesheet" href="css/<?= e($css) ?>?v=<?= (int) @filemtime(__DIR__ . '/../css/' . $css) ?>">
<?php endforeach; ?>
  <link rel="stylesheet" href="css/pages.css?v=<?= filemtime(__DIR__ . '/../css/pages.css') ?>">
  <?php if ($user && $user['role'] === 'admin'): ?>
  <style>
    @media (min-width: 768px) {
      .nav__links--admin { left: 46rem; gap: 4.4rem; }
    }
  </style>
<?php endif; ?>
</head>
<body<?= $page['body_class'] !== '' ? ' class="' . e($page['body_class']) . '"' : '' ?>>

  <header class="nav" id="site-nav">
    <div class="nav__inner">
      <a class="nav__logo" href="index.php" aria-label="Chick n' Joy home">
        <img src="assets/images/logo.png" alt="Chick n' Joy" width="262" height="83">
      </a>

      <button class="nav__toggle" type="button" aria-label="Toggle menu" aria-expanded="false" aria-controls="nav-menu">
        <span></span><span></span><span></span>
      </button>

      <nav class="nav__menu" id="nav-menu" aria-label="Main">
      <ul class="nav__links<?= ($user && $user['role'] === 'admin') ? ' nav__links--admin' : '' ?>">
          <?= $navLink('home', 'index.php', 'Home') ?>
          <?= $navLink('menu', 'menu.php', 'Menu') ?>
          <?= $navLink('about', 'about.php', 'About') ?>
          <?= $navLink('contact', 'contact.php', 'Contact') ?>
          <?php if ($user && $user['role'] === 'admin'): ?>
          <li><a href="admin/index.php">Admin</a></li>
          <?php endif; ?>
        </ul>
        <?php if ($user): ?>
        <span class="nav__user">Hi, <?= e($greeting) ?></span>
        <form method="post" action="logout.php" class="nav__logout">
          <?= csrf_field() ?>
          <button type="submit" class="btn btn--red nav__signup">Log Out</button>
        </form>
        <?php else: ?>
        <a class="btn btn--red nav__signup" href="signup.php">Sign Up</a>
        <?php endif; ?>
      </nav>

      <a class="nav__cart<?= $cartCount > 0 ? ' has-items' : '' ?>" href="cart.php" aria-label="Open cart, <?= $cartCount ?> <?= $cartCount === 1 ? 'item' : 'items' ?>">
        <svg viewBox="0 0 42 38" fill="none" stroke="currentColor" stroke-width="3.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 13V10a7 7 0 0 1 14 0v3"/><rect x="2.5" y="13" width="37" height="7" rx="2.5"/><path d="M6 20l3 14.5h24L36 20"/><path d="M15 25v5M21 25v5M27 25v5"/></svg>
        <span class="nav__cart-count" aria-hidden="true"><?= $cartCount > 99 ? '99+' : $cartCount ?></span>
      </a>
    </div>
  </header>

<?php $flashes = take_flashes(); if ($flashes): ?>
  <div class="flash-wrap" role="status">
<?php foreach ($flashes as $f): ?>
    <p class="flash flash--<?= e($f['type']) ?>"><?= e($f['msg']) ?></p>
<?php endforeach; ?>
  </div>
<?php endif; ?>


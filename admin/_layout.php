<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$admin = require_admin();

function admin_header($title, $active)
{
  $links = ['index' => 'Dashboard', 'orders' => 'Orders', 'redemptions' => 'Reward codes', 'menu' => 'Menu & prices', 'inventory' => 'Inventory', 'reports' => 'Sales reports', 'messages' => 'Messages'];
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin | <?= e($title) ?></title>
  <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
  <header class="adm-bar">
    <strong>Chick n’ Joy Admin</strong>
    <nav>
      <?php foreach ($links as $key => $label): ?>
      <a href="<?= $key ?>.php"<?= $key === $active ? ' class="is-active"' : '' ?>><?= e($label) ?></a>
      <?php endforeach; ?>
      <a href="../index.php">View site</a>
    </nav>
    <form method="post" action="../logout.php"><?= csrf_field() ?><button type="submit">Log out</button></form>
  </header>
  <main class="adm-main">
    <h1><?= e($title) ?></h1>
    <?php foreach (take_flashes() as $f): ?>
    <p class="adm-flash adm-flash--<?= e($f['type']) ?>"><?= e($f['msg']) ?></p>
    <?php endforeach; ?>
<?php
}

function admin_footer()
{
    echo "  </main>\n</body>\n</html>\n";
}

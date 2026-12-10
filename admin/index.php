<?php
require __DIR__ . '/_layout.php';
$pdo = db();

$stats = [
    'Orders today'      => (int) $pdo->query('SELECT COUNT(*) FROM orders WHERE DATE(created_at) = CURDATE()')->fetchColumn(),
    'Pending orders'    => (int) $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn(),
    'Sales (not cancelled)' => money((int) $pdo->query("SELECT COALESCE(SUM(total), 0) FROM orders WHERE status <> 'cancelled'")->fetchColumn()),
    'Customers'         => (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn(),
    'Points in circulation' => (int) $pdo->query('SELECT COALESCE(SUM(points), 0) FROM users')->fetchColumn(),
    'Unread messages'   => (int) $pdo->query('SELECT COUNT(*) FROM messages')->fetchColumn(),
];
$low = $pdo->query(
    "SELECT name, pack, stock, low_stock_at FROM menu_items
     WHERE is_active = 1 AND stock <= low_stock_at ORDER BY stock, name"
)->fetchAll();
$recent = $pdo->query('SELECT order_no, customer_name, total, points_earned, status, created_at FROM orders ORDER BY id DESC LIMIT 8')->fetchAll();

admin_header('Dashboard', 'index');
?>
    <div class="adm-cards">
      <?php foreach ($stats as $label => $value): ?>
      <div class="adm-card"><span><?= e($label) ?></span><strong><?= e($value) ?></strong></div>
      <?php endforeach; ?>
    </div>
    <?php if ($low): ?>
    <div class="adm-warn">
      <strong>Low stock warning (<?= count($low) ?>)</strong>
      <ul>
        <?php foreach ($low as $i): ?>
        <li><?= e($i['name']) ?><?= $i['pack'] !== 'none' ? ' (' . e($i['pack']) . ')' : '' ?> —
            <?= (int) $i['stock'] === 0 ? '<b>out of stock</b>' : (int) $i['stock'] . ' left' ?></li>
        <?php endforeach; ?>
      </ul>
      <a href="inventory.php">Manage inventory</a>
    </div>
    <?php endif; ?>
    <h2>Latest orders</h2>
    <table class="adm-table">
      <tr><th>Order</th><th>Customer</th><th>Total</th><th>Points</th><th>Status</th><th>Placed</th></tr>
      <?php foreach ($recent as $o): ?>
      <tr><td><?= e($o['order_no']) ?></td><td><?= e($o['customer_name']) ?></td><td><?= money($o['total']) ?></td>
          <td><?= (int) $o['points_earned'] ?></td><td><span class="badge badge--<?= e($o['status']) ?>"><?= e(status_label($o['status'])) ?></span></td><td><?= e($o['created_at']) ?></td></tr>
      <?php endforeach; ?>
      <?php if (!$recent): ?><tr><td colspan="6">No orders yet.</td></tr><?php endif; ?>
    </table>
<?php admin_footer(); ?>

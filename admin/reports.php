<?php
require __DIR__ . '/_layout.php';
$pdo = db();

// Cancelled orders are not counted as sales.
$daily = $pdo->query(
    "SELECT DATE(created_at) AS d, COUNT(*) AS orders, SUM(total) AS sales
     FROM orders WHERE status <> 'cancelled' AND created_at >= (CURDATE() - INTERVAL 29 DAY)
     GROUP BY DATE(created_at) ORDER BY d DESC"
)->fetchAll();
$monthly = $pdo->query(
    "SELECT DATE_FORMAT(created_at, '%Y-%m') AS m, COUNT(*) AS orders, SUM(total) AS sales
     FROM orders WHERE status <> 'cancelled' AND created_at >= (DATE_FORMAT(CURDATE(), '%Y-%m-01') - INTERVAL 11 MONTH)
     GROUP BY m ORDER BY m DESC"
)->fetchAll();
$top = $pdo->query(
    "SELECT oi.item_name, SUM(oi.qty) AS qty, SUM(oi.line_total) AS sales
     FROM order_items oi JOIN orders o ON o.id = oi.order_id
     WHERE o.status <> 'cancelled' AND o.created_at >= (DATE_FORMAT(CURDATE(), '%Y-%m-01'))
     GROUP BY oi.item_name ORDER BY qty DESC LIMIT 5"
)->fetchAll();

$today     = date('Y-m-d');
$thisMonth = date('Y-m');
$todayRow  = ['orders' => 0, 'sales' => 0];
foreach ($daily as $r) { if ($r['d'] === $today) { $todayRow = $r; } }
$monthRow  = ['orders' => 0, 'sales' => 0];
foreach ($monthly as $r) { if ($r['m'] === $thisMonth) { $monthRow = $r; } }
$maxDay = 1;
foreach ($daily as $r) { $maxDay = max($maxDay, (int) $r['sales']); }

admin_header('Sales reports', 'reports');
?>
    <div class="adm-cards">
      <div class="adm-card"><span>Sales today</span><strong><?= money($todayRow['sales']) ?></strong></div>
      <div class="adm-card"><span>Orders today</span><strong><?= (int) $todayRow['orders'] ?></strong></div>
      <div class="adm-card"><span>Sales this month</span><strong><?= money($monthRow['sales']) ?></strong></div>
      <div class="adm-card"><span>Orders this month</span><strong><?= (int) $monthRow['orders'] ?></strong></div>
    </div>

    <h2>Daily sales (last 30 days)</h2>
    <table class="adm-table">
      <tr><th>Date</th><th>Orders</th><th>Sales</th><th></th></tr>
      <?php foreach ($daily as $r): ?>
      <tr>
        <td><?= e(date('D, M j, Y', strtotime($r['d']))) ?></td>
        <td><?= (int) $r['orders'] ?></td>
        <td><?= money($r['sales']) ?></td>
        <td class="adm-barcell"><span class="adm-bar2" style="width: <?= max(2, (int) round(100 * (int) $r['sales'] / $maxDay)) ?>%"></span></td>
      </tr>
      <?php endforeach; ?>
      <?php if (!$daily): ?><tr><td colspan="4">No sales in the last 30 days.</td></tr><?php endif; ?>
    </table>

    <h2>Monthly sales (last 12 months)</h2>
    <table class="adm-table">
      <tr><th>Month</th><th>Orders</th><th>Sales</th></tr>
      <?php foreach ($monthly as $r): ?>
      <tr><td><?= e(date('F Y', strtotime($r['m'] . '-01'))) ?></td><td><?= (int) $r['orders'] ?></td><td><?= money($r['sales']) ?></td></tr>
      <?php endforeach; ?>
      <?php if (!$monthly): ?><tr><td colspan="3">No sales yet.</td></tr><?php endif; ?>
    </table>

    <h2>Best sellers this month</h2>
    <table class="adm-table">
      <tr><th>Item</th><th>Qty sold</th><th>Sales</th></tr>
      <?php foreach ($top as $r): ?>
      <tr><td><?= e($r['item_name']) ?></td><td><?= (int) $r['qty'] ?></td><td><?= money($r['sales']) ?></td></tr>
      <?php endforeach; ?>
      <?php if (!$top): ?><tr><td colspan="3">No sales this month.</td></tr><?php endif; ?>
    </table>
<?php admin_footer(); ?>

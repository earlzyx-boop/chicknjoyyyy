<?php
require __DIR__ . '/includes/bootstrap.php';
$user = require_login('orders.php');

$stmt = db()->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC LIMIT 50');
$stmt->execute([$user['id']]);
$orders = $stmt->fetchAll();

$itemStmt = db()->prepare('SELECT item_name, detail, qty, line_total FROM order_items WHERE order_id = ? ORDER BY id');

$page = ['title' => "Chick n' Joy | My Orders", 'desc' => 'Your Chick n’ Joy orders.', 'css' => ['animations.css'], 'js' => ['nav.js', 'motion.js', 'order-status.js']];
$steps = ['pending', 'preparing', 'out_for_delivery', 'delivered'];
require __DIR__ . '/includes/header.php';
?>

  <main>
    <section class="cartpage">
      <div class="cartpage__box">
        <h1 class="cartpage__title">My orders</h1>
        <div class="pointsbar">
          <div><span>Loyalty points balance</span><strong><?= (int) $user['points'] ?></strong></div>
          <a class="btn btn--red" href="rewards.php">See rewards</a>
        </div>

        <?php if (!$orders): ?>
        <div class="cartpage__empty">
          <p>You have no orders yet.</p>
          <a class="btn btn--red" href="menu.php">Browse the menu</a>
        </div>
        <?php endif; ?>

        <?php foreach ($orders as $o): ?>
        <article class="orderbox" data-order-id="<?= (int) $o['id'] ?>">
          <header class="orderbox__head">
            <strong><?= e($o['order_no']) ?></strong>
            <span class="status status--<?= e($o['status']) ?>" data-status-badge><?= e(status_label($o['status'])) ?></span>
            <span><?= e(date('M j, Y g:i A', strtotime($o['created_at']))) ?></span>
          </header>
          <?php $at = array_search($o['status'], $steps, true); ?>
          <ol class="tracker<?= $o['status'] === 'cancelled' ? ' tracker--cancelled' : '' ?>" data-tracker>
            <?php foreach ($steps as $i => $st): ?>
            <li data-step="<?= e($st) ?>" class="<?= $at !== false && $i <= $at ? 'is-done' : '' ?>"><?= e(status_label($st)) ?></li>
            <?php endforeach; ?>
          </ol>
          <ul class="orderbox__items">
            <?php $itemStmt->execute([$o['id']]); foreach ($itemStmt->fetchAll() as $it): ?>
            <li><?= (int) $it['qty'] ?> × <?= e($it['item_name']) ?><?= $it['detail'] !== '' ? ' <small>(' . e($it['detail']) . ')</small>' : '' ?> <span><?= money($it['line_total']) ?></span></li>
            <?php endforeach; ?>
          </ul>
          <footer class="orderbox__foot">
            <span>Total <strong><?= money($o['total']) ?></strong></span>
            <span>Points earned <strong><?= (int) $o['points_earned'] ?></strong></span>
          </footer>
        </article>
        <?php endforeach; ?>
      </div>
    </section>
  </main>

<?php require __DIR__ . '/includes/footer.php'; ?>

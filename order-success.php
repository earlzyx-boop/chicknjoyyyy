<?php
require __DIR__ . '/includes/bootstrap.php';

$orderId = (int) ($_SESSION['last_order_id'] ?? 0);
$order   = null;
if ($orderId > 0) {
    $stmt = db()->prepare('SELECT * FROM orders WHERE id = ?');
    $stmt->execute([$orderId]);
    $order = $stmt->fetch() ?: null;
}
if (!$order) {
    redirect('menu.php');
}
$user = current_user();

$page = ['title' => "Chick n' Joy | Thank You", 'desc' => 'Your order has been placed.', 'css' => ['animations.css'], 'js' => ['nav.js', 'motion.js']];
require __DIR__ . '/includes/header.php';
?>

  <main>
    <section class="cartpage">
      <div class="cartpage__box cartpage__box--center">
        <h1 class="cartpage__title">Thank you!</h1>
        <h2 class="cartpage__done">Order placed!</h2>
        <p>Your order number is<br><strong><?= e($order['order_no']) ?></strong></p>
       <?php if ((int) $order['discount'] > 0): ?>
        <p>Reward discount: <strong>−<?= money($order['discount']) ?></strong></p>
        <?php endif; ?>
        <p>Total: <strong><?= money($order['total']) ?></strong> (<?= e($order['payment_method']) ?>)<br>
           We will contact you at <?= e($order['phone']) ?> to confirm.</p>

        <?php if ($order['user_id'] !== null && $user && (int) $user['id'] === (int) $order['user_id']): ?>
        <p>You earned <strong><?= (int) $order['points_earned'] ?> <?= (int) $order['points_earned'] === 1 ? 'point' : 'points' ?></strong>!<br>
           Your balance: <strong><?= (int) $user['points'] ?> points</strong></p>
        <?php elseif ($order['user_id'] === null): ?>
        <p>Want rewards? <a href="signup.php">Sign up</a> and earn 1 point for every ₱<?= PESOS_PER_POINT ?> you spend.</p>
        <?php endif; ?>

        <div class="cartpage__actions cartpage__actions--center">
          <a class="cartpage__btn cartpage__btn--main" href="menu.php">Back to menu</a>
          <?php if ($user): ?><a class="cartpage__btn cartpage__btn--ghost" href="orders.php">My orders</a><?php endif; ?>
        </div>
      </div>
    </section>
  </main>

<?php require __DIR__ . '/includes/footer.php'; ?>

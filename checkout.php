<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);
require __DIR__ . '/includes/bootstrap.php';

$lines = cart_lines();
if (!$lines) {
    flash('error', 'Your cart is empty.');
    redirect('menu.php');
}
$total  = cart_total($lines);
$user   = current_user();
$points = points_for_total($total);
$codes = [];
if ($user) {
    $stmt = db()->prepare(
        "SELECT r.code, w.name FROM redemptions r JOIN rewards w ON w.id = r.reward_id
         WHERE r.user_id = ? AND r.status = 'unused' ORDER BY r.id"
    );
    $stmt->execute([$user['id']]);
    $codes = $stmt->fetchAll();
}
$chosenCode = '';
$form  = ['name' => $user ? explode('@', $user['email'])[0] : '', 'phone' => '', 'address' => '', 'notes' => ''];
$error = '';

if (is_post()) {
    if (!csrf_ok()) {
        redirect('checkout.php');
    }
    foreach ($form as $k => $_) {
        $form[$k] = trim((string) ($_POST[$k] ?? ''));
    }
    $payment = (string) ($_POST['pay'] ?? 'Cash on delivery');
    $chosenCode = trim((string) ($_POST['reward_code'] ?? ''));

    if ($form['name'] === '' || $form['address'] === '') {
        $error = 'Please type your name and delivery address.';
    } elseif (strlen(preg_replace('/\D/', '', $form['phone'])) < 7) {
        $error = 'Please type a valid phone number.';
    } elseif ($payment !== 'Cash on delivery') {
        $error = 'Unsupported payment method.';
    } elseif (mb_strlen($form['name']) > 100 || mb_strlen($form['phone']) > 30 || mb_strlen($form['address']) > 255 || mb_strlen($form['notes']) > 500) {
        $error = 'One of your answers is too long.';
    } else {
          $result = place_order($user, $lines, $total, $form, $payment, $chosenCode);
        if (is_string($result)) {
            $error = $result;
        } else {
            cart_clear();
            $_SESSION['last_order_id'] = $result['id'];
            redirect('order-success.php');
        }
    }
}

$page = ['title' => "Chick n' Joy | Check Out", 'desc' => 'Place your Chick n’ Joy order.', 'css' => ['animations.css'], 'js' => ['nav.js', 'motion.js']];
require __DIR__ . '/includes/header.php';
?>

  <main>
    <section class="cartpage">
      <div class="cartpage__box">
        <h1 class="cartpage__title">Check out</h1>
        <p class="cartpage__sub"><?= cart_count() ?> <?= cart_count() === 1 ? 'item' : 'items' ?> · <?= money($total) ?></p>

        <ul class="cartpage__list cartpage__list--compact">
          <?php foreach ($lines as $l): ?>
          <li class="cartpage__item cartpage__item--compact">
            <div class="cartpage__info">
              <p class="cartpage__name"><?= (int) $l['qty'] ?> × <?= e($l['name']) ?></p>
              <?php if ($l['detail'] !== ''): ?><p class="cartpage__detail"><?= e($l['detail']) ?></p><?php endif; ?>
            </div>
            <p class="cartpage__price"><?= money($l['line']) ?></p>
          </li>
          <?php endforeach; ?>
        </ul>

        <form class="checkout-form" method="post" action="checkout.php" novalidate>
          <?= csrf_field() ?>
          <label>Full name<input type="text" name="name" value="<?= e($form['name']) ?>" autocomplete="name" required></label>
          <label>Phone number<input type="tel" name="phone" value="<?= e($form['phone']) ?>" autocomplete="tel" inputmode="tel" required></label>
          <label>Delivery address<textarea name="address" autocomplete="street-address" required><?= e($form['address']) ?></textarea></label>
          <div><span style="font-size:13px;font-weight:600;">Payment</span>
            <div class="pay-options" style="margin-top:6px;">
              <label class="pay-option"><input type="radio" name="pay" value="Cash on delivery" checked><span>Cash on delivery</span></label>
            </div>
          </div>
          <?php if ($codes): ?>
          <label>Reward code (optional)
            <select name="reward_code">
              <option value="">— Don't use a reward —</option>
              <?php foreach ($codes as $c): ?>
              <option value="<?= e($c['code']) ?>"<?= $chosenCode === $c['code'] ? ' selected' : '' ?>><?= e($c['code']) ?> — <?= e($c['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </label>
          <p class="cartpage__sub" style="margin:0;font-size:13px;">The reward takes one matching item off your total when you place the order. Points are earned on what you pay.</p>
          <?php endif; ?>
          <label>Notes (optional)<textarea name="notes" placeholder="Extra sauce, no spice..."><?= e($form['notes']) ?></textarea></label>
          <p class="checkout-error" role="alert"><?= e($error) ?></p>

          <div class="cartpage__total"><span>Total</span><strong><?= money($total) ?></strong></div>
          <p class="cartpage__points">
            <?php if ($user): ?>
              You will earn <strong><?= $points ?> <?= $points === 1 ? 'point' : 'points' ?></strong> with this order.
            <?php else: ?>
              <a href="login.php?next=checkout.php">Log in</a> to earn <?= $points ?> <?= $points === 1 ? 'point' : 'points' ?> with this order.
            <?php endif; ?>
          </p>
          <div class="cartpage__actions">
            <a class="cartpage__btn cartpage__btn--ghost" href="cart.php">&#8249; Back to cart</a>
            <button type="submit" class="cartpage__btn cartpage__btn--main">Place Order</button>
          </div>
        </form>
      </div>
    </section>
  </main>

<?php require __DIR__ . '/includes/footer.php'; ?>

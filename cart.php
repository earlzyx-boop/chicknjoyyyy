<?php
require __DIR__ . '/includes/bootstrap.php';

$lines  = cart_lines();
$total  = cart_total($lines);
$user   = current_user();
$points = points_for_total($total);

$page = ['title' => "Chick n' Joy | Your Cart", 'desc' => 'Review your Chick n’ Joy order.', 'css' => ['animations.css'], 'js' => ['nav.js', 'motion.js']];
require __DIR__ . '/includes/header.php';
?>

  <main>
    <section class="cartpage">
      <div class="cartpage__box">
        <h1 class="cartpage__title">Shopping cart</h1>

        <?php if (!$lines): ?>
        <div class="cartpage__empty">
          <p>Your cart is empty.<br>Pick something tasty from the menu!</p>
          <a class="btn btn--red" href="menu.php">Browse the menu</a>
        </div>
        <?php else: ?>
        <p class="cartpage__sub">You have <?= cart_count() ?> <?= cart_count() === 1 ? 'item' : 'items' ?> in your cart</p>

        <ul class="cartpage__list">
          <?php foreach ($lines as $l): ?>
          <li class="cartpage__item">
            <?php if ($l['image']): ?><img class="cartpage__img" src="<?= e($l['image']) ?>" alt=""><?php else: ?><span class="cartpage__img"></span><?php endif; ?>
            <div class="cartpage__info">
              <p class="cartpage__name"><?= e($l['name']) ?></p>
              <?php if ($l['detail'] !== ''): ?><p class="cartpage__detail"><?= e($l['detail']) ?></p><?php endif; ?>
              <p class="cartpage__unit"><?= money($l['unit']) ?> each</p>
            </div>
            <form method="post" action="cart_action.php" class="cartpage__qty">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="update">
              <input type="hidden" name="return" value="cart.php">
              <input type="hidden" name="index" value="<?= (int) $l['index'] ?>">
              <label class="sr-only" for="qty-<?= (int) $l['index'] ?>">Quantity</label>
              <input id="qty-<?= (int) $l['index'] ?>" type="number" name="qty" value="<?= (int) $l['qty'] ?>" min="1" max="99">
              <button type="submit" class="cartpage__btn">Update</button>
            </form>
            <p class="cartpage__price"><?= money($l['line']) ?></p>
            <form method="post" action="cart_action.php">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="remove">
              <input type="hidden" name="return" value="cart.php">
              <input type="hidden" name="index" value="<?= (int) $l['index'] ?>">
              <button type="submit" class="cartpage__remove">Remove</button>
            </form>
          </li>
          <?php endforeach; ?>
        </ul>

        <div class="cartpage__foot">
          <div class="cartpage__total"><span>Subtotal</span><strong><?= money($total) ?></strong></div>
          <p class="cartpage__points">
            <?php if ($user): ?>
              You will earn <strong><?= $points ?> <?= $points === 1 ? 'point' : 'points' ?></strong> with this order (1 point for every ₱<?= PESOS_PER_POINT ?>).
            <?php else: ?>
              <a href="login.php?next=cart.php">Log in</a> to earn <strong><?= $points ?> <?= $points === 1 ? 'point' : 'points' ?></strong> with this order (1 point for every ₱<?= PESOS_PER_POINT ?>).
            <?php endif; ?>
          </p>
          <div class="cartpage__actions">
            <a class="cartpage__btn cartpage__btn--ghost" href="menu.php">&#8249; Continue shopping</a>
            <form method="post" action="cart_action.php">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="clear">
              <input type="hidden" name="return" value="cart.php">
              <button type="submit" class="cartpage__btn cartpage__btn--ghost">Empty cart</button>
            </form>
            <a class="cartpage__btn cartpage__btn--main" href="checkout.php">Check Out</a>
          </div>
        </div>
        <?php endif; ?>
      </div>
    </section>
  </main>

<?php require __DIR__ . '/includes/footer.php'; ?>

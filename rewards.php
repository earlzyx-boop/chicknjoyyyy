<?php
require __DIR__ . '/includes/bootstrap.php';

if (is_post()) {
    $user = require_login('rewards.php');
    if (csrf_ok()) {
        $result = redeem_reward((int) $user['id'], (int) ($_POST['reward_id'] ?? 0));
        if (is_string($result)) {
            flash('error', $result);
        } else {
           flash('success', $result['name'] . ' redeemed! Your code is ' . $result['code'] . '. Add the item to your cart, then pick this code at checkout to get it free.');
        }
    }
    redirect('rewards.php');
}

$user    = current_user();
$points  = $user ? (int) $user['points'] : 0;
$rewards = db()->query('SELECT id, name, points_cost FROM rewards WHERE is_active = 1 ORDER BY sort_order, id')->fetchAll();

$artFor = [
    'Whole Pack'       => ['reward__art--sun',   'assets/menu/classic-1.png',        'Whole pack of popcorn chicken'],
    'Half Pack'        => ['reward__art--ember', 'assets/menu/classic-1.png',        'Half pack of popcorn chicken'],
    'Rice Meal'        => ['',                   'assets/menu/spin/rice-1-group.png', 'Rice meal with crispy chicken'],
    'Chicken Dip'      => ['',                   'assets/rewards/dip.png',            'Cup of chicken dip'],
    'Add-Ons & Drinks' => ['',                   'assets/menu/spin/addon-2-group.png', 'Add-ons and drinks'],
];

$codes  = [];
$ledger = [];
if ($user) {
    $stmt = db()->prepare(
        'SELECT r.code, r.points_spent, r.status, w.name FROM redemptions r JOIN rewards w ON w.id = r.reward_id
         WHERE r.user_id = ? ORDER BY r.id DESC LIMIT 10'
    );
    $stmt->execute([$user['id']]);
    $codes = $stmt->fetchAll();
    $stmt = db()->prepare('SELECT note, change_amount, balance_after, created_at FROM points_ledger WHERE user_id = ? ORDER BY id DESC LIMIT 15');
    $stmt->execute([$user['id']]);
    $ledger = $stmt->fetchAll();
}

$page = ['title' => 'Chick n\' Joy | Rewards', 'desc' => 'Check your Chick n\' Joy points and redeem them for delicious rewards.', 'css' => ['rewards.css', 'modal.css', 'animations.css'], 'body_class' => '', 'js' => ['nav.js', 'motion.js']];
require __DIR__ . '/includes/header.php';
?>

  <main>

    <section class="rewards" id="rewards-page">
      <img class="rewards__mascot" src="assets/rewards/mascot.png" alt="Chick n' Joy rooster mascot wearing sunglasses">

      <div class="points-card">
        <img class="points-card__coin" src="assets/rewards/coin-dollar.svg" alt="" aria-hidden="true">
        <h1 class="points-card__title">Your Points!</h1>
        <p class="points-card__value" id="points-value" aria-live="polite"><?= $points ?></p>
        <p class="points-card__note">Earn 1 point for every ₱<?= PESOS_PER_POINT ?> you spend. Keep enjoying our chicken!</p>
      </div>

      <div class="catalog__tab">
        <img src="assets/rewards/gift.svg" alt="" aria-hidden="true">
        <h2>Rewards Catalog</h2>
      </div>
      <p class="catalog__lead">Redeem your points for delicious awards!</p>

      <div class="catalog">
        <ul class="catalog__grid">
<?php foreach ($rewards as $r):
    $art = $artFor[$r['name']] ?? ['', 'assets/rewards/dip.png', $r['name']];
    $short = $points < (int) $r['points_cost'];
?>
          <li class="reward<?= $short ? ' is-short' : '' ?>">
            <span class="reward__art<?= $art[0] !== '' ? ' ' . e($art[0]) : '' ?>">
              <img src="<?= e($art[1]) ?>" alt="<?= e($art[2]) ?>">
            </span>
            <h3 class="reward__name"><?= e($r['name']) ?></h3>
            <p class="reward__cost"><img src="assets/rewards/coin-star.svg" alt="" aria-hidden="true"><?= (int) $r['points_cost'] ?> pts.</p>
            <form method="post" action="rewards.php" onsubmit="return confirm('Redeem <?= e(addslashes($r['name'])) ?> for <?= (int) $r['points_cost'] ?> points?');">
              <?= csrf_field() ?>
              <input type="hidden" name="reward_id" value="<?= (int) $r['id'] ?>">
              <button type="submit" class="reward__btn">Redeem</button>
            </form>
          </li>
<?php endforeach; ?>
        </ul>
      </div>
    </section>

    <section class="cartpage cartpage--rewards">
      <div class="cartpage__box">
        <?php if (!$user): ?>
        <p class="cartpage__sub"><a href="login.php?next=rewards.php">Log in</a> or <a href="signup.php">sign up</a> to see your points and redeem rewards.</p>
        <?php else: ?>
        <h2 class="cartpage__title cartpage__title--small">Your reward codes</h2>
        <?php if (!$codes): ?>
        <p class="cartpage__sub">No rewards redeemed yet.</p>
        <?php else: ?>
        <ul class="orderbox__items">
          <?php foreach ($codes as $c): ?>
          <li><strong><?= e($c['code']) ?></strong> — <?= e($c['name']) ?> <small>(<?= e($c['status']) ?>)</small> <span><?= (int) $c['points_spent'] ?> pts</span></li>
          <?php endforeach; ?>
        </ul>
        <?php endif; ?>

        <h2 class="cartpage__title cartpage__title--small">Points activity</h2>
        <?php if (!$ledger): ?>
        <p class="cartpage__sub">No activity yet. Place an order to earn points!</p>
        <?php else: ?>
        <ul class="orderbox__items">
          <?php foreach ($ledger as $row): ?>
          <li><?= e($row['note']) ?> <small>(<?= e(date('M j, g:i A', strtotime($row['created_at']))) ?>)</small>
              <span><?= (int) $row['change_amount'] > 0 ? '+' : '' ?><?= (int) $row['change_amount'] ?> → <?= (int) $row['balance_after'] ?></span></li>
          <?php endforeach; ?>
        </ul>
        <?php endif; ?>
        <?php endif; ?>
      </div>
    </section>

  </main>

<?php require __DIR__ . '/includes/footer.php'; ?>

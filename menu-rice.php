<?php
require __DIR__ . '/includes/bootstrap.php';
$page = ['title' => 'Chick n\' Joy | Menu - Rice Meals', 'desc' => 'Chick n\' Joy rice meals with your choice of chicken flavor, add-ons and drinks.', 'css' => ['menu.css', 'animations.css'], 'body_class' => 'yellow-page rice-page', 'nav' => 'menu', 'js' => ['nav.js', 'reviews.js', 'motion.js', 'rewards-coin.js', 'popup.js', 'spin.js']];
require __DIR__ . '/includes/header.php';
?>

  <main>

    <div class="menu-top">
    <section class="menu-header">
      <div class="menu-yellow-box"></div>
      <h1 class="menu-title">Boneless Chicken</h1>

      <h2 class="flavor-heading classic-heading">Classic Flavors</h2>
      <?php render_price_table('classic', 'classic-table'); ?>

      <img class="boneless-top" src="assets/menu/boneless-top.png" alt="Box of boneless chicken">
      <img class="boneless-left" src="assets/menu/boneless-left.png" alt="Box of boneless chicken">

      <h2 class="flavor-heading special-heading">Special Flavors</h2>
      <?php render_price_table('special', 'special-table'); ?>
    </section>
    </div>

    <section class="sides-band">
      <div class="sides-inner">
        <h2 class="sides-title">SIDES</h2>

        <?php render_sides_table('extra', 'Extras', 'extras-table'); ?>

        <?php render_sides_table('drink', 'Drinks', 'drinks-table'); ?>
      </div>
    </section>

    <div class="tab-line" id="menu-tabs">
      <div class="tab-bar">
        <ul class="tab-list">
          <li class="tab"><a href="menu.php#menu-tabs">Classic Flavor</a></li>
          <li class="tab"><a href="menu-special.php#menu-tabs">Special Flavor</a></li>
          <li class="tab active"><a href="menu-rice.php#menu-tabs">Rice Meals</a>
          </li>
          <li class="tab"><a href="menu-sauces.php#menu-tabs">Sauces</a></li>
          <li class="tab"><a href="menu-extras.php#menu-tabs">Extras &amp; Drinks</a></li>
        </ul>
      </div>
    </div>

    <section class="rice-grid">
<?php render_rice_cards(); ?>
    </section>

    <?php render_cart_modal(); ?>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>

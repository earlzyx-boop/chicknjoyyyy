<?php
/** Helpers that build the menu pages from the menu_items table. */

function menu_items($category, $pack = null)
{
    $sql  = 'SELECT * FROM menu_items WHERE category = ? AND is_active = 1';
    $args = [$category];
    if ($pack !== null) {
        $sql   .= ' AND pack = ?';
        $args[] = $pack;
    }
    $stmt = db()->prepare($sql . ' ORDER BY sort_order, id');
    $stmt->execute($args);
    return $stmt->fetchAll();
}

/** Small POST form with the CSRF token that adds one item to the cart and returns to this page. */
function add_to_cart_form($itemId, $label = 'Add To Cart')
{
    return '<form method="post" action="cart_action.php" class="add-form">'
        . csrf_field()
        . '<input type="hidden" name="action" value="add">'
        . '<input type="hidden" name="return" value="' . e(safe_next(basename($_SERVER['SCRIPT_NAME']), 'menu.php')) . '">'
        . '<input type="hidden" name="item_id" value="' . (int) $itemId . '">'
        . '<input type="hidden" name="qty" value="1">'
        . '<button type="submit" class="add-to-cart">' . e($label) . '</button>'
        . '</form>';
}

/** Rows of the Half/Whole price table (classic or special flavors). */
function render_price_table($category, $class)
{
    $rows = [];
    foreach (menu_items($category) as $item) {
        $rows[$item['name']][$item['pack']] = (int) $item['price'];
    }
    echo '<table class="price-table ' . e($class) . '">' . "\n";
    echo '  <tr><th class="name-col" scope="col"></th><th class="half-col" scope="col">Half Pack</th><th scope="col">Whole Pack</th></tr>' . "\n";
    foreach ($rows as $name => $packs) {
        echo '  <tr><td>' . e($name) . '</td>'
            . '<td class="price half-price">' . money($packs['half'] ?? 0) . '</td>'
            . '<td class="price whole-price">' . money($packs['whole'] ?? 0) . '</td></tr>' . "\n";
    }
    echo '</table>' . "\n";
}

/** The small Extras / Drinks price tables. */
function render_sides_table($category, $heading, $class)
{
    echo '<table class="sides-table ' . e($class) . '">' . "\n";
    echo '  <tr><th class="name-col name-head" scope="col">' . e($heading) . '</th><th class="price-col price-head" scope="col">Price</th></tr>' . "\n";
    foreach (menu_items($category) as $item) {
        echo '  <tr><td>' . e($item['name']) . '</td><td class="price">' . money($item['price']) . '</td></tr>' . "\n";
    }
    echo '</table>' . "\n";
}

/** Cards for the classic / special chicken pages. */
function render_chicken_cards($category, $pack)
{
    foreach (menu_items($category, $pack) as $item) {
        ?>
        <div class="menu-card">
          <div class="menu-card-image half-circle">
            <img src="<?= e($item['image']) ?>" alt="<?= e($item['name']) ?>">
            <span class="smoke" aria-hidden="true"><i></i><i></i><i></i></span>
            <p class="menu-card-price"><?= money($item['price']) ?></p>
          </div>
          <div class="menu-card-info">
            <p class="menu-card-name"><?= e($item['name']) ?></p>
            <?= add_to_cart_form($item['id']) ?>
          </div>
        </div>
        <?php
    }
}

function render_rice_cards()
{
    foreach (menu_items('rice') as $item) {
        ?>
      <div class="rice-card">
        <span class="spin-art"><img class="spin-group" src="<?= e($item['art']) ?>-group.png" alt="<?= e($item['name']) ?> rice meal" style="transform-origin: <?= e($item['art_origin']) ?>;"><img class="spin-star" src="<?= e($item['art']) ?>-star.png" alt="" aria-hidden="true"></span>
        <span class="smoke" aria-hidden="true"><i></i><i></i><i></i></span>
        <div class="rice-info">
          <p class="rice-name"><?= name_html($item['display_name'] ?: $item['name']) ?></p>
          <?= basket_button($item, 'rice') ?>
        </div>
      </div>
        <?php
    }
}

/** The basket icon that opens the add-to-cart popup (js/popup.js). Works as a link without JavaScript. */
function basket_button($item, $kind)
{
    $isExtra = ($kind === 'extra');
    return '<a href="menu-' . ($isExtra ? 'extras' : 'rice') . '.php" class="basket-button' . ($isExtra ? ' yellow' : '') . '"'
        . ' data-popup="' . e($kind) . '"'
        . ' data-id="' . (int) $item['id'] . '"'
        . ' data-name="' . e($item['name']) . '"'
        . ' data-desc="' . e($item['description']) . '"'
        . ' data-img="' . e($item['popup_image']) . '"'
        . ' data-price="' . ($isExtra ? e(money($item['price'])) : (int) $item['price']) . '"'
        . ($isExtra ? ' data-star="' . e($item['star_pos']) . '"' : '')
        . '><img src="assets/menu/basket.png" alt="Add to cart"></a>';
}

function render_extras_row($category)
{
    foreach (menu_items($category) as $item) {
        $isAddon = ($category === 'extra');
        ?>
        <div class="extras-card">
          <?php if ($item['art']): ?>
          <span class="spin-art"><img class="spin-group" src="<?= e($item['art']) ?>-group.png" alt="<?= e($item['name']) ?>" style="transform-origin: <?= e($item['art_origin']) ?>;"></span>
          <?php else: ?>
          <img src="<?= e($item['image']) ?>" alt="<?= e($item['name']) ?>">
          <?php endif; ?>
          <span class="price-star price-star--<?= $isAddon ? 'addon' : 'drink' ?>"><?= money($item['price']) ?></span>
          <div class="rice-info">
            <p class="rice-name"><?= name_html($item['display_name'] ?: $item['name']) ?></p>
            <?= basket_button($item, 'extra') ?>
          </div>
        </div>
        <?php
    }
}

function render_sauce_cards()
{
    foreach (menu_items('sauce') as $item) {
        ?>
      <div class="sauce-card">
        <img src="<?= e($item['image']) ?>" alt="<?= e($item['description']) ?>">
        <div class="sauce-info">
          <p class="sauce-name"><?= e($item['name']) ?></p>
          <p class="sauce-price"><?= money($item['price']) ?></p>
          <?php if ((int) $item['stock'] > 0): ?>
          <?= add_to_cart_form($item['id']) ?>
          <?php else: ?>
          <button type="button" class="add-to-cart add-to-cart--soldout" disabled>Sold out</button>
          <?php endif; ?>
        </div>
      </div>
        <?php
    }
}

/**
 * The add-to-cart popup. js/popup.js fills it in; its form posts to cart_action.php.
 * The option pills come from the menu_options table (name + price).
 */
function render_cart_modal()
{
    $groups = ['pieces' => 'Select Chicken Pieces', 'addon' => 'Select Add-Ons', 'drink' => 'Select Drinks'];
    $byKind = ['pieces' => [], 'addon' => [], 'drink' => []];
    foreach (db()->query('SELECT name, kind, price FROM menu_options ORDER BY id')->fetchAll() as $o) {
        $byKind[$o['kind']][] = $o;
    }
    ?>
    <form id="cart-form" method="post" action="cart_action.php">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="add">
      <input type="hidden" name="return" value="<?= e(safe_next(basename($_SERVER['SCRIPT_NAME']), 'menu.php')) ?>">
      <input type="hidden" name="item_id" id="form-item-id" value="">
      <input type="hidden" name="qty" id="form-qty" value="1">
    </form>

    <div class="modal" id="cart-modal" hidden>
      <div class="modal__backdrop" data-close></div>

      <div class="modal__box" role="dialog" aria-modal="true" aria-labelledby="modal-name" tabindex="-1">
        <div class="modal__frame"></div>

        <div class="modal__left">
          <div class="modal__photo">
            <img id="modal-img" src="" alt="">
            <span class="modal__price" id="modal-price" hidden></span>
          </div>
          <h2 class="modal__name" id="modal-name">Name</h2>
          <p class="modal__desc" id="modal-desc"></p>

          <div class="modal__qty">
            <button type="button" class="qty-btn" data-qty="1" aria-label="More">+</button>
            <span class="qty-number" id="modal-qty">0</span>
            <button type="button" class="qty-btn" data-qty="-1" aria-label="Less">&minus;</button>
          </div>
          <p class="modal__total" id="modal-total" aria-live="polite"></p>
          <button type="submit" form="cart-form" class="modal__add" id="modal-add">Add To Cart</button>
        </div>

        <div class="modal__right" id="modal-options">
          <?php foreach ($groups as $kind => $title): ?>
          <h3><?= e($title) ?></h3>
          <div class="modal__pills" data-pick="<?= $kind === 'pieces' ? 'one' : 'many' ?>">
            <?php foreach ($byKind[$kind] as $o): ?>
            <button type="button" class="modal-pill" data-option="<?= e($o['name']) ?>" data-price="<?= (int) $o['price'] ?>"><?= e($o['name']) ?></button>
            <?php endforeach; ?>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
    <?php
}

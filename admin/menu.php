<?php
require __DIR__ . '/_layout.php';
$pdo = db();

if (is_post()) {
    if (csrf_ok()) {
        $id     = (int) ($_POST['id'] ?? 0);
        $price  = (int) ($_POST['price'] ?? -1);
        $active = !empty($_POST['is_active']) ? 1 : 0;
        if ($price < 0 || $price > 100000) {
            flash('error', 'Please enter a price between 0 and 100000.');
        } else {
            $pdo->prepare('UPDATE menu_items SET price = ?, is_active = ? WHERE id = ?')->execute([$price, $active, $id]);
            flash('success', 'Menu item updated. The menu pages and new orders use the new price right away.');
        }
    }
    redirect('menu.php');
}

$items = $pdo->query('SELECT id, category, name, pack, price, is_active FROM menu_items ORDER BY FIELD(category, "classic","special","rice","extra","drink","sauce"), sort_order, pack')->fetchAll();

admin_header('Menu & prices', 'menu');
?>
    <table class="adm-table">
      <tr><th>Category</th><th>Item</th><th>Pack</th><th>Price (₱)</th><th>On menu</th><th></th></tr>
      <?php foreach ($items as $i): ?>
      <tr>
        <td><?= e($i['category']) ?></td>
        <td><?= e($i['name']) ?></td>
        <td><?= $i['pack'] === 'none' ? '—' : e($i['pack']) ?></td>
        <td><input type="number" name="price" form="row-<?= (int) $i['id'] ?>" value="<?= (int) $i['price'] ?>" min="0" max="100000"></td>
        <td><input type="checkbox" name="is_active" form="row-<?= (int) $i['id'] ?>" value="1"<?= $i['is_active'] ? ' checked' : '' ?>></td>
        <td>
          <form id="row-<?= (int) $i['id'] ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) $i['id'] ?>">
            <button type="submit">Save</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </table>
<?php admin_footer(); ?>

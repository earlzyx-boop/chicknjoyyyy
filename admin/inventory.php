<?php
require __DIR__ . '/_layout.php';
$pdo = db();

if (is_post()) {
    if (csrf_ok()) {
        $id    = (int) ($_POST['id'] ?? 0);
        $stock = (int) ($_POST['stock'] ?? -1);
        $low   = (int) ($_POST['low_stock_at'] ?? -1);
        if ($stock < 0 || $stock > 100000 || $low < 0 || $low > 100000) {
            flash('error', 'Please enter whole numbers between 0 and 100000.');
        } else {
            $pdo->prepare('UPDATE menu_items SET stock = ?, low_stock_at = ? WHERE id = ?')->execute([$stock, $low, $id]);
            flash('success', 'Inventory updated.');
        }
    }
    redirect('inventory.php');
}

$items = $pdo->query(
    "SELECT id, category, name, pack, stock, low_stock_at, is_active FROM menu_items WHERE 1
     ORDER BY (stock = 0) DESC, (stock <= low_stock_at) DESC, FIELD(category, 'classic','special','rice','extra','drink','sauce'), sort_order, pack"
)->fetchAll();

admin_header('Inventory', 'inventory');
?>
    <p class="adm-note">Stock goes down when an order is placed and comes back if the order is cancelled. Items at or below their warning level are flagged.</p>
    <table class="adm-table">
      <tr><th>Category</th><th>Item</th><th>Pack</th><th>Status</th><th>In stock</th><th>Warn at</th><th></th></tr>
      <?php foreach ($items as $i): ?>
      <?php $state = (int) $i['stock'] === 0 ? 'out' : ((int) $i['stock'] <= (int) $i['low_stock_at'] ? 'low' : 'ok'); ?>
      <tr>
        <td><?= e($i['category']) ?></td>
        <td><?= e($i['name']) ?><?= $i['is_active'] ? '' : ' <small>(hidden from menu)</small>' ?></td>
        <td><?= $i['pack'] === 'none' ? '—' : e($i['pack']) ?></td>
        <td><span class="badge badge--stock-<?= $state ?>"><?= ['out' => 'Out of stock', 'low' => 'Low stock', 'ok' => 'OK'][$state] ?></span></td>
        <td><input type="number" name="stock" form="inv-<?= (int) $i['id'] ?>" value="<?= (int) $i['stock'] ?>" min="0" max="100000"></td>
        <td><input type="number" name="low_stock_at" form="inv-<?= (int) $i['id'] ?>" value="<?= (int) $i['low_stock_at'] ?>" min="0" max="100000"></td>
        <td>
          <form id="inv-<?= (int) $i['id'] ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) $i['id'] ?>">
            <button type="submit">Save</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </table>
<?php admin_footer(); ?>

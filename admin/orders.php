<?php
require __DIR__ . '/_layout.php';
$pdo = db();

if (is_post()) {
    if (csrf_ok()) {
        $error = set_order_status((int) ($_POST['order_id'] ?? 0), (string) ($_POST['status'] ?? ''));
        flash($error ? 'error' : 'success', $error ?: 'Order updated.');
    }
    redirect('orders.php');
}

$orders = $pdo->query(
    'SELECT o.*, u.email FROM orders o LEFT JOIN users u ON u.id = o.user_id ORDER BY o.id DESC LIMIT 100'
)->fetchAll();
$itemStmt = $pdo->prepare('SELECT item_name, detail, qty FROM order_items WHERE order_id = ? ORDER BY id');

admin_header('Orders', 'orders');
?>
    <p class="adm-note">Cancelling an order takes back the points it earned.</p>
    <table class="adm-table">
      <tr><th>Order</th><th>Customer</th><th>Items</th><th>Total</th><th>Points</th><th>Status</th></tr>
      <?php foreach ($orders as $o): ?>
      <tr>
        <td><strong><?= e($o['order_no']) ?></strong><br><small><?= e($o['created_at']) ?></small></td>
        <td><?= e($o['customer_name']) ?><br><small><?= e($o['phone']) ?><br><?= e($o['address']) ?>
            <?= $o['notes'] !== '' ? '<br>Note: ' . e($o['notes']) : '' ?>
            <br><?= $o['email'] ? 'Account: ' . e($o['email']) : 'Guest' ?></small></td>
        <td><?php $itemStmt->execute([$o['id']]); foreach ($itemStmt->fetchAll() as $it): ?>
            <?= (int) $it['qty'] ?> × <?= e($it['item_name']) ?><?= $it['detail'] !== '' ? ' <small>(' . e($it['detail']) . ')</small>' : '' ?><br>
            <?php endforeach; ?></td>
        <td><?= money($o['total']) ?></td>
        <td><?= (int) $o['points_earned'] ?></td>
        <td>
          <?php if ($o['status'] === 'cancelled'): ?>
          <span class="badge badge--cancelled">Cancelled</span>
          <?php else: ?>
          <form method="post" class="adm-inline">
            <?= csrf_field() ?>
            <input type="hidden" name="order_id" value="<?= (int) $o['id'] ?>">
            <select name="status">
              <?php foreach (ORDER_STATUSES as $s): ?>
              <option value="<?= e($s) ?>"<?= $s === $o['status'] ? ' selected' : '' ?>><?= e(status_label($s)) ?></option>
              <?php endforeach; ?>
            </select>
            <button type="submit">Save</button>
          </form>
          <span class="badge badge--<?= e($o['status']) ?>"><?= e(status_label($o['status'])) ?></span>
          <?php endif; ?>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if (!$orders): ?><tr><td colspan="6">No orders yet.</td></tr><?php endif; ?>
    </table>
<?php admin_footer(); ?>

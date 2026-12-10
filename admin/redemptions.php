
<?php
require __DIR__ . '/_layout.php';
$pdo = db();

if (is_post()) {
    if (csrf_ok()) {
        $code = strtoupper(trim((string) ($_POST['code'] ?? '')));
        $stmt = $pdo->prepare("UPDATE redemptions SET status = 'used' WHERE code = ? AND status = 'unused'");
        $stmt->execute([$code]);
        if ($stmt->rowCount() > 0) {
            flash('success', 'Code ' . $code . ' marked as used. Give the customer their reward.');
        } else {
            flash('error', 'Code not found, or it was already used.');
        }
    }
    redirect('redemptions.php');
}

$rows = $pdo->query(
    'SELECT r.code, r.status, r.points_spent, r.created_at, w.name AS reward, u.email
     FROM redemptions r
     JOIN rewards w ON w.id = r.reward_id
     JOIN users u ON u.id = r.user_id
     ORDER BY r.id DESC LIMIT 100'
)->fetchAll();

admin_header('Reward codes', 'redemptions');
?>
    <form method="post" class="adm-inline" style="margin-bottom:20px;">
      <?= csrf_field() ?>
      <input type="text" name="code" placeholder="RWD-XXXXXXXX" required style="padding:8px;width:220px;">
      <button type="submit">Mark code as used</button>
    </form>

    <table class="adm-table">
      <tr><th>Code</th><th>Reward</th><th>Customer</th><th>Points</th><th>Status</th><th>Date</th></tr>
      <?php foreach ($rows as $r): ?>
      <tr>
        <td><strong><?= e($r['code']) ?></strong></td>
        <td><?= e($r['reward']) ?></td>
        <td><?= e($r['email']) ?></td>
        <td><?= (int) $r['points_spent'] ?></td>
        <td><?= e($r['status']) ?></td>
        <td><?= e($r['created_at']) ?></td>
      </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?><tr><td colspan="6">No rewards redeemed yet.</td></tr><?php endif; ?>
    </table>
<?php admin_footer(); ?>
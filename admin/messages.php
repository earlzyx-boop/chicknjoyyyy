<?php
require __DIR__ . '/_layout.php';
$pdo = db();

if (is_post()) {
    if (csrf_ok()) {
        $pdo->prepare('DELETE FROM messages WHERE id = ?')->execute([(int) ($_POST['id'] ?? 0)]);
        flash('success', 'Message deleted.');
    }
    redirect('messages.php');
}

$messages = $pdo->query('SELECT * FROM messages ORDER BY id DESC LIMIT 200')->fetchAll();

admin_header('Messages', 'messages');
?>
    <table class="adm-table">
      <tr><th>Date</th><th>From</th><th>Message</th><th></th></tr>
      <?php foreach ($messages as $m): ?>
      <tr>
        <td><?= e($m['created_at']) ?></td>
        <td><?= e($m['name']) ?><br><small><a href="mailto:<?= e($m['email']) ?>"><?= e($m['email']) ?></a><br><?= e($m['address']) ?></small></td>
        <td><?= nl2br(e($m['message'])) ?></td>
        <td><form method="post" onsubmit="return confirm('Delete this message?');"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $m['id'] ?>"><button type="submit">Delete</button></form></td>
      </tr>
      <?php endforeach; ?>
      <?php if (!$messages): ?><tr><td colspan="4">No messages yet.</td></tr><?php endif; ?>
    </table>
<?php admin_footer(); ?>

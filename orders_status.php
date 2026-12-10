<?php
// JSON feed used by js/order-status.js to refresh status badges without a page reload.
require __DIR__ . '/includes/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$user = current_user();
if ($user === null) {
    http_response_code(401);
    echo json_encode(['error' => 'login']);
    exit;
}
$stmt = db()->prepare('SELECT id, status FROM orders WHERE user_id = ? ORDER BY id DESC LIMIT 50');
$stmt->execute([$user['id']]);
$out = [];
foreach ($stmt->fetchAll() as $o) {
    $out[] = ['id' => (int) $o['id'], 'status' => $o['status'], 'label' => status_label($o['status'])];
}
echo json_encode(['points' => (int) $user['points'], 'orders' => $out]);

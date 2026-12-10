<?php

function reward_effect($rewardName, array $lines)
{
    if ($rewardName === 'Chicken Dip') {
        return ['discount' => 0, 'free_line' => 'Chicken Dip (reward)'];
    }
    $best = null;
    foreach ($lines as $l) {
        $value     = null;
        $isChicken = in_array($l['category'], ['classic', 'special'], true);
        if ($rewardName === 'Whole Pack' && $isChicken && $l['pack'] === 'whole') {
            $value = $l['unit'];
        } elseif ($rewardName === 'Half Pack' && $isChicken && $l['pack'] === 'half') {
            $value = $l['unit'];
        } elseif ($rewardName === 'Rice Meal' && $l['category'] === 'rice') {
            $value = $l['base'];
        } elseif ($rewardName === 'Add-Ons & Drinks') {
            if (in_array($l['category'], ['extra', 'drink'], true)) {
                $value = $l['unit'];
            }
            foreach (($l['extras'] ?? []) as $extraPrice) {
                if ($value === null || $extraPrice < $value) {
                    $value = $extraPrice;
                }
            }
        }
        if ($value !== null && ($best === null || $value < $best)) {
            $best = $value;
        }
    }
    return $best === null ? null : ['discount' => (int) $best, 'free_line' => null];
}

// Customer-facing wording for each stored status (shown to customers and admins alike).
const ORDER_STATUS_LABELS = [
    'pending'          => 'Pending',
    'preparing'        => 'Preparing',
    'out_for_delivery' => 'Out for Delivery',
    'delivered'        => 'Delivered',
    'cancelled'        => 'Cancelled',
];

function status_label($status)
{
    return ORDER_STATUS_LABELS[$status] ?? ucfirst(str_replace('_', ' ', (string) $status));
}

function place_order($user, array $lines, $subtotal, array $form, $payment, $rewardCode = '')
{
    $pdo     = db();
    $userId  = $user ? (int) $user['id'] : null;
    $balance = null;

    $pdo->beginTransaction();
    try {
        $discount     = 0;
        $freeLine     = null;
        $redemptionId = null;

        if ($rewardCode !== '') {
            if ($userId === null) {
                $pdo->rollBack();
                return 'Please log in to use a reward code.';
            }
            $stmt = $pdo->prepare(
                'SELECT r.id, r.status, w.name FROM redemptions r JOIN rewards w ON w.id = r.reward_id
                 WHERE r.code = ? AND r.user_id = ? FOR UPDATE'
            );
            $stmt->execute([$rewardCode, $userId]);
            $red = $stmt->fetch();
            if (!$red || $red['status'] !== 'unused') {
                $pdo->rollBack();
                return 'That reward code is not valid or was already used.';
            }
            $effect = reward_effect($red['name'], $lines);
            if ($effect === null) {
                $pdo->rollBack();
                return 'Your cart has no item that "' . $red['name'] . '" covers. Add one to your cart first.';
            }
            $discount     = min((int) $effect['discount'], (int) $subtotal);
            $freeLine     = $effect['free_line'];
            $redemptionId = (int) $red['id'];
        }

        $total  = (int) $subtotal - $discount;
        $earned = $userId !== null ? points_for_total($total) : 0;

        $pdo->prepare(
            'INSERT INTO orders (order_no, user_id, customer_name, phone, address, payment_method, notes, total, discount, points_earned)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        )->execute(['TMP' . bin2hex(random_bytes(6)), $userId, $form['name'], $form['phone'], $form['address'], $payment, $form['notes'], $total, $discount, $earned]);
        $orderId = (int) $pdo->lastInsertId();
        $orderNo = 'CNJ-' . str_pad((string) $orderId, 6, '0', STR_PAD_LEFT);
        $pdo->prepare('UPDATE orders SET order_no = ? WHERE id = ?')->execute([$orderNo, $orderId]);

        $ins = $pdo->prepare(
            'INSERT INTO order_items (order_id, item_id, item_name, detail, unit_price, qty, line_total) VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $take = $pdo->prepare('UPDATE menu_items SET stock = stock - ? WHERE id = ? AND stock >= ?');
        foreach ($lines as $l) {
            $qty = (int) $l['qty'];
            $take->execute([$qty, (int) $l['item_id'], $qty]);
            if ($take->rowCount() !== 1) {
                $pdo->rollBack();
                return 'Sorry, there is not enough stock of ' . $l['name'] . ' for that quantity. Please lower it or try another item.';
            }
            $ins->execute([$orderId, (int) $l['item_id'], $l['name'], $l['detail'], $l['unit'], $qty, $l['line']]);
        }
        if ($freeLine !== null) {
            $ins->execute([$orderId, null, $freeLine, '', 0, 1, 0]);
        }

        if ($redemptionId !== null) {
            $pdo->prepare("UPDATE redemptions SET status = 'used', order_id = ?, used_at = NOW() WHERE id = ?")
                ->execute([$orderId, $redemptionId]);
        }

        if ($userId !== null) {
            if ($earned > 0) {
                $pdo->prepare('UPDATE users SET points = points + ? WHERE id = ?')->execute([$earned, $userId]);
            }
            $stmt = $pdo->prepare('SELECT points FROM users WHERE id = ?');
            $stmt->execute([$userId]);
            $balance = (int) $stmt->fetchColumn();
            if ($earned > 0) {
                $pdo->prepare(
                    "INSERT INTO points_ledger (user_id, order_id, change_amount, balance_after, reason, note)
                     VALUES (?, ?, ?, ?, 'order', ?)"
                )->execute([$userId, $orderId, $earned, $balance, 'Order ' . $orderNo]);
            }
        }
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
    return ['id' => $orderId, 'order_no' => $orderNo, 'total' => $total, 'discount' => $discount, 'points_earned' => $earned, 'balance' => $balance];
}


function redeem_reward($userId, $rewardId)
{
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare('SELECT id, name, points_cost FROM rewards WHERE id = ? AND is_active = 1');
        $stmt->execute([(int) $rewardId]);
        $reward = $stmt->fetch();
        if (!$reward) {
            $pdo->rollBack();
            return 'That reward does not exist.';
        }
        $stmt = $pdo->prepare('SELECT points FROM users WHERE id = ? FOR UPDATE');
        $stmt->execute([$userId]);
        $points = (int) $stmt->fetchColumn();
        $cost   = (int) $reward['points_cost'];
        if ($points < $cost) {
            $pdo->rollBack();
            return 'You need ' . ($cost - $points) . ' more points to redeem ' . $reward['name'] . '.';
        }
        $balance = $points - $cost;
        $code    = 'RWD-' . strtoupper(bin2hex(random_bytes(4)));
        $pdo->prepare('UPDATE users SET points = ? WHERE id = ?')->execute([$balance, $userId]);
        $pdo->prepare('INSERT INTO redemptions (user_id, reward_id, points_spent, code) VALUES (?, ?, ?, ?)')
            ->execute([$userId, $reward['id'], $cost, $code]);
        $pdo->prepare(
            "INSERT INTO points_ledger (user_id, change_amount, balance_after, reason, note) VALUES (?, ?, ?, 'redeem', ?)"
        )->execute([$userId, -$cost, $balance, 'Redeemed ' . $reward['name'] . ' (' . $code . ')']);
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
    return ['code' => $code, 'balance' => $balance, 'name' => $reward['name']];
}

const ORDER_STATUSES = ['pending', 'preparing', 'out_for_delivery', 'delivered', 'cancelled'];


function set_order_status($orderId, $status)
{
    if (!in_array($status, ORDER_STATUSES, true)) {
        return 'Unknown status.';
    }
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare('SELECT id, order_no, user_id, points_earned, status FROM orders WHERE id = ? FOR UPDATE');
        $stmt->execute([(int) $orderId]);
        $order = $stmt->fetch();
        if (!$order) {
            $pdo->rollBack();
            return 'Order not found.';
        }
        if ($order['status'] === 'cancelled') {
            $pdo->rollBack();
            return 'A cancelled order cannot be changed.';
        }
        if ($status === 'cancelled' && $order['user_id'] !== null && (int) $order['points_earned'] > 0) {
            $stmt = $pdo->prepare('SELECT points FROM users WHERE id = ? FOR UPDATE');
            $stmt->execute([$order['user_id']]);
            $points  = (int) $stmt->fetchColumn();
            $deduct  = min($points, (int) $order['points_earned']);
            $balance = $points - $deduct;
            $pdo->prepare('UPDATE users SET points = ? WHERE id = ?')->execute([$balance, $order['user_id']]);
            if ($deduct > 0) {
                $pdo->prepare(
                    "INSERT INTO points_ledger (user_id, order_id, change_amount, balance_after, reason, note)
                     VALUES (?, ?, ?, ?, 'adjust', ?)"
                )->execute([$order['user_id'], $order['id'], -$deduct, $balance, 'Order ' . $order['order_no'] . ' cancelled']);
            }
        }
        if ($status === 'cancelled') {
            $pdo->prepare(
                'UPDATE menu_items m JOIN (SELECT item_id, SUM(qty) AS q FROM order_items WHERE order_id = ? AND item_id IS NOT NULL GROUP BY item_id) t
                 ON t.item_id = m.id SET m.stock = m.stock + t.q'
            )->execute([$order['id']]);
        }
        $pdo->prepare('UPDATE orders SET status = ? WHERE id = ?')->execute([$status, $order['id']]);
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
    return null;
}

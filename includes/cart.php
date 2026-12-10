<?php

function cart_raw()
{
    return $_SESSION['cart'] ?? [];
}

function cart_count()
{
    $n = 0;
    foreach (cart_raw() as $line) {
        $n += (int) $line['qty'];
    }
    return $n;
}

function cart_clear()
{
    unset($_SESSION['cart']);
}


function cart_add($itemId, $qty, array $options)
{
    $qty = (int) $qty;
    if ($qty < 1 || $qty > 99) {
        return 'Please choose a quantity from 1 to 99.';
    }
    $stmt = db()->prepare('SELECT id, category, stock FROM menu_items WHERE id = ? AND is_active = 1');
    $stmt->execute([(int) $itemId]);
    $item = $stmt->fetch();
    if (!$item) {
        return 'Sorry, that item is not available.';
    }
    if ((int) $item['stock'] < 1) {
        return 'Sorry, that item is sold out right now.';
    }

    $clean = [];
    if ($item['category'] === 'rice') {
        $clean = normalize_options($options);
        if ($clean === null) {
            return 'Please choose a valid combination of pieces, add-ons and drinks.';
        }
    }

    $lines = cart_raw();
    foreach ($lines as $i => $line) {
        if ((int) $line['item_id'] === (int) $item['id'] && $line['options'] === $clean) {
            $lines[$i]['qty'] = min(99, (int) $line['qty'] + $qty);
            $_SESSION['cart'] = $lines;
            return null;
        }
    }
    $lines[] = ['item_id' => (int) $item['id'], 'options' => $clean, 'qty' => $qty];
    $_SESSION['cart'] = $lines;
    return null;
}


function normalize_options(array $options)
{
    $known = [];
    foreach (db()->query('SELECT name, kind FROM menu_options')->fetchAll() as $row) {
        $known[$row['name']] = $row['kind'];
    }
    $by = ['pieces' => [], 'addon' => [], 'drink' => []];
    foreach (array_unique(array_map('strval', $options)) as $name) {
        if (!isset($known[$name])) {
            return null;
        }
        $by[$known[$name]][] = $name;
    }
    if (count($by['pieces']) > 1) {
        return null;
    }
    if (count($by['pieces']) === 0) {
        $by['pieces'][] = '2 pcs';
    }
    sort($by['addon']);
    sort($by['drink']);
    return array_merge($by['pieces'], $by['addon'], $by['drink']);
}

function cart_set_qty($index, $qty)
{
    $lines = cart_raw();
    if (!isset($lines[$index])) {
        return;
    }
    $qty = (int) $qty;
    if ($qty < 1) {
        unset($lines[$index]);
    } else {
        $lines[$index]['qty'] = min(99, $qty);
    }
    $_SESSION['cart'] = array_values($lines);
}

function cart_remove($index)
{
    cart_set_qty($index, 0);
}


function cart_lines()
{
    $pdo = db();
    $optionPrice = [];
    $optionKind  = [];
    foreach ($pdo->query('SELECT name, kind, price FROM menu_options')->fetchAll() as $row) {
        $optionPrice[$row['name']] = (int) $row['price'];
        $optionKind[$row['name']]  = $row['kind'];
    }
    $stmt = $pdo->prepare(
        'SELECT id, category, name, pack, price, image, popup_image FROM menu_items WHERE id = ? AND is_active = 1'
    );

    $out  = [];
    $kept = [];
    foreach (cart_raw() as $line) {
        $stmt->execute([(int) $line['item_id']]);
        $item = $stmt->fetch();
        if (!$item) {
            continue;
        }
        $unit = (int) $item['price'];
        $extras = [];
        foreach ($line['options'] as $opt) {
            $unit += $optionPrice[$opt] ?? 0;
            if (($optionKind[$opt] ?? '') !== 'pieces') {
                $extras[] = $optionPrice[$opt] ?? 0;
            }
        }
        if ($item['category'] === 'classic' || $item['category'] === 'special') {
            $detail = $item['pack'] === 'whole' ? 'Whole Pack' : 'Half Pack';
        } else {
            $detail = implode(' · ', $line['options']);
        }
        $qty    = (int) $line['qty'];
        $kept[] = $line;
        $out[]  = [
            'index'  => count($out),
            'item_id' => (int) $item['id'],
            'name'   => $item['name'],
            'detail' => $detail,
            'unit'   => $unit,
            'qty'    => $qty,
            'line'   => $unit * $qty,
            'image'  => $item['popup_image'] ?: $item['image'],
            'category' => $item['category'],
            'pack'     => $item['pack'],
            'base'     => (int) $item['price'],
           'extras'   => $extras,
        ];
    }
    $_SESSION['cart'] = $kept;
    return $out;
}

function cart_total(array $lines)
{
    $total = 0;
    foreach ($lines as $l) {
        $total += $l['line'];
    }
    return $total;
}

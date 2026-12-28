<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/schema_guard.php';

$cats = [
    ['Speakers', 'speakers', 1],
    ['Earbuds & Headphones', 'earbuds-headphones', 2],
    ['Microphones', 'microphones', 3],
    ['Power Banks', 'power-banks', 4],
    ['Chargers & Cables', 'chargers-cables', 5],
    ['Desk & Smart Lifestyle', 'desk-smart-lifestyle', 6],
];

$productMap = [
    'portable-wireless-speaker-flagship' => 'speakers',
    'compact-tabletop-speaker' => 'speakers',
    'pocket-clip-speaker' => 'speakers',
    'portable-party-speaker' => 'speakers',
    'desktop-soundbar' => 'speakers',
    'wireless-noise-cancelling-earbuds' => 'earbuds-headphones',
    'everyday-open-fit-earbuds' => 'earbuds-headphones',
    'over-ear-wireless-headphones' => 'earbuds-headphones',
    'wired-studio-earphones' => 'earbuds-headphones',
    'clip-on-wireless-microphone' => 'microphones',
    'magnetic-wireless-power-bank' => 'power-banks',
    'high-capacity-portable-power-bank' => 'power-banks',
    'multi-device-charging-dock' => 'power-banks',
    'fast-gan-wall-charger' => 'chargers-cables',
    'car-fast-charger' => 'chargers-cables',
    'braided-fast-charging-cables' => 'chargers-cables',
    'wireless-charging-pad' => 'chargers-cables',
    'ambient-desk-lamp' => 'desk-smart-lifestyle',
    'smart-item-tracker' => 'desk-smart-lifestyle',
    'smart-home-audio-controller' => 'desk-smart-lifestyle',
    'smart-wi-fi-plug' => 'desk-smart-lifestyle',
    'portable-mini-fan' => 'desk-smart-lifestyle',
    'digital-desk-clock' => 'desk-smart-lifestyle',
    'laptop-phone-stand' => 'desk-smart-lifestyle',
];

$db = new Database();
$conn = $db->getConnection();
if (!$conn) {
    fwrite(STDERR, "DB connection failed\n");
    exit(1);
}

$conn->beginTransaction();
try {
    $find = $conn->prepare('SELECT id FROM categories WHERE slug = :s LIMIT 1');
    $ins = $conn->prepare('INSERT INTO categories (name, slug, description, sort_order, status) VALUES (:n, :s, :d, :o, \'active\')');
    $upd = $conn->prepare('UPDATE categories SET name = :n, description = :d, sort_order = :o, status = \'active\' WHERE id = :id');

    $ids = [];
    foreach ($cats as $c) {
        [$name, $slug, $order] = $c;
        $find->execute([':s' => $slug]);
        $id = $find->fetchColumn();
        $desc = $name . ' by Acoustic Audio';
        if ($id) {
            $upd->execute([':n' => $name, ':d' => $desc, ':o' => $order, ':id' => (int)$id]);
            $ids[$slug] = (int)$id;
        } else {
            $ins->execute([':n' => $name, ':s' => $slug, ':d' => $desc, ':o' => $order]);
            $ids[$slug] = (int)$conn->lastInsertId();
        }
    }

    $conn->exec("UPDATE categories SET status = 'inactive' WHERE slug IN ('sutis-audio', 'acoustic-audio', 'power-charging')");

    $mapProd = $conn->prepare('UPDATE products SET category_id = :cid WHERE slug = :slug');
    $mapSub = $conn->prepare('UPDATE subcategories SET category_id = :cid, status = \'active\' WHERE slug = :slug');
    foreach ($productMap as $slug => $catSlug) {
        $cid = $ids[$catSlug];
        $mapProd->execute([':cid' => $cid, ':slug' => $slug]);
        $mapSub->execute([':cid' => $cid, ':slug' => $slug]);
    }

    $keep = implode(',', array_map('intval', array_values($ids)));
    $conn->exec("UPDATE categories SET status = 'inactive' WHERE status = 'active' AND id NOT IN ({$keep})");

    $conn->prepare(
        "INSERT INTO site_settings (setting_key, value) VALUES ('catalog_taxonomy_sutis_v2', '1')
         ON DUPLICATE KEY UPDATE value = '1'"
    )->execute();

    $conn->commit();

    if (function_exists('ezymart_cache_delete')) {
        ezymart_cache_delete('categories_active', 'subcategories_active');
    }

    echo "Expanded to 6 categories.\n";
} catch (Throwable $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    fwrite(STDERR, $e->getMessage() . "\n");
    exit(1);
}

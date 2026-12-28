<?php
/**
 * One-shot: replace cinnamon taxonomy with Acoustic Audio catalog.
 * Run: php scripts/migrate_sutis_audio_catalog.php
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/schema_guard.php';

$taxonomy = [
    [
        'name' => 'Acoustic Audio',
        'slug' => 'acoustic-audio',
        'sort_order' => 1,
        'items' => [
            'Portable Wireless Speaker (Flagship)',
            'Compact Tabletop Speaker',
            'Pocket Clip Speaker',
            'Portable Party Speaker',
            'Desktop Soundbar',
            'Wireless Noise-Cancelling Earbuds',
            'Everyday Open-Fit Earbuds',
            'Over-Ear Wireless Headphones',
            'Wired Studio Earphones',
            'Clip-On Wireless Microphone',
        ],
    ],
    [
        'name' => 'Power & Charging',
        'slug' => 'power-charging',
        'sort_order' => 2,
        'items' => [
            'Fast GaN Wall Charger',
            'Magnetic Wireless Power Bank',
            'High-Capacity Portable Power Bank',
            'Multi-Device Charging Dock',
            'Car Fast Charger',
            'Braided Fast-Charging Cables',
            'Wireless Charging Pad',
        ],
    ],
    [
        'name' => 'Desk & Smart Lifestyle',
        'slug' => 'desk-smart-lifestyle',
        'sort_order' => 3,
        'items' => [
            'Ambient Desk Lamp',
            'Smart Item Tracker',
            'Smart Home Audio Controller',
            'Smart Wi-Fi Plug',
            'Portable Mini Fan',
            'Digital Desk Clock',
            'Laptop & Phone Stand',
        ],
    ],
];

function acoustic_slug(string $name): string
{
    $slug = strtolower(trim($name));
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    return trim($slug, '-') ?: 'item';
}

$db = new Database();
$conn = $db->getConnection();
if (!$conn) {
    fwrite(STDERR, "DB connection failed\n");
    exit(1);
}

try {
    $flag = $conn->prepare("SELECT value FROM site_settings WHERE setting_key = 'catalog_taxonomy_sutis_v1' LIMIT 1");
    $flag->execute();
    if ($flag->fetchColumn() === '1') {
        echo "Already applied (catalog_taxonomy_sutis_v1).\n";
        exit(0);
    }
} catch (Throwable $e) {
    // continue
}

$conn->beginTransaction();
try {
    $conn->exec("UPDATE categories SET status = 'inactive'");
    $conn->exec("UPDATE subcategories SET status = 'inactive'");
    $conn->exec("UPDATE products SET status = 'inactive'");

    $findCat = $conn->prepare("SELECT id FROM categories WHERE slug = :slug LIMIT 1");
    $insCat = $conn->prepare("INSERT INTO categories (name, slug, description, sort_order, status) VALUES (:name, :slug, :description, :sort, 'active')");
    $updCat = $conn->prepare("UPDATE categories SET name = :name, description = :description, sort_order = :sort, status = 'active' WHERE id = :id");

    $findSub = $conn->prepare("SELECT id FROM subcategories WHERE slug = :slug LIMIT 1");
    $insSub = $conn->prepare("INSERT INTO subcategories (category_id, name, slug, sort_order, status) VALUES (:cid, :name, :slug, :sort, 'active')");
    $updSub = $conn->prepare("UPDATE subcategories SET category_id = :cid, name = :name, sort_order = :sort, status = 'active' WHERE id = :id");

    $findProd = $conn->prepare("SELECT id FROM products WHERE slug = :slug LIMIT 1");
    $insProd = $conn->prepare(
        "INSERT INTO products (category_id, subcategory_id, name, slug, description, price, original_price, stock, author, status, approval_status, featured, sort_order, made_in_sri_lanka, export_ready, quality_verified, min_order_qty)
         VALUES (:cid, :sid, :name, :slug, :description, :price, :original_price, :stock, 'Acoustic Audio', 'active', 'approved', 0, :sort, 0, 1, 1, 1)"
    );
    $updProd = $conn->prepare(
        "UPDATE products SET category_id = :cid, subcategory_id = :sid, name = :name, description = :description, status = 'active', approval_status = 'approved', author = 'Acoustic Audio', sort_order = :sort, made_in_sri_lanka = 0 WHERE id = :id"
    );

    $basePrices = [
        'acoustic-audio' => 8990,
        'power-charging' => 3990,
        'desk-smart-lifestyle' => 3490,
    ];

    foreach ($taxonomy as $cat) {
        $findCat->execute([':slug' => $cat['slug']]);
        $catId = $findCat->fetchColumn();
        $desc = $cat['name'] . ' by Acoustic Audio';
        if ($catId) {
            $catId = (int)$catId;
            $updCat->execute([':name' => $cat['name'], ':description' => $desc, ':sort' => $cat['sort_order'], ':id' => $catId]);
        } else {
            $insCat->execute([':name' => $cat['name'], ':slug' => $cat['slug'], ':description' => $desc, ':sort' => $cat['sort_order']]);
            $catId = (int)$conn->lastInsertId();
        }

        $sort = 1;
        $base = $basePrices[$cat['slug']] ?? 4990;
        foreach ($cat['items'] as $itemName) {
            $subSlug = acoustic_slug($itemName);
            $findSub->execute([':slug' => $subSlug]);
            $subId = $findSub->fetchColumn();
            if ($subId) {
                $subId = (int)$subId;
                $updSub->execute([':cid' => $catId, ':name' => $itemName, ':sort' => $sort, ':id' => $subId]);
            } else {
                $insSub->execute([':cid' => $catId, ':name' => $itemName, ':slug' => $subSlug, ':sort' => $sort]);
                $subId = (int)$conn->lastInsertId();
            }

            $prodSlug = $subSlug;
            $price = $base + ($sort * 500);
            $orig = (int)round($price * 1.18);
            $prodDesc = $itemName . ' from the Acoustic Audio collection.';
            $findProd->execute([':slug' => $prodSlug]);
            $prodId = $findProd->fetchColumn();
            if ($prodId) {
                $updProd->execute([
                    ':cid' => $catId,
                    ':sid' => $subId,
                    ':name' => $itemName,
                    ':description' => $prodDesc,
                    ':sort' => $sort,
                    ':id' => (int)$prodId,
                ]);
            } else {
                $insProd->execute([
                    ':cid' => $catId,
                    ':sid' => $subId,
                    ':name' => $itemName,
                    ':slug' => $prodSlug,
                    ':description' => $prodDesc,
                    ':price' => $price,
                    ':original_price' => $orig,
                    ':stock' => 50,
                    ':sort' => $sort,
                ]);
            }
            $sort++;
        }
    }

    $conn->prepare(
        "INSERT INTO site_settings (setting_key, value) VALUES ('store_tagline', 'Acoustic Audio')
         ON DUPLICATE KEY UPDATE value = 'Acoustic Audio'"
    )->execute();

    $conn->prepare(
        "INSERT INTO site_settings (setting_key, value) VALUES ('catalog_taxonomy_sutis_v1', '1')
         ON DUPLICATE KEY UPDATE value = '1'"
    )->execute();

    $conn->commit();

    if (function_exists('ezymart_cache_delete')) {
        ezymart_cache_delete('categories_active');
        ezymart_cache_delete('subcategories_active');
    }

    echo "Acoustic Audio catalog applied.\n";
} catch (Throwable $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    fwrite(STDERR, 'Migration failed: ' . $e->getMessage() . "\n");
    exit(1);
}

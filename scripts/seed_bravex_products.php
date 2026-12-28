<?php
/**
 * BraveX Innovations — Seed Audio, Power & Charging, and Desk & Smart Lifestyle
 * categories, download product images, and insert all 24 products into bravex_db.
 *
 * Run via browser: http://localhost/BraveXInnovations.com/scripts/seed_bravex_products.php
 * Or CLI:          D:\Chandila\XAMP\php\php.exe scripts\seed_bravex_products.php
 */

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';

header('Content-Type: text/plain; charset=utf-8');

$conn = Database::getInstance();
if (!$conn) {
    exit("ERROR: Could not connect to bravex_db. Check config/database.php and make sure MySQL is running.\n");
}

$uploadDir = __DIR__ . '/../assets/uploads/products/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

function slugify_name(string $text): string {
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim($text, '-');
}

function download_product_image(string $url, string $destPath): bool {
    if (file_exists($destPath) && filesize($destPath) > 5000) {
        return true;
    }
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT => 20,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_USERAGENT => 'Mozilla/5.0 (compatible; BraveXSeeder/1.0)',
        ]);
        $data = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($code === 200 && $data && strlen($data) > 5000) {
            return (bool)file_put_contents($destPath, $data);
        }
    }
    $ctx = stream_context_create([
        'http' => ['timeout' => 20, 'header' => "User-Agent: Mozilla/5.0\r\n"],
        'ssl' => ['verify_peer' => false, 'verify_peer_name' => false],
    ]);
    $data = @file_get_contents($url, false, $ctx);
    if ($data && strlen($data) > 5000) {
        return (bool)file_put_contents($destPath, $data);
    }
    return false;
}

$catalog = [
    'Audio' => [
        ['name' => 'Portable Wireless Speaker (Flagship)', 'price' => 24500, 'orig' => 28900, 'img' => 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=800&q=80'],
        ['name' => 'Compact Tabletop Speaker',             'price' => 14900, 'orig' => 17500, 'img' => 'https://images.unsplash.com/photo-1589003077984-894e133dabab?w=800&q=80'],
        ['name' => 'Pocket Clip Speaker',                  'price' => 6900,  'orig' => 8500,  'img' => 'https://images.unsplash.com/photo-1545454675-3531b543be5d?w=800&q=80'],
        ['name' => 'Portable Party Speaker',               'price' => 38500, 'orig' => 44000, 'img' => 'https://images.unsplash.com/photo-1558089687-f282ffcbc126?w=800&q=80'],
        ['name' => 'Desktop Soundbar',                     'price' => 18500, 'orig' => 21900, 'img' => 'https://images.unsplash.com/photo-1545454675-3531b543be5d?w=800&q=80'],
        ['name' => 'Wireless Noise-Cancelling Earbuds',    'price' => 19500, 'orig' => 23000, 'img' => 'https://images.unsplash.com/photo-1590658268037-6bf12165a8df?w=800&q=80'],
        ['name' => 'Everyday Open-Fit Earbuds',            'price' => 11900, 'orig' => 14500, 'img' => 'https://images.unsplash.com/photo-1606220588913-b3aacb4d2f46?w=800&q=80'],
        ['name' => 'Over-Ear Wireless Headphones',         'price' => 22900, 'orig' => 26900, 'img' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=800&q=80'],
        ['name' => 'Wired Studio Earphones',               'price' => 5900,  'orig' => 7500,  'img' => 'https://images.unsplash.com/photo-1583394838336-acd977736f90?w=800&q=80'],
        ['name' => 'Clip-On Wireless Microphone',          'price' => 9800,  'orig' => 12000, 'img' => 'https://images.unsplash.com/photo-1590602847861-f357a9332bbc?w=800&q=80'],
    ],
    'Power & Charging' => [
        ['name' => 'Fast GaN Wall Charger',                'price' => 8900,  'orig' => 10500, 'img' => 'https://images.unsplash.com/photo-1583863788434-e58a36330cf0?w=800&q=80'],
        ['name' => 'Magnetic Wireless Power Bank',         'price' => 11500, 'orig' => 13900, 'img' => 'https://images.unsplash.com/photo-1609091839311-d5365f9ff1c5?w=800&q=80'],
        ['name' => 'High-Capacity Portable Power Bank',    'price' => 14500, 'orig' => 17500, 'img' => 'https://images.unsplash.com/photo-1609091839311-d5365f9ff1c5?w=800&q=80'],
        ['name' => 'Multi-Device Charging Dock',           'price' => 12900, 'orig' => 15500, 'img' => 'https://images.unsplash.com/photo-1585338107529-13afc5f02586?w=800&q=80'],
        ['name' => 'Car Fast Charger',                     'price' => 4200,  'orig' => 5200,  'img' => 'https://images.unsplash.com/photo-1583863788434-e58a36330cf0?w=800&q=80'],
        ['name' => 'Braided Fast-Charging Cables',         'price' => 2400,  'orig' => 3000,  'img' => 'https://images.unsplash.com/photo-1583863788434-e58a36330cf0?w=800&q=80'],
        ['name' => 'Wireless Charging Pad',                'price' => 6500,  'orig' => 7900,  'img' => 'https://images.unsplash.com/photo-1585338107529-13afc5f02586?w=800&q=80'],
    ],
    'Desk & Smart Lifestyle' => [
        ['name' => 'Ambient Desk Lamp',                    'price' => 9500,  'orig' => 11500, 'img' => 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?w=800&q=80'],
        ['name' => 'Smart Item Tracker',                   'price' => 5400,  'orig' => 6800,  'img' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=800&q=80'],
        ['name' => 'Smart Home Audio Controller',          'price' => 16500, 'orig' => 19500, 'img' => 'https://images.unsplash.com/photo-1543512214-318c7553f230?w=800&q=80'],
        ['name' => 'Smart Wi-Fi Plug',                     'price' => 3900,  'orig' => 4800,  'img' => 'https://images.unsplash.com/photo-1558002038-1055907df827?w=800&q=80'],
        ['name' => 'Portable Mini Fan',                    'price' => 4500,  'orig' => 5500,  'img' => 'https://images.unsplash.com/photo-1593305841991-05c297ba4575?w=800&q=80'],
        ['name' => 'Digital Desk Clock',                   'price' => 5800,  'orig' => 7200,  'img' => 'https://images.unsplash.com/photo-1563861826100-9cb868fdbe1c?w=800&q=80'],
        ['name' => 'Laptop & Phone Stand',                 'price' => 6900,  'orig' => 8500,  'img' => 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=800&q=80'],
    ],
];

$catImages = [
    'Audio' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=800&q=80',
    'Power & Charging' => 'https://images.unsplash.com/photo-1609091839311-d5365f9ff1c5?w=800&q=80',
    'Desk & Smart Lifestyle' => 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?w=800&q=80',
];

$catUploadDir = __DIR__ . '/../assets/uploads/categories/';
if (!is_dir($catUploadDir)) {
    mkdir($catUploadDir, 0755, true);
}

$catInserted = 0;
$prodInserted = 0;
$prodSkipped = 0;
$imgDownloaded = 0;

foreach ($catalog as $catName => $products) {
    $catSlug = slugify_name($catName);
    $catImgRel = null;
    if (!empty($catImages[$catName])) {
        $catImgFile = $catSlug . '.jpg';
        if (download_product_image($catImages[$catName], $catUploadDir . $catImgFile)) {
            $catImgRel = 'assets/uploads/categories/' . $catImgFile;
            $imgDownloaded++;
        }
    }

    $stmt = $conn->prepare("SELECT id, image FROM categories WHERE slug = :slug LIMIT 1");
    $stmt->execute([':slug' => $catSlug]);
    $cat = $stmt->fetch();
    if ($cat) {
        $catId = (int)$cat['id'];
        if (empty($cat['image']) && $catImgRel) {
            $conn->prepare("UPDATE categories SET image = :img WHERE id = :id")->execute([':img' => $catImgRel, ':id' => $catId]);
            echo "[CATEGORY IMAGE UPDATED] {$catName}\n";
        }
    } else {
        $ins = $conn->prepare("INSERT INTO categories (name, slug, image, status) VALUES (:name, :slug, :image, 'active')");
        $ins->execute([':name' => $catName, ':slug' => $catSlug, ':image' => $catImgRel]);
        $catId = (int)$conn->lastInsertId();
        $catInserted++;
        echo "[CATEGORY CREATED] {$catName} (ID: {$catId})" . ($catImgRel ? " + image" : "") . "\n";
    }

    foreach ($products as $p) {
        $pSlug = slugify_name($p['name']);
        $imgFile = $pSlug . '.jpg';
        $destPath = $uploadDir . $imgFile;
        $relPath = null;
        if (download_product_image($p['img'], $destPath)) {
            $relPath = 'assets/uploads/products/' . $imgFile;
            $imgDownloaded++;
        }

        $chk = $conn->prepare("SELECT id, image FROM products WHERE slug = :slug LIMIT 1");
        $chk->execute([':slug' => $pSlug]);
        $existingProd = $chk->fetch();
        if ($existingProd) {
            if (empty($existingProd['image']) && $relPath) {
                $conn->prepare("UPDATE products SET image = :img WHERE id = :id")->execute([':img' => $relPath, ':id' => $existingProd['id']]);
                echo "  [IMAGE BACKFILLED] {$p['name']}\n";
            } else {
                $prodSkipped++;
                echo "  [SKIP EXISTS] {$p['name']}\n";
            }
            continue;
        }

        $desc = "Experience premium quality with the BraveX Innovations {$p['name']}. Engineered for everyday performance, durability, and sleek modern design.";
        $insP = $conn->prepare("INSERT INTO products (category_id, name, slug, description, price, original_price, stock, image, author, status, featured, has_variations)
            VALUES (:category_id, :name, :slug, :description, :price, :original_price, :stock, :image, :author, 'active', 0, 0)");
        $insP->execute([
            ':category_id' => $catId,
            ':name' => $p['name'],
            ':slug' => $pSlug,
            ':description' => $desc,
            ':price' => $p['price'],
            ':original_price' => $p['orig'],
            ':stock' => 25,
            ':image' => $relPath,
            ':author' => 'BraveX Innovations',
        ]);
        $prodInserted++;
        echo "  [PRODUCT ADDED] {$p['name']}" . ($relPath ? " + image" : " (no image downloaded)") . "\n";
    }
}

echo "\nDONE!\n";
echo "Categories created: {$catInserted}\n";
echo "Products added:     {$prodInserted}\n";
echo "Products skipped:   {$prodSkipped}\n";
echo "Images downloaded:  {$imgDownloaded}\n";

// Also backfill any existing subcategory images if table has `image` column
try {
    $subCol = $conn->query("SHOW COLUMNS FROM subcategories LIKE 'image'");
    if ($subCol && $subCol->rowCount() > 0) {
        $subs = $conn->query("SELECT id, category_id, name, image FROM subcategories")->fetchAll();
        $subUpdated = 0;
        foreach ($subs as $sub) {
            if (!empty($sub['image'])) continue;
            $catImgRow = $conn->prepare("SELECT image FROM categories WHERE id = :id LIMIT 1");
            $catImgRow->execute([':id' => $sub['category_id']]);
            $ci = $catImgRow->fetchColumn();
            if ($ci) {
                $conn->prepare("UPDATE subcategories SET image = :img WHERE id = :id")->execute([':img' => $ci, ':id' => $sub['id']]);
                $subUpdated++;
            }
        }
        echo "Subcategory images backfilled: {$subUpdated}\n";
    } else {
        echo "Note: subcategories table has no 'image' column.\n";
    }
} catch (Exception $e) {
    echo "Subcategory note: " . $e->getMessage() . "\n";
}

// Clear stale category/site cache files so new images appear immediately
foreach (glob(__DIR__ . '/../storage/cache/*.ser') ?: [] as $cacheFile) {
    @unlink($cacheFile);
}
echo "Cache cleared.\n";

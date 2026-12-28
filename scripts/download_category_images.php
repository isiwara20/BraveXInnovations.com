<?php
/**
 * Download real JPEG images for Acoustic Audio categories + subcategories (and backfill products).
 * Fixes AVIF files that were saved with .jpg extensions.
 *
 * CLI: php scripts/download_category_images.php
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/schema_guard.php';

header('Content-Type: text/plain; charset=utf-8');

$catDir = __DIR__ . '/../assets/uploads/categories/';
$prodDir = __DIR__ . '/../assets/uploads/products/';
foreach ([$catDir, $prodDir] as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

/** Unique Unsplash JPEG URLs (fm=jpg forces JPEG, not AVIF). */
$images = [
    // Categories
    'speakers' => 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?auto=format&fit=crop&w=900&q=80&fm=jpg',
    'earbuds-headphones' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=900&q=80&fm=jpg',
    'microphones' => 'https://images.unsplash.com/photo-1590602847861-f357a9332bbc?auto=format&fit=crop&w=900&q=80&fm=jpg',
    'power-banks' => 'https://images.unsplash.com/photo-1609091839311-d5365f9ff1c5?auto=format&fit=crop&w=900&q=80&fm=jpg',
    'chargers-cables' => 'https://images.unsplash.com/photo-1583863788434-e58a36330cf0?auto=format&fit=crop&w=900&q=80&fm=jpg',
    'desk-smart-lifestyle' => 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?auto=format&fit=crop&w=900&q=80&fm=jpg',
    'audio' => 'https://images.unsplash.com/photo-1545454675-3531b543be5d?auto=format&fit=crop&w=900&q=80&fm=jpg',

    // Speakers
    'portable-wireless-speaker-flagship' => 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?auto=format&fit=crop&w=900&q=80&fm=jpg',
    'compact-tabletop-speaker' => 'https://images.unsplash.com/photo-1589003077984-894e133dabab?auto=format&fit=crop&w=900&q=80&fm=jpg',
    'pocket-clip-speaker' => 'https://images.unsplash.com/photo-1545454675-3531b543be5d?auto=format&fit=crop&w=900&q=80&fm=jpg',
    'portable-party-speaker' => 'https://images.unsplash.com/photo-1558089687-f282ffcbc126?auto=format&fit=crop&w=900&q=80&fm=jpg',
    'desktop-soundbar' => 'https://images.unsplash.com/photo-1546435770-a3e426bf472b?auto=format&fit=crop&w=900&q=80&fm=jpg',

    // Earbuds & Headphones
    'wireless-noise-cancelling-earbuds' => 'https://images.unsplash.com/photo-1590658268037-6bf12165a8df?auto=format&fit=crop&w=900&q=80&fm=jpg',
    'everyday-open-fit-earbuds' => 'https://images.unsplash.com/photo-1606220588913-b3aacb4d2f46?auto=format&fit=crop&w=900&q=80&fm=jpg',
    'over-ear-wireless-headphones' => 'https://images.unsplash.com/photo-1484704849700-f032a568e944?auto=format&fit=crop&w=900&q=80&fm=jpg',
    'wired-studio-earphones' => 'https://images.unsplash.com/photo-1583394838336-acd977736f90?auto=format&fit=crop&w=900&q=80&fm=jpg',

    // Microphones
    'clip-on-wireless-microphone' => 'https://images.unsplash.com/photo-1590602847861-f357a9332bbc?auto=format&fit=crop&w=900&q=80&fm=jpg',

    // Power Banks
    'magnetic-wireless-power-bank' => 'https://images.unsplash.com/photo-1622445275463-afa2ab738c34?auto=format&fit=crop&w=900&q=80&fm=jpg',
    'high-capacity-portable-power-bank' => 'https://images.unsplash.com/photo-1609091839311-d5365f9ff1c5?auto=format&fit=crop&w=900&q=80&fm=jpg',
    'multi-device-charging-dock' => 'https://images.unsplash.com/photo-1585338107529-13afc5f02586?auto=format&fit=crop&w=900&q=80&fm=jpg',

    // Chargers & Cables
    'fast-gan-wall-charger' => 'https://images.unsplash.com/photo-1583863788434-e58a36330cf0?auto=format&fit=crop&w=900&q=80&fm=jpg',
    'car-fast-charger' => 'https://images.unsplash.com/photo-1619642751034-765dfdf7c58e?auto=format&fit=crop&w=900&q=80&fm=jpg',
    'braided-fast-charging-cables' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=900&q=80&fm=jpg',
    'wireless-charging-pad' => 'https://images.unsplash.com/photo-1615526675152-a8b1e6f1f8e0?auto=format&fit=crop&w=900&q=80&fm=jpg',

    // Desk & Smart Lifestyle
    'ambient-desk-lamp' => 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?auto=format&fit=crop&w=900&q=80&fm=jpg',
    'smart-item-tracker' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=900&q=80&fm=jpg',
    'smart-home-audio-controller' => 'https://images.unsplash.com/photo-1543512214-318c7553f230?auto=format&fit=crop&w=900&q=80&fm=jpg',
    'smart-wi-fi-plug' => 'https://images.unsplash.com/photo-1558002038-1055907df827?auto=format&fit=crop&w=900&q=80&fm=jpg',
    'portable-mini-fan' => 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?auto=format&fit=crop&w=900&q=80&fm=jpg',
    'digital-desk-clock' => 'https://images.unsplash.com/photo-1563861826100-9cb868fdbe1c?auto=format&fit=crop&w=900&q=80&fm=jpg',
    'laptop-phone-stand' => 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?auto=format&fit=crop&w=900&q=80&fm=jpg',
];

function is_real_jpeg(string $path): bool
{
    if (!is_file($path) || filesize($path) < 3000) {
        return false;
    }
    $fh = fopen($path, 'rb');
    if (!$fh) {
        return false;
    }
    $magic = fread($fh, 3);
    fclose($fh);
    return $magic === "\xFF\xD8\xFF";
}

function download_jpeg(string $url, string $destPath): bool
{
    $tmp = $destPath . '.tmp';
    $data = null;
    $code = 0;

    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT => 45,
            CURLOPT_CONNECTTIMEOUT => 15,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
            CURLOPT_HTTPHEADER => [
                'Accept: image/jpeg,image/*,*/*;q=0.8',
            ],
        ]);
        $data = curl_exec($ch);
        $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
    }

    if ((!$data || $code !== 200) && function_exists('file_get_contents')) {
        $ctx = stream_context_create([
            'http' => [
                'timeout' => 45,
                'header' => "User-Agent: Mozilla/5.0\r\nAccept: image/jpeg,image/*\r\n",
            ],
            'ssl' => ['verify_peer' => false, 'verify_peer_name' => false],
        ]);
        $data = @file_get_contents($url, false, $ctx);
        $code = $data ? 200 : 0;
    }

    if ($code !== 200 || !$data || strlen($data) < 3000) {
        return false;
    }
    if (substr($data, 0, 3) !== "\xFF\xD8\xFF") {
        // Reject AVIF / WebP / HTML error pages
        return false;
    }

    if (file_put_contents($tmp, $data) === false) {
        return false;
    }
    if (!@rename($tmp, $destPath)) {
        @unlink($destPath);
        if (!@rename($tmp, $destPath)) {
            @copy($tmp, $destPath);
            @unlink($tmp);
        }
    }
    return is_real_jpeg($destPath);
}

$db = new Database();
$conn = $db->getConnection();
if (!$conn) {
    fwrite(STDERR, "DB connection failed\n");
    exit(1);
}

$ok = 0;
$fail = 0;
$skip = 0;

// Categories
$cats = $conn->query("SELECT id, name, slug, image FROM categories WHERE status = 'active'")->fetchAll(PDO::FETCH_ASSOC);
foreach ($cats as $cat) {
    $slug = $cat['slug'];
    $url = $images[$slug] ?? null;
    if (!$url) {
        echo "[CAT SKIP URL] {$cat['name']}\n";
        $skip++;
        continue;
    }
    $file = $slug . '.jpg';
    $abs = $catDir . $file;
    $rel = 'assets/uploads/categories/' . $file;

    if (is_real_jpeg($abs)) {
        echo "[CAT OK] {$cat['name']}\n";
        $conn->prepare('UPDATE categories SET image = :img WHERE id = :id')->execute([':img' => $rel, ':id' => $cat['id']]);
        $skip++;
        continue;
    }

    @unlink($abs);
    if (download_jpeg($url, $abs)) {
        $conn->prepare('UPDATE categories SET image = :img WHERE id = :id')->execute([':img' => $rel, ':id' => $cat['id']]);
        echo "[CAT DL] {$cat['name']} -> {$file}\n";
        $ok++;
    } else {
        echo "[CAT FAIL] {$cat['name']}\n";
        $fail++;
    }
}

// Subcategories
$subs = $conn->query("SELECT id, name, slug, image FROM subcategories WHERE status = 'active'")->fetchAll(PDO::FETCH_ASSOC);
foreach ($subs as $sub) {
    $slug = $sub['slug'];
    $url = $images[$slug] ?? null;
    if (!$url) {
        echo "[SUB SKIP URL] {$sub['name']}\n";
        $skip++;
        continue;
    }
    $file = 'subcat-' . $slug . '.jpg';
    $abs = $catDir . $file;
    $rel = 'assets/uploads/categories/' . $file;

    if (is_real_jpeg($abs)) {
        echo "[SUB OK] {$sub['name']}\n";
        $conn->prepare('UPDATE subcategories SET image = :img WHERE id = :id')->execute([':img' => $rel, ':id' => $sub['id']]);
        $skip++;
        continue;
    }

    @unlink($abs);
    if (download_jpeg($url, $abs)) {
        $conn->prepare('UPDATE subcategories SET image = :img WHERE id = :id')->execute([':img' => $rel, ':id' => $sub['id']]);
        echo "[SUB DL] {$sub['name']} -> {$file}\n";
        $ok++;
    } else {
        echo "[SUB FAIL] {$sub['name']}\n";
        $fail++;
    }
}

// Products — reuse same URLs into products folder
$prods = $conn->query("SELECT id, name, slug, image FROM products WHERE status = 'active'")->fetchAll(PDO::FETCH_ASSOC);
foreach ($prods as $prod) {
    $slug = $prod['slug'];
    $url = $images[$slug] ?? null;
    if (!$url) {
        continue;
    }
    $file = $slug . '.jpg';
    $abs = $prodDir . $file;
    $rel = 'assets/uploads/products/' . $file;

    if (is_real_jpeg($abs)) {
        $conn->prepare('UPDATE products SET image = :img WHERE id = :id')->execute([':img' => $rel, ':id' => $prod['id']]);
        continue;
    }

    @unlink($abs);
    if (download_jpeg($url, $abs)) {
        $conn->prepare('UPDATE products SET image = :img WHERE id = :id')->execute([':img' => $rel, ':id' => $prod['id']]);
        echo "[PROD DL] {$prod['name']}\n";
        $ok++;
    } else {
        echo "[PROD FAIL] {$prod['name']}\n";
        $fail++;
    }
}

if (function_exists('ezymart_cache_delete')) {
    ezymart_cache_delete('categories_active', 'subcategories_active');
}
foreach (glob(__DIR__ . '/../storage/cache/*.ser') ?: [] as $cacheFile) {
    @unlink($cacheFile);
}

echo "\nDone. downloaded/fixed={$ok} already_ok/skipped={$skip} failed={$fail}\n";

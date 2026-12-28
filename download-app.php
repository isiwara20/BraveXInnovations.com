<?php
/**
 * Secure app file download (Android APK / iOS package).
 */
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/dal/AppDownloadDAL.php';

$platform = strtolower(trim((string)($_GET['platform'] ?? '')));
$id = (int)($_GET['id'] ?? 0);

try {
    $dal = new AppDownloadDAL();
    $app = null;
    if ($id > 0) {
        $app = $dal->getById($id);
    } elseif ($platform !== '') {
        $app = $dal->getByPlatform($platform);
    }

    if (!$app || ($app['status'] ?? '') !== 'active') {
        http_response_code(404);
        exit('App download not available.');
    }

    $rel = trim((string)($app['file_path'] ?? ''));
    if ($rel === '') {
        $store = trim((string)($app['store_url'] ?? ''));
        if ($store !== '') {
            header('Location: ' . $store);
            exit;
        }
        http_response_code(404);
        exit('No download file uploaded yet.');
    }

    $abs = __DIR__ . '/' . ltrim(str_replace('\\', '/', $rel), '/');
    $real = realpath($abs);
    $root = realpath(__DIR__ . '/assets/uploads/apps');
    if ($real === false || $root === false || strpos($real, $root) !== 0 || !is_file($real)) {
        http_response_code(404);
        exit('Download file missing.');
    }

    $name = trim((string)($app['original_name'] ?? ''));
    if ($name === '') {
        $name = basename($real);
    }
    $name = preg_replace('/[^\w.\- ()\[\]]+/', '_', $name) ?: 'app-download';

    $mime = 'application/octet-stream';
    $ext = strtolower(pathinfo($real, PATHINFO_EXTENSION));
    if ($ext === 'apk') {
        $mime = 'application/vnd.android.package-archive';
    } elseif ($ext === 'ipa') {
        $mime = 'application/octet-stream';
    } elseif ($ext === 'zip') {
        $mime = 'application/zip';
    }

    header('Content-Type: ' . $mime);
    header('Content-Length: ' . (string)filesize($real));
    header('Content-Disposition: attachment; filename="' . $name . '"');
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: private, max-age=0, must-revalidate');
    readfile($real);
    exit;
} catch (Throwable $e) {
    http_response_code(500);
    exit('Download failed.');
}

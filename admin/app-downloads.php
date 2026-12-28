<?php
$currentPage = 'app-downloads';
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../dal/AppDownloadDAL.php';
require_once __DIR__ . '/../dal/SiteSettingsDAL.php';

if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header('Location: ' . BASE_URL . 'login.php');
    exit;
}

$dal = new AppDownloadDAL();
$settingsDAL = new SiteSettingsDAL();
$flash = admin_flash_consume();
$message = $flash['message'];
$messageType = $flash['type'];
$adminName = $_SESSION['user_name'] ?? 'Admin';

$uploadDirRel = 'assets/uploads/apps';
$uploadDirAbs = dirname(__DIR__) . '/' . $uploadDirRel;
if (!is_dir($uploadDirAbs)) {
    @mkdir($uploadDirAbs, 0755, true);
}
$bannerDirRel = 'assets/uploads/downloads';
$bannerDirAbs = dirname(__DIR__) . '/' . $bannerDirRel;
if (!is_dir($bannerDirAbs)) {
    @mkdir($bannerDirAbs, 0755, true);
}
$currentBanner = trim((string)$settingsDAL->get('downloads_banner_image', ''));

function app_download_format_size($bytes): string
{
    $bytes = (int)$bytes;
    if ($bytes < 1024) return $bytes . ' B';
    if ($bytes < 1048576) return round($bytes / 1024, 1) . ' KB';
    return round($bytes / 1048576, 1) . ' MB';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);

    if ($action === 'upload_banner') {
        if (!isset($_FILES['banner_image']) || $_FILES['banner_image']['error'] !== UPLOAD_ERR_OK) {
            admin_redirect_after_post('admin/app-downloads.php', 'error', 'Please choose a banner image.');
        }
        $file = $_FILES['banner_image'];
        $allowed = ['image/jpeg', 'image/png', 'image/webp'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($file['type'], $allowed, true) || !in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            admin_redirect_after_post('admin/app-downloads.php', 'error', 'Banner must be JPG, PNG, or WEBP.');
        }
        if ($file['size'] > 8 * 1024 * 1024) {
            admin_redirect_after_post('admin/app-downloads.php', 'error', 'Banner image too large. Max 8MB.');
        }
        $filename = 'downloads-banner_' . time() . '_' . substr(uniqid(), -5) . '.' . $ext;
        $dest = $bannerDirAbs . '/' . $filename;
        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            admin_redirect_after_post('admin/app-downloads.php', 'error', 'Failed to upload banner image.');
        }
        if ($currentBanner !== '' && strpos($currentBanner, 'assets/uploads/downloads/') === 0) {
            $old = dirname(__DIR__) . '/' . ltrim($currentBanner, '/');
            if (is_file($old)) {
                @unlink($old);
            }
        }
        $settingsDAL->set('downloads_banner_image', $bannerDirRel . '/' . $filename);
        admin_redirect_after_post('admin/app-downloads.php', 'success', 'Downloads page banner updated.');
    }

    if ($action === 'clear_banner') {
        if ($currentBanner !== '' && strpos($currentBanner, 'assets/uploads/downloads/') === 0) {
            $old = dirname(__DIR__) . '/' . ltrim($currentBanner, '/');
            if (is_file($old)) {
                @unlink($old);
            }
        }
        $settingsDAL->set('downloads_banner_image', '');
        admin_redirect_after_post('admin/app-downloads.php', 'success', 'Custom banner removed. Default image will be used.');
    }

    if ($action === 'save_meta' && $id > 0) {
        $dal->updateMeta($id, [
            'title' => $_POST['title'] ?? '',
            'subtitle' => $_POST['subtitle'] ?? '',
            'version' => $_POST['version'] ?? '',
            'store_url' => $_POST['store_url'] ?? '',
            'status' => $_POST['status'] ?? 'active',
        ]);
        admin_redirect_after_post('admin/app-downloads.php', 'success', 'App details saved.');
    }

    if ($action === 'upload_file' && $id > 0) {
        $app = $dal->getById($id);
        if (!$app) {
            admin_redirect_after_post('admin/app-downloads.php', 'error', 'App not found.');
        }
        if (!isset($_FILES['app_file']) || $_FILES['app_file']['error'] !== UPLOAD_ERR_OK) {
            $err = (int)($_FILES['app_file']['error'] ?? UPLOAD_ERR_NO_FILE);
            $hint = $err === UPLOAD_ERR_INI_SIZE || $err === UPLOAD_ERR_FORM_SIZE
                ? 'File is too large for server upload limits.'
                : 'Please choose a file to upload.';
            admin_redirect_after_post('admin/app-downloads.php', 'error', $hint);
        }

        $file = $_FILES['app_file'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $platform = $app['platform'] ?? '';
        $allowed = $platform === 'ios'
            ? ['ipa', 'zip', 'pkg']
            : ['apk', 'aab', 'zip'];
        $maxBytes = 200 * 1024 * 1024;

        if (!in_array($ext, $allowed, true)) {
            admin_redirect_after_post(
                'admin/app-downloads.php',
                'error',
                'Invalid file type for ' . strtoupper($platform) . '. Allowed: ' . strtoupper(implode(', ', $allowed)) . '.'
            );
        }
        if ($file['size'] > $maxBytes) {
            admin_redirect_after_post('admin/app-downloads.php', 'error', 'File too large. Max 200MB.');
        }

        $safeBase = preg_replace('/[^a-z0-9]+/i', '-', pathinfo($file['name'], PATHINFO_FILENAME));
        $safeBase = trim($safeBase, '-') ?: $platform;
        $filename = $platform . '_' . time() . '_' . substr(uniqid(), -6) . '_' . $safeBase . '.' . $ext;
        $dest = $uploadDirAbs . '/' . $filename;

        // Remove previous file
        if (!empty($app['file_path'])) {
            $old = dirname(__DIR__) . '/' . ltrim(str_replace('\\', '/', $app['file_path']), '/');
            if (is_file($old)) {
                @unlink($old);
            }
        }

        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            admin_redirect_after_post('admin/app-downloads.php', 'error', 'Failed to save uploaded file.');
        }

        $dal->updateFile($id, $uploadDirRel . '/' . $filename, $file['name'], (int)$file['size']);
        admin_redirect_after_post('admin/app-downloads.php', 'success', strtoupper($platform) . ' install file uploaded.');
    }

    if ($action === 'clear_file' && $id > 0) {
        $dal->clearFile($id);
        admin_redirect_after_post('admin/app-downloads.php', 'success', 'Install file removed.');
    }

    if ($action === 'toggle' && $id > 0) {
        $dal->toggleStatus($id);
        admin_redirect_after_post('admin/app-downloads.php', 'success', 'Visibility updated.');
    }
}

$apps = $dal->getAll();
$bannerPreview = $currentBanner !== ''
    ? (BASE_URL . ltrim($currentBanner, '/'))
    : asset_image_url('assets/images/acoustic-audio-split.jpg');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" sizes="64x64" href="<?php echo BASE_URL; ?>assets/images/favicon.png">
    <link rel="shortcut icon" href="<?php echo BASE_URL; ?>assets/images/favicon.png" type="image/png">
    <link rel="apple-touch-icon" href="<?php echo BASE_URL; ?>assets/images/favicon.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>App Downloads - Admin</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/admin.css?v=<?php echo @filemtime(__DIR__ . '/../assets/css/admin.css') ?: time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        .app-dl-toolbar { display:flex; justify-content:space-between; align-items:flex-end; gap:16px; flex-wrap:wrap; }
        .app-dl-grid { display:grid; grid-template-columns:repeat(2, minmax(0, 1fr)); gap:20px; }
        .app-dl-card {
            background:#fff;
            border:1px solid #FFE7D9;
            border-radius:14px;
            padding:24px;
            box-shadow:0 4px 16px rgba(179,120,18,0.06);
        }
        .app-dl-head { display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:16px; }
        .app-dl-platform { display:inline-flex; align-items:center; gap:10px; font-weight:700; color:#2A1A0E; font-size:15px; font-family:'Poppins',sans-serif; }
        .app-dl-platform i {
            width:40px; height:40px; border-radius:12px;
            display:inline-flex; align-items:center; justify-content:center;
            color:#fff; font-size:18px; flex-shrink:0;
        }
        .app-dl-platform.android i { background:linear-gradient(135deg,#3DDC84,#1B9E54); }
        .app-dl-platform.ios i { background:linear-gradient(135deg,#555,#111); }
        .app-dl-platform.banner i { background:linear-gradient(135deg,#A96818,#8A5010); }
        .app-dl-badge { font-size:11px; font-weight:700; padding:4px 10px; border-radius:12px; text-transform:uppercase; letter-spacing:0.3px; }
        .app-dl-badge.on { background:#ecfdf5; color:#16a34a; }
        .app-dl-badge.off { background:#f4edea; color:#7a5c4a; }
        .app-dl-card label { display:block; font-size:12px; font-weight:600; color:#333; margin:0 0 6px; font-family:'Poppins',sans-serif; }
        .app-dl-card input[type="text"],
        .app-dl-card input[type="url"],
        .app-dl-card input[type="file"],
        .app-dl-card textarea,
        .app-dl-card select {
            width:100%;
            padding:10px 14px;
            border:1.5px solid #e4e8f0;
            border-radius:10px;
            font-family:'Poppins',sans-serif;
            font-size:13px;
            color:#2A1A0E;
            background:#fafafa;
            box-sizing:border-box;
        }
        .app-dl-card input[type="file"] { padding:9px; background:#fff; }
        .app-dl-card textarea { min-height:74px; resize:vertical; }
        .app-dl-field { margin-bottom:14px; }
        .app-dl-actions { display:flex; flex-wrap:wrap; gap:8px; margin-top:12px; align-items:center; }
        .app-dl-filebox {
            margin-top:8px;
            padding:16px;
            border-radius:12px;
            background:#FFFBF5;
            border:1px solid #FFE7D9;
        }
        .app-dl-filebox strong { display:block; color:#2A1A0E; font-size:13px; margin-bottom:6px; }
        .app-dl-filebox span { font-size:12px; color:#786455; line-height:1.45; }
        .app-dl-hint { font-size:11px; color:#888; margin-top:6px; display:block; }
        .app-dl-desc { margin:0 0 14px; font-size:13px; color:#6b5344; line-height:1.45; }
        .app-dl-banner-row { display:flex; gap:18px; flex-wrap:wrap; align-items:flex-start; }
        .app-dl-banner-preview {
            width:min(100%, 320px);
            height:140px;
            object-fit:cover;
            border-radius:12px;
            border:1px solid #EADBCE;
            background:#fafafa;
        }
        .app-dl-banner-form { flex:1; min-width:220px; }
        .app-dl-qr-row { margin-top:16px; display:flex; align-items:center; gap:14px; flex-wrap:wrap; }
        .app-dl-qr-row img {
            border-radius:10px;
            border:1px solid #EADBCE;
            background:#fff;
            padding:6px;
        }
        .app-dl-qr-meta { font-size:12px; color:#6b5344; line-height:1.45; max-width:240px; }
        .app-dl-qr-meta code { word-break:break-all; font-size:11px; color:#8a7464; }
        .btn-mini {
            display:inline-flex; align-items:center; justify-content:center; gap:6px;
            padding:9px 14px; border-radius:8px; border:none;
            font-weight:600; font-size:12px; cursor:pointer; text-decoration:none;
            font-family:'Poppins',sans-serif; transition:0.15s ease;
        }
        .btn-mini.primary { background:#A96818; color:#fff; }
        .btn-mini.primary:hover { background:#8A5010; color:#fff; }
        .btn-mini.ghost { background:#fff; color:#2A1A0E; border:1px solid #e4e8f0; }
        .btn-mini.ghost:hover { border-color:#A96818; color:#A96818; }
        .btn-mini.danger { background:#fef2f2; color:#ef4444; border:1px solid #fecaca; }
        .btn-mini.danger:hover { background:#ef4444; color:#fff; border-color:#ef4444; }
        body.dark-theme .app-dl-card {
            background:#1f1610;
            border-color:rgba(217,147,43,0.22);
            box-shadow:none;
        }
        body.dark-theme .app-dl-platform,
        body.dark-theme .app-dl-filebox strong { color:#f8efe2; }
        body.dark-theme .app-dl-card label { color:#e8d5bc; }
        body.dark-theme .app-dl-desc,
        body.dark-theme .app-dl-filebox span,
        body.dark-theme .app-dl-qr-meta { color:#cbb8a2; }
        body.dark-theme .app-dl-card input[type="text"],
        body.dark-theme .app-dl-card input[type="url"],
        body.dark-theme .app-dl-card input[type="file"],
        body.dark-theme .app-dl-card textarea,
        body.dark-theme .app-dl-card select {
            background:#271c14;
            border-color:rgba(217,147,43,0.25);
            color:#f8efe2;
        }
        body.dark-theme .app-dl-filebox {
            background:#271c14;
            border-color:rgba(217,147,43,0.25);
        }
        body.dark-theme .btn-mini.ghost {
            background:#271c14;
            color:#f8efe2;
            border-color:rgba(217,147,43,0.28);
        }
        @media (max-width: 980px) {
            .app-dl-grid { grid-template-columns:1fr; }
        }
    </style>
</head>
<body>
    <div class="admin-layout">
        <?php include __DIR__ . '/partials/sidebar.php'; ?>

        <main class="main-content">
            <?php include __DIR__ . '/partials/topbar.php'; ?>

            <div class="dashboard-content">
                <div class="page-header app-dl-toolbar">
                    <div>
                        <h1 class="page-title">App Downloads</h1>
                        <p class="page-subtitle">Upload BraveX Speakers Android / iOS install files and store links for the public Downloads page.</p>
                    </div>
                    <a href="<?php echo BASE_URL; ?>downloads.php" target="_blank" class="btn-mini ghost">
                        <i class="fas fa-external-link-alt"></i> View page
                    </a>
                </div>

                <?php if ($message !== ''): ?>
                <div class="alert alert-<?php echo htmlspecialchars(($messageType ?: 'success') === 'error' ? 'error' : 'success'); ?>">
                    <i class="fas <?php echo ($messageType ?: 'success') === 'error' ? 'fa-exclamation-circle' : 'fa-check-circle'; ?>"></i>
                    <?php echo htmlspecialchars($message); ?>
                </div>
                <?php endif; ?>

                <div class="app-dl-card" style="margin-bottom:20px;">
                    <div class="app-dl-head">
                        <div class="app-dl-platform banner">
                            <i class="fas fa-image"></i>
                            Downloads page banner
                        </div>
                    </div>
                    <p class="app-dl-desc">Hero image shown behind “BraveX Speakers / Download the app” on the public Downloads page.</p>
                    <div class="app-dl-banner-row">
                        <img src="<?php echo htmlspecialchars($bannerPreview); ?>" alt="Banner preview" class="app-dl-banner-preview">
                        <div class="app-dl-banner-form">
                            <form method="post" enctype="multipart/form-data">
                                <input type="hidden" name="action" value="upload_banner">
                                <div class="app-dl-field">
                                    <label>Upload banner image</label>
                                    <input type="file" name="banner_image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" required>
                                    <span class="app-dl-hint">Recommended wide image, about 1600×700. JPG / PNG / WEBP, max 8MB.</span>
                                </div>
                                <div class="app-dl-actions">
                                    <button type="submit" class="btn-mini primary"><i class="fas fa-upload"></i> Save banner</button>
                                </div>
                            </form>
                            <?php if ($currentBanner !== ''): ?>
                            <form method="post" style="margin-top:8px;" onsubmit="return confirm('Remove custom banner and use default?');">
                                <input type="hidden" name="action" value="clear_banner">
                                <button type="submit" class="btn-mini danger"><i class="fas fa-undo"></i> Reset to default</button>
                            </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="app-dl-grid">
                    <?php foreach ($apps as $app):
                        $platform = $app['platform'] ?? '';
                        $hasFile = !empty($app['file_path']);
                        $dlUrl = BASE_URL . 'download-app.php?platform=' . urlencode($platform);
                        $qrTarget = $hasFile ? $dlUrl : trim((string)($app['store_url'] ?? ''));
                        if ($qrTarget === '') {
                            $qrTarget = BASE_URL . 'downloads.php#' . $platform;
                        }
                    ?>
                    <div class="app-dl-card">
                        <div class="app-dl-head">
                            <div class="app-dl-platform <?php echo htmlspecialchars($platform); ?>">
                                <i class="<?php echo $platform === 'ios' ? 'fab fa-apple' : 'fab fa-android'; ?>"></i>
                                <?php echo $platform === 'ios' ? 'iOS App' : 'Android App'; ?>
                            </div>
                            <span class="app-dl-badge <?php echo ($app['status'] ?? '') === 'active' ? 'on' : 'off'; ?>">
                                <?php echo ($app['status'] ?? '') === 'active' ? 'Visible' : 'Hidden'; ?>
                            </span>
                        </div>

                        <form method="post">
                            <input type="hidden" name="action" value="save_meta">
                            <input type="hidden" name="id" value="<?php echo (int)$app['id']; ?>">
                            <div class="app-dl-field">
                                <label>Title</label>
                                <input type="text" name="title" value="<?php echo htmlspecialchars($app['title'] ?? ''); ?>" required>
                            </div>
                            <div class="app-dl-field">
                                <label>Short description</label>
                                <textarea name="subtitle"><?php echo htmlspecialchars($app['subtitle'] ?? ''); ?></textarea>
                            </div>
                            <div class="app-dl-field">
                                <label>Version</label>
                                <input type="text" name="version" value="<?php echo htmlspecialchars($app['version'] ?? ''); ?>" placeholder="1.0.0">
                            </div>
                            <div class="app-dl-field">
                                <label><?php echo $platform === 'ios' ? 'App Store URL (optional)' : 'Play Store / store URL (optional)'; ?></label>
                                <input type="url" name="store_url" value="<?php echo htmlspecialchars($app['store_url'] ?? ''); ?>" placeholder="https://...">
                            </div>
                            <div class="app-dl-field">
                                <label>Status</label>
                                <select name="status">
                                    <option value="active" <?php echo ($app['status'] ?? '') === 'active' ? 'selected' : ''; ?>>Active (shown on Downloads page)</option>
                                    <option value="inactive" <?php echo ($app['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>Inactive (hidden)</option>
                                </select>
                            </div>
                            <div class="app-dl-actions">
                                <button type="submit" class="btn-mini primary"><i class="fas fa-save"></i> Save details</button>
                            </div>
                        </form>

                        <div class="app-dl-filebox">
                            <strong><i class="fas fa-file-download"></i> Install file</strong>
                            <?php if ($hasFile): ?>
                                <span>
                                    <?php echo htmlspecialchars($app['original_name'] ?: basename($app['file_path'])); ?>
                                    · <?php echo app_download_format_size($app['file_size'] ?? 0); ?>
                                </span>
                                <div class="app-dl-actions">
                                    <a class="btn-mini ghost" href="<?php echo htmlspecialchars($dlUrl); ?>"><i class="fas fa-download"></i> Test download</a>
                                    <form method="post" style="display:inline;" onsubmit="return confirm('Remove this install file?');">
                                        <input type="hidden" name="action" value="clear_file">
                                        <input type="hidden" name="id" value="<?php echo (int)$app['id']; ?>">
                                        <button type="submit" class="btn-mini danger"><i class="fas fa-trash"></i> Remove file</button>
                                    </form>
                                </div>
                            <?php else: ?>
                                <span>No file uploaded yet. Visitors can still use the store URL if set.</span>
                            <?php endif; ?>

                            <form method="post" enctype="multipart/form-data" style="margin-top:12px;">
                                <input type="hidden" name="action" value="upload_file">
                                <input type="hidden" name="id" value="<?php echo (int)$app['id']; ?>">
                                <input type="file" name="app_file" accept="<?php echo $platform === 'ios' ? '.ipa,.zip,.pkg' : '.apk,.aab,.zip'; ?>" required>
                                <span class="app-dl-hint">
                                    <?php echo $platform === 'ios'
                                        ? 'Upload IPA / ZIP (max 200MB). For App Store apps, you can also just paste the store link above.'
                                        : 'Upload APK / AAB / ZIP (max 200MB).'; ?>
                                </span>
                                <div class="app-dl-actions">
                                    <button type="submit" class="btn-mini primary"><i class="fas fa-upload"></i> Upload file</button>
                                </div>
                            </form>
                        </div>

                        <div class="app-dl-qr-row">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=110x110&data=<?php echo rawurlencode($qrTarget); ?>"
                                 alt="QR" width="110" height="110">
                            <div class="app-dl-qr-meta">
                                Preview QR encodes:<br>
                                <code><?php echo htmlspecialchars($qrTarget); ?></code>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>

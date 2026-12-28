<?php
require_once __DIR__ . '/config/app.php';
$pageTitle = 'Downloads - ' . SITE_NAME;
$activeNav = 'downloads';
include __DIR__ . '/views/partials/header.php';
?>
<main class="bx-page-shell">
    <div class="container">
        <?php
        $pageHeroKicker = 'Resource Center';
        $pageHeroTitle = 'Downloads';
        $pageHeroLead = 'Access our latest product catalogues, brochures, manuals, and guides from ' . SITE_NAME . '.';
        $pageHeroIcon = 'fa-download';
        $pageHeroImage = 'assets/images/downloads-banner.jpg';
        $pageHeroActions = '';
        include __DIR__ . '/views/partials/page-hero.php';
        ?>

        <div style="background: #FBF5EB; border: 1px solid rgba(169, 104, 24, 0.25); border-radius: 12px; padding: 36px; text-align: center;">
            <i class="fas fa-file-download" style="font-size: 38px; color: #A96818; margin-bottom: 14px;"></i>
            <h2 style="font-size: 18px; color: #2A1A0E; margin-bottom: 8px;">No downloads available yet</h2>
            <p style="color: #6b5344; font-size: 14px;">Check back soon for downloadable catalogues, price lists, and guides.</p>
        </div>
    </div>
</main>
<?php include __DIR__ . '/views/partials/footer.php'; ?>

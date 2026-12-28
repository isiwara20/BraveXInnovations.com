<?php
/**
 * Shared page hero (Downloads-style image banner).
 *
 * Expected:
 * - $pageHeroKicker (string)
 * - $pageHeroTitle (string)
 * - $pageHeroLead (string, optional)
 * - $pageHeroIcon (string, optional FA class e.g. fa-mobile-alt)
 * - $pageHeroImage (string, optional relative path)
 * - $pageHeroActions (string, optional HTML)
 */
if (!function_exists('bx_page_hero_resolve_image')) {
    function bx_page_hero_resolve_image(?string $preferred = null): string
    {
        $root = dirname(__DIR__, 2);
        $candidates = array_values(array_filter([
            $preferred,
            'assets/images/acoustic-audio-split.jpg',
            'assets/images/sutis-audio-split.jpg',
            'assets/images/M01.webp',
            'assets/images/bravex-store.jpg',
            'assets/images/about/ezymart-about-banner.webp',
            'assets/images/cinnamon-export-b2b.webp',
            'assets/images/cinnamon-export-b2b.png',
        ]));
        foreach ($candidates as $rel) {
            $rel = ltrim(str_replace('\\', '/', (string)$rel), '/');
            if ($rel !== '' && is_file($root . '/' . $rel)) {
                return $rel;
            }
        }
        return 'assets/images/bravex-store.jpg';
    }
}

$pageHeroKicker = trim((string)($pageHeroKicker ?? ''));
$pageHeroTitle = trim((string)($pageHeroTitle ?? ''));
$pageHeroLead = trim((string)($pageHeroLead ?? ''));
$pageHeroIcon = trim((string)($pageHeroIcon ?? 'fa-store'));
$pageHeroImage = bx_page_hero_resolve_image($pageHeroImage ?? null);
$pageHeroActions = (string)($pageHeroActions ?? '');
$pageHeroClassAttr = !empty($pageHeroClass) ? ' ' . htmlspecialchars((string)$pageHeroClass) : '';
$pageHeroUrl = function_exists('media_image_url')
    ? media_image_url($pageHeroImage)
    : (BASE_URL . ltrim($pageHeroImage, '/'));
// Prevent class leaking into a later include on the same request.
unset($pageHeroClass);
?>
<header class="bx-page-hero<?php echo $pageHeroClassAttr; ?>">
    <div class="bx-page-hero-media" aria-hidden="true">
        <img src="<?php echo htmlspecialchars($pageHeroUrl); ?>"
             alt=""
             width="1600"
             height="700"
             fetchpriority="high"
             decoding="async">
    </div>
    <div class="bx-page-hero-copy">
        <?php if ($pageHeroKicker !== ''): ?>
        <div class="bx-page-hero-kicker">
            <i class="fas <?php echo htmlspecialchars($pageHeroIcon); ?>" aria-hidden="true"></i>
            <?php echo htmlspecialchars($pageHeroKicker); ?>
        </div>
        <?php endif; ?>
        <?php if ($pageHeroTitle !== ''): ?>
        <h1><?php echo $pageHeroTitle; ?></h1>
        <?php endif; ?>
        <?php if ($pageHeroLead !== ''): ?>
        <p><?php echo htmlspecialchars($pageHeroLead); ?></p>
        <?php endif; ?>
        <?php if ($pageHeroActions !== ''): ?>
        <div class="bx-page-hero-actions"><?php echo $pageHeroActions; ?></div>
        <?php endif; ?>
    </div>
</header>

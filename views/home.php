<?php
$isHomePage = true;
$pageTitle = "BRAVEX INNOVATIONS - Your Trusted Online Shopping Destination";
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../dal/ProductDAL.php';
require_once __DIR__ . '/../dal/CategoryDAL.php';
require_once __DIR__ . '/../dal/BannerDAL.php';
require_once __DIR__ . '/../dal/TestimonialDAL.php';
require_once __DIR__ . '/../dal/MegaDealDAL.php';
require_once __DIR__ . '/../dal/SiteSettingsDAL.php';
require_once __DIR__ . '/../helpers/product-card.php';

// Fetch data (before header so we can preload the hero/banner image)
$banners = [];
$categories = [];
$featuredProducts = [];
$testimonials = [];
$megaDealsEnabled = true;

try {
    $settingsDAL = new SiteSettingsDAL();
    $megaDealsEnabled = $settingsDAL->get('mega_deals_enabled', '1') === '1';
} catch (Exception $e) {}

try {
    $bannerDAL = new BannerDAL();
    $banners = $bannerDAL->getActive();
} catch (Exception $e) {}

$pagePreloadImages = [];
$pagePreloadVideos = [];
$firstIsVid = !empty($banners[0]) && (($banners[0]['media_type'] ?? '') === 'video' || !empty($banners[0]['video_url']));
if ($firstIsVid) {
    $firstVid = trim((string)($banners[0]['video_url'] ?? ''));
    if ($firstVid !== '' && !preg_match('/youtube\.com|youtu\.be|vimeo\.com/i', $firstVid)) {
        $pagePreloadVideos[] = (strpos($firstVid, 'http') === 0) ? $firstVid : asset_image_url(ltrim($firstVid, '/'));
    }
} elseif (!empty($banners[0]['image'])) {
    $pagePreloadImages[] = asset_image_url(ltrim($banners[0]['image'], '/'));
} else {
    $pagePreloadImages[] = asset_image_url('assets/images/pic02.png');
}

require_once __DIR__ . '/partials/header.php';

try {
    $categoryDAL = new CategoryDAL();
    $categories = $categoryDAL->getActive();
} catch (Exception $e) {}

$categoryIconBarConfig = [
    ['name' => 'Speakers', 'short' => 'Speakers', 'icon' => 'fa-volume-up', 'keywords' => ['speakers', 'speaker', 'soundbar']],
    ['name' => 'Earbuds & Headphones', 'short' => 'Earbuds', 'icon' => 'fa-headphones', 'keywords' => ['earbuds-headphones', 'earbud', 'headphone', 'earphones']],
    ['name' => 'Microphones', 'short' => 'Mics', 'icon' => 'fa-microphone', 'keywords' => ['microphones', 'microphone', 'mic']],
    ['name' => 'Power Banks', 'short' => 'Power Banks', 'icon' => 'fa-battery-full', 'keywords' => ['power-banks', 'power bank', 'charging dock']],
    ['name' => 'Chargers & Cables', 'short' => 'Chargers', 'icon' => 'fa-bolt', 'keywords' => ['chargers-cables', 'charger', 'cable', 'charging pad', 'gan']],
    ['name' => 'Desk & Smart Lifestyle', 'short' => 'Lifestyle', 'icon' => 'fa-laptop-house', 'keywords' => ['desk-smart-lifestyle', 'desk', 'smart', 'lifestyle', 'lamp', 'stand']],
];

if (!function_exists('resolve_category_icon')) {
    function resolve_category_icon(string $name, string $slug, array $rules): string
    {
        $extraRules = [
            ['icon' => 'fa-headphones', 'keywords' => ['accessories', 'audio', 'speaker', 'headphone']],
            ['icon' => 'fa-blender', 'keywords' => ['home-appliance', 'appliance', 'kitchen']],
            ['icon' => 'fa-laptop', 'keywords' => ['laptop', 'computer']],
            ['icon' => 'fa-mobile-alt', 'keywords' => ['smartphone', 'tablet', 'phone']],
            ['icon' => 'fa-tv', 'keywords' => ['tv', 'entertainment', 'television']],
            ['icon' => 'fa-spray-can', 'keywords' => ['fragrance', 'perfume', 'cologne']],
            ['icon' => 'fa-cut', 'keywords' => ['hair', 'shampoo', 'conditioner']],
        ];
        $allRules = array_merge($rules, $extraRules);
        $catSlug = strtolower($slug);
        $catName = strtolower($name);
        foreach ($allRules as $rule) {
            foreach ($rule['keywords'] as $kw) {
                $kwNorm = str_replace('-', ' ', $kw);
                if ($catSlug === $kw || strpos($catSlug, $kw) !== false || strpos($catName, $kwNorm) !== false) {
                    return $rule['icon'];
                }
            }
        }
        return 'fa-shopping-bag';
    }
}

try {
    $productDAL = new ProductDAL();
    $featuredProducts = $productDAL->getTopSellingLastMonth(8);
} catch (Exception $e) {}

try {
    $testimonialDAL = new TestimonialDAL();
    $testimonials = $testimonialDAL->getApproved(6);
} catch (Exception $e) {}

$megaDeals = [];
try {
    if ($megaDealsEnabled) {
        $megaDealDAL = new MegaDealDAL();
        $megaDeals = $megaDealDAL->getActiveDeals();
    }
} catch (Exception $e) {}
?>

<style>
/* ===== HOME PAGE - BRAVEX INNOVATIONS ORANGE THEME ===== */
:root { --blue-dark: #8A5010; --blue-primary: #A96818; --blue-mid: #8A5010; --blue-light: #F8F3EA; --blue-accent: #D9932B; --light-bg: #FDFBF8; --white: #ffffff; --text-dark: #1a1a2e; --text-gray: #666; --orange: #A96818; }

/* Banner Section */
.home-banner {
    position: relative;
    overflow: visible;
    background: linear-gradient(135deg, #FDFBF8 0%, #F8F3EA 50%, #FAF6EE 100%);
    width: 100%;
    padding-bottom: 0;
    margin-bottom: clamp(72px, 9vw, 92px);
}
.banner-viewport { width: 100%; overflow: hidden; position: relative; }
.banner-slider {
    position: relative;
    width: 100%;
    display: block;
}
.banner-slide {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    display: block;
    line-height: normal;
    background: linear-gradient(135deg, #3d2a18 0%, #2a1a0e 55%, #1e140c 100%);
    overflow: hidden;
    opacity: 0;
    visibility: hidden;
    transform: none;
    transition: opacity 0.85s cubic-bezier(0.22, 1, 0.36, 1), visibility 0.85s;
    z-index: 1;
    pointer-events: none;
}
.banner-slide.is-active {
    position: relative;
    opacity: 1;
    visibility: visible;
    transform: none;
    z-index: 2;
    pointer-events: auto;
}
.banner-slide.is-leaving {
    opacity: 0;
    visibility: visible;
    transform: none;
    z-index: 3;
    pointer-events: none;
}
.banner-slide .banner-slide-caption {
    opacity: 0;
    transition: none;
}
.banner-slide.is-active .banner-slide-caption {
    opacity: 1;
    transition: opacity 0.55s ease 0.12s;
}
@media (prefers-reduced-motion: reduce) {
    .banner-slide,
    .banner-slide.is-active,
    .banner-slide.is-leaving {
        transition: opacity 0.2s ease;
        transform: none !important;
    }
    .banner-slide .banner-slide-caption,
    .banner-slide.is-active .banner-slide-caption {
        opacity: 1;
        transition: none;
    }
}
.banner-slide-media-wrap {
    position: relative;
    width: 100%;
    aspect-ratio: 16 / 5.1;
    min-height: 320px;
    max-height: 520px;
    background: linear-gradient(135deg, #3d2a18 0%, #2a1a0e 55%, #1e140c 100%);
    overflow: hidden;
    display: flex;
    align-items: center;
}
.banner-slide-media-wrap img,
.banner-slide-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    display: block;
}
.banner-slide-media-wrap video,
.banner-slide-media-wrap img,
.banner-slide-media-wrap iframe {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    display: block;
    transform: none !important;
    animation: none !important;
    will-change: auto;
    backface-visibility: hidden;
}
.banner-slide-media-wrap video.banner-autoplay-video {
    opacity: 0;
    transition: opacity 0.35s ease;
    background: transparent;
}
.banner-slide-media-wrap video.banner-autoplay-video.is-ready {
    opacity: 1;
}
.banner-slide-media-wrap iframe {
    width: 100%;
    height: 100%;
    border: none;
    pointer-events: none;
}
.banner-slide-hitbox {
    position: absolute;
    inset: 0;
    z-index: 2;
    display: block;
    text-decoration: none;
    cursor: pointer;
}
.banner-slide-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(90deg, rgba(14, 10, 6, 0.45) 0%, rgba(14, 10, 6, 0.20) 45%, rgba(0, 0, 0, 0.02) 80%),
                linear-gradient(180deg, rgba(0, 0, 0, 0.02) 0%, rgba(10, 7, 4, 0.28) 100%);
    pointer-events: none;
    z-index: 2;
}
.banner-slide-caption {
    position: absolute;
    top: 50%;
    transform: translate3d(0, -50%, 0);
    left: clamp(24px, 6vw, 90px);
    z-index: 4;
    color: #fff;
    max-width: min(640px, 88vw);
    pointer-events: auto;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    text-align: left;
    font-family: 'Manrope', 'Poppins', sans-serif;
}
.banner-slide-caption .banner-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: transparent;
    color: #F3E2C4;
    padding: 0;
    border-radius: 0;
    font-family: 'Manrope', sans-serif;
    font-size: clamp(11px, 0.95vw, 12.5px);
    font-weight: 700;
    letter-spacing: 0.22em;
    text-transform: uppercase;
    margin-bottom: 14px;
    border: none;
    box-shadow: none;
    text-shadow: 0 1px 8px rgba(0, 0, 0, 0.55);
}
.banner-slide-caption .banner-badge::before {
    content: '';
    width: 22px;
    height: 1.5px;
    background: linear-gradient(90deg, #D9932B, rgba(217, 147, 43, 0.15));
    border-radius: 99px;
    flex-shrink: 0;
}
.banner-slide-caption .banner-badge i {
    display: none;
}
.banner-slide-caption h2,
.banner-slide-caption .banner-title {
    font-family: 'Syne', 'Manrope', sans-serif;
    font-size: clamp(1.85rem, 4.2vw, 3.35rem);
    font-weight: 700;
    color: #FFFFFF;
    line-height: 1.05;
    margin: 0 0 14px;
    text-shadow: 0 2px 18px rgba(0, 0, 0, 0.45), 0 1px 2px rgba(0, 0, 0, 0.55);
    letter-spacing: -0.045em;
    max-width: 14ch;
}
.banner-slide-caption .banner-subtitle {
    font-family: 'Manrope', sans-serif;
    font-size: clamp(13.5px, 1.35vw, 16.5px);
    line-height: 1.55;
    color: rgba(255, 255, 255, 0.88);
    margin: 0 0 22px;
    max-width: 38ch;
    text-shadow: 0 1px 10px rgba(0, 0, 0, 0.5);
    font-weight: 500;
    letter-spacing: 0.01em;
}
.banner-slide-caption .banner-cta-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 13px 26px;
    border-radius: 4px;
    background: #D9932B;
    color: #1A1008 !important;
    font-family: 'Manrope', sans-serif;
    font-size: clamp(12.5px, 1.05vw, 14px);
    font-weight: 800;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    text-decoration: none !important;
    color: #ffffff !important;
    box-shadow: 0 10px 28px rgba(0, 0, 0, 0.28);
    transition: transform 0.25s ease, background 0.25s ease, box-shadow 0.25s ease;
    border: none;
    cursor: pointer;
}
.banner-slide-caption .banner-cta-btn i {
    color: #ffffff !important;
    font-size: 0.85em;
    transition: transform 0.25s ease;
}
.banner-slide-caption .banner-cta-btn:hover {
    transform: translateY(-2px);
    background: #E8B45A;
    box-shadow: 0 14px 32px rgba(0, 0, 0, 0.34);
}
.banner-slide-caption .banner-cta-btn:hover i {
    transform: translateX(3px);
}

@media (max-width: 992px) {
    .banner-slide-media-wrap {
        aspect-ratio: 16 / 8;
        min-height: 340px;
        max-height: 520px;
    }
}
@media (max-width: 768px) {
    .home-banner {
        padding-bottom: 0;
        margin-bottom: clamp(64px, 12vw, 80px);
    }
    .banner-slide-overlay {
        background: linear-gradient(180deg, rgba(0, 0, 0, 0.05) 0%, rgba(10, 7, 4, 0.22) 50%, rgba(10, 7, 4, 0.40) 100%);
    }
    .banner-slide-media-wrap {
        aspect-ratio: 16 / 10;
        min-height: 320px;
        max-height: 480px;
    }
    .banner-slide-caption {
        top: 48%;
        transform: translate3d(0, -50%, 0);
        bottom: auto;
        left: 20px;
        right: 20px;
        max-width: 90%;
    }
    .banner-slide.is-active .banner-slide-caption {
        transform: translate3d(0, -50%, 0);
    }
    .banner-slide-caption .banner-badge {
        font-size: 10.5px;
        letter-spacing: 0.18em;
        margin-bottom: 10px;
    }
    .banner-slide-caption .banner-badge::before {
        width: 16px;
    }
    .banner-slide-caption h2,
    .banner-slide-caption .banner-title {
        font-size: clamp(1.55rem, 6.2vw, 2.05rem);
        margin-bottom: 10px;
        line-height: 1.08;
        max-width: 16ch;
    }
    .banner-slide-caption .banner-subtitle {
        font-size: 13px;
        margin-bottom: 16px;
        max-width: 34ch;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .banner-slide-caption .banner-cta-btn {
        padding: 11px 18px;
        font-size: 11.5px;
        letter-spacing: 0.05em;
    }
}
@media (max-width: 480px) {
    .home-banner {
        padding-bottom: 0;
        margin-bottom: clamp(58px, 14vw, 72px);
    }
    .banner-slide-overlay {
        background: linear-gradient(180deg, rgba(0, 0, 0, 0.04) 0%, rgba(10, 7, 4, 0.20) 45%, rgba(10, 7, 4, 0.38) 100%);
    }
    .banner-slide-media-wrap {
        aspect-ratio: 4 / 3;
        min-height: 300px;
        max-height: 440px;
    }
    .banner-slide-caption {
        top: 46%;
        transform: translate3d(0, -50%, 0);
        left: 18px;
        right: 18px;
        max-width: 94%;
    }
    .banner-slide.is-active .banner-slide-caption {
        transform: translate3d(0, -50%, 0);
    }
    .banner-slide-caption h2,
    .banner-slide-caption .banner-title {
        font-size: clamp(1.4rem, 7vw, 1.75rem);
        margin-bottom: 8px;
        max-width: 15ch;
    }
    .banner-slide-caption .banner-subtitle {
        font-size: 12px;
        margin-bottom: 14px;
        -webkit-line-clamp: 3;
    }
    .banner-slide-caption .banner-badge {
        padding: 0;
        font-size: 10px;
        letter-spacing: 0.16em;
        margin-bottom: 8px;
    }
    .banner-slide-caption .banner-cta-btn {
        padding: 10px 16px;
        font-size: 11px;
    }
}

.banner-dots,
.banner-dot {
    display: none !important;
}
.banner-arrows {
    position: absolute;
    top: 50%;
    width: 100%;
    display: flex;
    justify-content: space-between;
    padding: 0 clamp(14px, 2vw, 22px);
    transform: translateY(-50%);
    z-index: 6;
    pointer-events: none;
}
.banner-arrow {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 13px;
    color: #fff;
    pointer-events: all;
    background: rgba(16, 10, 6, 0.4);
    border: 1px solid rgba(255, 255, 255, 0.22);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.22);
    transition: background 0.22s ease, transform 0.22s ease, border-color 0.22s ease;
}
.banner-arrow:hover {
    background: #A96818;
    border-color: #A96818;
    transform: scale(1.05);
    color: #fff;
}

/* Banner trust bar — sits on banner bottom edge */
.banner-trust-bar-section {
    position: absolute;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 25;
    margin: 0;
    padding: 0 clamp(12px, 2vw, 20px);
    pointer-events: none;
    transform: translate3d(0, 50%, 0);
}
.banner-trust-bar-section .container {
    pointer-events: auto;
    max-width: 1280px;
}
.banner-trust-bar {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 0;
    align-items: stretch;
    padding: clamp(16px, 2vw, 22px) clamp(14px, 2vw, 28px);
    border-radius: 16px;
    background: #fff;
    border: 1px solid rgba(42, 26, 14, 0.08);
    box-shadow:
        0 14px 34px rgba(42, 26, 14, 0.12),
        0 2px 8px rgba(42, 26, 14, 0.06);
}
.banner-trust-item {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
    padding: 4px clamp(10px, 1.4vw, 18px);
    text-decoration: none;
    color: inherit;
    border-right: 1px solid #E8E4DE;
}
.banner-trust-item:last-child {
    border-right: none;
}
.banner-trust-item:hover .banner-trust-title {
    color: #A96818;
}
.banner-trust-icon {
    flex-shrink: 0;
    width: 40px;
    height: 40px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #1a120c;
    font-size: 22px;
}
.banner-trust-copy {
    min-width: 0;
}
.banner-trust-title {
    display: block;
    font-size: clamp(12.5px, 1.1vw, 14.5px);
    font-weight: 700;
    color: #1a120c;
    line-height: 1.25;
    letter-spacing: -0.01em;
    transition: color 0.2s ease;
}
.banner-trust-sub {
    display: block;
    margin-top: 2px;
    font-size: clamp(11px, 0.95vw, 12.5px);
    color: #6b7280;
    line-height: 1.35;
}
html[data-theme="dark"] .banner-trust-bar {
    background: #1f1610;
    border-color: rgba(217, 147, 43, 0.22);
    box-shadow: 0 14px 34px rgba(0, 0, 0, 0.4);
}
html[data-theme="dark"] .banner-trust-item {
    border-color: rgba(217, 147, 43, 0.18);
}
html[data-theme="dark"] .banner-trust-icon,
html[data-theme="dark"] .banner-trust-title {
    color: #f8efe2;
}
html[data-theme="dark"] .banner-trust-sub {
    color: #cbb8a2;
}
html[data-theme="dark"] .banner-trust-item:hover .banner-trust-title {
    color: #f2b758;
}

@media (max-width: 991px) {
    .home-banner { margin-bottom: clamp(84px, 12vw, 100px); }
    .banner-trust-bar-section {
        transform: translate3d(0, 62%, 0);
    }
    .banner-trust-bar {
        padding: 14px 10px;
        border-radius: 14px;
    }
    .banner-trust-item {
        gap: 8px;
        padding: 2px 8px;
    }
    .banner-trust-icon {
        width: 34px;
        height: 34px;
        font-size: 18px;
    }
}

@media (max-width: 720px) {
    .home-banner { margin-bottom: clamp(108px, 22vw, 132px); }
    .banner-trust-bar-section {
        transform: translate3d(0, 72%, 0);
    }
    .banner-trust-bar {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px 0;
        padding: 12px 8px;
    }
    .banner-trust-item {
        padding: 8px 10px;
        border-right: none;
        border-bottom: 1px solid #E8E4DE;
    }
    .banner-trust-item:nth-child(odd) {
        border-right: 1px solid #E8E4DE;
    }
    .banner-trust-item:nth-child(n+3) {
        border-bottom: none;
    }
    html[data-theme="dark"] .banner-trust-item,
    html[data-theme="dark"] .banner-trust-item:nth-child(odd) {
        border-color: rgba(217, 147, 43, 0.18);
    }
}

@media (max-width: 420px) {
    .banner-trust-title { font-size: 12px; }
    .banner-trust-sub { font-size: 10.5px; }
    .banner-trust-icon { font-size: 16px; width: 30px; height: 30px; }
}

/* Brands Strip */
.brands-strip { padding: 50px 0 30px; background: #FDFBF8; }
.brands-card { background: #fff; border: 1px solid #eee; border-radius: 14px; padding: 24px 30px; box-shadow: 0 2px 12px rgba(0,0,0,0.03); }
.brands-strip-title { font-size: 14px; font-weight: 700; color: var(--text-dark); margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; }
.brands-strip-title a { font-size: 12px; color: var(--blue-primary); text-decoration: none; font-weight: 600; display: flex; align-items: center; gap: 4px; }
.brands-grid { display: flex; align-items: center; justify-content: center; }
.brands-all-img { width: 100%; max-width: 100%; height: auto; object-fit: contain; }

/* Categories Strip */
.home-categories { padding: 40px 0; background: #FDFBF8; }
.home-section-title { font-size: 1.2rem; font-weight: 700; color: var(--text-dark); margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; }
.home-section-title .section-title-label { display: flex; align-items: center; gap: 12px; }
.home-section-icon {
    width: 40px;
    height: 40px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
    flex-shrink: 0;
    box-shadow: 0 4px 14px rgba(0, 82, 212, 0.12);
}
.home-section-icon.collections {
    background: linear-gradient(135deg, #F8F3EA 0%, #C5D9F5 100%);
    color: #A96818;
}
.home-section-icon.popular {
    background: linear-gradient(135deg, #FEF3C7 0%, #FDE68A 100%);
    color: #D97706;
    box-shadow: 0 4px 14px rgba(217, 119, 6, 0.15);
}
.home-section-title a { font-size: 13px; color: var(--blue-primary); text-decoration: none; font-weight: 600; display: flex; align-items: center; gap: 5px; }
.home-section-title a:hover { color: var(--blue-mid); }
.home-categories {
    padding: 56px 0 28px;
    background:
        radial-gradient(ellipse 80% 60% at 0% 0%, rgba(217, 147, 43, 0.08), transparent 55%),
        radial-gradient(ellipse 70% 50% at 100% 100%, rgba(169, 104, 24, 0.06), transparent 50%),
        linear-gradient(180deg, #FDFBF8 0%, #F7F1E8 100%);
}
html[data-theme="dark"] .home-categories {
    background:
        radial-gradient(ellipse 80% 60% at 0% 0%, rgba(217, 147, 43, 0.12), transparent 55%),
        linear-gradient(180deg, #16100c 0%, #1f1610 100%);
}
.collections-head {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 28px;
}
.collections-head-copy h2 {
    margin: 0;
    font-size: clamp(1.15rem, 2vw, 1.45rem);
    font-weight: 750;
    letter-spacing: -0.02em;
    line-height: 1.15;
    color: #1a120c;
}
html[data-theme="dark"] .collections-head-copy h2 { color: #f8efe2; }
.collections-head-kicker {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin: 0 0 8px;
    font-size: 10.5px;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: #A96818;
}
.collections-head-kicker::before {
    content: '';
    width: 18px;
    height: 2px;
    background: #D9932B;
    border-radius: 2px;
}
.collections-hot-pill {
    display: inline-flex;
    align-items: center;
    margin-left: 2px;
    padding: 2px 7px;
    border-radius: 4px;
    background: #ef4444;
    color: #fff;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 0.06em;
    line-height: 1.2;
}
.home-products .collections-head,
.home-mega-deals .collections-head {
    margin-bottom: 22px;
}
.collections-head-sub {
    margin: 8px 0 0;
    max-width: 400px;
    font-size: 12.5px;
    line-height: 1.5;
    color: #6b5a4a;
}
html[data-theme="dark"] .collections-head-sub { color: #cbb8a2; }
.collections-head-link {
    flex-shrink: 0;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 9px 14px;
    border-radius: 999px;
    background: #1a120c;
    color: #fff !important;
    text-decoration: none !important;
    font-size: 12px;
    font-weight: 650;
    transition: background 0.25s ease, transform 0.25s ease;
}
.collections-head-link:hover {
    background: #A96818;
    transform: translateY(-1px);
}
html[data-theme="dark"] .collections-head-link {
    background: #D9932B;
    color: #1a120c !important;
}
.collections-runway-wrap {
    position: relative;
    margin-left: 0;
    margin-right: 0;
    overflow: hidden;
}
.collections-runway {
    --collections-gap: 16px;
    --collections-per-view: 3;
    display: grid;
    grid-auto-flow: column;
    grid-auto-columns: calc((100% - (var(--collections-per-view) - 1) * var(--collections-gap)) / var(--collections-per-view));
    gap: var(--collections-gap);
    overflow-x: auto;
    overflow-y: hidden;
    scroll-snap-type: x mandatory;
    scroll-padding-inline: 0;
    padding: 6px 0 10px;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: none;
}
.collections-runway::-webkit-scrollbar { display: none; }
.collection-panel {
    position: relative;
    display: block;
    width: 100%;
    height: clamp(340px, 48vh, 480px);
    border-radius: 22px;
    overflow: hidden;
    text-decoration: none;
    scroll-snap-align: start;
    scroll-snap-stop: always;
    background: #160f0a;
    isolation: isolate;
    transform: translateZ(0);
}
.collection-panel-media,
.collection-panel-media img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
.collection-panel-media img {
    transform: scale(1.04);
    transition: transform 0.7s cubic-bezier(0.16, 1, 0.3, 1), filter 0.45s ease;
    filter: saturate(1.05) contrast(1.02);
}
.collection-panel:hover .collection-panel-media img {
    transform: scale(1.12);
    filter: saturate(1.12) contrast(1.05);
}
.collection-panel-fallback {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(160deg, #3a2719, #1a120c);
    color: #f2b758;
    font-size: 48px;
}
.collection-panel-veil {
    position: absolute;
    inset: 0;
    background:
        linear-gradient(180deg, rgba(12, 8, 5, 0.15) 0%, rgba(12, 8, 5, 0.05) 35%, rgba(12, 8, 5, 0.88) 100%);
    z-index: 1;
    pointer-events: none;
    transition: background 0.35s ease;
}
.collection-panel:hover .collection-panel-veil {
    background:
        linear-gradient(180deg, rgba(12, 8, 5, 0.08) 0%, rgba(12, 8, 5, 0.12) 40%, rgba(12, 8, 5, 0.92) 100%);
}
.collection-panel-index {
    position: absolute;
    top: 14px;
    left: 14px;
    z-index: 2;
    font-size: 10.5px;
    font-weight: 700;
    letter-spacing: 0.1em;
    color: rgba(255, 255, 255, 0.78);
    background: rgba(0, 0, 0, 0.28);
    border: 1px solid rgba(255, 255, 255, 0.18);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    padding: 5px 9px;
    border-radius: 999px;
}
.collection-panel-body {
    position: absolute;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 2;
    padding: 18px 16px 16px;
}
.collection-panel-title {
    margin: 0 0 6px;
    font-size: clamp(0.95rem, 1.35vw, 1.15rem);
    font-weight: 700;
    letter-spacing: -0.015em;
    line-height: 1.2;
    color: #fff;
}
.collection-panel-meta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}
.collection-panel-count {
    font-size: 11.5px;
    color: rgba(255, 255, 255, 0.78);
    font-weight: 500;
}
.collection-panel-go {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #fff;
    color: #1a120c;
    font-size: 12px;
    transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), background 0.25s ease, color 0.25s ease;
}
.collection-panel:hover .collection-panel-go {
    background: #D9932B;
    color: #fff;
    transform: translateX(4px);
}
.collections-head-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}
.collections-nav {
    display: inline-flex;
    gap: 8px;
}
.collections-nav button {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    border: 1.5px solid rgba(169, 104, 24, 0.35);
    background: #fff;
    color: #A96818;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: background 0.2s ease, color 0.2s ease, border-color 0.2s ease;
}
.collections-nav button:hover {
    background: #A96818;
    color: #fff;
    border-color: #A96818;
}
html[data-theme="dark"] .collections-nav button {
    background: #271c14;
    color: #f2b758;
    border-color: rgba(217, 147, 43, 0.35);
}
.collections-dots {
    display: none;
    justify-content: center;
    gap: 7px;
    margin-top: 14px;
}
.collections-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    border: none;
    padding: 0;
    background: rgba(169, 104, 24, 0.28);
    cursor: pointer;
    transition: width 0.25s ease, background 0.25s ease;
}
.collections-dot.is-active {
    width: 20px;
    border-radius: 99px;
    background: #A96818;
}
html[data-theme="dark"] .collections-dot { background: rgba(217, 147, 43, 0.28); }
html[data-theme="dark"] .collections-dot.is-active { background: #D9932B; }
@media (max-width: 992px) {
    .home-categories { padding: 40px 0 22px; }
    .collections-head { margin-bottom: 18px; gap: 14px; }
    .collections-runway {
        --collections-per-view: 2;
        --collections-gap: 12px;
    }
    .collection-panel {
        height: 280px;
        border-radius: 18px;
    }
    .collection-panel-title { font-size: 1rem; }
    .collection-panel-body { padding: 16px 14px 14px; }
}
@media (max-width: 640px) {
    .home-categories { padding: 32px 0 18px; }
    .collections-head {
        flex-direction: row;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 14px;
    }
    .collections-head-copy { min-width: 0; flex: 1; }
    .collections-head-kicker { margin-bottom: 4px; font-size: 9.5px; }
    .collections-head-copy h2 { font-size: 1.05rem; }
    .collections-head-sub { display: none; }
    .collections-head-actions { flex-shrink: 0; gap: 8px; }
    .collections-head-link {
        padding: 8px 11px;
        font-size: 11px;
    }
    .collections-nav button {
        width: 34px;
        height: 34px;
        font-size: 12px;
    }
    .collections-runway {
        --collections-per-view: 1;
        --collections-gap: 10px;
        padding: 2px 0 4px;
    }
    .collection-panel {
        height: auto;
        aspect-ratio: 16 / 10;
        min-height: 210px;
        max-height: 260px;
        border-radius: 16px;
    }
    .collection-panel-index {
        top: 10px;
        left: 10px;
        font-size: 9.5px;
        padding: 4px 8px;
    }
    .collection-panel-body { padding: 14px 12px 12px; }
    .collection-panel-title {
        font-size: 0.95rem;
        margin-bottom: 4px;
    }
    .collection-panel-count { font-size: 11px; }
    .collection-panel-go {
        width: 30px;
        height: 30px;
        font-size: 11px;
    }
    .collection-panel-fallback { font-size: 34px; }
    .collections-dots { display: flex; }
}

/* Best Sellers */
.home-products { padding: 45px 0; background: #fff; }

/* Mega Deals */
.home-mega-deals { padding: 45px 0; background: linear-gradient(135deg, #FDFBF8 0%, #fff 50%, #F8F3EA 100%); }
.mega-deals-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; }
.mega-deals-header .mega-title { display: flex; align-items: center; gap: 10px; }
.mega-deals-header .mega-title h2 { font-size: 1.2rem; font-weight: 700; color: #1a1a2e; }
.mega-deals-header .mega-title .fire-icon { font-size: 22px; color: #ef4444; animation: pulse 1.5s infinite; }
@keyframes pulse { 0%,100% { transform: scale(1); } 50% { transform: scale(1.15); } }
.mega-deals-header .mega-badge { background: #ef4444; color: #fff; font-size: 10px; font-weight: 700; padding: 4px 10px; border-radius: 4px; text-transform: uppercase; letter-spacing: 0.5px; }
.mega-deals-header a { font-size: 13px; color: var(--blue-primary); text-decoration: none; font-weight: 600; display: flex; align-items: center; gap: 5px; }
.mega-deals-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; }
.mega-deal-card { background: #fff; border: 1px solid #eee; border-radius: 12px; overflow: hidden; transition: all 0.3s; position: relative; display: flex; flex-direction: column; }
.mega-deal-card:hover { transform: translateY(-4px); box-shadow: 0 8px 28px rgba(0,0,0,0.08); border-color: #ef4444; }
.mega-deal-img-wrap { position: relative; background: #f8f9fb; padding: 0; aspect-ratio: 1 / 1; overflow: hidden; }
.mega-deal-img-wrap a { display: block; width: 100%; height: 100%; }
.mega-deal-img-wrap img { display: block; width: 100%; height: 100%; object-fit: cover; object-position: center; }
.mega-deal-img-wrap .deal-discount { position: absolute; top: 10px; left: 10px; background: #ef4444; color: #fff; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 4px; }
.mega-deal-body { padding: 14px; flex: 1; display: flex; flex-direction: column; }
.mega-deal-category { font-size: 10px; color: var(--blue-primary); font-weight: 600; text-transform: uppercase; margin-bottom: 4px; }
.mega-deal-title { font-size: 13px; font-weight: 600; color: #1a1a2e; margin-bottom: 8px; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; text-decoration: none; }
.mega-deal-title:hover { color: var(--blue-primary); }
.mega-deal-pricing { margin-top: auto; display: flex; align-items: center; gap: 10px; margin-bottom: 12px; }
.mega-deal-pricing .deal-price { font-size: 16px; font-weight: 800; color: #ef4444; }
.mega-deal-pricing .original-price { font-size: 12px; color: #bbb; text-decoration: line-through; }
.mega-deal-btn { display: flex; align-items: center; justify-content: center; gap: 6px; padding: 10px; background: linear-gradient(135deg, #ef4444, #dc2626); color: #fff; border: none; border-radius: 8px; font-size: 11px; font-weight: 600; cursor: pointer; transition: all 0.2s; width: 100%; font-family: 'Poppins', sans-serif; }
.mega-deal-btn:hover { background: linear-gradient(135deg, #dc2626, #b91c1c); }
@media (max-width: 992px) { .mega-deals-grid { grid-template-columns: repeat(3, 1fr); } }
@media (max-width: 768px) { .mega-deals-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; } }

/* Dark theme — Weekly Deals + Shop by Collection */
html[data-theme="dark"] .home-mega-deals {
    background:
        radial-gradient(ellipse 70% 50% at 100% 0%, rgba(239, 68, 68, 0.08), transparent 55%),
        linear-gradient(180deg, #16100c 0%, #1a120c 100%) !important;
}
html[data-theme="dark"] .home-categories {
    background:
        radial-gradient(ellipse 80% 60% at 0% 0%, rgba(217, 147, 43, 0.12), transparent 55%),
        linear-gradient(180deg, #16100c 0%, #1f1610 100%) !important;
}
html[data-theme="dark"] .collections-head-copy h2,
html[data-theme="dark"] .home-mega-deals .collections-head-copy h2 {
    color: #f8efe2 !important;
}
html[data-theme="dark"] .collections-head-kicker { color: #f2b758 !important; }
html[data-theme="dark"] .collections-head-sub { color: #cbb8a2 !important; }
html[data-theme="dark"] .collections-head-link {
    background: #D9932B !important;
    background-image: none !important;
    color: #1a120c !important;
    border: none !important;
    box-shadow: none !important;
    text-shadow: none !important;
}
html[data-theme="dark"] .collections-head-link:hover {
    background: #E8B45A !important;
    color: #1a120c !important;
}
html[data-theme="dark"] .collections-nav button,
html[data-theme="dark"] .collections-nav button:hover {
    background: #271c14 !important;
    background-image: none !important;
    color: #f2b758 !important;
    border: 1.5px solid rgba(217, 147, 43, 0.35) !important;
    box-shadow: none !important;
    text-shadow: none !important;
    filter: none !important;
    transform: none !important;
}
html[data-theme="dark"] .collections-nav button:hover {
    background: #A96818 !important;
    color: #fff !important;
    border-color: #A96818 !important;
}
html[data-theme="dark"] .collection-panel {
    background: #160f0a !important;
    border: 1px solid rgba(217, 147, 43, 0.18);
    box-shadow: 0 10px 28px rgba(0, 0, 0, 0.35);
}
html[data-theme="dark"] .collection-panel-media,
html[data-theme="dark"] .collection-panel-media img {
    background: transparent !important;
    background-color: transparent !important;
    background-image: none !important;
    opacity: 1 !important;
    visibility: visible !important;
    display: block !important;
    z-index: 0;
}
html[data-theme="dark"] .collection-panel-media img {
    filter: saturate(1.12) contrast(1.06) brightness(1.08) !important;
    -webkit-filter: saturate(1.12) contrast(1.06) brightness(1.08) !important;
}
html[data-theme="dark"] .collection-panel:hover .collection-panel-media img {
    filter: saturate(1.18) contrast(1.08) brightness(1.1) !important;
    -webkit-filter: saturate(1.18) contrast(1.08) brightness(1.1) !important;
}
html[data-theme="dark"] .collection-panel-veil {
    background:
        linear-gradient(180deg, rgba(12, 8, 5, 0.08) 0%, rgba(12, 8, 5, 0.12) 38%, rgba(12, 8, 5, 0.72) 100%) !important;
    z-index: 1;
}
html[data-theme="dark"] .collection-panel-title,
html[data-theme="dark"] .collection-panel-count,
html[data-theme="dark"] .collection-panel-index { color: #fff !important; }
html[data-theme="dark"] .collection-panel-go {
    background: #fff !important;
    background-image: none !important;
    color: #1a120c !important;
}
html[data-theme="dark"] .collection-panel:hover .collection-panel-go {
    background: #D9932B !important;
    color: #fff !important;
}
html[data-theme="dark"] .mega-deal-card {
    background: #1f1610 !important;
    border-color: rgba(217, 147, 43, 0.22) !important;
    color: #f3e9dc !important;
}
html[data-theme="dark"] .mega-deal-card:hover {
    border-color: #ef4444 !important;
    box-shadow: 0 10px 28px rgba(0, 0, 0, 0.4) !important;
}
html[data-theme="dark"] .mega-deal-img-wrap { background: #271c14 !important; }
html[data-theme="dark"] .mega-deal-body { background: transparent !important; }
html[data-theme="dark"] .mega-deal-category { color: #f2b758 !important; }
html[data-theme="dark"] .mega-deal-title { color: #f8efe2 !important; }
html[data-theme="dark"] .mega-deal-title:hover { color: #f2b758 !important; }
html[data-theme="dark"] .mega-deal-pricing .deal-price { color: #ff6b6b !important; }
html[data-theme="dark"] .mega-deal-pricing .original-price { color: #8a7a6a !important; }
html[data-theme="dark"] .mega-deal-btn,
html[data-theme="dark"] .mega-deal-btn:hover {
    background: linear-gradient(135deg, #ef4444, #dc2626) !important;
    background-image: linear-gradient(135deg, #ef4444, #dc2626) !important;
    color: #fff !important;
    border: none !important;
    box-shadow: 0 4px 14px rgba(239, 68, 68, 0.35) !important;
    text-shadow: none !important;
    filter: none !important;
}

.products-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; }

/* ===== Skincare split promo ===== */
.skincare-split {
    padding: clamp(24px, 3.5vw, 40px) 0 clamp(36px, 5vw, 56px);
    background: #F7F2EA;
}
html[data-theme="dark"] .skincare-split {
    background: #0f0c09;
}
.skincare-split-wrap {
    position: relative;
    display: block;
    min-height: clamp(460px, 58vw, 560px);
    border-radius: 24px;
    overflow: hidden;
    isolation: isolate;
    background: #1a120c;
}
.skincare-split-media {
    position: absolute;
    inset: 0;
    z-index: 0;
    background: #1a120c;
    min-height: 100%;
    overflow: hidden;
}
.skincare-split-media::after {
    content: '';
    position: absolute;
    inset: 0;
    z-index: 1;
    background:
        linear-gradient(90deg, rgba(12, 9, 6, 0.88) 0%, rgba(12, 9, 6, 0.62) 38%, rgba(12, 9, 6, 0.18) 68%, rgba(12, 9, 6, 0.08) 100%),
        linear-gradient(180deg, rgba(12, 9, 6, 0.15) 0%, transparent 35%, rgba(12, 9, 6, 0.55) 100%);
    pointer-events: none;
}
.skincare-split-media picture {
    display: block;
    width: 100%;
    height: 100%;
    position: absolute;
    inset: 0;
}
.skincare-split-media img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: 68% center;
    display: block;
    transform: scale(1.03);
}
.skincare-split-content {
    position: relative;
    z-index: 2;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    min-height: clamp(460px, 58vw, 560px);
    padding: clamp(28px, 4vw, 48px) clamp(22px, 4vw, 56px) clamp(26px, 3.5vw, 40px);
    color: #fff;
    background: none;
    overflow: visible;
    box-sizing: border-box;
}
.skincare-split-content::before,
.skincare-split-content::after {
    display: none;
}
.skincare-split-tag {
    position: relative;
    display: block;
    width: fit-content;
    font-family: 'Syne', 'Manrope', sans-serif;
    font-size: clamp(1.65rem, 3.2vw, 2.35rem);
    font-weight: 800;
    letter-spacing: -0.03em;
    text-transform: none;
    color: #fffaf3;
    margin: 0 0 10px;
    line-height: 1.1;
}
.skincare-split-tag::before {
    display: none;
}
.skincare-split-content h2 {
    position: relative;
    font-family: 'Manrope', 'Poppins', sans-serif;
    font-size: clamp(1.05rem, 1.8vw, 1.35rem);
    font-weight: 600;
    line-height: 1.35;
    letter-spacing: -0.01em;
    margin: 0 0 14px;
    color: rgba(255, 246, 232, 0.92);
    max-width: 18ch;
}
.skincare-split-content h2 em {
    font-style: normal;
    color: #f2b758;
}
.skincare-split-lead {
    position: relative;
    font-family: 'Manrope', 'Poppins', sans-serif;
    font-size: clamp(13.5px, 1.15vw, 15.5px);
    font-weight: 500;
    color: rgba(255, 246, 232, 0.72);
    line-height: 1.55;
    margin: 0 0 22px;
    max-width: 36ch;
}
.skincare-split-list {
    display: none;
}
.skincare-split-btns {
    position: relative;
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: clamp(22px, 3vw, 34px);
}
.skincare-split-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 20px;
    font-family: 'Manrope', sans-serif;
    font-size: 13.5px;
    font-weight: 700;
    text-decoration: none;
    border-radius: 999px;
    transition: transform 0.22s ease, background 0.22s ease, color 0.22s ease, border-color 0.22s ease, box-shadow 0.22s ease;
}
.skincare-split-btn--fill {
    background: #fffaf3;
    color: #1a120c;
    border: none;
    box-shadow: 0 10px 28px rgba(0, 0, 0, 0.22);
}
.skincare-split-btn--fill:hover {
    transform: translateY(-2px);
    background: #f2b758;
    color: #120e0b;
}
.skincare-split-btn--line {
    background: rgba(255, 255, 255, 0.08);
    color: #fff6e8;
    border: 1.5px solid rgba(255, 246, 232, 0.4);
    backdrop-filter: blur(8px);
}
.skincare-split-btn--line:hover {
    background: rgba(255, 255, 255, 0.14);
    border-color: #f2b758;
    color: #fff;
}
.skincare-split-trust {
    position: relative;
    z-index: 3;
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 0;
    margin: -28px clamp(14px, 2.5vw, 28px) 0;
    padding: 0;
    background:
        linear-gradient(180deg, rgba(60, 28, 6, 0.22) 0%, rgba(169, 104, 24, 0.14) 50%, rgba(42, 22, 6, 0.35) 100%),
        url('<?php echo BASE_URL; ?>assets/images/wood-grain-bg.jpg');
    background-size: cover;
    background-position: center;
    border: none;
    border-radius: 16px;
    box-shadow: 0 16px 40px rgba(42, 26, 14, 0.22);
    overflow: hidden;
}
.skincare-split-trust a,
.skincare-trust-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 18px 12px;
    background: transparent;
    border: none;
    border-right: 1px solid rgba(255, 255, 255, 0.18);
    border-radius: 0;
    text-decoration: none;
    color: #fff;
    box-shadow: none;
    transition: background 0.2s ease;
    box-sizing: border-box;
    position: relative;
    text-align: center;
}
.skincare-split-trust a:last-child,
.skincare-trust-item:last-child {
    border-right: none;
}
.skincare-split-trust a:hover,
.skincare-trust-item:hover {
    background: rgba(255, 255, 255, 0.08);
    border-color: rgba(255, 255, 255, 0.18);
    transform: none;
    box-shadow: none;
}
.skincare-trust-icon {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.18);
    border: 1px solid rgba(255, 255, 255, 0.22);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
    flex-shrink: 0;
    transition: background 0.2s ease, transform 0.2s ease;
    backdrop-filter: blur(6px);
}
.skincare-split-trust a:hover .skincare-trust-icon,
.skincare-trust-item:hover .skincare-trust-icon {
    background: rgba(255, 255, 255, 0.28);
    color: #fff;
    transform: scale(1.06);
}
.skincare-trust-body {
    flex: 0 1 auto;
    min-width: 0;
}
.skincare-split-trust strong {
    display: block;
    font-family: 'Manrope', sans-serif;
    font-size: 13px;
    font-weight: 700;
    color: #fff;
    line-height: 1.25;
    white-space: normal;
    overflow: visible;
    text-overflow: unset;
}
.skincare-split-trust span {
    display: block;
    font-size: 11px;
    color: rgba(255, 255, 255, 0.78);
    line-height: 1.35;
    margin-top: 3px;
    white-space: normal;
    overflow: visible;
    text-overflow: unset;
}
.skincare-trust-arrow {
    display: none !important;
}
@media (max-width: 992px) {
    .skincare-split-wrap {
        min-height: 420px;
    }
    .skincare-split-content {
        min-height: 420px;
        justify-content: flex-end;
        padding-bottom: 24px;
    }
    .skincare-split-media img {
        object-position: 60% center;
    }
    .skincare-split-media::after {
        background:
            linear-gradient(180deg, rgba(12, 9, 6, 0.25) 0%, rgba(12, 9, 6, 0.45) 45%, rgba(12, 9, 6, 0.88) 100%);
    }
    .skincare-split-content h2 {
        max-width: none;
    }
    .skincare-split-trust {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        margin-top: -22px;
    }
    .skincare-split-trust a,
    .skincare-trust-item {
        border-right: 1px solid rgba(255, 255, 255, 0.18);
        border-bottom: 1px solid rgba(255, 255, 255, 0.18);
    }
    .skincare-split-trust a:nth-child(2n),
    .skincare-trust-item:nth-child(2n) {
        border-right: none;
    }
    .skincare-split-trust a:nth-child(n+3),
    .skincare-trust-item:nth-child(n+3) {
        border-bottom: none;
    }
}
@media (max-width: 640px) {
    .skincare-split {
        padding: 18px 0 28px;
    }
    .skincare-split-wrap {
        border-radius: 18px;
        min-height: 380px;
    }
    .skincare-split-content {
        min-height: 380px;
        padding: 22px 18px 20px;
    }
    .skincare-split-tag {
        font-size: clamp(1.45rem, 7vw, 1.85rem);
        margin-bottom: 8px;
    }
    .skincare-split-content h2 {
        font-size: 1rem;
        margin-bottom: 10px;
        max-width: none;
    }
    .skincare-split-lead {
        font-size: 13px;
        margin-bottom: 18px;
        max-width: none;
    }
    .skincare-split-btns {
        margin-bottom: 18px;
        gap: 10px;
    }
    .skincare-split-btn {
        padding: 11px 16px;
        font-size: 13px;
    }
    .skincare-split-trust {
        margin: -18px 10px 0;
        border-radius: 14px;
    }
    .skincare-split-trust a,
    .skincare-trust-item {
        padding: 14px 10px;
        gap: 8px;
    }
    .skincare-trust-icon {
        width: 40px;
        height: 40px;
        font-size: 15px;
    }
    .skincare-split-trust strong {
        font-size: 12.5px;
    }
    .skincare-split-trust span {
        font-size: 10.5px;
    }
}
@media (max-width: 400px) {
    .skincare-split-wrap,
    .skincare-split-content {
        min-height: 360px;
    }
    .skincare-split-btn {
        width: 100%;
    }
    .skincare-split-trust {
        grid-template-columns: 1fr 1fr;
    }
}

/* Trust Strip */
.trust-strip { background: var(--light-bg); border-top: 1px solid #eee; border-bottom: 1px solid #eee; padding: 24px 0; }
.trust-strip-grid { display: flex; justify-content: center; gap: 50px; flex-wrap: nowrap; }
.trust-strip-item { display: flex; align-items: center; gap: 10px; }
.trust-strip-item i { font-size: 24px; color: var(--blue-primary); }
.trust-strip-item div strong { display: block; font-size: 12px; color: var(--text-dark); font-weight: 700; }
.trust-strip-item div span { font-size: 10px; color: #777; }

/* About Preview — editorial overlap layout */
.home-about {
    padding: clamp(32px, 5vw, 48px) 0;
    background: #f4f7fc;
    position: relative;
    overflow: hidden;
}
.home-about::before {
    content: '';
    position: absolute;
    width: 520px;
    height: 520px;
    top: -180px;
    right: -120px;
    background: radial-gradient(circle, rgba(0, 82, 212, 0.07) 0%, transparent 68%);
    pointer-events: none;
}
.home-about-shell {
    position: relative;
    display: grid;
    grid-template-columns: 1fr;
    gap: 0;
}
.home-about-panel {
    position: relative;
    z-index: 3;
    padding: 0 4px;
    display: flex;
    min-height: 0;
}
.home-about-panel-inner {
    background: #fff;
    border-radius: 18px;
    padding: clamp(20px, 3vw, 26px);
    box-shadow: 0 16px 40px rgba(0, 41, 104, 0.08);
    border: 1px solid rgba(0, 82, 212, 0.08);
    width: 100%;
    display: flex;
    flex-direction: column;
    box-sizing: border-box;
}
.home-about-copy {
    flex-shrink: 0;
}
.home-about-tag {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: #A96818;
    margin-bottom: 8px;
}
.home-about-tag::before {
    content: '';
    width: 28px;
    height: 2px;
    background: linear-gradient(90deg, #A96818, #D9932B);
    border-radius: 2px;
}
.home-about-panel h2 {
    font-size: clamp(1.35rem, 2.5vw, 1.7rem);
    font-weight: 800;
    color: #0f172a;
    line-height: 1.2;
    letter-spacing: -0.02em;
    margin: 0 0 8px;
}
.home-about-panel h2 em {
    font-style: normal;
    color: #A96818;
}
.home-about-lead {
    font-size: 13.5px;
    color: #334155;
    line-height: 1.6;
    margin: 0 0 12px;
    font-weight: 500;
}
.home-about-text {
    font-size: 13px;
    color: #64748b;
    line-height: 1.65;
    margin: 0 0 16px;
}
.home-about-facts {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 8px;
    margin-bottom: 12px;
    align-content: start;
}
.home-about-fact {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 12px;
    border-radius: 12px;
    background: linear-gradient(135deg, #F8FAFF 0%, #FAF6EE 100%);
    border: 1px solid #F8F3EA;
    min-width: 0;
}
.home-about-fact i {
    width: 32px;
    height: 32px;
    border-radius: 10px;
    background: #A96818;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    flex-shrink: 0;
    box-shadow: 0 4px 12px rgba(179, 120, 18, 0.2);
}
.home-about-fact div {
    min-width: 0;
}
.home-about-fact strong {
    display: block;
    font-size: 11.5px;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 2px;
    line-height: 1.3;
}
.home-about-fact span {
    display: block;
    font-size: 10.5px;
    color: #64748b;
    line-height: 1.35;
}
.home-about-cta {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
    margin-top: 14px;
    padding-top: 0;
    flex-shrink: 0;
}
.home-about-cta a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 9px 16px;
    border-radius: 10px;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
    white-space: nowrap;
}
.home-about-cta .btn-main {
    background: #A96818;
    color: #fff;
    box-shadow: 0 6px 18px rgba(179, 120, 18, 0.28);
}
.home-about-cta .btn-main:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 24px rgba(179, 120, 18, 0.35);
    color: #fff;
    background: #8C5B09;
}
.home-about-cta .btn-ghost {
    background: transparent;
    color: #A96818;
    border: 1.5px solid #EFE0CA;
}
.home-about-cta .btn-ghost:hover {
    background: #FAF6EE;
    border-color: #A96818;
}
.home-about-photo {
    position: relative;
    height: 220px;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 12px 32px rgba(15, 23, 42, 0.12);
}
.home-about-photo img {
    width: 100%;
    height: 100%;
    min-height: 0;
    object-fit: cover;
    object-position: center;
    display: block;
}
.home-about-photo-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(15, 23, 42, 0.05) 0%, rgba(0, 41, 104, 0.72) 100%);
    pointer-events: none;
}
.home-about-photo-meta {
    position: absolute;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 2;
    padding: 14px 16px;
    color: #fff;
}
.home-about-photo-meta p {
    margin: 0;
    font-size: 12px;
    line-height: 1.5;
    color: rgba(255, 255, 255, 0.92);
    max-width: 420px;
    display: flex;
    align-items: flex-start;
    gap: 8px;
}
.home-about-photo-meta p i {
    margin-top: 2px;
    flex-shrink: 0;
    font-size: 13px;
}
.home-about-strip {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 0;
    margin-top: 18px;
    background: #fff;
    border-radius: 16px;
    border: 1px solid #F8F3EA;
    overflow: hidden;
    box-shadow: 0 12px 32px rgba(0, 65, 168, 0.06);
}
.home-about-strip-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 14px;
    border-right: 1px solid #EEF2F8;
    min-width: 0;
}
.home-about-strip-item:last-child { border-right: none; }
.home-about-strip-item i {
    color: #A96818;
    font-size: 18px;
    flex-shrink: 0;
}
.home-about-strip-item strong {
    display: block;
    font-size: 12px;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 2px;
}
.home-about-strip-item span {
    display: block;
    font-size: 11px;
    color: #64748b;
    line-height: 1.35;
}
@media (min-width: 992px) {
    .home-about-shell {
        grid-template-columns: minmax(0, 1.15fr) minmax(0, 0.85fr);
        gap: 24px;
        align-items: stretch;
    }
    .home-about-panel,
    .home-about-photo {
        min-height: 440px;
        height: auto;
    }
    .home-about-panel {
        margin-bottom: 0;
        padding: 0;
    }
    .home-about-panel-inner {
        padding: 24px 26px;
        height: 100%;
        min-height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
    }
    .home-about-photo img {
        height: 100%;
    }
}
@media (max-width: 991px) {
    .home-about-shell {
        gap: 20px;
    }
    .home-about-panel {
        margin-bottom: 0;
        order: 2;
    }
    .home-about-photo {
        order: 1;
    }
    .home-about-strip {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    .home-about-strip-item:nth-child(2) { border-right: none; }
    .home-about-strip-item:nth-child(-n+2) { border-bottom: 1px solid #EEF2F8; }
}
@media (max-width: 576px) {
    .home-about-facts {
        grid-template-columns: 1fr;
    }
    .home-about-cta {
        flex-direction: column;
    }
    .home-about-cta a {
        width: 100%;
        justify-content: center;
    }
    .home-about-strip {
        grid-template-columns: 1fr;
    }
    .home-about-strip-item {
        border-right: none;
        border-bottom: 1px solid #EEF2F8;
    }
    .home-about-strip-item:last-child {
        border-bottom: none;
    }
}

/* Testimonials */
.home-testimonials { padding: 50px 0; background: var(--light-bg); }
.testimonials-slider-wrap { position: relative; max-width: 700px; margin: 0 auto; min-height: 320px; }
.testimonial-card { background: #fff; border: 1px solid #eee; border-radius: 16px; padding: 36px; text-align: center; animation: fadeInTestimonial 0.4s ease; box-shadow: 0 4px 16px rgba(0,0,0,0.04); position: relative; min-height: 260px; display: flex; flex-direction: column; justify-content: center; }
.testimonial-card::before { content: '\201C'; position: absolute; top: 14px; left: 28px; font-size: 4rem; color: var(--blue-light); font-family: Georgia, serif; line-height: 1; }
@keyframes fadeInTestimonial { from { opacity: 0; transform: scale(0.97); } to { opacity: 1; transform: scale(1); } }
.testimonial-stars { color: #f5a623; font-size: 16px; margin-bottom: 16px; letter-spacing: 2px; }
.testimonial-text { font-size: 14px; color: #444; line-height: 1.8; margin-bottom: 20px; font-style: italic; position: relative; z-index: 1; }
.testimonial-divider { width: 40px; height: 2px; background: var(--blue-primary); margin: 0 auto 16px; border-radius: 2px; }
.testimonial-author { display: flex; align-items: center; gap: 12px; justify-content: center; }
.testimonial-avatar { width: 42px; height: 42px; border-radius: 50%; background: var(--blue-primary); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 15px; font-weight: 700; }
.testimonial-author-info h4 { font-size: 13px; font-weight: 700; color: var(--text-dark); text-align: left; }
.testimonial-author-info span { font-size: 11px; color: #888; }
.testimonials-nav { display: flex; justify-content: center; gap: 12px; margin-top: 20px; }
.testimonial-arrow { width: 38px; height: 38px; border-radius: 50%; border: 1.5px solid #ddd; background: #fff; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 13px; color: var(--blue-primary); transition: all 0.2s; }
.testimonial-arrow:hover { background: var(--blue-primary); color: #fff; border-color: var(--blue-primary); }

/* Responsive */
@media (max-width: 992px) {
    .products-grid { grid-template-columns: repeat(3, 1fr); }
    .home-about-grid { grid-template-columns: 1fr; }
    .brands-grid { gap: 20px; }
    .trust-strip-grid { gap: 24px; }
}

@media (max-width: 768px) {
    .products-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; }
    .categories-grid { grid-template-columns: repeat(2, 1fr); gap: 10px; }
    .category-card-image { height: 100%; object-fit: cover; object-position: center; }
    .trust-strip-grid { gap: 16px; overflow-x: auto; flex-wrap: nowrap; padding: 0 10px; scrollbar-width: none; }
    .trust-strip-grid::-webkit-scrollbar { display: none; }
    .trust-strip-item { flex-shrink: 0; }
    .trust-strip-item.hide-mobile { display: none; }
    .banner-dots { display: none; }
    .banner-arrows { display: none; }
    .brands-grid { gap: 16px; }
    .brand-item { font-size: 14px; }
    .home-about-polaroid { max-width: 240px; }
    .brands-all-img { max-height: none; width: 100%; height: auto; }
    .brands-card { padding: 16px 14px; }
}

/* ==========================================================================
   Home Page — latest scroll animations (reveal / blur / stagger / parallax)
   ========================================================================== */
:root {
    --home-ease: cubic-bezier(0.16, 1, 0.3, 1);
    --home-dur: 0.85s;
}
.anim-reveal,
.anim-reveal-scale,
.anim-reveal-left,
.anim-reveal-right,
.anim-reveal-blur,
.anim-reveal-up {
    opacity: 0;
    filter: blur(8px);
    transition:
        opacity var(--home-dur) var(--home-ease),
        transform var(--home-dur) var(--home-ease),
        filter calc(var(--home-dur) * 0.9) var(--home-ease);
    will-change: opacity, transform, filter;
}
.anim-reveal,
.anim-reveal-up {
    transform: translate3d(0, 40px, 0);
}
.anim-reveal-scale {
    transform: scale3d(0.92, 0.92, 1) translate3d(0, 28px, 0);
}
.anim-reveal-left {
    transform: translate3d(-48px, 18px, 0);
}
.anim-reveal-right {
    transform: translate3d(48px, 18px, 0);
}
.anim-reveal-blur {
    transform: translate3d(0, 24px, 0);
    filter: blur(12px);
}
.anim-active {
    opacity: 1 !important;
    filter: blur(0) !important;
    transform: translate3d(0, 0, 0) scale3d(1, 1, 1) !important;
}

/* Stagger children when parent enters viewport */
.anim-stagger > * {
    opacity: 0;
    filter: blur(6px);
    transform: translate3d(0, 28px, 0);
    transition:
        opacity 0.7s var(--home-ease),
        transform 0.7s var(--home-ease),
        filter 0.65s var(--home-ease);
    transition-delay: calc(var(--stagger-i, 0) * 70ms);
}
.anim-active.anim-stagger > *,
.anim-active .anim-stagger > * {
    opacity: 1;
    filter: blur(0);
    transform: translate3d(0, 0, 0);
}
.anim-stagger > *:nth-child(1) { --stagger-i: 0; }
.anim-stagger > *:nth-child(2) { --stagger-i: 1; }
.anim-stagger > *:nth-child(3) { --stagger-i: 2; }
.anim-stagger > *:nth-child(4) { --stagger-i: 3; }
.anim-stagger > *:nth-child(5) { --stagger-i: 4; }
.anim-stagger > *:nth-child(6) { --stagger-i: 5; }
.anim-stagger > *:nth-child(7) { --stagger-i: 6; }
.anim-stagger > *:nth-child(8) { --stagger-i: 7; }
.anim-stagger > *:nth-child(9) { --stagger-i: 8; }
.anim-stagger > *:nth-child(10) { --stagger-i: 9; }
.anim-stagger > *:nth-child(11) { --stagger-i: 10; }
.anim-stagger > *:nth-child(12) { --stagger-i: 11; }

/* Section rhythm — soft rise as blocks enter */
.home-scroll-section {
    opacity: 0;
    transform: translate3d(0, 32px, 0);
    filter: blur(4px);
    transition:
        opacity 0.9s var(--home-ease),
        transform 0.9s var(--home-ease),
        filter 0.8s var(--home-ease);
}
.home-scroll-section.anim-active {
    opacity: 1;
    transform: none;
    filter: none;
}

/* Parallax media (JS updates --parallax-y) */
.anim-parallax {
    overflow: hidden;
}
.anim-parallax > img,
.anim-parallax img {
    transform: translate3d(0, var(--parallax-y, 0px), 0) scale(1.08);
    transition: transform 0.12s linear;
    will-change: transform;
}

/* Native scroll-timeline where supported */
@supports (animation-timeline: view()) {
    .home-scroll-section:not(.anim-active) {
        animation: homeViewRise linear both;
        animation-timeline: view();
        animation-range: entry 0% entry 40%;
    }
    @keyframes homeViewRise {
        from { opacity: 0; transform: translate3d(0, 36px, 0); filter: blur(6px); }
        to { opacity: 1; transform: none; filter: none; }
    }
}

/* Micro-interaction hover polish */
.mega-deal-card {
    transition: transform 0.35s var(--home-ease), box-shadow 0.35s ease;
}
.mega-deal-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 16px 32px rgba(0, 0, 0, 0.1);
}
.skincare-trust-item {
    transition: transform 0.32s var(--home-ease), background-color 0.28s ease, box-shadow 0.28s ease;
}
.skincare-trust-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 28px rgba(139, 69, 19, 0.12);
}
.home-about-strip-item {
    transition: transform 0.3s var(--home-ease), background-color 0.25s ease;
}
.home-about-strip-item:hover {
    transform: translateY(-4px);
}
.category-icon-item,
.collections-panel {
    transition: transform 0.3s var(--home-ease);
}
.category-icon-item:hover {
    transform: translateY(-4px) scale(1.04);
}
.banner-trust-item {
    transition: transform 0.3s var(--home-ease), opacity 0.3s ease;
}

/* Accessibility: respect user preferences for reduced motion */
@media (prefers-reduced-motion: reduce) {
    .anim-reveal, .anim-reveal-scale, .anim-reveal-left, .anim-reveal-right,
    .anim-reveal-blur, .anim-reveal-up, .home-scroll-section,
    .anim-stagger > * {
        opacity: 1 !important;
        transform: none !important;
        filter: none !important;
        transition: none !important;
        animation: none !important;
    }
    .anim-parallax img {
        transform: none !important;
    }
}
</style>

<!-- Banner Slider -->
<section class="home-banner">
    <?php if (!empty($banners)): ?>
    <div class="banner-viewport">
    <div class="banner-slider" id="bannerSlider">
        <?php foreach ($banners as $idx => $banner): 
            $isVid = ($banner['media_type'] ?? '') === 'video' || !empty($banner['video_url']);
            $vidSrc = trim($banner['video_url'] ?? '');
            $hasLink = !empty($banner['link']);
            $bannerLink = $hasLink ? htmlspecialchars(strpos($banner['link'], 'http') === 0 ? $banner['link'] : BASE_URL . ltrim($banner['link'], '/')) : BASE_URL . 'shop.php';

            // Custom or fallback title, subtitle, button text
            $bannerTitle = trim($banner['title'] ?? '');
            $bannerSubtitle = trim($banner['subtitle'] ?? '');
            $bannerButton = trim($banner['button_text'] ?? '') ?: 'Explore Now';
            $bannerBadge = $isVid ? 'Acoustic Audio' : 'Acoustic Audio';

            if (empty($bannerTitle)) {
                $bannerTitle = $isVid ? 'Premium Audio. Power. Lifestyle.' : 'Acoustic Audio — Sound, Power & Lifestyle';
            }
            if (empty($bannerSubtitle)) {
                $bannerSubtitle = $isVid
                    ? 'Wireless speakers, earbuds, headphones, fast charging, and smart desk essentials designed for everyday performance.'
                    : 'Discover portable speakers, noise-cancelling earbuds, GaN chargers, and smart lifestyle gear from Acoustic Audio.';
            }
        ?>
        <div class="banner-slide <?php echo $idx === 0 ? 'is-active' : ''; ?>" data-media-type="<?php echo $isVid ? 'video' : 'image'; ?>">
            <div class="banner-slide-media-wrap">
                <?php if ($isVid): ?>
                    <?php 
                    // Check if YouTube
                    if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/)|youtu\.be\/)([a-zA-Z0-9_-]+)/', $vidSrc, $ytMatches)):
                        $ytId = $ytMatches[1];
                    ?>
                        <iframe src="https://www.youtube.com/embed/<?php echo $ytId; ?>?autoplay=1&mute=1&loop=1&playlist=<?php echo $ytId; ?>&controls=0&showinfo=0&rel=0&modestbranding=1&playsinline=1&enablejsapi=1" 
                                allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen playsinline webkit-playsinline></iframe>
                    <?php 
                    // Check if Vimeo
                    elseif (preg_match('/vimeo\.com\/(?:video\/)?([0-9]+)/', $vidSrc, $vmMatches)):
                        $vmId = $vmMatches[1];
                    ?>
                        <iframe src="https://player.vimeo.com/video/<?php echo $vmId; ?>?autoplay=1&muted=1&loop=1&background=1&playsinline=1" 
                                allow="autoplay; fullscreen; picture-in-picture" allowfullscreen playsinline webkit-playsinline></iframe>
                    <?php 
                    // Direct Video file (uploaded or direct URL)
                    else: 
                        $finalVidUrl = (strpos($vidSrc, 'http') === 0) ? $vidSrc : BASE_URL . ltrim($vidSrc, '/');
                    ?>
                        <video class="banner-autoplay-video"
                               src="<?php echo htmlspecialchars($finalVidUrl); ?>"
                               autoplay muted loop playsinline webkit-playsinline x5-playsinline x5-video-player-type="h5"
                               preload="<?php echo $idx === 0 ? 'auto' : 'metadata'; ?>">
                        </video>
                    <?php endif; ?>
                <?php else: ?>
                    <img src="<?php echo htmlspecialchars(media_image_url($banner['image'])); ?>"
                         alt="<?php echo htmlspecialchars($bannerTitle); ?>"
                         class="banner-slide-img"
                         <?php if ($idx === 0): ?>fetchpriority="high" loading="eager" decoding="sync"<?php else: ?>loading="lazy" decoding="async"<?php endif; ?>>
                <?php endif; ?>

                <!-- Clickable Background Link Target -->
                <a href="<?php echo $bannerLink; ?>" class="banner-slide-hitbox" aria-label="<?php echo htmlspecialchars($bannerTitle); ?>"></a>

                <!-- High-contrast Protective Dark Gradient Overlay -->
                <div class="banner-slide-overlay"></div>

                <!-- Text Overlay on Image/Video -->
                <div class="banner-slide-caption">
                    <span class="banner-badge"><i class="fas <?php echo $isVid ? 'fa-play-circle' : 'fa-certificate'; ?>"></i> <?php echo htmlspecialchars($bannerBadge); ?></span>
                    <h2 class="banner-title"><?php echo htmlspecialchars($bannerTitle); ?></h2>
                    <p class="banner-subtitle"><?php echo htmlspecialchars($bannerSubtitle); ?></p>
                    <a href="<?php echo $bannerLink; ?>" class="banner-cta-btn">
                        <?php echo htmlspecialchars($bannerButton); ?> <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        </div>
    </div>
    <div class="banner-arrows">
        <span class="banner-arrow" onclick="prevSlide()"><i class="fas fa-chevron-left"></i></span>
        <span class="banner-arrow" onclick="nextSlide()"><i class="fas fa-chevron-right"></i></span>
    </div>
    <?php else: ?>
    <div class="lumak-hero-fallback">
        <div class="container lumak-hero-grid">
            <div class="lumak-hero-text">
                <span class="lumak-hero-badge"><i class="fas fa-shopping-bag"></i> <?php echo STORE_TAGLINE; ?></span>
                <h1>Welcome to <span class="lumak-gradient">BRAVEX INNOVATIONS</span></h1>
                <p>Premium audio, power &amp; charging, and smart lifestyle products from Acoustic Audio — by <?php echo STORE_OWNER; ?>.</p>
                <div class="lumak-hero-btns">
                    <a href="<?php echo BASE_URL; ?>shop.php" class="lumak-btn-primary">Shop Now <i class="fas fa-arrow-right"></i></a>
                    <a href="<?php echo BASE_URL; ?>shop.php" class="lumak-btn-outline">Explore Collections <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="lumak-hero-image">
                <?php echo render_asset_image('assets/images/pic02.png', [
                    'alt' => 'BRAVEX INNOVATIONS Online Shopping',
                    'fetchpriority' => 'high',
                    'loading' => 'eager',
                    'decoding' => 'sync',
                    'onerror' => "this.src='" . asset_image_url('assets/images/logo.png') . "'",
                ]); ?>
            </div>
        </div>
    </div>
    <style>
    .lumak-hero-fallback { padding: 50px 0 110px; min-height: 380px; background: linear-gradient(135deg, #FDFBF8 0%, #F8F3EA 60%, #FAF6EE 100%); position: relative; overflow: hidden; }
    .lumak-hero-fallback::before { content: ''; position: absolute; inset: 0; background: radial-gradient(circle at 20% 30%, rgba(179,120,18,0.08) 0%, transparent 50%), radial-gradient(circle at 80% 70%, rgba(61,127,232,0.1) 0%, transparent 40%); pointer-events: none; }
    .lumak-hero-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; align-items: center; position: relative; z-index: 1; }
    .lumak-hero-badge { display: inline-flex; align-items: center; gap: 6px; background: rgba(179,120,18,0.1); color: #A96818; font-size: 12px; font-weight: 600; padding: 6px 14px; border-radius: 20px; margin-bottom: 16px; }
    .lumak-hero-text h1 { font-size: 2.2rem; font-weight: 800; color: #1a1a2e; line-height: 1.2; margin-bottom: 14px; }
    .lumak-gradient { background: linear-gradient(135deg, #A96818, #D9932B); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
    .lumak-hero-text p { font-size: 15px; color: #555; margin-bottom: 24px; line-height: 1.7; }
    .lumak-hero-btns { display: flex; gap: 12px; flex-wrap: wrap; }
    .lumak-btn-primary { display: inline-flex; align-items: center; gap: 8px; padding: 13px 28px; background: linear-gradient(135deg, #A96818, #8A5010); color: #fff; border-radius: 10px; font-size: 14px; font-weight: 600; text-decoration: none; transition: all 0.3s; }
    .lumak-btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(179,120,18,0.35); }
    .lumak-btn-outline { display: inline-flex; align-items: center; gap: 8px; padding: 13px 28px; background: #fff; color: #A96818; border: 2px solid #A96818; border-radius: 10px; font-size: 14px; font-weight: 600; text-decoration: none; transition: all 0.3s; }
    .lumak-btn-outline:hover { background: #FAF6EE; }
    .lumak-hero-image img { width: 100%; max-height: 360px; object-fit: contain; filter: drop-shadow(0 20px 40px rgba(179,120,18,0.2)); }
    @media (max-width: 768px) { .lumak-hero-grid { grid-template-columns: 1fr; text-align: center; } .lumak-hero-btns { justify-content: center; } .lumak-hero-text h1 { font-size: 1.6rem; } }
    </style>
    <?php endif; ?>

<!-- Trust bar — anchored to banner video bottom -->
<div class="banner-trust-bar-section" aria-label="Store benefits">
    <div class="container">
        <div class="banner-trust-bar anim-reveal-blur anim-stagger">
            <div class="banner-trust-item">
                <span class="banner-trust-icon" aria-hidden="true"><i class="fas fa-truck"></i></span>
                <span class="banner-trust-copy">
                    <strong class="banner-trust-title">Fast Delivery</strong>
                    <span class="banner-trust-sub">Worldwide shipping</span>
                </span>
            </div>
            <div class="banner-trust-item">
                <span class="banner-trust-icon" aria-hidden="true"><i class="fas fa-shield-alt"></i></span>
                <span class="banner-trust-copy">
                    <strong class="banner-trust-title">Secure Payment</strong>
                    <span class="banner-trust-sub">Multiple payment options</span>
                </span>
            </div>
            <div class="banner-trust-item">
                <span class="banner-trust-icon" aria-hidden="true"><i class="fas fa-award"></i></span>
                <span class="banner-trust-copy">
                    <strong class="banner-trust-title">Quality Guaranteed</strong>
                    <span class="banner-trust-sub">Genuine Acoustic Audio products</span>
                </span>
            </div>
            <div class="banner-trust-item">
                <span class="banner-trust-icon" aria-hidden="true"><i class="fas fa-headset"></i></span>
                <span class="banner-trust-copy">
                    <strong class="banner-trust-title">Dedicated Support</strong>
                    <span class="banner-trust-sub">Quick &amp; friendly assistance</span>
                </span>
            </div>
        </div>
    </div>
</div>
</section>

<!-- Weekly Deals -->
<?php if ($megaDealsEnabled && !empty($megaDeals)): ?>
<section class="home-mega-deals home-scroll-section">
    <div class="container">
        <div class="collections-head anim-reveal">
            <div class="collections-head-copy">
                <p class="collections-head-kicker">Limited time <span class="collections-hot-pill">HOT</span></p>
                <h2>Weekly Deals</h2>
                <p class="collections-head-sub">Grab this week’s hottest discounts on audio, power, and lifestyle gear.</p>
            </div>
            <div class="collections-head-actions">
                <a href="<?php echo BASE_URL; ?>shop.php?deals=hot-deals" class="collections-head-link">View all <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
        <div class="mega-deals-grid anim-reveal anim-stagger">
            <?php foreach ($megaDeals as $deal): ?>
            <div class="mega-deal-card">
                <div class="mega-deal-img-wrap">
                    <a href="<?php echo BASE_URL; ?>product.php?slug=<?php echo htmlspecialchars($deal['slug']); ?>">
                        <?php if ($deal['image']): ?>
                        <img src="<?php echo htmlspecialchars(media_image_url($deal['image'])); ?>" alt="<?php echo htmlspecialchars($deal['name']); ?>" loading="lazy">
                        <?php else: ?>
                        <img src="<?php echo asset_image_url('assets/images/logo.png'); ?>" alt="" style="opacity:0.3;">
                        <?php endif; ?>
                    </a>
                    <span class="deal-discount"><?php echo round((($deal['original_price'] - $deal['deal_price']) / $deal['original_price']) * 100); ?>% OFF</span>
                </div>
                <div class="mega-deal-body">
                    <span class="mega-deal-category"><?php echo htmlspecialchars($deal['category_name'] ?? ''); ?></span>
                    <a href="<?php echo BASE_URL; ?>product.php?slug=<?php echo htmlspecialchars($deal['slug']); ?>" class="mega-deal-title">
                        <?php echo htmlspecialchars($deal['name']); ?>
                    </a>
                    <div class="mega-deal-pricing">
                        <span class="deal-price"><?php echo format_price($deal['deal_price']); ?></span>
                        <span class="original-price"><?php echo format_price($deal['original_price']); ?></span>
                    </div>
                    <form action="<?php echo BASE_URL; ?>controllers/CartController.php" method="POST">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="product_id" value="<?php echo $deal['product_id']; ?>">
                        <input type="hidden" name="quantity" value="1">
                        <input type="hidden" name="redirect_url" value="<?php echo BASE_URL; ?>">
                        <button type="submit" class="mega-deal-btn"><i class="fas fa-shopping-cart"></i> Add to Cart</button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Shop By Collection -->
<section class="home-categories home-scroll-section" aria-label="Shop by collection">
    <div class="container">
        <div class="collections-head anim-reveal">
            <div class="collections-head-copy">
                <p class="collections-head-kicker">Acoustic Audio</p>
                <h2>Shop by Collection</h2>
                <p class="collections-head-sub">Browse speakers, earbuds, power, and smart desk gear — swipe through the runway.</p>
            </div>
            <div class="collections-head-actions">
                <div class="collections-nav" aria-label="Scroll collections">
                    <button type="button" id="collectionsPrev" aria-label="Previous collections"><i class="fas fa-arrow-left"></i></button>
                    <button type="button" id="collectionsNext" aria-label="Next collections"><i class="fas fa-arrow-right"></i></button>
                </div>
                <a href="<?php echo BASE_URL; ?>shop.php" class="collections-head-link">View all <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
        <div class="collections-runway-wrap anim-reveal">
            <div class="collections-runway" id="collectionsRunway">
                <?php
                $collectionCats = array_values(array_filter($categories ?? [], static function ($c) {
                    return !empty($c['slug']) && strtolower((string)($c['slug'] ?? '')) !== 'audio';
                }));
                $collectionCats = array_slice($collectionCats, 0, 6);
                $collectionIndex = 0;
                foreach ($collectionCats as $cat):
                    $collectionIndex++;
                    $catIcon = resolve_category_icon($cat['name'] ?? '', $cat['slug'] ?? '', $categoryIconBarConfig);
                    $catImg = trim((string)($cat['image'] ?? ''));
                    $catCount = null;
                    try {
                        if (!isset($categoryDAL)) {
                            $categoryDAL = new CategoryDAL();
                        }
                        $catCount = (int)$categoryDAL->getProductCount((int)$cat['id']);
                    } catch (Exception $e) {
                        $catCount = null;
                    }
                ?>
                <a href="<?php echo BASE_URL; ?>shop.php?category=<?php echo htmlspecialchars($cat['slug']); ?>" class="collection-panel">
                    <div class="collection-panel-media" aria-hidden="true">
                        <?php if ($catImg !== ''): ?>
                        <img src="<?php echo htmlspecialchars(media_image_url($catImg)); ?>" alt="" loading="lazy" decoding="async">
                        <?php else: ?>
                        <div class="collection-panel-fallback"><i class="fas <?php echo htmlspecialchars($catIcon); ?>"></i></div>
                        <?php endif; ?>
                    </div>
                    <div class="collection-panel-veil" aria-hidden="true"></div>
                    <span class="collection-panel-index"><?php echo str_pad((string)$collectionIndex, 2, '0', STR_PAD_LEFT); ?></span>
                    <div class="collection-panel-body">
                        <h3 class="collection-panel-title"><?php echo htmlspecialchars($cat['name']); ?></h3>
                        <div class="collection-panel-meta">
                            <span class="collection-panel-count">
                                <?php echo $catCount !== null ? ($catCount . ' product' . ($catCount === 1 ? '' : 's')) : 'Explore'; ?>
                            </span>
                            <span class="collection-panel-go" aria-hidden="true"><i class="fas fa-arrow-right"></i></span>
                        </div>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
            <div class="collections-dots" id="collectionsDots" aria-hidden="true"></div>
        </div>
    </div>
</section>
<script>
(function () {
    var track = document.getElementById('collectionsRunway');
    if (!track) return;
    var prev = document.getElementById('collectionsPrev');
    var next = document.getElementById('collectionsNext');
    var dotsWrap = document.getElementById('collectionsDots');
    var panels = track.querySelectorAll('.collection-panel');

    function panelStep() {
        var panel = panels[0];
        if (!panel) return 300;
        var styles = window.getComputedStyle(track);
        var gap = parseFloat(styles.columnGap || styles.gap) || 16;
        return panel.getBoundingClientRect().width + gap;
    }
    function scrollByPanel(dir) {
        track.scrollBy({ left: dir * panelStep(), behavior: 'smooth' });
    }
    function currentIndex() {
        var step = panelStep();
        if (step <= 0) return 0;
        return Math.round(track.scrollLeft / step);
    }
    function buildDots() {
        if (!dotsWrap || !panels.length) return;
        dotsWrap.innerHTML = '';
        for (var i = 0; i < panels.length; i++) {
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'collections-dot' + (i === 0 ? ' is-active' : '');
            btn.setAttribute('aria-label', 'Go to collection ' + (i + 1));
            (function (idx) {
                btn.addEventListener('click', function () {
                    track.scrollTo({ left: idx * panelStep(), behavior: 'smooth' });
                });
            })(i);
            dotsWrap.appendChild(btn);
        }
    }
    function syncDots() {
        if (!dotsWrap) return;
        var idx = currentIndex();
        var dots = dotsWrap.querySelectorAll('.collections-dot');
        for (var i = 0; i < dots.length; i++) {
            dots[i].classList.toggle('is-active', i === idx);
        }
    }

    buildDots();
    if (prev) prev.addEventListener('click', function () { scrollByPanel(-1); });
    if (next) next.addEventListener('click', function () { scrollByPanel(1); });
    track.addEventListener('scroll', function () {
        window.clearTimeout(track._dotTimer);
        track._dotTimer = window.setTimeout(syncDots, 60);
    }, { passive: true });
})();
</script>

<!-- Best Sellers -->
<section class="home-products home-scroll-section">
    <div class="container">
        <div class="collections-head anim-reveal">
            <div class="collections-head-copy">
                <p class="collections-head-kicker">Acoustic Audio</p>
                <h2>Popular Picks</h2>
                <p class="collections-head-sub">Customer favorites across speakers, earbuds, chargers, and smart desk essentials.</p>
            </div>
            <div class="collections-head-actions">
                <a href="<?php echo BASE_URL; ?>shop.php?view=all-products" class="collections-head-link">View all products <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
        <div class="products-grid anim-reveal anim-stagger">
            <?php
            $cardContext = ezymart_build_product_card_context($featuredProducts);
            foreach ($featuredProducts as $prod):
                $cardBadge = !empty($prod['featured']) ? 'bestseller' : null;
                include __DIR__ . '/partials/product-card.php';
            endforeach;
            ?>
        </div>
        <?php if (!empty($featuredProducts)): ?>
        <?php require_once __DIR__ . '/partials/product-quick-view.php'; ?>
        <?php endif; ?>
    </div>
</section>

<!-- Shop Everything / Promo Banner -->
<section class="skincare-split home-scroll-section" aria-label="Shop all categories">
    <div class="container">
        <div class="skincare-split-wrap">
            <div class="skincare-split-media anim-parallax" aria-hidden="true">
                <?php echo render_asset_image('assets/images/acoustic-audio-split.jpg', [
                    'alt' => '',
                    'width' => 1400,
                    'height' => 900,
                    'loading' => 'lazy',
                    'decoding' => 'async',
                ]); ?>
            </div>
            <div class="skincare-split-content anim-reveal">
                <span class="skincare-split-tag">Acoustic Audio</span>
                <h2>Sound. Power. <em>Smart Living.</em></h2>
                <p class="skincare-split-lead">Wireless speakers, noise-cancelling earbuds, GaN chargers, power banks, and smart desk essentials for everyday performance.</p>
                <div class="skincare-split-btns">
                    <a href="<?php echo BASE_URL; ?>shop.php" class="skincare-split-btn skincare-split-btn--fill">
                        Shop Catalog <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </a>
                    <?php if (function_exists('is_feature_rfq_enabled') ? is_feature_rfq_enabled() : true): ?>
                    <a href="<?php echo BASE_URL; ?>rfq.php" class="skincare-split-btn skincare-split-btn--line">
                        Bulk / RFQ
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="skincare-split-trust anim-reveal" aria-label="Collection highlights">
            <a href="<?php echo BASE_URL; ?>shop.php?category=speakers" class="skincare-trust-item">
                <div class="skincare-trust-icon"><i class="fas fa-volume-up" aria-hidden="true"></i></div>
                <div class="skincare-trust-body">
                    <strong>Portable &amp; Home Audio</strong>
                    <span>Speakers &amp; soundbars</span>
                </div>
            </a>
            <a href="<?php echo BASE_URL; ?>shop.php?category=chargers-cables" class="skincare-trust-item">
                <div class="skincare-trust-icon"><i class="fas fa-bolt" aria-hidden="true"></i></div>
                <div class="skincare-trust-body">
                    <strong>Fast GaN Charging</strong>
                    <span>Chargers &amp; power banks</span>
                </div>
            </a>
            <a href="<?php echo BASE_URL; ?>shop.php?category=desk-smart-lifestyle" class="skincare-trust-item">
                <div class="skincare-trust-icon"><i class="fas fa-laptop-house" aria-hidden="true"></i></div>
                <div class="skincare-trust-body">
                    <strong>Smart Desk Essentials</strong>
                    <span>Lamps, stands &amp; more</span>
                </div>
            </a>
            <a href="<?php echo BASE_URL; ?>shipping-policy.php" class="skincare-trust-item">
                <div class="skincare-trust-icon"><i class="fas fa-truck" aria-hidden="true"></i></div>
                <div class="skincare-trust-body">
                    <strong>Nationwide Delivery</strong>
                    <span>Fast &amp; reliable shipping</span>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- About Preview -->
<section class="home-about home-scroll-section">
    <div class="container">
        <div class="home-about-shell anim-reveal">
            <div class="home-about-panel">
                <div class="home-about-panel-inner">
                    <div class="home-about-copy anim-reveal-left">
                        <p class="home-about-tag"><?php echo htmlspecialchars(store_owner_company()); ?></p>
                        <h2>About <em><?php echo htmlspecialchars(store_display_name()); ?></em></h2>
                        <p class="home-about-lead">Acoustic Audio brings together portable speakers, wireless earbuds, headphones, fast charging, and smart desk essentials. From flagship wireless sound to GaN chargers and everyday lifestyle tech, we curate performance gear for work, travel, and home.</p>
                    </div>
                    <div class="home-about-facts">
                        <div class="home-about-fact">
                            <i class="fas fa-headphones"></i>
                            <div>
                                <strong>Acoustic Audio</strong>
                                <span>Speakers, earbuds &amp; headphones</span>
                            </div>
                        </div>
                        <div class="home-about-fact">
                            <i class="fas fa-bolt"></i>
                            <div>
                                <strong>Power &amp; Charging</strong>
                                <span>GaN chargers &amp; power banks</span>
                            </div>
                        </div>
                        <div class="home-about-fact">
                            <i class="fas fa-laptop-house"></i>
                            <div>
                                <strong>Smart Lifestyle</strong>
                                <span>Desk lamps, stands &amp; trackers</span>
                            </div>
                        </div>
                        <div class="home-about-fact">
                            <i class="fas fa-boxes"></i>
                            <div>
                                <strong>Retail &amp; Bulk RFQ</strong>
                                <span>Commercial wholesale support</span>
                            </div>
                        </div>
                    </div>
                    <div class="home-about-cta">
                        <a href="<?php echo BASE_URL; ?>shop.php" class="btn-main"><i class="fas fa-shopping-bag"></i> Browse Catalog</a>
                        <a href="<?php echo BASE_URL; ?>about.php" class="btn-ghost"><i class="fas fa-arrow-right"></i> About Us</a>
                    </div>
                </div>
            </div>
            <div class="home-about-photo anim-reveal-right anim-parallax">
                <?php echo render_asset_image('assets/images/bravex-store.jpg', [
                    'alt' => 'BRAVEX INNOVATIONS Heritage Plantations',
                    'width' => 720,
                    'height' => 360,
                    'loading' => 'lazy',
                    'decoding' => 'async',
                ]); ?>
                <div class="home-about-photo-overlay" aria-hidden="true"></div>
                <div class="home-about-photo-meta">
                    <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars(store_address()); ?></p>
                </div>
            </div>
        </div>
        <div class="home-about-strip anim-reveal anim-stagger">
            <div class="home-about-strip-item">
                <i class="fas fa-map-marker-alt"></i>
                <div>
                    <strong>Store Location</strong>
                    <span><?php echo htmlspecialchars(store_address()); ?></span>
                </div>
            </div>
            <div class="home-about-strip-item">
                <i class="fas fa-award"></i>
                <div>
                    <strong>Collections</strong>
                    <span>Audio · Power · Smart Desk</span>
                </div>
            </div>
            <div class="home-about-strip-item">
                <i class="fas fa-plane-departure"></i>
                <div>
                    <strong>Global Shipping</strong>
                    <span>Express international air delivery</span>
                </div>
            </div>
            <div class="home-about-strip-item">
                <i class="fas fa-coins"></i>
                <div>
                    <strong>Multi-Currency</strong>
                    <span>Pay in USD, EUR, GBP, AUD or LKR</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -->
<?php if (!empty($testimonials)): ?>
<section class="home-testimonials home-scroll-section">
    <div class="container">
        <div class="home-section-title anim-reveal">
            <span>What Customers Say</span>
        </div>
        <div class="testimonials-slider-wrap anim-reveal-scale">
            <div class="testimonials-slider" id="testimonialsSlider">
                <?php foreach ($testimonials as $t): ?>
                <div class="testimonial-card">
                    <div class="testimonial-stars">
                        <?php for ($i = 0; $i < $t['rating']; $i++): ?><i class="fas fa-star"></i><?php endfor; ?>
                        <?php for ($i = $t['rating']; $i < 5; $i++): ?><i class="far fa-star"></i><?php endfor; ?>
                    </div>
                    <p class="testimonial-text">"<?php echo htmlspecialchars($t['message']); ?>"</p>
                    <div class="testimonial-divider"></div>
                    <div class="testimonial-author">
                        <div class="testimonial-avatar"><?php echo strtoupper(substr($t['name'], 0, 1)); ?></div>
                        <div class="testimonial-author-info">
                            <h4><?php echo htmlspecialchars($t['name']); ?></h4>
                            <span>Verified Buyer</span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="testimonials-nav">
                <button class="testimonial-arrow" onclick="prevTestimonial()"><i class="fas fa-chevron-left"></i></button>
                <button class="testimonial-arrow" onclick="nextTestimonial()"><i class="fas fa-chevron-right"></i></button>
            </div>
        </div>
    </div>
</section>

<script>
var currentTestimonial = 0;
var totalTestimonials = <?php echo count($testimonials); ?>;
function showTestimonial(index) {
    var cards = document.querySelectorAll('#testimonialsSlider .testimonial-card');
    cards.forEach(function(card, i) { card.style.display = i === index ? 'block' : 'none'; });
}
function nextTestimonial() { currentTestimonial = (currentTestimonial + 1) % totalTestimonials; showTestimonial(currentTestimonial); }
function prevTestimonial() { currentTestimonial = (currentTestimonial - 1 + totalTestimonials) % totalTestimonials; showTestimonial(currentTestimonial); }
showTestimonial(0);
setInterval(nextTestimonial, 4000);
</script>
<?php endif; ?>

<!-- Banner Slider JS -->
<script>
(function() {
    var currentSlide = 0;
    var sliderInterval = null;
    var touchStartX = 0;
    var touchEndX = 0;
    var touchStartY = 0;
    var touchEndY = 0;
    var unlockAttached = false;

    function getBannerSlideCount() {
        var slider = document.getElementById('bannerSlider');
        if (!slider) return 0;
        return slider.querySelectorAll('.banner-slide').length;
    }

    function updateDots() {
        var dots = document.querySelectorAll('#bannerDots .banner-dot');
        dots.forEach(function(d, i) {
            d.classList.remove('active');
            // Restart progress fill animation
            void d.offsetWidth;
            if (i === currentSlide) {
                d.classList.add('active');
            }
        });
    }

    function setActiveSlide(index) {
        var slider = document.getElementById('bannerSlider');
        if (!slider) return;
        var slides = slider.querySelectorAll('.banner-slide');
        var prev = currentSlide;
        slides.forEach(function(slide, i) {
            slide.classList.remove('is-leaving');
            if (i === prev && prev !== index) {
                slide.classList.add('is-leaving');
                slide.classList.remove('is-active');
                window.setTimeout(function() {
                    slide.classList.remove('is-leaving');
                }, 900);
            } else if (i === index) {
                slide.classList.add('is-active');
            } else {
                slide.classList.remove('is-active');
            }
        });
    }

    function markBannerVideoReady(v) {
        if (!v) return;
        v.classList.add('is-ready');
    }

    function configureVideoElement(v) {
        if (!v) return;
        v.muted = true;
        v.defaultMuted = true;
        v.playsInline = true;
        v.setAttribute('muted', '');
        v.setAttribute('playsinline', '');
        v.setAttribute('webkit-playsinline', 'true');
        v.setAttribute('x5-playsinline', 'true');
        if (!v.dataset.readyBound) {
            v.dataset.readyBound = '1';
            var reveal = function() { markBannerVideoReady(v); };
            v.addEventListener('loadeddata', reveal);
            v.addEventListener('canplay', reveal);
            v.addEventListener('playing', reveal);
            if (v.readyState >= 2) reveal();
        }
    }

    function attachMobileInteractionUnlock() {
        if (unlockAttached) return;
        unlockAttached = true;

        var unlockVideos = function() {
            var slider = document.getElementById('bannerSlider');
            if (slider) {
                var slides = slider.querySelectorAll('.banner-slide');
                if (slides[currentSlide]) {
                    var v = slides[currentSlide].querySelector('video');
                    if (v && v.paused) {
                        configureVideoElement(v);
                        v.play().catch(function(){});
                    }
                }
            }
            ['touchstart', 'touchend', 'click', 'scroll', 'pointerdown'].forEach(function(ev) {
                window.removeEventListener(ev, unlockVideos, { capture: true, passive: true });
                document.removeEventListener(ev, unlockVideos, { capture: true, passive: true });
            });
            unlockAttached = false;
        };

        ['touchstart', 'touchend', 'click', 'scroll', 'pointerdown'].forEach(function(ev) {
            window.addEventListener(ev, unlockVideos, { capture: true, passive: true });
            document.addEventListener(ev, unlockVideos, { capture: true, passive: true });
        });
    }

    function playCurrentSlideVideo() {
        var slider = document.getElementById('bannerSlider');
        if (!slider) return;
        var slides = slider.querySelectorAll('.banner-slide');
        slides.forEach(function(s, idx) {
            var v = s.querySelector('video');
            if (v) {
                configureVideoElement(v);
                if (idx === currentSlide) {
                    var p = v.play();
                    if (p !== undefined) {
                        p.catch(function() {
                            // Autoplay restricted on mobile/tablet browser policy
                            configureVideoElement(v);
                            attachMobileInteractionUnlock();
                        });
                    }
                } else {
                    v.pause();
                }
            }
        });
    }

    window.goToSlide = function(index) {
        var slider = document.getElementById('bannerSlider');
        var totalSlides = getBannerSlideCount();
        if (!slider || totalSlides < 1) return;
        var next = ((index % totalSlides) + totalSlides) % totalSlides;
        if (next === currentSlide && slider.querySelector('.banner-slide.is-active')) {
            updateDots();
            playCurrentSlideVideo();
            return;
        }
        setActiveSlide(next);
        currentSlide = next;
        updateDots();
        playCurrentSlideVideo();
        restartAutoplay();
    };

    window.nextSlide = function() {
        var totalSlides = getBannerSlideCount();
        if (totalSlides < 2) return;
        window.goToSlide(currentSlide + 1);
    };

    window.prevSlide = function() {
        var totalSlides = getBannerSlideCount();
        if (totalSlides < 2) return;
        window.goToSlide(currentSlide - 1);
    };

    function stopBannerSlider() {
        if (sliderInterval) {
            clearInterval(sliderInterval);
            sliderInterval = null;
        }
    }

    function restartAutoplay() {
        stopBannerSlider();
        var totalSlides = getBannerSlideCount();
        if (totalSlides > 1) {
            sliderInterval = setInterval(window.nextSlide, 5000);
        }
    }

    function initBannerSlider() {
        stopBannerSlider();
        var slider = document.getElementById('bannerSlider');
        if (!slider) return;

        var totalSlides = getBannerSlideCount();
        currentSlide = 0;
        slider.style.transform = '';
        var slides = slider.querySelectorAll('.banner-slide');
        slides.forEach(function(slide, i) {
            slide.classList.toggle('is-active', i === 0);
            slide.classList.remove('is-leaving');
        });
        updateDots();

        // Ensure all video elements on the page are prepared for mobile autoplay
        slider.querySelectorAll('video').forEach(function(v) {
            configureVideoElement(v);
        });

        playCurrentSlideVideo();

        // Mobile touch swipe gestures
        if (!slider.dataset.touchInit) {
            slider.dataset.touchInit = 'true';
            slider.addEventListener('touchstart', function(e) {
                if (e.touches && e.touches.length === 1) {
                    touchStartX = e.touches[0].clientX;
                    touchStartY = e.touches[0].clientY;
                }
            }, { passive: true });

            slider.addEventListener('touchend', function(e) {
                if (e.changedTouches && e.changedTouches.length === 1) {
                    touchEndX = e.changedTouches[0].clientX;
                    touchEndY = e.changedTouches[0].clientY;
                    var dx = touchStartX - touchEndX;
                    var dy = touchStartY - touchEndY;
                    if (Math.abs(dx) > Math.abs(dy) && Math.abs(dx) > 35) {
                        if (dx > 0) {
                            window.nextSlide();
                        } else {
                            window.prevSlide();
                        }
                    }
                }
            }, { passive: true });

            // Mobile click-to-play fallback on active slide
            slider.addEventListener('click', function(e) {
                var active = slider.querySelector('.banner-slide.is-active video');
                if (active && active.paused) {
                    configureVideoElement(active);
                    active.play().catch(function(){});
                }
            });
        }

        // Viewport intersection: resume on scroll into view, pause when scrolled away on mobile
        if ('IntersectionObserver' in window && !slider.dataset.observerInit) {
            slider.dataset.observerInit = 'true';
            var bannerSec = slider.closest('.home-banner') || slider;
            var bannerObs = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        playCurrentSlideVideo();
                    } else {
                        slider.querySelectorAll('video').forEach(function(v) { v.pause(); });
                    }
                });
            }, { threshold: 0.2 });
            bannerObs.observe(bannerSec);
        }

        restartAutoplay();
    }

    document.addEventListener('turbo:load', initBannerSlider);
    document.addEventListener('turbo:before-visit', stopBannerSlider);

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initBannerSlider);
    } else {
        initBannerSlider();
    }

    // Latest scroll-reveal + light parallax
    function initScrollAnimations() {
        var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var animTargets = document.querySelectorAll(
            '.anim-reveal, .anim-reveal-scale, .anim-reveal-left, .anim-reveal-right, .anim-reveal-blur, .anim-reveal-up, .anim-stagger, .home-scroll-section'
        );
        var parallaxEls = document.querySelectorAll('.anim-parallax');

        if (reduceMotion) {
            animTargets.forEach(function(el) { el.classList.add('anim-active'); });
            return;
        }

        if (!animTargets.length && !parallaxEls.length) return;

        if (!('IntersectionObserver' in window)) {
            animTargets.forEach(function(el) { el.classList.add('anim-active'); });
            return;
        }

        var observer = new IntersectionObserver(function(entries, obs) {
            entries.forEach(function(entry) {
                if (!entry.isIntersecting) return;
                var el = entry.target;
                var delay = parseInt(el.getAttribute('data-anim-delay') || '0', 10);
                if (delay > 0) {
                    window.setTimeout(function() { el.classList.add('anim-active'); }, delay);
                } else {
                    el.classList.add('anim-active');
                }
                obs.unobserve(el);
            });
        }, {
            root: null,
            rootMargin: '0px 0px -8% 0px',
            threshold: 0.08
        });

        var vh = window.innerHeight || document.documentElement.clientHeight;
        var sectionIndex = 0;
        animTargets.forEach(function(el) {
            var rect = el.getBoundingClientRect();
            if (rect.top <= vh * 0.92) {
                el.classList.add('anim-active');
                return;
            }
            if (el.classList.contains('home-scroll-section') && !el.hasAttribute('data-anim-delay')) {
                el.setAttribute('data-anim-delay', String(Math.min(sectionIndex * 50, 180)));
                sectionIndex += 1;
            }
            observer.observe(el);
        });

        // Soft parallax on media blocks
        if (parallaxEls.length) {
            var ticking = false;
            var updateParallax = function() {
                ticking = false;
                var mid = (window.innerHeight || document.documentElement.clientHeight) * 0.5;
                parallaxEls.forEach(function(wrap) {
                    var rect = wrap.getBoundingClientRect();
                    if (rect.bottom < 0 || rect.top > (window.innerHeight || 0)) return;
                    var progress = (mid - (rect.top + rect.height * 0.5)) / mid;
                    var y = Math.max(-28, Math.min(28, progress * 22));
                    wrap.style.setProperty('--parallax-y', y.toFixed(1) + 'px');
                });
            };
            var onScroll = function() {
                if (ticking) return;
                ticking = true;
                window.requestAnimationFrame(updateParallax);
            };
            window.addEventListener('scroll', onScroll, { passive: true });
            window.addEventListener('resize', onScroll, { passive: true });
            updateParallax();
        }
    }

    document.addEventListener('turbo:load', initScrollAnimations);
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initScrollAnimations);
    } else {
        initScrollAnimations();
    }
})();
</script>

<?php require_once __DIR__ . '/partials/footer.php'; ?>

<?php
// Promo Popup Overlay
require_once __DIR__ . '/../dal/SiteSettingsDAL.php';
$promoPopupImage = '';
$promoPopupActive = '0';
try {
    $promoSettingsDAL = new SiteSettingsDAL();
    $promoPopupImage = $promoSettingsDAL->get('promo_popup_image');
    $promoPopupActive = $promoSettingsDAL->get('promo_popup_active');
} catch (Throwable $e) {}
if ($promoPopupActive === '1' && $promoPopupImage):
?>
<div class="promo-popup-overlay" id="promoPopup">
    <div class="promo-popup-content">
        <button class="promo-popup-close" onclick="closePromoPopup()"><i class="fas fa-times"></i></button>
        <img src="<?php echo htmlspecialchars(media_image_url($promoPopupImage)); ?>" alt="Special Offer">
    </div>
</div>
<style>
.promo-popup-overlay {
    position: fixed; top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(0,0,0,0.7);
    z-index: 99999;
    display: flex; align-items: center; justify-content: center;
    backdrop-filter: blur(4px);
    animation: fadeIn 0.3s ease;
    padding: 20px;
}
.promo-popup-content {
    position: relative;
    max-width: 700px;
    max-height: 85vh;
    width: 90%;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 25px 80px rgba(0,0,0,0.4);
    animation: scaleIn 0.35s ease;
}
.promo-popup-content img {
    width: 100%;
    height: auto;
    max-height: 85vh;
    object-fit: contain;
    display: block;
    background: #fff;
}
.promo-popup-close {
    position: absolute;
    top: 12px; right: 12px;
    width: 36px; height: 36px;
    background: #fff;
    color: #333;
    border: none;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.2s;
    z-index: 1;
    box-shadow: 0 2px 10px rgba(0,0,0,0.2);
}
.promo-popup-close:hover { background: #ef4444; color: #fff; transform: scale(1.1); }
@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
@keyframes scaleIn { from { transform: scale(0.85); opacity: 0; } to { transform: scale(1); opacity: 1; } }
@media (max-width: 768px) { .promo-popup-content { max-width: 95%; width: 95%; } }
</style>
<script>
function closePromoPopup() {
    document.getElementById('promoPopup').style.display = 'none';
    sessionStorage.setItem('promoPopupClosed', '1');
}
// Don't show again if already closed in this session
if (sessionStorage.getItem('promoPopupClosed') === '1') {
    document.getElementById('promoPopup').style.display = 'none';
}
</script>
<?php endif; ?>


<script>
// Ensure iOS Safari banner videos autoplay reliably (including Low Power Mode fallback)
(function() {
    function tryPlayBannerVideos() {
        var vids = document.querySelectorAll('video.banner-autoplay-video');
        vids.forEach(function(v) {
            v.muted = true;
            v.defaultMuted = true;
            v.setAttribute('muted', '');
            v.setAttribute('playsinline', '');
            v.setAttribute('webkit-playsinline', '');
            v.playsInline = true;
            var p = v.play();
            if (p && typeof p.catch === 'function') {
                p.catch(function() {});
            }
        });
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', tryPlayBannerVideos);
    } else {
        tryPlayBannerVideos();
    }
    document.addEventListener('touchstart', tryPlayBannerVideos, { once: true, passive: true });
    document.addEventListener('turbo:load', tryPlayBannerVideos);
})();
</script>

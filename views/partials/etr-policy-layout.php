<?php
/**
 * Shared BRAVEX INNOVATIONS policy page layout (hero + content shell).
 *
 * Expected variables before include:
 * - $policyPageTitle (string)
 * - $policyHeroBadge (string)
 * - $policyHeroTitle (string)
 * - $policyHeroLead (string, optional)
 * - $policyUpdated (string, optional)
 * - $policyIcon (string, optional, Font Awesome class without fa- prefix)
 */
if (!isset($policyPageTitle)) {
    $policyPageTitle = 'Policy - BRAVEX INNOVATIONS';
}
$pageTitle = $policyPageTitle;
require_once __DIR__ . '/header.php';

$storeName = store_display_name();
$policyHeroLead = $policyHeroLead ?? '';
$policyUpdated = $policyUpdated ?? 'Last updated: July 2026';
$policyIcon = $policyIcon ?? 'file-alt';

$policyBannerRoot = dirname(dirname(__DIR__));
$policyBannerPath = '';
if (!empty($policyCustomBanner) && is_file($policyBannerRoot . '/' . $policyCustomBanner)) {
    $policyBannerPath = $policyCustomBanner;
} else {
    foreach ([
        'assets/images/acoustic-audio-split.jpg',
        'assets/images/bravex-store.jpg',
        'assets/images/M01.webp',
        'assets/images/about/ezymart-about-banner.webp',
        'assets/images/cinnamon-export-b2b.webp',
        'assets/images/cinnamon-export-b2b.png',
    ] as $candidate) {
        if (is_file($policyBannerRoot . '/' . $candidate)) {
            $policyBannerPath = $candidate;
            break;
        }
    }
}
?>

<style>
.etr-policy-page {
    background: #FDFBF8;
}
html[data-theme="dark"] .etr-policy-page {
    background: #120e0b;
}
.etr-policy-body {
    padding: 0 0 80px;
    position: relative;
    z-index: 3;
}
.etr-policy-card {
    background: #fff;
    border: 1px solid #FFE7D9;
    border-radius: 24px;
    box-shadow: 0 18px 40px rgba(179, 120, 18, 0.08);
    overflow: hidden;
}
.etr-policy-meta {
    padding: 18px 28px;
    border-bottom: 1px solid #FFF1E9;
    background: #FDFBF8;
    font-size: 12px;
    font-weight: 600;
    color: #888;
    letter-spacing: 0.02em;
}
.etr-policy-content {
    padding: clamp(28px, 4vw, 40px);
    color: #444;
    font-size: 14px;
    line-height: 1.85;
}
.etr-policy-content > p:first-child {
    margin-top: 0;
}
.etr-policy-content h2 {
    font-size: clamp(1.15rem, 2.5vw, 1.45rem);
    color: #1f1f1f;
    font-weight: 800;
    margin: 32px 0 12px;
    padding-top: 8px;
}
.etr-policy-content h2:first-child {
    margin-top: 0;
}
.etr-policy-content h3 {
    font-size: 15px;
    color: #A96818;
    font-weight: 700;
    margin: 20px 0 10px;
}
.etr-policy-content p,
.etr-policy-content li {
    color: #555;
}
.etr-policy-content ul,
.etr-policy-content ol {
    margin: 0 0 16px;
    padding-left: 22px;
}
.etr-policy-content li {
    margin-bottom: 8px;
}
.etr-policy-content a {
    color: #A96818;
    font-weight: 600;
    text-decoration: none;
}
.etr-policy-content a:hover {
    text-decoration: underline;
}
.etr-policy-faq-list {
    display: grid;
    gap: 12px;
    margin-bottom: 8px;
}
.etr-policy-faq-item {
    border: 1px solid #FFE7D9;
    border-radius: 14px;
    background: #fff;
    overflow: hidden;
}
.etr-policy-faq-item summary {
    cursor: pointer;
    padding: 16px 18px;
    font-weight: 700;
    color: #1f1f1f;
    list-style: none;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}
.etr-policy-faq-item summary::-webkit-details-marker {
    display: none;
}
.etr-policy-faq-item summary::after {
    content: '+';
    color: #A96818;
    font-size: 18px;
    font-weight: 700;
    flex-shrink: 0;
}
.etr-policy-faq-item[open] summary::after {
    content: '−';
}
.etr-policy-faq-item p,
.etr-policy-faq-item ol {
    margin: 0;
    padding: 0 18px 16px;
}
.etr-policy-links {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 36px;
    padding-top: 24px;
    border-top: 1px solid #FFF1E9;
}
.etr-policy-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 16px;
    border-radius: 999px;
    border: 1px solid #EFE0CA;
    background: #FFF7F2;
    color: #A96818;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    transition: background 0.2s ease, border-color 0.2s ease;
}
.etr-policy-link:hover {
    background: #A96818;
    border-color: #A96818;
    color: #fff;
}
.etr-policy-cta {
    margin-top: 28px;
    background: #FFFFFF;
    border: 1.5px solid #F1E2CE;
    border-radius: 20px;
    padding: 30px 24px;
    text-align: center;
    color: #2A1A0E;
    box-shadow: 0 10px 30px rgba(179, 120, 18, 0.08);
    position: relative;
    overflow: hidden;
}
.etr-policy-cta::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: #A96818;
}
.etr-policy-cta h3 {
    margin: 0 0 8px;
    font-size: 1.25rem;
    font-weight: 800;
    color: #2A1A0E;
}
.etr-policy-cta p {
    margin: 0 auto 18px;
    color: #665548;
    font-size: 13.5px;
    max-width: 580px;
    line-height: 1.6;
}
.etr-policy-cta a {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 11px 22px;
    border-radius: 12px;
    background: #A96818;
    border: 1px solid #A96818;
    color: #ffffff;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    box-shadow: 0 4px 14px rgba(179, 120, 18, 0.25);
    transition: transform 0.2s, background 0.2s, box-shadow 0.2s;
}
.etr-policy-cta a:hover {
    background: #8C5B09;
    border-color: #8C5B09;
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(179, 120, 18, 0.35);
    text-decoration: none;
}
.etr-policy-contact-box {
    margin-top: 20px;
    padding: 18px 20px;
    border-radius: 16px;
    background: #FFF7F2;
    border: 1px solid #FFE7D9;
}
.etr-policy-contact-box ul {
    margin-bottom: 0;
}
@media (max-width: 768px) {
    .etr-policy-content {
        padding: 20px 16px !important;
        font-size: 13px !important;
        line-height: 1.68 !important;
    }
    .etr-policy-content h2 {
        font-size: 1.15rem !important;
        margin: 22px 0 8px !important;
    }
    .etr-policy-content h3 {
        font-size: 13.5px !important;
        margin: 14px 0 6px !important;
    }
    .etr-policy-meta {
        padding: 12px 16px !important;
        font-size: 11px !important;
    }
    .etr-policy-faq-item summary {
        font-size: 13px !important;
        padding: 12px 14px !important;
    }
    .etr-policy-faq-item summary::after {
        font-size: 16px !important;
    }
    .etr-policy-faq-item p,
    .etr-policy-faq-item ol {
        font-size: 12.5px !important;
        padding: 0 14px 12px !important;
        line-height: 1.6 !important;
    }
    .etr-policy-cta {
        padding: 22px 18px !important;
        border-radius: 16px !important;
    }
    .etr-policy-cta h3 {
        font-size: 1.1rem !important;
    }
    .etr-policy-cta p {
        font-size: 12.5px !important;
        margin-bottom: 14px !important;
    }
    .etr-policy-cta a {
        font-size: 12px !important;
        padding: 10px 16px !important;
    }
}
@media (max-width: 480px) {
    .etr-policy-content {
        padding: 16px 14px !important;
        font-size: 12.5px !important;
        line-height: 1.6 !important;
    }
    .etr-policy-content h2 {
        font-size: 1.05rem !important;
    }
}
</style>

<div class="etr-policy-page bx-page-shell">
    <div class="container">
        <?php
        $pageHeroKicker = $policyHeroBadge;
        $pageHeroTitle = htmlspecialchars($policyHeroTitle) . ' <span>' . htmlspecialchars($storeName) . '</span>';
        $pageHeroLead = $policyHeroLead;
        $pageHeroIcon = 'fa-' . ltrim($policyIcon, 'fa-');
        $pageHeroImage = !empty($policyHeroImage) ? $policyHeroImage : $policyBannerPath;
        $pageHeroActions = '';
        include __DIR__ . '/page-hero.php';
        ?>
    </div>

    <section class="etr-policy-body">
        <div class="container">
            <div class="etr-policy-card">
                <div class="etr-policy-meta"><?php echo htmlspecialchars($policyUpdated); ?></div>
                <div class="etr-policy-content">

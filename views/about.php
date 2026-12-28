<?php
$pageTitle = "About Us - BRAVEX INNOVATIONS";
require_once __DIR__ . '/partials/header.php';

$aboutBannerPath = '';
$aboutStoryImagePath = '';
$aboutBannerRoot = dirname(__DIR__);

foreach (['assets/images/bravex-store.jpg', 'assets/images/acoustic-audio-split.jpg', 'assets/images/about/ezymart-about-banner.webp', 'assets/images/about/ezymart-about-banner.jpg'] as $candidate) {
    if (is_file($aboutBannerRoot . '/' . $candidate)) {
        $aboutBannerPath = $candidate;
        break;
    }
}

foreach (['assets/images/acoustic-audio-split.jpg', 'assets/images/M01.webp', 'assets/images/bravex-store.jpg', 'assets/images/about/ezymart-skincare-collection.webp'] as $candidate) {
    if (is_file($aboutBannerRoot . '/' . $candidate)) {
        $aboutStoryImagePath = $candidate;
        break;
    }
}

$storeName = store_display_name();
$tagline = store_tagline();
$ownerCompany = store_owner_company();
$ownerName = store_owner_name();
$ownerTitle = store_owner_title();
$address = store_address();
$email = store_email();
$whatsapp = store_whatsapp();
$phones = store_phones();
$businessReg = store_business_reg();
?>

<style>
.etr-about-page {
    background: linear-gradient(180deg, #FDFBF8 0%, #ffffff 38%, #FAF6EE 100%);
}
.etr-about-hero {
    position: relative;
    overflow: hidden;
    background: linear-gradient(135deg, rgba(36, 23, 14, 0.95) 0%, rgba(179, 120, 18, 0.93) 55%, rgba(212, 175, 55, 0.92) 100%);
    color: #fff;
    padding: clamp(56px, 8vw, 92px) 0;
}
.etr-about-hero.has-banner {
    background: #24170E;
}
.etr-about-hero-media,
.etr-about-hero-overlay {
    position: absolute;
    inset: 0;
}
.etr-about-hero-media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
.etr-about-hero-overlay {
    background:
        linear-gradient(120deg, rgba(40, 16, 3, 0.84) 0%, rgba(84, 31, 6, 0.7) 35%, rgba(179, 120, 18, 0.46) 100%),
        linear-gradient(180deg, rgba(0, 0, 0, 0.18), rgba(0, 0, 0, 0.45));
}
.etr-about-hero .container {
    position: relative;
    z-index: 2;
}
.etr-about-hero-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.4fr) minmax(280px, 0.9fr);
    gap: 28px;
    align-items: center;
}
.etr-about-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    border-radius: 999px;
    border: 1px solid rgba(255, 255, 255, 0.24);
    background: rgba(255, 255, 255, 0.12);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    margin-bottom: 18px;
}
.etr-about-hero h1 {
    font-size: clamp(1.75rem, 2.5vw, 2.3rem);
    line-height: 1.18;
    margin: 0 0 14px;
    font-weight: 800;
}
.etr-about-hero h1 span {
    color: #F2E7D5;
}
.etr-about-hero p {
    max-width: 680px;
    color: rgba(255, 255, 255, 0.9);
    font-size: clamp(13.5px, 1.1vw, 14.5px);
    line-height: 1.7;
    margin: 0 0 22px;
}
.etr-about-hero-actions {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}
.etr-about-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 13px 22px;
    border-radius: 12px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
    transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
}
.etr-about-btn:hover {
    transform: translateY(-2px);
}
.etr-about-btn.primary {
    background: #fff;
    color: #A96818;
    box-shadow: 0 12px 28px rgba(0, 0, 0, 0.16);
}
.etr-about-btn.secondary {
    background: rgba(255, 255, 255, 0.12);
    color: #fff;
    border: 1px solid rgba(255, 255, 255, 0.26);
}
.etr-about-highlight {
    margin: 0 0 28px;
    padding: 0;
    background: transparent;
    border: none;
    box-shadow: none;
    color: #2A1A0E;
}
.etr-about-highlight h3 {
    display: none;
}
.etr-about-highlight-list {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 0;
    background: #fff;
    border: 1px solid rgba(42, 26, 14, 0.08);
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 10px 28px rgba(42, 26, 14, 0.05);
}
html[data-theme="dark"] .etr-about-highlight-list {
    background: #1f1610;
    border-color: rgba(217, 147, 43, 0.22);
    box-shadow: 0 10px 28px rgba(0, 0, 0, 0.35);
}
.etr-about-highlight-item {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 12px;
    padding: clamp(18px, 2.4vw, 26px) clamp(16px, 2vw, 24px);
    border-right: 1px solid rgba(42, 26, 14, 0.08);
}
.etr-about-highlight-item:last-child {
    border-right: none;
}
html[data-theme="dark"] .etr-about-highlight-item {
    border-color: rgba(217, 147, 43, 0.18);
}
.etr-about-highlight-item i {
    width: 44px;
    height: 44px;
    flex-shrink: 0;
    border-radius: 50%;
    background: #FFF8EE;
    border: 1px solid #F0E2CF;
    color: #A96818;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
}
html[data-theme="dark"] .etr-about-highlight-item i {
    background: #362518;
    border-color: rgba(217, 147, 43, 0.28);
    color: #f2b758;
}
.etr-about-highlight-item strong {
    display: block;
    font-family: 'Syne', 'Manrope', sans-serif;
    font-size: 15px;
    font-weight: 800;
    letter-spacing: -0.02em;
    margin: 0 0 4px;
    color: #2A1A0E;
}
html[data-theme="dark"] .etr-about-highlight-item strong {
    color: #f8efe2;
}
.etr-about-highlight-item span {
    display: block;
    color: #6b5344;
    font-size: 13px;
    line-height: 1.45;
    max-width: 28ch;
}
html[data-theme="dark"] .etr-about-highlight-item span {
    color: #cbb8a2;
}
@media (max-width: 720px) {
    .etr-about-highlight-list {
        grid-template-columns: 1fr;
    }
    .etr-about-highlight-item {
        border-right: none;
        border-bottom: 1px solid rgba(42, 26, 14, 0.08);
    }
    .etr-about-highlight-item:last-child {
        border-bottom: none;
    }
    html[data-theme="dark"] .etr-about-highlight-item {
        border-color: rgba(217, 147, 43, 0.18);
    }
}
.etr-about-stats {
    margin-top: 0;
    position: relative;
    z-index: 3;
}
.etr-about-stats-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
}
.etr-about-stat {
    background: #fff;
    border: 1px solid #FFE7D9;
    border-radius: 18px;
    padding: 16px 14px;
    display: flex;
    align-items: center;
    gap: 12px;
    box-shadow: 0 12px 30px rgba(179, 120, 18, 0.08);
    transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
}
.etr-about-stat:hover {
    transform: translateY(-2px);
    box-shadow: 0 16px 36px rgba(179, 120, 18, 0.12);
    border-color: #E6B567;
}
.etr-about-stat-icon {
    width: 44px;
    height: 44px;
    min-width: 44px;
    border-radius: 12px;
    background: linear-gradient(135deg, #FFF8EF 0%, #FAF0E2 100%);
    border: 1px solid #F1E2CE;
    color: #A96818;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
    flex-shrink: 0;
}
.etr-about-stat-info {
    display: flex;
    flex-direction: column;
    min-width: 0;
}
.etr-about-stat-info strong {
    font-size: 1.25rem;
    line-height: 1.15;
    color: #2A1A0E;
    font-weight: 800;
    letter-spacing: -0.01em;
}
.etr-about-stat-info span {
    font-size: 11px;
    color: #7D6B5E;
    font-weight: 600;
    line-height: 1.3;
    margin-top: 2px;
}
.etr-about-body {
    padding: 56px 0 80px;
}
.etr-about-section + .etr-about-section {
    margin-top: 56px;
}
/* ===== Modern Editorial Story Showcase ===== */
.etr-about-story-showcase {
    display: grid;
    grid-template-columns: minmax(0, 44%) minmax(0, 56%);
    background: #fff;
    border: 1px solid #FFE7D9;
    border-radius: 24px;
    box-shadow: 0 16px 44px rgba(179, 120, 18, 0.08);
    overflow: hidden;
    align-items: stretch;
}
.etr-about-story-visual {
    position: relative;
    background: #FAF5EE;
    min-height: 380px;
    height: 100%;
    overflow: hidden;
}
.etr-about-story-visual picture,
.etr-about-story-visual img {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    display: block;
}
.etr-about-story-visual::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, transparent 65%, rgba(30, 21, 16, 0.65) 100%);
    pointer-events: none;
}
.etr-about-story-badge {
    position: absolute;
    bottom: 20px;
    left: 20px;
    z-index: 2;
    display: flex;
    align-items: center;
    gap: 10px;
    background: rgba(30, 21, 16, 0.85);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(212, 175, 55, 0.4);
    padding: 8px 16px;
    border-radius: 12px;
    color: #fff;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
}
.etr-about-story-badge i {
    color: #D9932B;
    font-size: 18px;
}
.etr-about-story-badge strong {
    display: block;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.02em;
    color: #fff;
    line-height: 1.2;
}
.etr-about-story-badge span {
    font-size: 10px;
    color: #F1E5CF;
    line-height: 1.2;
}
.etr-about-story-body {
    padding: clamp(28px, 4vw, 44px);
    display: flex;
    flex-direction: column;
    justify-content: center;
}
.etr-about-story-body h2 {
    margin: 0 0 14px;
    font-size: clamp(1.35rem, 2.5vw, 1.85rem);
    line-height: 1.22;
    color: #1f1f1f;
    font-weight: 800;
}
.etr-about-story-body p {
    color: #555;
    font-size: 13.5px;
    line-height: 1.75;
    margin: 0 0 12px;
}
.etr-about-story-points {
    display: grid;
    gap: 10px;
    margin-top: 16px;
}
.etr-about-story-point {
    display: flex;
    gap: 12px;
    align-items: flex-start;
    background: #FFFBF7;
    border: 1px solid #FFEFE6;
    border-radius: 12px;
    padding: 12px 16px;
    transition: transform 0.2s, border-color 0.2s;
}
.etr-about-story-point:hover {
    transform: translateX(4px);
    border-color: #F1DEC9;
}
.etr-about-point-icon {
    width: 28px;
    height: 28px;
    min-width: 28px;
    border-radius: 50%;
    background: #FAF6EE;
    border: 1px solid #F1E5CF;
    color: #A96818;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    margin-top: 2px;
}
.etr-about-story-point div {
    font-size: 13px;
    color: #444;
    line-height: 1.55;
}
.etr-about-story-point strong {
    color: #2A1A0E;
}
.etr-about-card {
    background: #fff;
    border: 1px solid #FFE7D9;
    border-radius: 20px;
    box-shadow: 0 14px 36px rgba(179, 120, 18, 0.08);
    overflow: hidden;
}
.etr-about-copy {
    padding: 0;
}
.etr-about-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #A96818;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    margin-bottom: 12px;
}
.etr-about-copy h2,
.etr-about-center-head h2 {
    margin: 0 0 14px;
    font-size: clamp(1.35rem, 2.2vw, 1.75rem);
    line-height: 1.25;
    color: #1f1f1f;
    font-weight: 800;
}
.etr-about-copy p,
.etr-about-center-head p {
    color: #5f5f5f;
    font-size: 14px;
    line-height: 1.85;
    margin: 0 0 14px;
}
.etr-about-story-points {
    display: grid;
    gap: 12px;
    margin-top: 20px;
}
.etr-about-story-point {
    display: flex;
    gap: 12px;
    align-items: flex-start;
    background: #fff7f2;
    border: 1px solid #FFE7D9;
    border-radius: 14px;
    padding: 14px 16px;
}
.etr-about-story-point i {
    color: #A96818;
    margin-top: 2px;
}
.etr-about-center-head {
    max-width: 700px;
    text-align: center;
    margin: 0 auto 28px;
}
.etr-about-pillars {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 0;
    background: #fff;
    border: 1px solid rgba(42, 26, 14, 0.08);
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 10px 28px rgba(42, 26, 14, 0.05);
}
html[data-theme="dark"] .etr-about-pillars {
    background: #1f1610;
    border-color: rgba(217, 147, 43, 0.22);
}
.etr-about-mini-card {
    background: transparent;
    border: none;
    border-right: 1px solid rgba(42, 26, 14, 0.08);
    border-radius: 0;
    padding: clamp(20px, 2.6vw, 28px) clamp(16px, 2vw, 24px);
    box-shadow: none;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 12px;
}
.etr-about-mini-card:last-child { border-right: none; }
html[data-theme="dark"] .etr-about-mini-card {
    border-color: rgba(217, 147, 43, 0.18);
}
.etr-about-mini-card i {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #FFF8EE;
    border: 1px solid #F0E2CF;
    color: #A96818;
    font-size: 17px;
    margin-bottom: 0;
}
html[data-theme="dark"] .etr-about-mini-card i {
    background: #362518;
    border-color: rgba(217, 147, 43, 0.28);
    color: #f2b758;
}
.etr-about-mini-card h3 {
    margin: 0 0 6px;
    font-family: 'Syne', 'Manrope', sans-serif;
    font-size: 16px;
    color: #2A1A0E;
    font-weight: 800;
    letter-spacing: -0.02em;
}
html[data-theme="dark"] .etr-about-mini-card h3 { color: #f8efe2; }
.etr-about-mini-card p {
    margin: 0;
    color: #6b5344;
    font-size: 13px;
    line-height: 1.55;
    max-width: 32ch;
}
html[data-theme="dark"] .etr-about-mini-card p { color: #cbb8a2; }

/* ===== Contact Grid Dedicated Styling ===== */
.etr-about-contact-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
}
.etr-about-contact {
    background: #fff;
    border: 1px solid #FFE7D9;
    border-radius: 18px;
    padding: 20px 18px;
    display: flex;
    align-items: flex-start;
    gap: 14px;
    box-shadow: 0 8px 24px rgba(179, 120, 18, 0.05);
    transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
}
.etr-about-contact:hover {
    transform: translateY(-2px);
    box-shadow: 0 14px 34px rgba(179, 120, 18, 0.12);
    border-color: #E6B567;
}
.etr-about-contact-icon {
    width: 44px;
    height: 44px;
    min-width: 44px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #FFF9F3 0%, #FAF0E2 100%);
    border: 1px solid #F1E2CE;
    color: #A96818;
    font-size: 17px;
    flex-shrink: 0;
    box-shadow: 0 4px 12px rgba(179, 120, 18, 0.08);
}
.etr-about-contact-body {
    flex: 1;
    min-width: 0;
}
.etr-about-contact-body h3 {
    margin: 0 0 5px;
    font-size: 15px;
    font-weight: 700;
    color: #2A1A0E;
    line-height: 1.3;
}
.etr-about-contact-body p,
.etr-about-contact-body a,
.etr-about-contact-body span {
    margin: 0;
    color: #665c54;
    font-size: 12.5px;
    line-height: 1.55;
    text-decoration: none;
    display: inline-block;
}
.etr-about-contact-body a {
    color: #A96818;
    font-weight: 600;
    transition: color 0.2s ease;
}
.etr-about-contact-body a:hover {
    color: #8C5B09;
    text-decoration: underline;
}
.etr-about-contact-links {
    display: flex;
    flex-direction: column;
    gap: 4px;
}
.etr-about-contact-links a {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.etr-about-contact-links a.etr-about-wa-link {
    color: #1b8e49;
}
.etr-about-contact-links a.etr-about-wa-link:hover {
    color: #126332;
}

/* ===== Collection grid (strip tiles) ===== */
.etr-about-categories {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 0;
    background: #fff;
    border: 1px solid rgba(42, 26, 14, 0.08);
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 10px 28px rgba(42, 26, 14, 0.05);
}
html[data-theme="dark"] .etr-about-categories {
    background: #1f1610;
    border-color: rgba(217, 147, 43, 0.22);
}
.etr-about-category {
    background: transparent;
    border: none;
    border-right: 1px solid rgba(42, 26, 14, 0.08);
    border-bottom: 1px solid rgba(42, 26, 14, 0.08);
    border-radius: 0;
    padding: clamp(18px, 2.2vw, 24px) clamp(14px, 1.8vw, 20px);
    display: flex;
    align-items: flex-start;
    gap: 14px;
    box-shadow: none;
    text-decoration: none !important;
    transition: background 0.2s ease;
    position: relative;
}
.etr-about-category:nth-child(3n) { border-right: none; }
.etr-about-category:nth-child(n+4) { border-bottom: none; }
html[data-theme="dark"] .etr-about-category {
    border-color: rgba(217, 147, 43, 0.18);
}
.etr-about-category:hover {
    background: rgba(169, 104, 24, 0.06);
    transform: none;
    box-shadow: none;
}
.etr-about-category-icon {
    width: 44px;
    height: 44px;
    min-width: 44px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #FFF8EE;
    border: 1px solid #F0E2CF;
    color: #A96818;
    font-size: 16px;
    flex-shrink: 0;
    box-shadow: none;
}
html[data-theme="dark"] .etr-about-category-icon {
    background: #362518;
    border-color: rgba(217, 147, 43, 0.28);
    color: #f2b758;
}
.etr-about-category-body {
    flex: 1;
    min-width: 0;
}
.etr-about-category-body h3 {
    margin: 0 0 5px;
    font-family: 'Syne', 'Manrope', sans-serif;
    font-size: 15px;
    font-weight: 800;
    color: #2A1A0E;
    line-height: 1.3;
    letter-spacing: -0.02em;
}
html[data-theme="dark"] .etr-about-category-body h3 { color: #f8efe2; }
.etr-about-category-body p {
    margin: 0;
    color: #6b5344;
    font-size: 12.5px;
    line-height: 1.5;
}
html[data-theme="dark"] .etr-about-category-body p { color: #cbb8a2; }
.etr-about-category-arrow {
    align-self: center;
    color: #A96818;
    font-size: 12px;
    margin-left: 4px;
    flex-shrink: 0;
    transition: transform 0.2s ease;
}
.etr-about-category:hover .etr-about-category-arrow {
    transform: translateX(3px);
}

/* ===== Values Section ===== */
.etr-about-values {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 0;
    background: #fff;
    border: 1px solid rgba(42, 26, 14, 0.08);
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 10px 28px rgba(42, 26, 14, 0.05);
}
html[data-theme="dark"] .etr-about-values {
    background: #1f1610;
    border-color: rgba(217, 147, 43, 0.22);
}
.etr-about-value-card {
    background: transparent;
    border: none;
    border-right: 1px solid rgba(42, 26, 14, 0.08);
    border-bottom: 1px solid rgba(42, 26, 14, 0.08);
    border-radius: 0;
    padding: clamp(20px, 2.4vw, 26px) clamp(16px, 2vw, 22px);
    display: flex;
    align-items: flex-start;
    gap: 14px;
    box-shadow: none;
    transition: background 0.2s ease;
    position: relative;
    overflow: visible;
}
.etr-about-value-card:nth-child(2n) { border-right: none; }
.etr-about-value-card:nth-child(n+3) { border-bottom: none; }
html[data-theme="dark"] .etr-about-value-card {
    border-color: rgba(217, 147, 43, 0.18);
}
.etr-about-value-card::before { display: none; }
.etr-about-value-card:hover {
    background: rgba(169, 104, 24, 0.05);
    transform: none;
    box-shadow: none;
}
.etr-about-value-icon {
    width: 44px;
    height: 44px;
    min-width: 44px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #FFF8EE;
    border: 1px solid #F0E2CF;
    color: #A96818;
    font-size: 16px;
    flex-shrink: 0;
    box-shadow: none;
}
html[data-theme="dark"] .etr-about-value-icon {
    background: #362518;
    border-color: rgba(217, 147, 43, 0.28);
    color: #f2b758;
}
.etr-about-value-body {
    flex: 1;
    min-width: 0;
}
.etr-about-value-body h3 {
    margin: 0 0 6px;
    font-family: 'Syne', 'Manrope', sans-serif;
    font-size: 15px;
    font-weight: 800;
    color: #2A1A0E;
    line-height: 1.3;
    letter-spacing: -0.02em;
}
html[data-theme="dark"] .etr-about-value-body h3 { color: #f8efe2; }
.etr-about-value-body p {
    margin: 0;
    color: #6b5344;
    font-size: 13px;
    line-height: 1.55;
}
html[data-theme="dark"] .etr-about-value-body p { color: #cbb8a2; }
.etr-about-contact a:hover {
    color: #A96818;
}
.etr-about-leaders {
    display: grid;
    grid-template-columns: 1fr;
    gap: 20px;
    max-width: 920px;
    margin: 0 auto;
}
.etr-about-leader-card {
    position: relative;
    display: block;
    overflow: visible;
    width: 100%;
    max-width: none;
    margin: 0;
    padding: clamp(22px, 2.8vw, 32px);
    padding-right: clamp(168px, 22vw, 210px);
    background: #fff;
    border: 1px solid rgba(42, 26, 14, 0.08);
    border-radius: 20px;
    box-shadow: 0 10px 28px rgba(42, 26, 14, 0.05);
}
html[data-theme="dark"] .etr-about-leader-card {
    background: #1f1610;
    border-color: rgba(217, 147, 43, 0.22);
}
.etr-about-leader-visual {
    position: absolute;
    top: 18px;
    right: 18px;
    z-index: 2;
    background: transparent;
    display: block;
    padding: 0;
    border: none;
    margin: 0;
}
html[data-theme="dark"] .etr-about-leader-visual {
    background: transparent;
    border: none;
}
.etr-about-leader-visual img,
.etr-about-leader-visual > div {
    width: 132px;
    height: 164px;
    max-width: 132px;
    max-height: 164px;
    object-fit: cover;
    border-radius: 14px;
    border: 3px solid #fff;
    box-shadow: 0 10px 24px rgba(42, 26, 14, 0.16);
    display: block;
}
html[data-theme="dark"] .etr-about-leader-visual img {
    border-color: #2a1f16;
}
.etr-about-leader-copy {
    position: relative;
    z-index: 1;
    padding: 0;
    display: flex;
    flex-direction: column;
    min-height: 180px;
}
.etr-about-leader-label {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #A96818;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    margin-bottom: 8px;
}
.etr-about-leader-copy h3 {
    margin: 0 0 4px;
    font-family: 'Syne', 'Manrope', sans-serif;
    font-size: clamp(1.25rem, 2vw, 1.55rem);
    color: #2A1A0E;
    font-weight: 800;
    letter-spacing: -0.03em;
}
html[data-theme="dark"] .etr-about-leader-copy h3 { color: #f8efe2; }
.etr-about-leader-meta {
    color: #6b5344;
    font-size: 13px;
    line-height: 1.5;
    margin-bottom: 14px;
    font-weight: 600;
}
html[data-theme="dark"] .etr-about-leader-meta { color: #cbb8a2; }
.etr-about-leader-copy p {
    color: #5a4638;
    font-size: 13.5px;
    line-height: 1.7;
    margin: 0 0 10px;
}
html[data-theme="dark"] .etr-about-leader-copy p { color: #d7c6b2; }
.etr-about-signature {
    margin-top: auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
    padding-top: 16px;
    border-top: 1px solid rgba(42, 26, 14, 0.08);
}
html[data-theme="dark"] .etr-about-signature {
    border-color: rgba(217, 147, 43, 0.18);
}
.etr-about-signature strong {
    display: block;
    color: #2A1A0E;
    font-size: 14px;
    font-family: 'Syne', 'Manrope', sans-serif;
    font-weight: 800;
}
html[data-theme="dark"] .etr-about-signature strong { color: #f8efe2; }
.etr-about-signature span {
    color: #6b5344;
    font-size: 12px;
}
html[data-theme="dark"] .etr-about-signature span { color: #cbb8a2; }
.etr-about-signature img {
    max-height: 48px;
    width: auto;
    object-fit: contain;
}
.etr-about-cta {
    background: linear-gradient(135deg, #2A1A0E 0%, #2E1B10 40%, #5C3512 75%, #8C5B09 100%);
    border: 1px solid rgba(212, 175, 55, 0.35);
    color: #fff;
    border-radius: 24px;
    padding: 38px 28px;
    text-align: center;
    box-shadow: 0 16px 38px rgba(30, 21, 16, 0.22);
    position: relative;
    overflow: hidden;
}
.etr-about-cta::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at 85% 20%, rgba(212, 175, 55, 0.15), transparent 50%);
    pointer-events: none;
}
.etr-about-cta h2 {
    margin: 0 0 10px;
    font-size: clamp(1.35rem, 2.2vw, 1.8rem);
    font-weight: 800;
    color: #FFF8EE;
    letter-spacing: -0.01em;
}
.etr-about-cta p {
    margin: 0 auto 20px;
    max-width: 620px;
    color: rgba(255, 245, 235, 0.88);
    line-height: 1.7;
    font-size: 13.5px;
}
.etr-about-cta .etr-about-btn.primary {
    background: #A96818;
    border: 1px solid #A96818;
    color: #fff;
    box-shadow: 0 6px 18px rgba(179, 120, 18, 0.35);
}
.etr-about-cta .etr-about-btn.primary:hover {
    background: #966308;
    border-color: #966308;
}
.etr-about-cta .etr-about-btn.secondary {
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.28);
    color: #fff;
}
.etr-about-cta .etr-about-btn.secondary:hover {
    background: rgba(255, 255, 255, 0.22);
}
@media (max-width: 992px) {
    .etr-about-hero-grid,
    .etr-about-grid,
    .etr-about-pillars,
    .etr-about-contact-grid {
        grid-template-columns: 1fr;
    }
    .etr-about-categories {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }
    .etr-about-leader-card {
        padding: 20px 22px;
        padding-right: 150px;
    }
    .etr-about-leader-visual {
        top: 16px;
        right: 16px;
    }
    .etr-about-leader-visual img,
    .etr-about-leader-visual > div {
        width: 112px;
        height: 140px;
        max-width: 112px;
        max-height: 140px;
    }
    .etr-about-leader-copy {
        padding: 0;
        min-height: 150px;
    }
    .etr-about-story-showcase {
        grid-template-columns: 1fr;
    }
    .etr-about-story-visual {
        min-height: 240px;
        height: 240px;
    }
    .etr-about-story-body {
        padding: 26px 20px;
    }
    .etr-about-values {
        grid-template-columns: 1fr;
    }
}
@media (max-width: 768px) {
    .etr-about-leader-card {
        padding: 16px !important;
        padding-right: 118px !important;
    }
    .etr-about-leader-visual {
        top: 14px !important;
        right: 14px !important;
        padding: 0 !important;
        border: none !important;
        background: transparent !important;
        position: absolute !important;
    }
    .etr-about-leader-visual img,
    .etr-about-leader-visual > div {
        width: 90px !important;
        height: 112px !important;
        max-width: 90px !important;
        max-height: 112px !important;
        border-radius: 12px !important;
        border: 2px solid #fff !important;
        box-shadow: 0 8px 18px rgba(42, 26, 14, 0.14) !important;
    }
    .etr-about-leader-copy {
        padding: 0 !important;
        text-align: left !important;
        min-height: 120px !important;
    }
    .etr-about-hero {
        padding: 38px 0 34px !important;
    }
    .etr-about-badge {
        font-size: 10px !important;
        padding: 6px 12px !important;
        margin-bottom: 12px !important;
    }
    .etr-about-hero h1 {
        font-size: 1.55rem !important;
        line-height: 1.2 !important;
        margin-bottom: 10px !important;
    }
    .etr-about-hero p {
        font-size: 13px !important;
        line-height: 1.6 !important;
    }
    .etr-about-stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }
    .etr-about-stat {
        padding: 13px 12px;
    }
    .etr-about-center-head h2 {
        font-size: 1.3rem !important;
        line-height: 1.25 !important;
    }
    .etr-about-center-head p {
        font-size: 12.5px !important;
        line-height: 1.6 !important;
    }
    .etr-about-story-copy h2 {
        font-size: 1.3rem !important;
        line-height: 1.25 !important;
    }
    .etr-about-story-copy p {
        font-size: 12.5px !important;
        line-height: 1.6 !important;
    }
    .etr-about-value-card {
        padding: 15px 16px;
        gap: 14px;
        border-radius: 15px;
    }
    .etr-about-value-icon {
        width: 40px;
        height: 40px;
        min-width: 40px;
        font-size: 16px;
        border-radius: 11px;
    }
    .etr-about-value-body h3 {
        font-size: 14.5px !important;
        margin-bottom: 4px;
    }
    .etr-about-value-body p {
        font-size: 12px !important;
        line-height: 1.55 !important;
    }
    .etr-about-category h3 {
        font-size: 14px !important;
    }
    .etr-about-category p {
        font-size: 12px !important;
        line-height: 1.5 !important;
    }
    .etr-about-cta h2 {
        font-size: 1.25rem !important;
    }
    .etr-about-cta p {
        font-size: 12.5px !important;
    }
    .etr-about-btn {
        padding: 9px 16px !important;
        font-size: 12px !important;
    }
}
@media (max-width: 520px) {
    .etr-about-story-visual {
        min-height: 185px;
        height: 185px;
    }
    .etr-about-story-badge {
        bottom: 12px;
        left: 12px;
        padding: 6px 12px;
        gap: 8px;
    }
    .etr-about-story-badge i {
        font-size: 15px;
    }
    .etr-about-story-badge strong {
        font-size: 11px;
    }
    .etr-about-story-badge span {
        font-size: 9px;
    }
    .etr-about-story-body {
        padding: 18px 14px;
    }
    .etr-about-story-point {
        padding: 10px 12px;
        gap: 10px;
    }
    .etr-about-point-icon {
        width: 24px;
        height: 24px;
        min-width: 24px;
        font-size: 10px;
    }
    .etr-about-story-point div {
        font-size: 12px;
    }
    .etr-about-hero {
        padding: 28px 0 24px !important;
    }
    .etr-about-hero h1 {
        font-size: 1.3rem !important;
        line-height: 1.22 !important;
    }
    .etr-about-hero p {
        font-size: 12px !important;
        line-height: 1.55 !important;
    }
    .etr-about-stats {
        margin-top: -18px !important;
    }
    .etr-about-stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 8px !important;
    }
    .etr-about-stat {
        padding: 9px 8px !important;
        border-radius: 12px !important;
        gap: 8px !important;
    }
    .etr-about-stat-icon {
        width: 32px !important;
        height: 32px !important;
        min-width: 32px !important;
        font-size: 13px !important;
        border-radius: 8px !important;
    }
    .etr-about-stat-info strong {
        font-size: 0.92rem !important;
        line-height: 1.15 !important;
    }
    .etr-about-stat-info span {
        font-size: 9px !important;
        line-height: 1.25 !important;
        margin-top: 1px !important;
    }
    .etr-about-values {
        gap: 10px !important;
    }
    .etr-about-value-card {
        padding: 12px 14px !important;
        border-radius: 14px !important;
        gap: 12px !important;
        background: #fff !important;
        border: 1px solid #FFE7D9 !important;
        border-left: 3.5px solid #A96818 !important;
        box-shadow: 0 4px 16px rgba(179, 120, 18, 0.05) !important;
        align-items: flex-start !important;
    }
    .etr-about-value-card::before {
        display: none !important;
    }
    .etr-about-value-icon {
        width: 36px !important;
        height: 36px !important;
        min-width: 36px !important;
        border-radius: 10px !important;
        font-size: 14px !important;
        margin-top: 1px !important;
        box-shadow: none !important;
    }
    .etr-about-value-body h3 {
        font-size: 13.5px !important;
        margin: 0 0 3px !important;
        line-height: 1.25 !important;
        font-weight: 700 !important;
        color: #2A1A0E !important;
    }
    .etr-about-value-body p {
        font-size: 11px !important;
        line-height: 1.45 !important;
        color: #6a625b !important;
        margin: 0 !important;
    }
    .etr-about-pillars {
        gap: 10px !important;
    }
    .etr-about-mini-card {
        padding: 12px 14px !important;
        border-radius: 14px !important;
        gap: 12px !important;
        display: flex !important;
        align-items: flex-start !important;
        border-left: 3.5px solid #D9932B !important;
    }
    .etr-about-mini-card i {
        width: 36px !important;
        height: 36px !important;
        min-width: 36px !important;
        border-radius: 10px !important;
        font-size: 14px !important;
        margin-bottom: 0 !important;
        margin-top: 1px !important;
        flex-shrink: 0 !important;
    }
    .etr-about-mini-card h3 {
        font-size: 13.5px !important;
        margin: 0 0 3px !important;
    }
    .etr-about-mini-card p {
        font-size: 11px !important;
        line-height: 1.45 !important;
    }
    .etr-about-categories {
        grid-template-columns: 1fr !important;
        gap: 9px !important;
    }
    .etr-about-category {
        padding: 11px 12px !important;
        border-radius: 13px !important;
        gap: 11px !important;
        align-items: center !important;
        border-left: 3.5px solid #A96818 !important;
    }
    .etr-about-category-icon {
        width: 35px !important;
        height: 35px !important;
        min-width: 35px !important;
        border-radius: 9px !important;
        font-size: 13.5px !important;
        box-shadow: none !important;
    }
    .etr-about-category-body h3 {
        font-size: 13px !important;
        margin: 0 0 2px !important;
        line-height: 1.25 !important;
    }
    .etr-about-category-body p {
        font-size: 10.5px !important;
        line-height: 1.35 !important;
        color: #6a625b !important;
    }
    .etr-about-category-arrow {
        font-size: 11px !important;
        margin-left: 4px !important;
    }
    .etr-about-leader-card {
        padding: 14px 12px !important;
        padding-right: 96px !important;
        border-radius: 14px !important;
    }
    .etr-about-leader-visual {
        top: 12px !important;
        right: 12px !important;
        padding: 0 !important;
        background: transparent !important;
        border: none !important;
        position: absolute !important;
    }
    .etr-about-leader-visual img,
    .etr-about-leader-visual > div {
        width: 72px !important;
        height: 90px !important;
        max-width: 72px !important;
        max-height: 90px !important;
        border-radius: 10px !important;
        border: 2px solid #fff !important;
        box-shadow: 0 6px 14px rgba(42, 26, 14, 0.14) !important;
    }
    .etr-about-leader-copy {
        padding: 0 !important;
        text-align: left !important;
        min-height: 100px !important;
    }
    .etr-about-leader-label {
        font-size: 9.5px !important;
        margin-bottom: 2px !important;
    }
    .etr-about-leader-copy h3 {
        font-size: 1.15rem !important;
        margin-bottom: 2px !important;
        line-height: 1.2 !important;
    }
    .etr-about-leader-meta {
        font-size: 10px !important;
        margin-bottom: 6px !important;
        line-height: 1.35 !important;
    }
    .etr-about-leader-copy p {
        font-size: 10.5px !important;
        line-height: 1.45 !important;
        margin-bottom: 6px !important;
        text-align: left !important;
    }
    .etr-about-signature {
        margin-top: 6px !important;
        padding-top: 6px !important;
        flex-direction: column !important;
        align-items: flex-start !important;
        gap: 4px !important;
    }
    .etr-about-signature strong {
        font-size: 11.5px !important;
    }
    .etr-about-signature span {
        font-size: 9.5px !important;
    }
    .etr-about-signature img {
        max-height: 26px !important;
    }
    .etr-about-contact-grid {
        gap: 9px !important;
    }
    .etr-about-contact {
        padding: 11px 12px !important;
        border-radius: 13px !important;
        gap: 11px !important;
        align-items: center !important;
        border-left: 3.5px solid #A96818 !important;
    }
    .etr-about-contact-icon {
        width: 35px !important;
        height: 35px !important;
        min-width: 35px !important;
        border-radius: 9px !important;
        font-size: 13.5px !important;
        box-shadow: none !important;
    }
    .etr-about-contact-body h3 {
        font-size: 13px !important;
        margin: 0 0 2px !important;
        line-height: 1.25 !important;
    }
    .etr-about-contact-body p,
    .etr-about-contact-body a,
    .etr-about-contact-body span {
        font-size: 11px !important;
        line-height: 1.4 !important;
    }
    .etr-about-center-head h2,
    .etr-about-story-copy h2 {
        font-size: 1.15rem !important;
    }
    .etr-about-hero-actions {
        flex-direction: column;
        align-items: stretch;
    }
    .etr-about-btn {
        justify-content: center;
    }
}
</style>

<div class="etr-about-page bx-page-shell">
    <div class="container">
        <?php
        $pageHeroKicker = $tagline !== '' ? $tagline : 'Acoustic Audio';
        $pageHeroTitle = 'About <span>' . htmlspecialchars($storeName) . '</span>';
        $pageHeroLead = 'Premium audio, fast charging, and smart lifestyle gear — curated for everyday performance.';
        $pageHeroIcon = 'fa-headphones';
        $pageHeroImage = $aboutBannerPath;
        $pageHeroActions = '';
        include __DIR__ . '/partials/page-hero.php';
        ?>

        <div class="etr-about-highlight" aria-label="Why shoppers choose us">
            <div class="etr-about-highlight-list">
                <div class="etr-about-highlight-item">
                    <i class="fas fa-volume-up" aria-hidden="true"></i>
                    <div>
                        <strong>Genuine Acoustic Audio</strong>
                        <span>Speakers, earbuds &amp; headphones for everyday sound.</span>
                    </div>
                </div>
                <div class="etr-about-highlight-item">
                    <i class="fas fa-bolt" aria-hidden="true"></i>
                    <div>
                        <strong>Fast GaN Charging</strong>
                        <span>Chargers, power banks &amp; cables that keep up.</span>
                    </div>
                </div>
                <div class="etr-about-highlight-item">
                    <i class="fas fa-headset" aria-hidden="true"></i>
                    <div>
                        <strong>Local Support</strong>
                        <span>Quick help for orders, products &amp; RFQs.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container etr-about-stats">
        <div class="etr-about-stats-grid">
            <div class="etr-about-stat">
                <div class="etr-about-stat-icon"><i class="fas fa-headphones"></i></div>
                <div class="etr-about-stat-info">
                    <strong>Acoustic</strong>
                    <span>Audio Collection</span>
                </div>
            </div>
            <div class="etr-about-stat">
                <div class="etr-about-stat-icon"><i class="fas fa-bolt"></i></div>
                <div class="etr-about-stat-info">
                    <strong>GaN</strong>
                    <span>Fast Charging Gear</span>
                </div>
            </div>
            <div class="etr-about-stat">
                <div class="etr-about-stat-icon"><i class="fas fa-truck"></i></div>
                <div class="etr-about-stat-info">
                    <strong>Island</strong>
                    <span>Nationwide Delivery</span>
                </div>
            </div>
            <div class="etr-about-stat">
                <div class="etr-about-stat-icon"><i class="fas fa-shield-alt"></i></div>
                <div class="etr-about-stat-info">
                    <strong>Secure</strong>
                    <span>Checkout &amp; Support</span>
                </div>
            </div>
        </div>
    </div>

    <section class="etr-about-body">
        <div class="container">
            <section class="etr-about-section">
                <div class="etr-about-story-showcase">
                    <div class="etr-about-story-visual">
                        <?php if ($aboutStoryImagePath !== ''): ?>
                            <?php echo render_asset_image($aboutStoryImagePath, [
                                'alt' => $storeName . ' — Acoustic Audio products',
                                'loading' => 'lazy',
                                'width' => 900,
                                'height' => 675,
                            ]); ?>
                        <?php endif; ?>
                        <div class="etr-about-story-badge">
                            <i class="fas fa-headphones"></i>
                            <div>
                                <strong>Acoustic Audio</strong>
                                <span>Sound · Power · Lifestyle</span>
                            </div>
                        </div>
                    </div>
                    <div class="etr-about-story-body">
                        <span class="etr-about-eyebrow"><i class="fas fa-store"></i> Who We Are</span>
                        <h2><?php echo htmlspecialchars($storeName); ?> brings modern audio and lifestyle tech within easy reach</h2>
                        <p><?php echo htmlspecialchars($storeName); ?> was built for shoppers who want clear product choices, fair value, and a buying experience they can trust — from browsing to delivery.</p>
                        <p><?php if ($ownerCompany !== ''): ?>Operated by <?php echo htmlspecialchars($ownerCompany); ?>, <?php endif; ?>we specialize in Acoustic Audio: portable and home speakers, wireless earbuds and headphones, microphones, power banks, GaN chargers and cables, plus smart desk essentials for everyday work and living.</p>
                        <div class="etr-about-story-points">
                            <div class="etr-about-story-point">
                                <div class="etr-about-point-icon"><i class="fas fa-volume-up"></i></div>
                                <div><strong>Curated Acoustic Audio range:</strong> Speakers, earbuds, headphones, and lifestyle gear selected for real-world performance.</div>
                            </div>
                            <div class="etr-about-story-point">
                                <div class="etr-about-point-icon"><i class="fas fa-handshake"></i></div>
                                <div><strong>Reliable shopping experience:</strong> Clear product info, secure payment options, and responsive customer care.</div>
                            </div>
                            <div class="etr-about-story-point">
                                <div class="etr-about-point-icon"><i class="fas fa-truck"></i></div>
                                <div><strong>Delivery &amp; bulk ready:</strong> Island-wide shipping for retail orders, plus RFQ support for commercial buyers.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="etr-about-section">
                <div class="etr-about-center-head">
                    <span class="etr-about-eyebrow"><i class="fas fa-compass"></i> What Drives Us</span>
                    <h2>Built for everyday performance and modern living</h2>
                    <p>Everything at <?php echo htmlspecialchars($storeName); ?> is designed to make discovering and buying Acoustic Audio simple — whether you need wireless sound, fast charging, or smart desk gear.</p>
                </div>
                <div class="etr-about-pillars" aria-label="Mission, vision and promise">
                    <div class="etr-about-mini-card">
                        <i class="fas fa-bullseye" aria-hidden="true"></i>
                        <div>
                            <h3>Our Mission</h3>
                            <p>To make premium audio, power, and smart lifestyle products accessible with a smooth online shopping experience and local support.</p>
                        </div>
                    </div>
                    <div class="etr-about-mini-card">
                        <i class="fas fa-eye" aria-hidden="true"></i>
                        <div>
                            <h3>Our Vision</h3>
                            <p>To be Sri Lanka’s trusted destination for Acoustic Audio — known for quality products, honest value, and dependable service.</p>
                        </div>
                    </div>
                    <div class="etr-about-mini-card">
                        <i class="fas fa-handshake" aria-hidden="true"></i>
                        <div>
                            <h3>Our Promise</h3>
                            <p>Genuine products, clear communication, secure checkout, and help that stays with you after you order.</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="etr-about-section">
                <div class="etr-about-center-head">
                    <span class="etr-about-eyebrow"><i class="fas fa-star"></i> Our Values</span>
                    <h2>The principles behind every order</h2>
                    <p>These values guide how <?php echo htmlspecialchars($storeName); ?> selects products, serves customers, and supports retail and bulk buyers.</p>
                </div>
                <div class="etr-about-values">
                    <div class="etr-about-value-card">
                        <div class="etr-about-value-icon"><i class="fas fa-shield-alt"></i></div>
                        <div class="etr-about-value-body">
                            <h3>Quality You Can Trust</h3>
                            <p>We focus on genuine Acoustic Audio products with clear details so you know exactly what you are buying.</p>
                        </div>
                    </div>
                    <div class="etr-about-value-card">
                        <div class="etr-about-value-icon"><i class="fas fa-layer-group"></i></div>
                        <div class="etr-about-value-body">
                            <h3>Complete Lifestyle Range</h3>
                            <p>From speakers and earbuds to GaN chargers, power banks, and desk essentials — all in one catalog.</p>
                        </div>
                    </div>
                    <div class="etr-about-value-card">
                        <div class="etr-about-value-icon"><i class="fas fa-bolt"></i></div>
                        <div class="etr-about-value-body">
                            <h3>Easy &amp; Convenient</h3>
                            <p>Fast browsing, secure payment options, and delivery support that keeps shopping straightforward.</p>
                        </div>
                    </div>
                    <div class="etr-about-value-card">
                        <div class="etr-about-value-icon"><i class="fas fa-users"></i></div>
                        <div class="etr-about-value-body">
                            <h3>People-First Support</h3>
                            <p>Friendly help for product questions, orders, and wholesale RFQs — before and after purchase.</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="etr-about-section">
                <div class="etr-about-center-head">
                    <span class="etr-about-eyebrow"><i class="fas fa-headphones"></i> Acoustic Audio Collection</span>
                    <h2>Shop sound, power &amp; smart living</h2>
                    <p><?php echo htmlspecialchars($storeName); ?> carries Acoustic Audio across speakers, earbuds &amp; headphones, microphones, power banks, chargers &amp; cables, and desk &amp; smart lifestyle gear.</p>
                </div>
                <div class="etr-about-categories">
                    <a href="<?php echo BASE_URL; ?>shop.php?category=speakers" class="etr-about-category">
                        <div class="etr-about-category-icon"><i class="fas fa-volume-up"></i></div>
                        <div class="etr-about-category-body">
                            <h3>Speakers</h3>
                            <p>Portable, party, and home speakers for clear everyday sound.</p>
                        </div>
                        <div class="etr-about-category-arrow"><i class="fas fa-arrow-right"></i></div>
                    </a>
                    <a href="<?php echo BASE_URL; ?>shop.php?category=earbuds-headphones" class="etr-about-category">
                        <div class="etr-about-category-icon"><i class="fas fa-headphones"></i></div>
                        <div class="etr-about-category-body">
                            <h3>Earbuds &amp; Headphones</h3>
                            <p>Wireless earbuds and over-ear headphones for work, travel, and music.</p>
                        </div>
                        <div class="etr-about-category-arrow"><i class="fas fa-arrow-right"></i></div>
                    </a>
                    <a href="<?php echo BASE_URL; ?>shop.php?category=microphones" class="etr-about-category">
                        <div class="etr-about-category-icon"><i class="fas fa-microphone"></i></div>
                        <div class="etr-about-category-body">
                            <h3>Microphones</h3>
                            <p>Studio and content-ready mics for calls, streaming, and recording.</p>
                        </div>
                        <div class="etr-about-category-arrow"><i class="fas fa-arrow-right"></i></div>
                    </a>
                    <a href="<?php echo BASE_URL; ?>shop.php?category=power-banks" class="etr-about-category">
                        <div class="etr-about-category-icon"><i class="fas fa-battery-full"></i></div>
                        <div class="etr-about-category-body">
                            <h3>Power Banks</h3>
                            <p>Portable charging packs that keep phones and devices ready on the go.</p>
                        </div>
                        <div class="etr-about-category-arrow"><i class="fas fa-arrow-right"></i></div>
                    </a>
                    <a href="<?php echo BASE_URL; ?>shop.php?category=chargers-cables" class="etr-about-category">
                        <div class="etr-about-category-icon"><i class="fas fa-bolt"></i></div>
                        <div class="etr-about-category-body">
                            <h3>Chargers &amp; Cables</h3>
                            <p>GaN chargers, pads, and durable cables for fast, reliable power.</p>
                        </div>
                        <div class="etr-about-category-arrow"><i class="fas fa-arrow-right"></i></div>
                    </a>
                    <a href="<?php echo BASE_URL; ?>shop.php?category=desk-smart-lifestyle" class="etr-about-category">
                        <div class="etr-about-category-icon"><i class="fas fa-laptop-house"></i></div>
                        <div class="etr-about-category-body">
                            <h3>Desk &amp; Smart Lifestyle</h3>
                            <p>Lamps, stands, trackers, and everyday smart desk essentials.</p>
                        </div>
                        <div class="etr-about-category-arrow"><i class="fas fa-arrow-right"></i></div>
                    </a>
                </div>
            </section>

            <?php
            $owner1Msg = function_exists('store_owner_message') ? trim(store_owner_message()) : '';
            $owner2Name = function_exists('store_owner_2_name') ? trim(store_owner_2_name()) : '';
            $owner2Title = function_exists('store_owner_2_title') ? trim(store_owner_2_title()) : 'Co-Founder';
            $owner2Msg = function_exists('store_owner_2_message') ? trim(store_owner_2_message()) : '';
            $owner2Photo = function_exists('store_owner_2_photo_url') ? store_owner_2_photo_url() : '';
            $owner2Sig = function_exists('store_owner_2_signature_url') ? store_owner_2_signature_url() : '';
            $hasOwner1 = ($ownerName !== '');
            $hasOwner2 = ($owner2Name !== '' || $owner2Msg !== '');
            if ($hasOwner1 || $hasOwner2):
            ?>
            <section class="etr-about-section">
                <div class="etr-about-center-head">
                    <span class="etr-about-eyebrow"><i class="fas fa-user-tie"></i> Leadership</span>
                    <h2>Messages from our co-founders</h2>
                    <p>The people behind <?php echo htmlspecialchars($storeName); ?> — building Acoustic Audio with quality, trust, and everyday innovation.</p>
                </div>
                <div class="etr-about-leaders">
                    <?php if ($hasOwner1): ?>
                    <article class="etr-about-leader-card">
                        <div class="etr-about-leader-visual">
                            <?php echo render_asset_image(store_owner_photo_path(), [
                                'alt' => $ownerName . ' - ' . $ownerTitle,
                                'loading' => 'lazy',
                                'width' => 240,
                                'height' => 300,
                            ]); ?>
                        </div>
                        <div class="etr-about-leader-copy">
                            <span class="etr-about-leader-label"><i class="fas fa-quote-left" aria-hidden="true"></i> Leadership Message</span>
                            <h3><?php echo htmlspecialchars($ownerName); ?></h3>
                            <div class="etr-about-leader-meta">
                                <?php echo htmlspecialchars($ownerTitle !== '' ? $ownerTitle : 'Co-Founder'); ?>
                                <?php if ($ownerCompany !== ''): ?> · <?php echo htmlspecialchars($ownerCompany); ?><?php endif; ?>
                            </div>
                            <?php if ($owner1Msg !== ''): ?>
                            <p><?php echo nl2br(htmlspecialchars($owner1Msg)); ?></p>
                            <?php else: ?>
                            <p>At <?php echo htmlspecialchars($ownerCompany !== '' ? $ownerCompany : $storeName); ?>, our vision is to bring innovation, quality, and technology closer to everyone.</p>
                            <p>We believe technology should make everyday life smarter, easier, and more connected. Through our Acoustic Audio brand, we are committed to delivering quality audio products, innovative accessories, and modern lifestyle technology that our customers can trust.</p>
                            <p>Our journey is driven by passion, customer satisfaction, and a commitment to continuous improvement. Thank you for being part of our journey.</p>
                            <?php endif; ?>
                            <div class="etr-about-signature">
                                <div>
                                    <strong><?php echo htmlspecialchars($ownerName); ?></strong>
                                    <span><?php echo htmlspecialchars($ownerTitle !== '' ? $ownerTitle : 'Co-Founder'); ?><?php if ($ownerCompany !== ''): ?>, <?php echo htmlspecialchars($ownerCompany); ?><?php endif; ?></span>
                                </div>
                                <?php echo render_asset_image(store_signature_path(), [
                                    'alt' => htmlspecialchars($ownerName) . ' Signature',
                                    'loading' => 'lazy',
                                    'onerror' => "this.style.display='none'",
                                ]); ?>
                            </div>
                        </div>
                    </article>
                    <?php endif; ?>

                    <?php if ($hasOwner2): ?>
                    <article class="etr-about-leader-card">
                        <div class="etr-about-leader-visual">
                            <?php if ($owner2Photo !== ''): ?>
                            <img src="<?php echo htmlspecialchars($owner2Photo); ?>" alt="<?php echo htmlspecialchars(($owner2Name !== '' ? $owner2Name : 'Co-Founder') . ' - ' . $owner2Title); ?>" loading="lazy" width="240" height="300">
                            <?php else: ?>
                            <div style="width:132px;height:164px;border-radius:14px;background:#e8dccb;display:flex;align-items:center;justify-content:center;color:#A96818;font-size:42px;">
                                <i class="fas fa-user" aria-hidden="true"></i>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="etr-about-leader-copy">
                            <span class="etr-about-leader-label"><i class="fas fa-quote-left" aria-hidden="true"></i> Leadership Message</span>
                            <h3><?php echo htmlspecialchars($owner2Name !== '' ? $owner2Name : 'Co-Founder'); ?></h3>
                            <div class="etr-about-leader-meta">
                                <?php echo htmlspecialchars($owner2Title); ?>
                                <?php if ($ownerCompany !== ''): ?> · <?php echo htmlspecialchars($ownerCompany); ?><?php endif; ?>
                            </div>
                            <?php if ($owner2Msg !== ''): ?>
                            <p><?php echo nl2br(htmlspecialchars($owner2Msg)); ?></p>
                            <?php else: ?>
                            <p>At <?php echo htmlspecialchars($ownerCompany !== '' ? $ownerCompany : $storeName); ?>, we are passionate about creating a future where technology, innovation, and quality come together to enhance everyday experiences.</p>
                            <p>Through our Acoustic Audio collection, we aim to bring customers closer to the latest advancements in audio technology, smart accessories, and lifestyle electronics — with trust and quality at the center.</p>
                            <?php endif; ?>
                            <div class="etr-about-signature">
                                <div>
                                    <strong><?php echo htmlspecialchars($owner2Name !== '' ? $owner2Name : 'Co-Founder'); ?></strong>
                                    <span><?php echo htmlspecialchars($owner2Title); ?><?php if ($ownerCompany !== ''): ?>, <?php echo htmlspecialchars($ownerCompany); ?><?php endif; ?></span>
                                </div>
                                <?php if ($owner2Sig !== ''): ?>
                                <img src="<?php echo htmlspecialchars($owner2Sig); ?>" alt="<?php echo htmlspecialchars($owner2Name); ?> Signature">
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                    <?php endif; ?>
                </div>
            </section>
            <?php endif; ?>

            <section class="etr-about-section">
                <div class="etr-about-center-head">
                    <span class="etr-about-eyebrow"><i class="fas fa-phone-alt"></i> Reach Us</span>
                    <h2>Stay connected with <?php echo htmlspecialchars($storeName); ?></h2>
                    <p>If you need help with products, orders, or general inquiries, our team is ready to assist you through the channels below.</p>
                </div>
                <div class="etr-about-contact-grid">
                    <div class="etr-about-contact">
                        <div class="etr-about-contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <div class="etr-about-contact-body">
                            <h3>Location</h3>
                            <p><?php echo htmlspecialchars($address !== '' ? $address : '41/1 Sir Richard Aluwihare, Aluwihare, Matale, Sri Lanka'); ?></p>
                        </div>
                    </div>
                    <div class="etr-about-contact">
                        <div class="etr-about-contact-icon"><i class="fas fa-phone-alt"></i></div>
                        <div class="etr-about-contact-body">
                            <h3>Phone Support</h3>
                            <?php if (!empty($phones)): ?>
                                <?php foreach ($phones as $index => $phone): ?>
                                    <a href="tel:<?php echo preg_replace('/\s+/', '', $phone); ?>"><i class="fas fa-phone-volume"></i> <?php echo htmlspecialchars($phone); ?></a><?php if ($index < count($phones) - 1): ?><br><?php endif; ?>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <span>Contact number will be updated soon.</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="etr-about-contact">
                        <div class="etr-about-contact-icon"><i class="fas fa-envelope-open-text"></i></div>
                        <div class="etr-about-contact-body">
                            <h3>Email &amp; WhatsApp</h3>
                            <div class="etr-about-contact-links">
                                <?php if ($email !== ''): ?>
                                    <a href="mailto:<?php echo htmlspecialchars($email); ?>"><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($email); ?></a>
                                <?php endif; ?>
                                <?php if ($whatsapp !== ''): ?>
                                    <a href="https://wa.me/<?php echo preg_replace('/\D+/', '', $whatsapp); ?>" target="_blank" rel="noopener" class="etr-about-wa-link"><i class="fab fa-whatsapp"></i> <?php echo htmlspecialchars($whatsapp); ?></a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="etr-about-section">
                <div class="etr-about-cta">
                    <h2>Discover Acoustic Audio at <?php echo htmlspecialchars($storeName); ?></h2>
                    <p>Shop wireless speakers, earbuds, GaN chargers, power banks, and smart desk essentials — with secure checkout and dedicated support.</p>
                    <div class="etr-about-hero-actions" style="justify-content:center;">
                        <a href="<?php echo BASE_URL; ?>shop.php" class="etr-about-btn primary"><i class="fas fa-store"></i> Visit Shop</a>
                        <a href="<?php echo BASE_URL; ?>contact.php" class="etr-about-btn secondary"><i class="fas fa-comments"></i> Talk to Us</a>
                    </div>
                </div>
            </section>
        </div>
    </section>
</div>

<?php require_once __DIR__ . '/partials/footer.php'; ?>

<?php
/**
 * Track Order Page
 */
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/dal/OrderDAL.php';

$pageTitle = "Track Order - " . SITE_NAME;
$order = null;
$items = [];
$searched = false;

if (isset($_GET['order_number']) && !empty($_GET['order_number'])) {
    $searched = true;
    $orderNumber = trim($_GET['order_number']);
    try {
        $orderDAL = new OrderDAL();
        $order = $orderDAL->getByOrderNumber($orderNumber);
        if ($order) {
            $items = $orderDAL->getOrderItems($order['id']);
        }
    } catch (Exception $e) {}
}

require_once __DIR__ . '/views/partials/header.php';
?>

<style>
/* ===== Track Order — BRAVEX INNOVATIONS Theme ===== */
.track-hero {
    position: relative;
    padding: clamp(40px, 6vw, 56px) 0 clamp(48px, 7vw, 64px);
    background: #2A1A0E;
    overflow: hidden;
    text-align: center;
    color: #fff;
    border-bottom: 1px solid rgba(212, 175, 55, 0.25);
}
.track-hero-media,
.track-hero-overlay {
    position: absolute;
    inset: 0;
}
.track-hero-media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
.track-hero-overlay {
    background:
        linear-gradient(120deg, rgba(30, 21, 16, 0.88) 0%, rgba(56, 32, 16, 0.78) 45%, rgba(179, 120, 18, 0.55) 100%),
        linear-gradient(180deg, rgba(0, 0, 0, 0.25) 0%, rgba(0, 0, 0, 0.55) 100%);
}
.track-hero::before,
.track-hero::after {
    content: '';
    position: absolute;
    border-radius: 50%;
    pointer-events: none;
}
.track-hero::before {
    width: min(400px, 80vw);
    height: min(400px, 80vw);
    top: -160px;
    right: -100px;
    background: radial-gradient(circle, rgba(212,175,55,0.15) 0%, transparent 70%);
}
.track-hero::after {
    width: min(300px, 60vw);
    height: min(300px, 60vw);
    bottom: -120px;
    left: -60px;
    background: radial-gradient(circle, rgba(179,120,18,0.15) 0%, transparent 70%);
}
.track-hero-inner { position: relative; z-index: 1; max-width: 560px; margin: 0 auto; }
.track-hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255,255,255,0.14);
    border: 1px solid rgba(255,255,255,0.22);
    backdrop-filter: blur(8px);
    padding: 7px 16px;
    border-radius: 999px;
    font-size: 10.5px;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    margin-bottom: 14px;
}
.track-hero h1 {
    font-size: clamp(1.5rem, 2.5vw, 2.1rem);
    font-weight: 800;
    line-height: 1.2;
    margin-bottom: 10px;
    letter-spacing: -0.02em;
    color: #FFF8EE;
}
.track-hero p {
    font-size: clamp(13px, 1.1vw, 14.5px);
    color: rgba(255,245,235,0.88);
    line-height: 1.65;
    margin: 0;
}

.track-section {
    padding: 0 0 60px;
    margin-top: 22px;
    position: relative;
    z-index: 2;
}
.track-container { max-width: 960px; margin: 0 auto; }
.track-container.has-result { max-width: 760px; }

/* Banner search (dark bar + wood Track button) — keep shared hero height */
.bx-page-hero.track-order-hero .bx-page-hero-copy {
    max-width: min(100%, 760px);
    padding-top: clamp(18px, 2.5vw, 28px);
    padding-bottom: clamp(18px, 2.5vw, 28px);
}
.bx-page-hero.track-order-hero .bx-page-hero-actions {
    width: 100%;
    max-width: 720px;
    margin-top: 14px;
}
.bx-page-hero.track-order-hero h1 {
    font-size: clamp(1.55rem, 3vw, 2.2rem);
    margin-bottom: 6px;
}
.bx-page-hero.track-order-hero p {
    font-size: clamp(13px, 1.1vw, 15px);
}
.track-banner-search {
    width: 100%;
    margin-top: 0;
}
.track-banner-search-form {
    display: flex;
    align-items: stretch;
    gap: 8px;
    padding: 8px;
    border-radius: 16px;
    background: rgba(18, 14, 11, 0.88);
    border: 1px solid rgba(255, 246, 232, 0.12);
    box-shadow: 0 12px 32px rgba(0, 0, 0, 0.28);
    backdrop-filter: blur(8px);
}
.track-banner-search-form input {
    flex: 1;
    min-width: 0;
    padding: 12px 16px;
    border: 1.5px solid rgba(217, 147, 43, 0.35);
    border-radius: 12px;
    font-size: 14px;
    font-family: 'Manrope', 'Poppins', sans-serif;
    outline: none;
    text-transform: uppercase;
    color: #fffaf3;
    background: rgba(42, 26, 14, 0.72);
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}
.track-banner-search-form input:focus {
    border-color: #f2b758;
    box-shadow: 0 0 0 3px rgba(242, 183, 88, 0.18);
}
.track-banner-search-form input::placeholder {
    text-transform: none;
    color: #a89078;
}
.track-banner-search-form button {
    padding: 12px 22px;
    border: 1px solid rgba(90, 47, 8, 0.45);
    border-radius: 12px;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
    font-family: 'Manrope', 'Poppins', sans-serif;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    white-space: nowrap;
    color: #fff !important;
    background-color: transparent;
    background-image:
        linear-gradient(180deg, rgba(60, 28, 6, 0.22) 0%, rgba(169, 104, 24, 0.14) 50%, rgba(42, 22, 6, 0.35) 100%),
        url('<?php echo BASE_URL; ?>assets/images/wood-grain-bg.jpg');
    background-size: auto;
    background-position: center;
    background-repeat: repeat;
    box-shadow: 0 4px 14px rgba(42, 26, 14, 0.35), inset 0 1px 0 rgba(255, 224, 175, 0.28);
    text-shadow: 0 1px 2px rgba(30, 14, 4, 0.35);
    transition: transform 0.2s ease, filter 0.2s ease;
}
.track-banner-search-form button:hover {
    filter: brightness(1.06);
    transform: translateY(-1px);
}
.track-banner-search-form button i {
    color: #fff !important;
}

/* Cards */
.track-result {
    background: #fff;
    border: 1px solid #FFE7D9;
    border-radius: 16px;
    padding: 32px;
    box-shadow: 0 8px 24px rgba(179, 120, 18, 0.06);
}
.track-order-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
    padding-bottom: 18px;
    border-bottom: 1px solid #FFE7D9;
}
.track-order-header h2 { font-size: 17px; font-weight: 700; color: #2A1A0E; }
.track-order-header .order-date {
    font-size: 12px;
    color: #A96818;
    background: #FFF9F3;
    border: 1px solid #F1E2CE;
    padding: 6px 14px;
    border-radius: 20px;
    font-weight: 600;
}

/* Status Timeline */
.status-timeline {
    display: flex;
    justify-content: space-between;
    position: relative;
    margin: 40px 0 50px;
    padding: 0 10px;
}
.status-timeline::before {
    content: '';
    position: absolute;
    top: 24px;
    left: 50px;
    right: 50px;
    height: 4px;
    background: #FAF0E4;
    z-index: 1;
    border-radius: 4px;
}
.status-timeline::after {
    content: '';
    position: absolute;
    top: 24px;
    left: 50px;
    height: 4px;
    background: linear-gradient(90deg, #A96818, #D9932B);
    z-index: 2;
    border-radius: 4px;
    animation: progressGrow 1.2s ease-out forwards;
}
.status-timeline.step-1::after { width: 0%; }
.status-timeline.step-2::after { width: 33%; }
.status-timeline.step-3::after { width: 66%; }
.status-timeline.step-4::after { width: calc(100% - 100px); }
.status-timeline.cancelled::after {
    background: linear-gradient(90deg, #ef4444, #f87171);
    width: calc(100% - 100px);
}

@keyframes progressGrow { from { width: 0%; } }

.timeline-step { text-align: center; position: relative; z-index: 3; flex: 1; }
.timeline-dot {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: #FFFAF5;
    border: 3px solid #F1E2CE;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 12px;
    font-size: 16px;
    color: #A96818;
    transition: all 0.4s ease;
    box-shadow: 0 2px 8px rgba(179, 120, 18, 0.08);
}
.timeline-step.active .timeline-dot {
    background: linear-gradient(135deg, #A96818, #D9932B);
    border-color: #A96818;
    color: #fff;
    box-shadow: 0 4px 16px rgba(179, 120, 18, 0.35);
    animation: dotPulse 0.6s ease-out;
}
.timeline-step.active .timeline-label { color: #A96818; font-weight: 600; }
.timeline-step.cancelled .timeline-dot {
    background: #ef4444;
    border-color: #ef4444;
    color: #fff;
    box-shadow: 0 4px 16px rgba(239, 68, 68, 0.3);
}
.timeline-label { font-size: 12px; color: #999; font-weight: 500; }

@keyframes dotPulse {
    0% { transform: scale(0.5); opacity: 0; }
    50% { transform: scale(1.2); }
    100% { transform: scale(1); opacity: 1; }
}

.timeline-step:nth-child(1).active .timeline-dot { animation-delay: 0s; }
.timeline-step:nth-child(2).active .timeline-dot { animation-delay: 0.2s; }
.timeline-step:nth-child(3).active .timeline-dot { animation-delay: 0.4s; }
.timeline-step:nth-child(4).active .timeline-dot { animation-delay: 0.6s; }

/* Order Details */
.track-details { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 28px; }
.track-detail-card {
    background: linear-gradient(135deg, #FFFDF9, #FFF8F2);
    border-radius: 12px;
    padding: 20px;
    border: 1px solid #FFE7D9;
}
.track-detail-card h4 {
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #A96818;
    margin-bottom: 12px;
    font-weight: 700;
}
.track-detail-card p { font-size: 13px; color: #444; line-height: 1.7; }
.track-detail-card p strong { color: #2A1A0E; }

/* Order Items */
.track-items h3 {
    font-size: 14px;
    font-weight: 700;
    color: #2A1A0E;
    margin-bottom: 14px;
    padding-top: 16px;
    border-top: 1px solid #FFE7D9;
}
.track-item {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 14px;
    border: 1px solid #FFE7D9;
    border-radius: 10px;
    margin-bottom: 10px;
    background: #fff;
    transition: border-color 0.2s, background 0.2s;
}
.track-item:hover { border-color: #F1D4A7; background: #FFFDF9; }
.track-item-img {
    width: 50px;
    height: 50px;
    border-radius: 10px;
    object-fit: cover;
    border: 1px solid #FFE7D9;
    background: #FFF9F3;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #A96818;
    font-size: 18px;
    flex-shrink: 0;
}
.track-item-info { flex: 1; }
.track-item-info h4 { font-size: 13px; font-weight: 600; color: #2A1A0E; margin-bottom: 2px; }
.track-item-info span { font-size: 11px; color: #888; }
.track-item-price { font-size: 14px; font-weight: 700; color: #A96818; white-space: nowrap; }

/* Empty / Info State — richer journey + tips */
.track-info-state {
    margin: 0;
    padding: 0;
    background: transparent;
    border: none;
    box-shadow: none;
}
.track-journey {
    position: relative;
    padding: clamp(30px, 4vw, 42px) clamp(16px, 3vw, 28px) clamp(28px, 3.5vw, 36px);
    border-radius: 20px;
    background: linear-gradient(180deg, #fbf7f1 0%, #f4ebe0 100%);
    border: 1px solid rgba(42, 26, 14, 0.07);
    overflow: hidden;
}
html[data-theme="dark"] .track-journey {
    background: linear-gradient(180deg, #2a1f16 0%, #1c140e 100%);
    border-color: rgba(217, 147, 43, 0.22);
}
.track-journey-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin: 0 0 26px;
    font-family: 'Manrope', sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: #A96818;
}
.track-journey-eyebrow i { font-size: 12px; }
.track-info-steps {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
    position: relative;
    list-style: none;
    margin: 0;
    padding: 0;
    align-items: start;
}
.track-info-steps::before {
    content: '';
    position: absolute;
    top: 36px;
    left: calc(12.5% + 8px);
    right: calc(12.5% + 8px);
    height: 2px;
    background: #c9a67a;
    z-index: 0;
}
html[data-theme="dark"] .track-info-steps::before {
    background: rgba(201, 166, 122, 0.55);
}
.track-info-step {
    position: relative;
    z-index: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 16px;
    text-align: center;
    opacity: 0;
    transform: translateY(10px);
    animation: trackStepIn 0.55s ease forwards;
}
.track-info-step:nth-child(1) { animation-delay: 0.05s; }
.track-info-step:nth-child(2) { animation-delay: 0.15s; }
.track-info-step:nth-child(3) { animation-delay: 0.25s; }
.track-info-step:nth-child(4) { animation-delay: 0.35s; }
@keyframes trackStepIn {
    to { opacity: 1; transform: translateY(0); }
}
.track-info-step .track-info-step-num {
    width: 72px;
    height: 72px;
    border-radius: 50%;
    display: flex !important;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    box-sizing: border-box;
    font-family: 'Manrope', 'Poppins', sans-serif;
    font-size: 17px;
    font-weight: 800;
    letter-spacing: 0.04em;
    line-height: 1 !important;
    max-width: none !important;
    padding: 0 !important;
    margin: 0;
    color: rgba(42, 32, 24, 0.82) !important;
    border: 4px solid #fff;
    box-shadow: 0 8px 18px rgba(42, 26, 14, 0.16);
    background-color: #9a6a3a;
    background-image: url('<?php echo BASE_URL; ?>assets/images/wood-grain-bg.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    text-align: center;
}
html[data-theme="dark"] .track-info-step .track-info-step-num {
    border-color: #f8efe2;
    color: rgba(24, 16, 10, 0.85) !important;
}
.track-info-step-body {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 4px;
}
.track-info-step-body strong {
    display: block;
    font-family: 'Syne', 'Manrope', sans-serif;
    font-size: 15px;
    font-weight: 800;
    letter-spacing: -0.02em;
    margin: 0;
    color: #2A1A0E;
}
html[data-theme="dark"] .track-info-step-body strong { color: #f8efe2; }
.track-info-step-body span {
    display: block;
    color: #6b5344;
    font-size: 12.5px;
    line-height: 1.45;
    max-width: 18ch;
}
html[data-theme="dark"] .track-info-step-body span { color: #cbb8a2; }

.track-info-copy {
    margin-top: 36px;
    display: grid;
    grid-template-columns: minmax(0, 1.15fr) minmax(0, 0.95fr);
    gap: clamp(22px, 4vw, 40px);
    align-items: start;
}
.track-info-copy-lead h3 {
    font-family: 'Syne', 'Manrope', sans-serif;
    font-size: clamp(1.35rem, 2.6vw, 1.85rem);
    font-weight: 800;
    letter-spacing: -0.035em;
    color: #2A1A0E;
    margin: 0 0 10px;
}
html[data-theme="dark"] .track-info-copy-lead h3 { color: #f8efe2; }
.track-info-copy-lead p {
    font-size: 14.5px;
    color: #6b5344;
    line-height: 1.65;
    margin: 0 0 18px;
    max-width: 46ch;
}
html[data-theme="dark"] .track-info-copy-lead p { color: #cbb8a2; }
.track-info-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}
.track-info-action {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 11px 16px;
    border-radius: 12px;
    font-family: 'Manrope', sans-serif;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    transition: transform 0.2s ease, background 0.2s ease, border-color 0.2s ease, color 0.2s ease;
}
.track-info-action--primary {
    color: #fff !important;
    border: 1px solid rgba(90, 47, 8, 0.4);
    background-color: #8C5B09;
    background-image:
        linear-gradient(180deg, rgba(60, 28, 6, 0.2) 0%, rgba(169, 104, 24, 0.12) 50%, rgba(42, 22, 6, 0.32) 100%),
        url('<?php echo BASE_URL; ?>assets/images/wood-grain-bg.jpg');
    background-size: auto;
    background-position: center;
    background-repeat: repeat;
    box-shadow: 0 4px 14px rgba(42, 26, 14, 0.22);
}
.track-info-action--primary:hover {
    transform: translateY(-1px);
    filter: brightness(1.05);
    color: #fff !important;
}
.track-info-action--ghost {
    color: #2A1A0E;
    background: #fff;
    border: 1px solid rgba(42, 26, 14, 0.12);
}
.track-info-action--ghost:hover {
    border-color: #A96818;
    color: #A96818;
    transform: translateY(-1px);
}
html[data-theme="dark"] .track-info-action--ghost {
    background: #241910;
    border-color: rgba(217, 147, 43, 0.22);
    color: #f8efe2;
}
html[data-theme="dark"] .track-info-action--ghost:hover {
    color: #f2b758;
    border-color: rgba(242, 183, 88, 0.45);
}

.track-info-tips {
    padding: 22px 22px 20px;
    border-radius: 18px;
    background: #16110d;
    border: 1px solid rgba(255, 246, 232, 0.1);
    color: #f8efe2;
    box-shadow: 0 14px 36px rgba(0, 0, 0, 0.18);
}
.track-info-tips h4 {
    margin: 0 0 14px;
    font-family: 'Syne', 'Manrope', sans-serif;
    font-size: 15px;
    font-weight: 800;
    letter-spacing: -0.02em;
    display: flex;
    align-items: center;
    gap: 8px;
}
.track-info-tips h4 i { color: #f2b758; }
.track-info-tips ul {
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
    flex-direction: column;
    gap: 12px;
}
.track-info-tips li {
    display: grid;
    grid-template-columns: 28px 1fr;
    gap: 10px;
    align-items: start;
    font-size: 13px;
    line-height: 1.5;
    color: rgba(248, 239, 226, 0.82);
}
.track-info-tips li em {
    width: 28px;
    height: 28px;
    border-radius: 8px;
    background: rgba(242, 183, 88, 0.14);
    border: 1px solid rgba(242, 183, 88, 0.28);
    color: #f2b758;
    font-style: normal;
    font-size: 12px;
    font-weight: 800;
    display: flex;
    align-items: center;
    justify-content: center;
}
.track-info-tips li strong {
    color: #fffaf3;
    font-weight: 700;
}

.track-info-help {
    margin-top: 28px;
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
}
.track-info-help a {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 18px 16px;
    border-radius: 16px;
    background: #fff;
    border: 1px solid rgba(42, 26, 14, 0.08);
    text-decoration: none;
    color: inherit;
    transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
}
.track-info-help a:hover {
    transform: translateY(-2px);
    border-color: rgba(169, 104, 24, 0.45);
    box-shadow: 0 12px 28px rgba(42, 26, 14, 0.08);
    color: inherit;
}
html[data-theme="dark"] .track-info-help a {
    background: #1f1610;
    border-color: rgba(217, 147, 43, 0.2);
}
.track-info-help a > i {
    width: 40px;
    height: 40px;
    flex-shrink: 0;
    border-radius: 12px;
    background: #FFF8EE;
    border: 1px solid #F0E2CF;
    color: #A96818;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
}
html[data-theme="dark"] .track-info-help a > i {
    background: #362518;
    border-color: rgba(217, 147, 43, 0.28);
    color: #f2b758;
}
.track-info-help strong {
    display: block;
    font-family: 'Syne', 'Manrope', sans-serif;
    font-size: 14px;
    font-weight: 800;
    color: #2A1A0E;
    margin-bottom: 3px;
}
html[data-theme="dark"] .track-info-help strong { color: #f8efe2; }
.track-info-help span {
    display: block;
    font-size: 12.5px;
    line-height: 1.45;
    color: #6b5344;
}
html[data-theme="dark"] .track-info-help span { color: #cbb8a2; }

/* Testimonial */
.track-testimonial { margin-top: 20px; }
.track-testimonial h3 {
    font-size: 15px;
    font-weight: 700;
    color: #2A1A0E;
    margin-bottom: 6px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.track-testimonial h3 i { color: #A96818; }
.track-testimonial > p { font-size: 12px; color: #888; margin-bottom: 18px; }
.track-testimonial textarea {
    width: 100%;
    padding: 12px 14px;
    border: 1.5px solid #F1E2CE;
    border-radius: 10px;
    font-family: 'Poppins', sans-serif;
    font-size: 13px;
    outline: none;
    resize: vertical;
    background: #FFFAF5;
    transition: all 0.3s;
}
.track-testimonial textarea:focus {
    border-color: #A96818;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(179, 120, 18, 0.15);
}
.track-testimonial label { font-size: 12px; font-weight: 600; color: #333; display: block; margin-bottom: 6px; }
.btn-track-submit {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 11px 24px;
    background: linear-gradient(135deg, #A96818, #8C5B09);
    color: #fff;
    border: none;
    border-radius: 10px;
    font-family: 'Poppins', sans-serif;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    box-shadow: 0 4px 14px rgba(179, 120, 18, 0.28);
}
.btn-track-submit:hover {
    background: linear-gradient(135deg, #8C5B09, #A96818);
    box-shadow: 0 6px 20px rgba(179, 120, 18, 0.35);
    transform: translateY(-1px);
}
.track-success-msg {
    background: #ecfdf5;
    color: #16a34a;
    padding: 14px 18px;
    border-radius: 10px;
    font-size: 13px;
    text-align: center;
}

/* Testimonial Stars */
.testimonial-stars { display: flex; flex-direction: row-reverse; gap: 3px; justify-content: flex-end; }
.testimonial-stars input { display: none; }
.testimonial-stars label { cursor: pointer; font-size: 1.4rem; color: #ddd; transition: color 0.15s; }
.testimonial-stars input:checked ~ label,
.testimonial-stars label:hover,
.testimonial-stars label:hover ~ label { color: #D9932B; }

/* Not Found */
.track-not-found { text-align: center; padding: 40px; }
.track-not-found i { font-size: 3rem; color: #D9932B; margin-bottom: 14px; }
.track-not-found h3 { font-size: 16px; color: #2A1A0E; margin-bottom: 6px; }
.track-not-found p { font-size: 13px; color: #888; }

@media (max-width: 768px) {
    .track-hero {
        padding: 36px 0 42px !important;
    }
    .track-hero-badge {
        font-size: 10px !important;
        padding: 5px 12px !important;
        margin-bottom: 10px !important;
    }
    .track-hero h1 {
        font-size: 1.35rem !important;
        line-height: 1.25 !important;
    }
    .track-hero p {
        font-size: 12.5px !important;
        line-height: 1.5 !important;
    }
    .track-banner-search-form { flex-direction: column; gap: 8px; }
    .track-banner-search-form input,
    .track-banner-search-form button { width: 100%; }
    .track-banner-search-form input {
        font-size: 13px !important;
        padding: 12px 14px !important;
    }
    .track-banner-search-form button {
        font-size: 13px !important;
        padding: 12px 18px !important;
    }
    .track-details { grid-template-columns: 1fr; }
    .track-order-header { flex-direction: column; align-items: flex-start; gap: 6px; }
    .track-order-header h2 { font-size: 15px !important; }
    .track-order-header .order-date { font-size: 11px !important; }
    .track-result { padding: 20px 16px; }
    .track-item { padding: 10px; }
    .track-item-info h4 { font-size: 12px !important; }
    .track-item-price { font-size: 13px !important; }
    .status-timeline { margin: 24px 0 30px; padding: 0; }
    .status-timeline::before { top: 20px; left: 30px; right: 30px; }
    .status-timeline::after { top: 20px; left: 30px; }
    .timeline-dot { width: 38px; height: 38px; font-size: 12px; }
    .timeline-label { font-size: 9.5px; }
    .track-info-steps {
        grid-template-columns: 1fr 1fr;
        gap: 28px 16px;
    }
    .track-info-steps::before { display: none; }
    .track-info-step .track-info-step-num { width: 64px; height: 64px; font-size: 16px; }
    .track-info-copy {
        grid-template-columns: 1fr;
        margin-top: 28px;
        gap: 20px;
    }
    .track-info-help { grid-template-columns: 1fr; }
}

@media (max-width: 480px) {
    .track-hero {
        padding: 26px 0 32px !important;
    }
    .track-hero h1 {
        font-size: 1.2rem !important;
    }
    .track-hero p {
        font-size: 11.5px !important;
    }
    .track-section { padding-bottom: 36px; }
    .track-journey { padding: 22px 16px 26px; }
    .track-info-steps { grid-template-columns: 1fr; gap: 20px; }
    .track-info-step { flex-direction: row; align-items: center; gap: 14px; text-align: left; }
    .track-info-step-body { align-items: flex-start; }
    .track-info-step-body span { max-width: none; }
    .track-info-step .track-info-step-num { width: 56px; height: 56px; font-size: 15px; }
    .track-banner-search-form button {
        width: 100%;
        justify-content: center;
        padding: 12px;
    }
    .track-banner-search-form { align-items: stretch; }
    .timeline-dot { width: 32px; height: 32px; font-size: 10px; }
    .timeline-label { font-size: 8.5px; }
    .status-timeline::before { top: 15px; left: 16px; right: 16px; }
    .status-timeline::after { top: 15px; left: 16px; }
}
</style>

<!-- Hero -->
<div class="bx-page-shell" style="padding-bottom:0;">
    <div class="container">
        <?php
        $pageHeroKicker = 'Order Tracking';
        $pageHeroTitle = 'Track Your Order';
        $pageHeroLead = 'Enter your order number to check delivery status in real-time.';
        $pageHeroIcon = 'fa-shipping-fast';
        $pageHeroImage = 'assets/images/track-order-banner.jpg';
        $pageHeroClass = 'track-order-hero';
        ob_start();
        ?>
        <div class="track-banner-search">
            <form method="GET" class="track-banner-search-form" action="<?php echo BASE_URL; ?>track-order.php">
                <input type="text" name="order_number" placeholder="Enter Order Number (e.g. AB250612XXXX)" value="<?php echo htmlspecialchars($_GET['order_number'] ?? ''); ?>" required autocomplete="off">
                <button type="submit"><i class="fas fa-search" aria-hidden="true"></i> Track</button>
            </form>
        </div>
        <?php
        $pageHeroActions = ob_get_clean();
        include __DIR__ . '/views/partials/page-hero.php';
        ?>
    </div>
</div>

<section class="track-section">
    <div class="container">
        <div class="track-container<?php echo ($searched && $order) ? ' has-result' : ''; ?>">
            <?php if (!$searched): ?>
            <!-- Default Info Before Search -->
            <div class="track-info-state" aria-label="Order journey">
                <div class="track-journey">
                    <p class="track-journey-eyebrow"><i class="fas fa-route" aria-hidden="true"></i> Delivery journey</p>
                    <ol class="track-info-steps">
                        <li class="track-info-step">
                            <span class="track-info-step-num" aria-hidden="true">01</span>
                            <div class="track-info-step-body">
                                <strong>Order Placed</strong>
                                <span>Payment confirmed &amp; packing starts.</span>
                            </div>
                        </li>
                        <li class="track-info-step">
                            <span class="track-info-step-num" aria-hidden="true">02</span>
                            <div class="track-info-step-body">
                                <strong>Processing</strong>
                                <span>Checked, packed &amp; ready for dispatch.</span>
                            </div>
                        </li>
                        <li class="track-info-step">
                            <span class="track-info-step-num" aria-hidden="true">03</span>
                            <div class="track-info-step-body">
                                <strong>Shipped</strong>
                                <span>On the road with live status updates.</span>
                            </div>
                        </li>
                        <li class="track-info-step">
                            <span class="track-info-step-num" aria-hidden="true">04</span>
                            <div class="track-info-step-body">
                                <strong>Delivered</strong>
                                <span>At your door — ready to unbox.</span>
                            </div>
                        </li>
                    </ol>
                </div>

                <div class="track-info-copy">
                    <div class="track-info-copy-lead">
                        <h3>Where's my order?</h3>
                        <p>Enter your order number in the banner to track delivery in real-time. Most updates appear within minutes of each status change.</p>
                        <div class="track-info-actions">
                            <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']): ?>
                            <a href="<?php echo BASE_URL; ?>my-orders.php" class="track-info-action track-info-action--primary">
                                <i class="fas fa-list-alt" aria-hidden="true"></i> My Orders
                            </a>
                            <?php else: ?>
                            <a href="<?php echo BASE_URL; ?>login.php" class="track-info-action track-info-action--primary">
                                <i class="fas fa-user" aria-hidden="true"></i> Sign in to view orders
                            </a>
                            <?php endif; ?>
                            <a href="<?php echo BASE_URL; ?>contact.php" class="track-info-action track-info-action--ghost">
                                <i class="fas fa-headset" aria-hidden="true"></i> Need help?
                            </a>
                        </div>
                    </div>
                    <aside class="track-info-tips">
                        <h4><i class="fas fa-search" aria-hidden="true"></i> Find your order number</h4>
                        <ul>
                            <li>
                                <em>1</em>
                                <div><strong>Confirmation email</strong> — look for a code like <strong>AB250612XXXX</strong> in the subject or receipt.</div>
                            </li>
                            <li>
                                <em>2</em>
                                <div><strong>My Account → Orders</strong> — open any order to copy the number instantly.</div>
                            </li>
                            <li>
                                <em>3</em>
                                <div><strong>SMS / WhatsApp update</strong> — if we messaged you, the order ID is in that note.</div>
                            </li>
                        </ul>
                    </aside>
                </div>

                <div class="track-info-help">
                    <a href="<?php echo BASE_URL; ?>shipping-policy.php">
                        <i class="fas fa-truck" aria-hidden="true"></i>
                        <div>
                            <strong>Shipping times</strong>
                            <span>Typical delivery windows and coverage areas.</span>
                        </div>
                    </a>
                    <a href="<?php echo BASE_URL; ?>faq.php">
                        <i class="fas fa-question-circle" aria-hidden="true"></i>
                        <div>
                            <strong>Tracking FAQ</strong>
                            <span>Answers for delays, address changes &amp; more.</span>
                        </div>
                    </a>
                    <a href="<?php echo BASE_URL; ?>warranty.php">
                        <i class="fas fa-shield-alt" aria-hidden="true"></i>
                        <div>
                            <strong>Warranty support</strong>
                            <span>Covered after delivery — keep your order handy.</span>
                        </div>
                    </a>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($searched && $order): ?>
            <!-- Order Found -->
            <div class="track-result">
                <div class="track-order-header">
                    <h2>Order #<?php echo htmlspecialchars($order['order_number']); ?></h2>
                    <span class="order-date">Placed on <?php echo date('M d, Y', strtotime($order['created_at'])); ?></span>
                </div>

                <!-- Status Timeline -->
                <?php
                $statusSteps = ['pending' => 1, 'receipt_uploaded' => 1, 'awaiting_admin_verification' => 1, 'processing' => 2, 'shipped' => 3, 'in_transit' => 3, 'delivered' => 4, 'completed' => 4, 'cancelled' => 0, 'refund_requested' => 0, 'refunded' => 0, 'disputed' => 0];
                $currentStep = $statusSteps[$order['order_status']] ?? 1;
                $isCancelled = $order['order_status'] === 'cancelled';
                $stepClass = $isCancelled ? 'cancelled' : 'step-' . $currentStep;
                ?>
                <div class="status-timeline <?php echo $stepClass; ?>">
                    <div class="timeline-step <?php echo $currentStep >= 1 && !$isCancelled ? 'active' : ''; ?> <?php echo $isCancelled ? 'cancelled' : ''; ?>">
                        <div class="timeline-dot"><i class="fas fa-clipboard-check"></i></div>
                        <span class="timeline-label">Order Placed</span>
                    </div>
                    <div class="timeline-step <?php echo $currentStep >= 2 && !$isCancelled ? 'active' : ''; ?>">
                        <div class="timeline-dot"><i class="fas fa-cog"></i></div>
                        <span class="timeline-label">Processing</span>
                    </div>
                    <div class="timeline-step <?php echo $currentStep >= 3 && !$isCancelled ? 'active' : ''; ?>">
                        <div class="timeline-dot"><i class="fas fa-truck"></i></div>
                        <span class="timeline-label">Shipped</span>
                    </div>
                    <div class="timeline-step <?php echo $currentStep >= 4 && !$isCancelled ? 'active' : ''; ?>">
                        <div class="timeline-dot"><i class="fas fa-check-circle"></i></div>
                        <span class="timeline-label">Delivered</span>
                    </div>
                </div>

                <?php if ($isCancelled): ?>
                <div style="text-align:center; background:#fef2f2; padding:14px; border-radius:10px; margin-bottom:20px;">
                    <p style="color:#ef4444; font-size:13px; font-weight:600;"><i class="fas fa-times-circle"></i> This order has been cancelled.</p>
                </div>
                <?php endif; ?>

                <!-- Details -->
                <div class="track-details">
                    <div class="track-detail-card">
                        <h4>Delivery Address</h4>
                        <p>
                            <strong><?php echo htmlspecialchars($order['full_name']); ?></strong><br>
                            <?php echo htmlspecialchars($order['address_1']); ?><br>
                            <?php echo htmlspecialchars($order['city']); ?>, <?php echo htmlspecialchars($order['district']); ?>
                        </p>
                    </div>
                    <div class="track-detail-card">
                        <h4>Order Info</h4>
                        <p>
                            <strong>Payment:</strong> <?php echo $order['payment_method'] === 'cod' ? 'Cash on Delivery' : 'Card Payment'; ?><br>
                            <strong>Status:</strong> <?php echo ucfirst($order['payment_status']); ?><br>
                            <strong>Total:</strong> LKR <?php echo number_format($order['total'], 0); ?><br>
                            <?php if (!empty($order['courier_company']) || !empty($order['tracking_id'])): ?>
                            <strong>Courier:</strong> <?php echo htmlspecialchars($order['courier_company'] ?? 'Courier'); ?><br>
                            <strong>Tracking No:</strong> <code><?php echo htmlspecialchars($order['tracking_id'] ?? $order['courier_tracking_number'] ?? ''); ?></code>
                            <?php endif; ?>
                        </p>
                    </div>
                </div>

                <!-- Live Courier API Tracking Panel -->
                <div id="liveCourierTrackingBox" style="background:#FFFDF9; border:1px solid #FFE7D9; border-radius:12px; padding:18px 20px; margin-bottom:20px;">
                    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:12px;">
                        <div>
                            <h4 style="font-size:13px; font-weight:700; color:#A96818; margin:0; text-transform:uppercase; letter-spacing:0.5px;">
                                <i class="fas fa-satellite-dish"></i> Live Courier Shipment Tracking
                            </h4>
                            <span id="liveTrackSummary" style="font-size:12px; color:#64748b;">Checking live carrier status...</span>
                        </div>
                        <button type="button" onclick="loadLiveTracking()" style="background:#2A1A0E; color:#fff; border:none; padding:7px 14px; border-radius:8px; font-size:12px; font-weight:600; cursor:pointer;">
                            <i class="fas fa-sync-alt"></i> Refresh Tracking
                        </button>
                    </div>
                    <div id="liveTrackEvents" style="font-size:12.5px; color:#334155;"></div>
                </div>
                <script>
                function loadLiveTracking() {
                    var sumEl = document.getElementById('liveTrackSummary');
                    var evEl = document.getElementById('liveTrackEvents');
                    if (sumEl) sumEl.textContent = 'Querying real-time tracking updates...';
                    fetch('<?php echo BASE_URL; ?>controllers/CourierController.php?action=live_track&order_number=' + encodeURIComponent(<?php echo json_encode((string)$order['order_number']); ?>))
                        .then(function(r) { return r.json(); })
                        .then(function(data) {
                            if (!data || !data.success) {
                                if (sumEl) sumEl.textContent = 'Unable to fetch carrier updates right now.';
                                return;
                            }
                            var meta = (data.carrier || 'Carrier') + ' — Status: ' + (data.status || 'Processing');
                            if (data.location) meta += ' (' + data.location + ')';
                            if (data.estimated_delivery) meta += ' • ETA: ' + data.estimated_delivery;
                            if (sumEl) {
                                sumEl.innerHTML = '<strong>' + meta.replace(/</g, '&lt;') + '</strong>'
                                    + (data.carrier_url && data.tracking_number ? ' &nbsp;<a href="' + data.carrier_url + '" target="_blank" rel="noopener" style="color:#A96818;font-weight:600;">Track on Carrier Site &rarr;</a>' : '');
                            }
                            if (evEl) {
                                var events = Array.isArray(data.events) ? data.events : [];
                                if (!events.length) {
                                    evEl.innerHTML = '<div style="color:#64748b;">Awaiting first carrier scan event.</div>';
                                } else {
                                    evEl.innerHTML = events.map(function(ev) {
                                        var ts = ev.timestamp ? '<span style="color:#64748b;font-size:11px;">' + String(ev.timestamp).replace(/</g, '&lt;') + '</span> &bull; ' : '';
                                        var loc = ev.location ? ' <span style="color:#8A5010;">(' + String(ev.location).replace(/</g, '&lt;') + ')</span>' : '';
                                        var desc = ev.description ? '<div style="color:#475569;font-size:12px;">' + String(ev.description).replace(/</g, '&lt;') + '</div>' : '';
                                        return '<div style="padding:8px 0;border-top:1px dashed #EAD7B7;">'
                                            + ts + '<strong>' + String(ev.status || 'Update').replace(/</g, '&lt;') + '</strong>' + loc + desc
                                            + '</div>';
                                    }).join('');
                                }
                            }
                        })
                        .catch(function() {
                            if (sumEl) sumEl.textContent = 'Live carrier tracking unavailable.';
                        });
                }
                document.addEventListener('DOMContentLoaded', loadLiveTracking);
                </script>

                <!-- Items -->
                <div class="track-items">
                    <h3>Order Items</h3>
                    <?php foreach ($items as $item): ?>
                    <div class="track-item">
                        <div class="track-item-img"><i class="fas fa-box-open"></i></div>
                        <div class="track-item-info">
                            <h4><?php echo htmlspecialchars($item['product_name']); ?></h4>
                            <span>Qty: <?php echo $item['quantity']; ?></span>
                        </div>
                        <span class="track-item-price">LKR <?php echo number_format($item['total'], 0); ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Testimonial / Service Review -->
            <?php
            $testimonialSuccess = false;
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['testimonial_action']) && $_POST['testimonial_action'] === 'submit') {
                require_once __DIR__ . '/dal/TestimonialDAL.php';
                $tRating = (int)($_POST['t_rating'] ?? 5);
                $tMessage = trim($_POST['t_message'] ?? '');
                $tName = htmlspecialchars($order['full_name']);
                $tEmail = $order['email'] ?? '';
                $tUserId = $order['user_id'];
                $tOrderNum = $order['order_number'];
                
                if (!empty($tMessage)) {
                    $testimonialDAL = new TestimonialDAL();
                    $testimonialDAL->create($tUserId, $tName, $tEmail, $tRating, $tMessage, $tOrderNum);
                    $testimonialSuccess = true;
                }
            }
            ?>
            <div class="track-result track-testimonial">
                <h3><i class="fas fa-comment-dots"></i> Share Your Experience</h3>
                <p>How was your experience with <?php echo SITE_NAME; ?>? Your feedback helps us improve!</p>
                
                <?php if ($testimonialSuccess): ?>
                <div class="track-success-msg">
                    <i class="fas fa-check-circle"></i> Thank you! Your testimonial has been submitted and is pending approval.
                </div>
                <?php else: ?>
                <form method="POST" action="<?php echo BASE_URL; ?>track-order.php?order_number=<?php echo htmlspecialchars($order['order_number']); ?>">
                    <input type="hidden" name="testimonial_action" value="submit">
                    
                    <div style="margin-bottom:14px;">
                        <label>Your Rating</label>
                        <div class="testimonial-stars">
                            <?php for ($i = 5; $i >= 1; $i--): ?>
                            <input type="radio" name="t_rating" value="<?php echo $i; ?>" id="tstar<?php echo $i; ?>" <?php echo $i === 5 ? 'checked' : ''; ?>>
                            <label for="tstar<?php echo $i; ?>"><i class="fas fa-star"></i></label>
                            <?php endfor; ?>
                        </div>
                    </div>

                    <div style="margin-bottom:14px;">
                        <label>Your Message</label>
                        <textarea name="t_message" rows="3" required placeholder="Tell us about your experience..."></textarea>
                    </div>

                    <button type="submit" class="btn-track-submit">
                        <i class="fas fa-paper-plane"></i> Submit Testimonial
                    </button>
                </form>
                <?php endif; ?>
            </div>

            <?php elseif ($searched && !$order): ?>
            <!-- Not Found -->
            <div class="track-result">
                <div class="track-not-found">
                    <i class="fas fa-search"></i>
                    <h3>Order Not Found</h3>
                    <p>We couldn't find an order with that number. Please check and try again.</p>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/views/partials/footer.php'; ?>

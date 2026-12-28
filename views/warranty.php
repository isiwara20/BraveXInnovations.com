<?php
require_once __DIR__ . '/../config/app.php';
$policyPageTitle = 'Warranty - ' . (defined('SITE_NAME') ? SITE_NAME : 'BRAVEX INNOVATIONS');
$policyHeroBadge = 'Customer Care';
$policyHeroTitle = 'Warranty Policy';
$policyHeroLead = 'Clear coverage for Acoustic Audio speakers, earbuds, headphones, chargers, and smart lifestyle gear.';
$policyUpdated = 'Last updated: December 2026';
$policyIcon = 'shield-alt';
$policyHeroImage = 'assets/images/acoustic-audio-split.jpg';
require_once __DIR__ . '/partials/etr-policy-layout.php';

$storeName = store_display_name();
$email = store_email();
$phones = store_phones();
?>

<p><?php echo htmlspecialchars($storeName); ?> stands behind the quality of every product we sell. This Warranty Policy explains what is covered, for how long, how to raise a claim, and what falls outside warranty support.</p>

<h2>1. Overview</h2>
<p>Unless a product page states otherwise, eligible items purchased from <?php echo htmlspecialchars($storeName); ?> carry a limited warranty against manufacturing defects under normal use. Warranty periods begin on the delivery date shown on your order.</p>
<ul>
    <li><strong>Speakers, earbuds &amp; headphones</strong> — typically 6 to 12 months (see product page).</li>
    <li><strong>GaN chargers, power banks &amp; cables</strong> — typically 6 to 12 months.</li>
    <li><strong>Smart desk &amp; lifestyle accessories</strong> — typically 3 to 6 months.</li>
</ul>
<p>If a listing shows a longer manufacturer warranty, that longer period applies for manufacturing defects only.</p>

<h2>2. What Is Covered</h2>
<p>The warranty covers defects in materials or workmanship that appear under normal, intended use, including:</p>
<ul>
    <li>Failure to power on or charge when used with the supplied / recommended accessories</li>
    <li>Audio output failure, severe channel imbalance, or microphone failure caused by a manufacturing fault</li>
    <li>Faulty buttons, ports, or battery that fails to hold a charge due to a manufacturing defect</li>
    <li>Dead-on-arrival (DOA) units reported promptly after delivery</li>
</ul>

<h2>3. What Is Not Covered</h2>
<p>Warranty support does <strong>not</strong> cover:</p>
<ul>
    <li>Physical damage from drops, impact, crushing, liquid, sand, or foreign objects</li>
    <li>Damage from misuse, overcharging with incompatible adapters, or incorrect voltage</li>
    <li>Normal wear and tear (scratches, fading, ear-tip wear, cable fray from use)</li>
    <li>Unauthorized repair, modification, or opening of sealed units</li>
    <li>Software / firmware issues caused by unofficial updates or third-party apps</li>
    <li>Consumables and accessories sold separately unless listed with their own warranty</li>
    <li>Cosmetic issues that do not affect product function</li>
    <li>Products purchased outside <?php echo htmlspecialchars($storeName); ?> or without a valid order number</li>
</ul>

<h2>4. DOA &amp; Early Defects</h2>
<p>If your item arrives damaged or does not work on first use:</p>
<ol>
    <li>Contact us within <strong>7 days of delivery</strong>.</li>
    <li>Keep all packaging, accessories, and the product as received.</li>
    <li>Share your <strong>order number</strong>, a short description of the issue, and clear photos or a short video.</li>
</ol>
<p>Confirmed DOA cases are typically resolved with a replacement (subject to stock) or another remedy we agree with you under our <a href="<?php echo BASE_URL; ?>refund-policy.php">Refund Policy</a>.</p>

<h2>5. How to Claim Warranty</h2>
<ol>
    <li><strong>Gather details</strong> — order number, product name, purchase / delivery date, and a clear description of the fault.</li>
    <li><strong>Capture evidence</strong> — photos of the unit, serial / model labels if present, and a short video showing the issue.</li>
    <li><strong>Contact support</strong> — use our <a href="<?php echo BASE_URL; ?>contact.php">Contact page</a><?php if ($email !== ''): ?>, email <a href="mailto:<?php echo htmlspecialchars($email); ?>"><?php echo htmlspecialchars($email); ?></a><?php endif; ?><?php if (!empty($phones)): ?>, or call <?php echo htmlspecialchars(implode(' / ', $phones)); ?><?php endif; ?>.</li>
    <li><strong>Follow assessment</strong> — we may ask for more details or arrange inspection / return of the unit.</li>
    <li><strong>Resolution</strong> — approved claims are handled by repair, replacement with the same or equivalent model, or store credit / refund where repair or replacement is not reasonably available.</li>
</ol>
<p>Please do not return products until we confirm the next step — unauthorized returns may delay your claim.</p>

<h2>6. Claim Timeline</h2>
<ul>
    <li>We aim to acknowledge warranty requests within <strong>1–2 business days</strong>.</li>
    <li>Assessment usually completes within <strong>3–7 business days</strong> after we receive the required details (or the product, if return is needed).</li>
    <li>Replacement or repair timing depends on stock and parts availability; we will keep you updated.</li>
</ul>

<h2>7. Proof of Purchase</h2>
<p>A valid <?php echo htmlspecialchars($storeName); ?> order number is required. You can find it in your confirmation email, under <a href="<?php echo BASE_URL; ?>my-orders.php">My Orders</a>, or via <a href="<?php echo BASE_URL; ?>track-order.php">Track Order</a>. Claims without verifiable purchase details may be declined.</p>

<h2>8. Batteries &amp; Charging Products</h2>
<p>Rechargeable batteries degrade naturally over time. Reduced runtime from normal aging is not a manufacturing defect. Warranty may apply if a battery fails abnormally early under normal use (for example, will not charge or holds essentially no charge shortly after purchase), subject to inspection.</p>
<p>Use only compatible chargers and cables. Damage from incompatible power sources is not covered.</p>

<h2>9. Water &amp; Outdoor Ratings</h2>
<p>IP / water-resistance ratings (where listed) apply under the conditions stated on the product page. Warranty does not cover liquid damage from submersion beyond rated limits, steam, salt water, or sealed ports left open during use.</p>

<h2>10. Bulk / RFQ Orders</h2>
<p>Commercial and bulk purchases may follow the warranty terms stated on the quotation or invoice. If those terms differ from this page, the written quote / invoice terms take priority for that order.</p>

<h2>11. Your Consumer Rights</h2>
<p>This warranty is in addition to any rights you may have under applicable Sri Lankan consumer law. Nothing in this policy limits those non-excludable rights.</p>

<h2>12. Related Policies</h2>
<ul>
    <li><a href="<?php echo BASE_URL; ?>refund-policy.php">Refund Policy</a> — returns, cancellations, and refunds</li>
    <li><a href="<?php echo BASE_URL; ?>shipping-policy.php">Shipping Policy</a> — delivery windows and damaged-in-transit handling</li>
    <li><a href="<?php echo BASE_URL; ?>faq.php">FAQ</a> — quick answers on orders and support</li>
    <li><a href="<?php echo BASE_URL; ?>terms.php">Terms &amp; Conditions</a> — general store terms</li>
</ul>

<h2>13. Contact Warranty Support</h2>
<p>For warranty questions or to start a claim:</p>
<?php require_once __DIR__ . '/partials/etr-policy-contact.php'; ?>

<?php require_once __DIR__ . '/partials/etr-policy-layout-end.php'; ?>

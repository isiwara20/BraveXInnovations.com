<?php
/**
 * BraveX Innovations — Seed approved customer testimonials into bravex_db.testimonials
 * Run via browser: http://localhost/BraveXInnovations.com/scripts/seed_testimonials.php
 */
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';

header('Content-Type: text/plain; charset=utf-8');

$conn = Database::getInstance();
if (!$conn) {
    exit("ERROR: Could not connect to bravex_db.\n");
}

$items = [
    [
        'name' => 'Kasun Perera',
        'email' => 'kasun.p@example.com',
        'rating' => 5,
        'message' => 'The Acoustic Audio portable wireless speaker exceeded my expectations! Rich bass, crisp vocals, and the wooden finish looks super premium on my desk. Fast delivery to Colombo too.',
    ],
    [
        'name' => 'Nethmi Fernando',
        'email' => 'nethmi.f@example.com',
        'rating' => 5,
        'message' => 'Bought the Wireless Noise-Cancelling Earbuds and the GaN wall charger from BraveX Innovations. Battery life is amazing and charging is genuinely fast. Highly recommend!',
    ],
    [
        'name' => 'Roshan Silva',
        'email' => 'roshan.s@example.com',
        'rating' => 5,
        'message' => 'Ordered the Over-Ear Wireless Headphones and a braided cable. Build quality feels solid, super comfortable for long work calls, and customer support was very responsive.',
    ],
    [
        'name' => 'Tharushi Jayawardena',
        'email' => 'tharushi.j@example.com',
        'rating' => 5,
        'message' => 'My Ambient Desk Lamp and Laptop Stand completely transformed my home office setup. Genuine products, neat packaging, and arrived in Kandy within two days.',
    ],
    [
        'name' => 'Dinesh Wijesinghe',
        'email' => 'dinesh.w@example.com',
        'rating' => 4,
        'message' => 'Very happy with the Magnetic Wireless Power Bank. Slim, reliable, and holds a great charge while traveling. Will definitely shop with BraveX Innovations again.',
    ],
    [
        'name' => 'Amaya Senanayake',
        'email' => 'amaya.s@example.com',
        'rating' => 5,
        'message' => 'Best local store for quality audio gear and smart accessories. The Desktop Soundbar sounds incredible for movies and music. Truly value for money!',
    ],
];

$added = 0;
$skipped = 0;
foreach ($items as $t) {
    $chk = $conn->prepare("SELECT id FROM testimonials WHERE name = :name AND message = :message LIMIT 1");
    $chk->execute([':name' => $t['name'], ':message' => $t['message']]);
    if ($chk->fetch()) {
        $skipped++;
        continue;
    }
    $ins = $conn->prepare("INSERT INTO testimonials (name, email, rating, message, status) VALUES (:name, :email, :rating, :message, 'approved')");
    $ins->execute([
        ':name' => $t['name'],
        ':email' => $t['email'],
        ':rating' => $t['rating'],
        ':message' => $t['message'],
    ]);
    $added++;
    echo "[ADDED] {$t['name']} ({$t['rating']}★)\n";
}

echo "\nDONE! Added: {$added}, Skipped (already existed): {$skipped}\n";

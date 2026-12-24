<?php
require_once __DIR__ . '/includes/config.php';

$pdo = getDB();

if (!$pdo) {
    echo "No DB connection.\n";
    exit;
}

try {
    // Empty existing banners
    $pdo->exec("TRUNCATE TABLE banners");

    $banners = [
        [
            'title' => 'Global Culinary Feast',
            'subtitle' => 'Moti Mahal, Chicago Pizza & Dimsum Box — authentic flavours from around the world under one roof.',
            'cta_text' => 'Explore Our Brands',
            'cta_link' => 'brands.php',
            'image_path' => 'assets/images/default/hero-brand-1.png',
            'sort_order' => 1
        ],
        [
            'title' => 'Street & Sweet Delights',
            'subtitle' => 'From spicy Mumbai Vada Pavs to decadent Gelato Vinto and Belgian Waffles. A journey of taste.',
            'cta_text' => 'Satisfy Your Cravings',
            'cta_link' => 'brands.php',
            'image_path' => 'assets/images/default/hero-brand-2.png',
            'sort_order' => 2
        ],
        [
            'title' => 'The Mahla Portfolio',
            'subtitle' => "Discover India's most celebrated multi-cuisine food court experiences across 10+ premium locations.",
            'cta_text' => 'View Portfolio',
            'cta_link' => 'brands.php',
            'image_path' => 'assets/images/default/hero-1.png',
            'sort_order' => 3
        ],
        [
            'title' => 'World-Class Hospitality',
            'subtitle' => 'Expanding horizons with a vision to bring global dining standards to every corner of India and beyond.',
            'cta_text' => 'Join the Journey',
            'cta_link' => '#mission',
            'image_path' => 'assets/images/default/hero-3.png',
            'sort_order' => 4
        ],
        [
            'title' => 'A Grand Culinary Feast',
            'subtitle' => 'Savour the richness of authentic biryani, street-style delights, decadent desserts & golden turmeric lattes.',
            'cta_text' => 'Discover the Experience',
            'cta_link' => '#brands',
            'image_path' => 'assets/images/default/hero-4.png',
            'sort_order' => 5
        ]
    ];

    $stmt = $pdo->prepare("INSERT INTO banners (title, subtitle, cta_text, cta_link, image_path, is_active, sort_order) VALUES (?, ?, ?, ?, ?, 1, ?)");

    foreach ($banners as $b) {
        $stmt->execute([
            $b['title'],
            $b['subtitle'],
            $b['cta_text'],
            $b['cta_link'],
            $b['image_path'],
            $b['sort_order']
        ]);
        echo "Inserted: " . $b['title'] . "\n";
    }

    echo "Successfully updated database banners!\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

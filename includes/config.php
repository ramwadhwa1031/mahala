<?php
/**
 * Mahla Hospitality Private Limited
 * Database Configuration & Helper Functions
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'mahla_hospitality');
define('DB_USER', 'root');
define('DB_PASS', '');

// Site Configuration
define('SITE_NAME', 'Mahla Hospitality');
define('SITE_LEGAL_NAME', 'Mahla Hospitality Private Limited');
define('SITE_URL', 'https://mahlahospitality.com');
define('UPLOAD_DIR', __DIR__ . '/../uploads/');

// Database Connection
function getDB()
{
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                DB_USER,
                DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
                );
        }
        catch (PDOException $e) {
            // Return null if DB not available - site works with defaults
            return null;
        }
    }
    return $pdo;
}

// Fetch active banners
function getBanners()
{
    $pdo = getDB();
    if (!$pdo)
        return getDefaultBanners();

    try {
        $stmt = $pdo->query("SELECT * FROM banners WHERE is_active = 1 ORDER BY sort_order ASC");
        $banners = $stmt->fetchAll();
        return !empty($banners) ? $banners : getDefaultBanners();
    }
    catch (Exception $e) {
        return getDefaultBanners();
    }
}

// Default banners (fallback when DB not available)
function getDefaultBanners()
{
    return [
        [
            'id' => 1,
            'title' => 'The Mahla Portfolio',
            'subtitle' => "Discover India's most celebrated multi-cuisine food court experiences across 10+ premium locations.",
            'cta_text' => 'View Our Brands',
            'cta_link' => '#brands',
            'image_path' => 'assets/images/default/hero-2.png'
        ],
        [
            'id' => 2,
            'title' => 'Crafting Culinary Excellence',
            'subtitle' => 'From artisan Italian gelato to authentic North Indian fine dining — we redefine the modern food court.',
            'cta_text' => 'Explore Our Story',
            'cta_link' => '#about',
            'image_path' => 'assets/images/default/hero-1.png'
        ],
        [
            'id' => 3,
            'title' => 'World-Class Hospitality',
            'subtitle' => 'Expanding horizons with a vision to bring global dining standards to every corner of India and beyond.',
            'cta_text' => 'Join the Journey',
            'cta_link' => '#mission',
            'image_path' => 'assets/images/default/hero-3.png'
        ],
        [
            'id' => 4,
            'title' => 'A Grand Culinary Feast',
            'subtitle' => 'Savour the richness of authentic biryani, street-style delights, decadent desserts & golden turmeric lattes — all under one roof.',
            'cta_text' => 'Discover the Experience',
            'cta_link' => '#brands',
            'image_path' => 'assets/images/default/hero-4.png'
        ]
    ];
}

// Fetch published articles
function getArticles($limit = 3)
{
    $pdo = getDB();
    if (!$pdo)
        return [];

    try {
        $stmt = $pdo->prepare("SELECT * FROM articles WHERE is_published = 1 ORDER BY created_at DESC LIMIT ?");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }
    catch (Exception $e) {
        return [];
    }
}

// Fetch single article by slug
function getArticleBySlug($slug)
{
    $pdo = getDB();
    if (!$pdo)
        return null;

    try {
        $stmt = $pdo->prepare("SELECT * FROM articles WHERE slug = ? AND is_published = 1");
        $stmt->execute([$slug]);
        $article = $stmt->fetch();

        if ($article) {
            // Increment views
            $pdo->prepare("UPDATE articles SET views = views + 1 WHERE id = ?")->execute([$article['id']]);
        }

        return $article;
    }
    catch (Exception $e) {
        return null;
    }
}

// Generate slug from title
function generateSlug($title)
{
    $slug = strtolower(trim($title));
    $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
    $slug = preg_replace('/-+/', '-', $slug);
    return trim($slug, '-');
}

// Sanitize output
function e($string)
{
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

// Flash messages
session_start();

function setFlash($type, $message)
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash()
{
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// Check admin login
function isAdminLoggedIn()
{
    return isset($_SESSION['admin_id']);
}

function requireAdmin()
{
    if (!isAdminLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

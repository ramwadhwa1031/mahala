<?php
/**
 * Static site generator for GitHub Pages.
 * Renders the existing PHP pages into standalone HTML files without changing
 * any design, CSS, JS, or original .php source files.
 *
 * Usage:
 *   C:\xampp\php\php.exe build-static.php
 */

$rootDir = __DIR__;
$phpBin = PHP_BINARY;

$brandSlugs = [
    'gelato-vinto',
    'moti-mahal',
    'old-delhi',
    'saanwara',
    'chicago-pizza',
    'fat-tiger',
    'dimsum-box',
    'advik-kerala-express',
    'adhira-appa',
    'tandoori-hut',
    'city-veda-pav-chai',
    'sub-91-india',
    'juice-guys',
    'indo-kulfi',
    'belgian-xpress-waffle',
];

// Articles sourced verbatim from database.sql (dates aligned with index.php fallback cards)
$staticArticles = [
    [
        'id' => 1,
        'title' => 'Grand Opening: Our 10th Store Milestone',
        'slug' => 'grand-opening-10th-store',
        'excerpt' => 'Mahla Hospitality celebrates a remarkable milestone with the launch of our 10th food court store, reinforcing our position as a leading QSR operator in India.',
        'content' => '<p>We are thrilled to announce that Mahla Hospitality Private Limited has reached an incredible milestone — the grand opening of our 10th food court store. This achievement reflects our unwavering commitment to delivering exceptional dining experiences across India.</p><p>Since our establishment on 5th May 2025, we have grown rapidly, driven by our passion for quality food, innovative concepts, and dedicated team members who make every meal memorable.</p><p>Our Managing Directors, Mrs. Pramila and Mr. Anil Kumar, expressed their gratitude to the entire team and our loyal customers who have made this journey possible.</p>',
        'image_path' => 'assets/images/default/hero-1.png',
        'meta_title' => 'Mahla Hospitality Opens 10th Store',
        'meta_description' => 'Mahla Hospitality celebrates opening its 10th food court store across India',
        'meta_keywords' => 'Mahla Hospitality, 10th Store, Food Court, Grand Opening',
        'author' => 'Mahla Hospitality',
        'is_published' => 1,
        'views' => 0,
        'created_at' => '2026-03-18 10:00:00',
    ],
    [
        'id' => 2,
        'title' => 'The Future of Food Courts in India',
        'slug' => 'future-of-food-courts-india',
        'excerpt' => "Exploring how modern food courts are reshaping India's dining landscape with diverse cuisines, premium interiors, and technology-driven experiences.",
        'content' => '<p>The Indian food court industry is experiencing a revolutionary transformation. With changing consumer preferences and a growing appetite for diverse cuisines, food courts have evolved from basic food halls to premium dining destinations.</p><p>At Mahla Hospitality, we are at the forefront of this evolution, creating food court experiences that combine world-class interiors, curated brand portfolios, and exceptional customer service.</p><p>Our interior design team, led by Mr. Satnam Singh, ensures every Mahla food court delivers a visually stunning and comfortable dining environment.</p>',
        'image_path' => 'assets/images/default/hero-3.png',
        'meta_title' => 'Future of Food Courts in India',
        'meta_description' => 'How modern food courts are reshaping India dining landscape',
        'meta_keywords' => 'Food Courts India, QSR Trends, Mahla Hospitality',
        'author' => 'Mahla Hospitality',
        'is_published' => 1,
        'views' => 0,
        'created_at' => '2026-03-15 10:00:00',
    ],
    [
        'id' => 3,
        'title' => 'Quality & Hygiene: Our Core Promise',
        'slug' => 'quality-hygiene-core-promise',
        'excerpt' => 'At Mahla Hospitality, quality and hygiene are not just standards — they are the foundation of everything we do across all our food court operations.',
        'content' => '<p>In the food service industry, nothing is more important than the quality of food and the hygiene standards maintained in its preparation. At Mahla Hospitality Private Limited, we have built our reputation on an uncompromising commitment to both.</p><p>Our operations cell, led by Mr. Lalit Mohan and Mr. Sandeep Kumar, implements rigorous quality control protocols across all our food court locations.</p><p>From sourcing fresh ingredients daily to maintaining kitchen hygiene, every aspect of our operations is designed to deliver food that our customers can enjoy with complete confidence.</p>',
        'image_path' => 'assets/images/default/about.png',
        'meta_title' => 'Quality and Hygiene at Mahla Hospitality',
        'meta_description' => 'Our commitment to quality food and hygiene standards',
        'meta_keywords' => 'Food Quality, Kitchen Hygiene, Mahla Hospitality',
        'author' => 'Mahla Hospitality',
        'is_published' => 1,
        'views' => 0,
        'created_at' => '2026-03-10 10:00:00',
    ],
];

/**
 * Render a PHP page in a fresh subprocess so require_once and globals stay isolated.
 */
function renderPhpPage(string $sourceFile, string $rootDir, string $basePath, array $getParams, array $replacements): string
{
    $code = file_get_contents($sourceFile);
    if ($code === false) {
        throw new RuntimeException("Could not read {$sourceFile}");
    }

    foreach ($replacements as $search => $replace) {
        if (strpos($code, $search) === false) {
            throw new RuntimeException("Expected snippet not found in {$sourceFile}: {$search}");
        }
        $code = str_replace($search, $replace, $code);
    }

    // Rewrite relative includes inside the temp copy to point to the workspace root.
    $rootExport = var_export($rootDir . DIRECTORY_SEPARATOR, true);
    $code = str_replace("require_once 'includes/", "require_once {$rootExport} . 'includes/", $code);

    $preamble = "<?php\n"
        . "chdir(" . var_export($rootDir, true) . ");\n"
        . '$basePath = ' . var_export($basePath, true) . ";\n"
        . '$_GET = ' . var_export($getParams, true) . ";\n"
        . "?>\n";

    $tmpFile = tempnam(sys_get_temp_dir(), 'mahla_static_');
    $tmpPhp = $tmpFile . '.php';
    @unlink($tmpFile);
    file_put_contents($tmpPhp, $preamble . $code);

    $cmd = escapeshellarg(PHP_BINARY) . ' -d display_errors=0 ' . escapeshellarg($tmpPhp);
    $descriptorSpec = [
        0 => ['pipe', 'r'],
        1 => ['pipe', 'w'],
        2 => ['pipe', 'w'],
    ];
    $proc = proc_open($cmd, $descriptorSpec, $pipes, $rootDir);
    if (!is_resource($proc)) {
        @unlink($tmpPhp);
        throw new RuntimeException("Failed to spawn PHP for {$sourceFile}");
    }
    fclose($pipes[0]);
    $stdout = stream_get_contents($pipes[1]);
    $stderr = stream_get_contents($pipes[2]);
    fclose($pipes[1]);
    fclose($pipes[2]);
    $exitCode = proc_close($proc);
    @unlink($tmpPhp);

    if ($exitCode !== 0) {
        throw new RuntimeException("PHP exited with {$exitCode} for {$sourceFile}: {$stderr}");
    }
    if (trim($stdout) === '') {
        throw new RuntimeException("Empty output for {$sourceFile}. stderr: {$stderr}");
    }

    return $stdout;
}

/**
 * Rewrite PHP links and relative paths for static GitHub Pages hosting.
 */
function rewriteForStatic(string $html, string $pageKey, string $basePath): string
{
    // Rewrite brand.php?slug=... and article.php?slug=... inside href attributes.
    $html = preg_replace(
        '/(href=["\'](?:\.\.\/)?)brand\.php\?slug=([a-z0-9-]+)(["\'])/i',
        '$1brand/$2.html$3',
        $html
    );
    $html = preg_replace(
        '/(href=["\'](?:\.\.\/)?)article\.php\?slug=([a-z0-9-]+)(["\'])/i',
        '$1article/$2.html$3',
        $html
    );

    // Rewrite top-level .php page links inside href attributes.
    $pageMap = ['index', 'about', 'brands', 'team', 'articles', 'contact'];
    foreach ($pageMap as $name) {
        $html = preg_replace(
            '/(href=["\'](?:\.\.\/)?)' . $name . '\.php((?:#[^"\']*)?["\'])/i',
            '$1' . $name . '.html$2',
            $html
        );
    }

    // Rewrite URL-encoded article.php?slug=... inside share links on article pages.
    $html = preg_replace(
        '/article\.php%3Fslug%3D([a-z0-9-]+)/i',
        'article%2F$1.html',
        $html
    );

    // Fix relative page and media paths for nested pages (brand/*.html, article/*.html).
    if ($basePath !== '') {
        $html = preg_replace(
            '/(href=["\'])(?!\.\.\/)((?:index|about|brands|team|articles|contact)\.html(?:#[^"\']*)?["\'])/i',
            '$1' . $basePath . '$2',
            $html
        );
        $html = preg_replace(
            '/(href=["\'])(?!\.\.\/)((?:brand|article)\/[a-z0-9-]+\.html["\'])/i',
            '$1' . $basePath . '$2',
            $html
        );
        $html = preg_replace(
            '/(src=["\'])(?!\.\.\/)((?:assets|audio)\/)/i',
            '$1' . $basePath . '$2',
            $html
        );
        $html = preg_replace(
            '/(href=["\'])(?!\.\.\/)(assets\/)/i',
            '$1' . $basePath . '$2',
            $html
        );
        $html = str_replace("url('assets/", "url('" . $basePath . 'assets/', $html);
        $html = str_replace('url("assets/', 'url("' . $basePath . 'assets/', $html);
    }

    // Inject non-visual client-side scripts for static-host ergonomics.
    $extraScripts = [];

    if ($pageKey === 'index') {
        $extraScripts[] = <<<'JS'
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('form').forEach(function(form) {
        if (form.id === 'popupForm') return;
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            var emailInput = form.querySelector('input[type="email"]');
            if (emailInput && !emailInput.value.trim()) {
                emailInput.focus();
                return;
            }
            alert('Thank you for subscribing! You will receive the latest updates from Mahla Hospitality.');
            form.reset();
        });
    });
});
</script>
JS;
    }

    if ($pageKey === 'contact') {
        $extraScripts[] = <<<'JS'
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('form').forEach(function(form) {
        if (form.id === 'popupForm') return;
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Thank you for your message! Our team will get back to you within 24 hours.');
            form.reset();
        });
    });
});
</script>
JS;
    }

    if (strpos($pageKey, 'article/') === 0) {
        $extraScripts[] = <<<'JS'
<script>
document.addEventListener('DOMContentLoaded', function() {
    var pageUrl = encodeURIComponent(window.location.href);
    var pageTitle = encodeURIComponent(document.title);
    document.querySelectorAll('a[href*="facebook.com/sharer.php"]').forEach(function(a) {
        a.href = 'https://www.facebook.com/sharer.php?u=' + pageUrl;
    });
    document.querySelectorAll('a[href*="twitter.com/intent/tweet"]').forEach(function(a) {
        a.href = 'https://twitter.com/intent/tweet?url=' + pageUrl + '&text=' + pageTitle;
    });
    document.querySelectorAll('a[href*="linkedin.com/shareArticle"]').forEach(function(a) {
        a.href = 'https://www.linkedin.com/shareArticle?url=' + pageUrl + '&title=' + pageTitle;
    });
    document.querySelectorAll('a[href*="api.whatsapp.com/send"]').forEach(function(a) {
        a.href = 'https://api.whatsapp.com/send?text=' + encodeURIComponent(document.title + ' - ' + window.location.href);
    });
});
</script>
JS;
    }

    if (!empty($extraScripts)) {
        $snippet = implode("\n", $extraScripts) . "\n</body>";
        $pos = strripos($html, '</body>');
        if ($pos !== false) {
            $html = substr_replace($html, $snippet, $pos, strlen('</body>'));
        }
    }

    return $html;
}

function writePage(string $path, string $content): void
{
    $dir = dirname($path);
    if (!is_dir($dir) && !mkdir($dir, 0775, true)) {
        throw new RuntimeException("Could not create directory {$dir}");
    }
    if (file_put_contents($path, $content) === false) {
        throw new RuntimeException("Could not write {$path}");
    }
    echo "Generated: {$path} (" . strlen($content) . " bytes)\n";
}

$articlesExport = var_export($staticArticles, true);
$articlesBySlug = [];
foreach ($staticArticles as $art) {
    $articlesBySlug[$art['slug']] = $art;
}
$articlesBySlugExport = var_export($articlesBySlug, true);

// 1. Root pages
$rootPages = [
    'index' => [
        'source' => 'index.php',
        'replacements' => [
            '$banners = getBanners();' => '$banners = getDefaultBanners();',
            '$articles = getArticles(3);' => '$articles = ' . $articlesExport . ';',
        ],
    ],
    'about' => ['source' => 'about.php', 'replacements' => []],
    'brands' => ['source' => 'brands.php', 'replacements' => []],
    'team' => ['source' => 'team.php', 'replacements' => []],
    'articles' => [
        'source' => 'articles.php',
        'replacements' => [
            '$articles = getArticles(50);' => '$articles = ' . $articlesExport . ';',
        ],
    ],
    'contact' => ['source' => 'contact.php', 'replacements' => []],
];

foreach ($rootPages as $key => $cfg) {
    $html = renderPhpPage($rootDir . DIRECTORY_SEPARATOR . $cfg['source'], $rootDir, '', [], $cfg['replacements']);
    $html = rewriteForStatic($html, $key, '');
    writePage($rootDir . DIRECTORY_SEPARATOR . $key . '.html', $html);
}

// 2. Brand detail pages (15 brands -> brand/<slug>.html)
foreach ($brandSlugs as $slug) {
    $html = renderPhpPage($rootDir . DIRECTORY_SEPARATOR . 'brand.php', $rootDir, '../', ['slug' => $slug], []);
    $html = rewriteForStatic($html, 'brand/' . $slug, '../');
    writePage($rootDir . DIRECTORY_SEPARATOR . 'brand' . DIRECTORY_SEPARATOR . $slug . '.html', $html);
}

// 3. Article detail pages (3 articles -> article/<slug>.html)
foreach ($staticArticles as $art) {
    $slug = $art['slug'];
    $html = renderPhpPage(
        $rootDir . DIRECTORY_SEPARATOR . 'article.php',
        $rootDir,
        '../',
        ['slug' => $slug],
        [
            '$article = getArticleBySlug($slug);' => '$_staticArticlesMap = ' . $articlesBySlugExport . '; $article = $_staticArticlesMap[$slug] ?? null;',
        ]
    );
    $html = rewriteForStatic($html, 'article/' . $slug, '../');
    writePage($rootDir . DIRECTORY_SEPARATOR . 'article' . DIRECTORY_SEPARATOR . $slug . '.html', $html);
}

echo "Done! Static build completed successfully.\n";

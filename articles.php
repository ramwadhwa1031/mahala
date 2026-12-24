<?php
require_once 'includes/config.php';
$currentPage = 'blog';
$pageTitle = 'Blog & News — Mahla Hospitality';
$pageDesc = 'Read the latest news, insights, and updates from Mahla Hospitality Private Limited.';
$articles = getArticles(50);
require_once 'includes/header.php';
?>

<section class="inner-hero relative" style="background: linear-gradient(135deg, #0A1628 0%, #1B2A4A 35%, #7C3AED 100%);">
    <div class="inner-hero-shapes"><div class="shape-1"></div><div class="shape-2"></div><div class="shape-3"></div></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <nav class="flex items-center gap-2 text-sm mb-6 font-accent">
            <a href="index.php" class="text-gold hover:text-gold-300 transition-colors">Home</a>
            <i class="fas fa-chevron-right text-white/30 text-[10px]"></i>
            <span class="text-white/50">Blog</span>
        </nav>
        <h1 class="font-heading text-4xl sm:text-5xl lg:text-6xl font-bold text-white">News & <span class="text-gradient-gold">Insights</span></h1>
        <p class="text-white/60 text-lg mt-4 max-w-xl">Stay updated with the latest from Mahla Hospitality.</p>
    </div>
</section>

<section class="py-20 lg:py-28 bg-cream">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php if (!empty($articles)): ?>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8 gsap-stagger">
            <?php foreach ($articles as $a): ?>
            <div class="gsap-child bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-500 group flex flex-col">
                <div class="relative h-52 overflow-hidden">
                    <?php if (!empty($a['image_path'])): ?>
                    <img src="<?= e($a['image_path']) ?>" alt="<?= e($a['title']) ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <?php else: ?>
                    <img src="assets/images/default/hero-1.png" alt="<?= e($a['title']) ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <?php endif; ?>
                    <div class="absolute top-4 left-4 bg-primary text-white font-accent text-[11px] font-semibold px-3 py-1.5 rounded-lg shadow-lg">
                        <?= date('d M Y', strtotime($a['created_at'])) ?>
                    </div>
                </div>
                <div class="p-6 flex flex-col flex-1">
                    <a href="article.php?slug=<?= e($a['slug']) ?>">
                        <h4 class="font-heading text-lg font-bold text-navy mb-3 hover:text-primary transition-colors leading-snug"><?= e($a['title']) ?></h4>
                    </a>
                    <p class="text-gray-400 text-sm leading-relaxed flex-1 mb-4"><?= e($a['excerpt']) ?></p>
                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                        <span class="text-gray-300 text-xs font-accent"><i class="fas fa-eye mr-1"></i><?= number_format($a['views']) ?> views</span>
                        <a href="article.php?slug=<?= e($a['slug']) ?>" class="font-accent font-semibold text-xs text-primary flex items-center gap-1.5 hover:gap-3 transition-all uppercase tracking-wider">
                            Read More <i class="fas fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-20 gsap-reveal">
            <div class="w-20 h-20 rounded-full bg-primary/5 flex items-center justify-center mx-auto mb-6 text-primary text-3xl">
                <i class="fas fa-newspaper"></i>
            </div>
            <h3 class="font-heading text-2xl font-bold text-navy mb-3">Coming Soon</h3>
            <p class="text-gray-400 max-w-md mx-auto mb-8">We're working on exciting content. Check back soon for industry insights and updates!</p>
            <a href="index.php" class="magnetic-btn inline-flex items-center gap-3 px-8 py-3.5 bg-gradient-to-r from-primary to-primary-700 text-white font-accent font-semibold text-sm rounded-full hover:shadow-lg transition-all duration-300">
                <i class="fas fa-home"></i> Go Home
            </a>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

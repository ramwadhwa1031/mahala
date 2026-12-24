<?php
require_once 'includes/config.php';
$slug = $_GET['slug'] ?? '';
$article = getArticleBySlug($slug);
if (!$article) http_response_code(404);

$currentPage = 'blog';
$pageTitle = $article ? ($article['meta_title'] ?: $article['title']) . ' — Mahla Hospitality' : 'Article Not Found';
$pageDesc = $article ? ($article['meta_description'] ?: $article['excerpt']) : '';
$pageKeywords = $article ? ($article['meta_keywords'] ?? '') : '';
require_once 'includes/header.php';
?>

<?php if ($article): ?>
<!-- Article Hero -->
<section class="inner-hero relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <nav class="flex items-center gap-2 text-sm mb-6 font-accent">
            <a href="index.php" class="text-gold hover:text-gold-300 transition-colors">Home</a>
            <i class="fas fa-chevron-right text-white/30 text-[10px]"></i>
            <a href="articles.php" class="text-gold hover:text-gold-300 transition-colors">Blog</a>
            <i class="fas fa-chevron-right text-white/30 text-[10px]"></i>
            <span class="text-white/50 truncate max-w-xs"><?= e($article['title']) ?></span>
        </nav>
        <h1 class="font-heading text-3xl sm:text-4xl lg:text-5xl font-bold text-white leading-tight max-w-3xl"><?= e($article['title']) ?></h1>
        <div class="flex flex-wrap gap-6 mt-5 text-white/50 text-sm font-accent">
            <span><i class="fas fa-calendar mr-2 text-gold/60"></i><?= date('d M Y', strtotime($article['created_at'])) ?></span>
            <span><i class="fas fa-user mr-2 text-gold/60"></i><?= e($article['author']) ?></span>
            <span><i class="fas fa-eye mr-2 text-gold/60"></i><?= number_format($article['views']) ?> views</span>
        </div>
    </div>
</section>

<!-- Article Content -->
<section class="py-16 lg:py-20 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php if (!empty($article['image_path'])): ?>
        <div class="rounded-2xl overflow-hidden shadow-xl mb-12 gsap-reveal">
            <img src="<?= e($article['image_path']) ?>" alt="<?= e($article['title']) ?>" class="w-full h-auto max-h-[500px] object-cover">
        </div>
        <?php endif; ?>

        <div class="prose prose-lg max-w-none gsap-reveal
            prose-headings:font-heading prose-headings:text-navy prose-headings:font-bold
            prose-p:text-gray-500 prose-p:leading-relaxed
            prose-a:text-primary prose-a:no-underline hover:prose-a:underline
            prose-strong:text-navy prose-img:rounded-xl prose-img:shadow-lg">
            <?= $article['content'] ?>
        </div>

        <!-- Share Buttons -->
        <div class="mt-16 pt-8 border-t border-gray-100 gsap-reveal">
            <h6 class="font-accent font-semibold text-sm text-navy mb-4 uppercase tracking-wider">Share This Article</h6>
            <div class="flex flex-wrap gap-3">
                <?php $shareUrl = urlencode(SITE_URL . '/article.php?slug=' . $article['slug']); $shareTitle = urlencode($article['title']); ?>
                <a href="https://www.facebook.com/sharer.php?u=<?= $shareUrl ?>" target="_blank" class="px-5 py-2.5 rounded-full bg-[#1877F2] text-white text-sm font-accent font-semibold hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 flex items-center gap-2"><i class="fab fa-facebook-f"></i> Facebook</a>
                <a href="https://twitter.com/intent/tweet?url=<?= $shareUrl ?>&text=<?= $shareTitle ?>" target="_blank" class="px-5 py-2.5 rounded-full bg-[#1DA1F2] text-white text-sm font-accent font-semibold hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 flex items-center gap-2"><i class="fab fa-twitter"></i> Twitter</a>
                <a href="https://www.linkedin.com/shareArticle?url=<?= $shareUrl ?>&title=<?= $shareTitle ?>" target="_blank" class="px-5 py-2.5 rounded-full bg-[#0A66C2] text-white text-sm font-accent font-semibold hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 flex items-center gap-2"><i class="fab fa-linkedin-in"></i> LinkedIn</a>
                <a href="https://api.whatsapp.com/send?text=<?= urlencode($article['title'] . ' - ' . SITE_URL . '/article.php?slug=' . $article['slug']) ?>" target="_blank" class="px-5 py-2.5 rounded-full bg-[#25D366] text-white text-sm font-accent font-semibold hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 flex items-center gap-2"><i class="fab fa-whatsapp"></i> WhatsApp</a>
            </div>
        </div>

        <!-- Back -->
        <div class="mt-10 gsap-reveal">
            <a href="articles.php" class="magnetic-btn inline-flex items-center gap-3 px-7 py-3 border-2 border-navy/20 text-navy font-accent font-semibold text-sm rounded-full hover:bg-navy hover:text-white hover:border-navy transition-all duration-300">
                <i class="fas fa-arrow-left text-xs"></i> Back to All Articles
            </a>
        </div>
    </div>
</section>

<?php else: ?>
<!-- 404 -->
<section class="py-32 bg-cream text-center">
    <div class="max-w-lg mx-auto px-4">
        <div class="w-24 h-24 rounded-full bg-primary/10 flex items-center justify-center mx-auto mb-6 text-primary text-4xl">
            <i class="fas fa-search"></i>
        </div>
        <h1 class="font-heading text-5xl font-bold text-navy mb-3">404</h1>
        <p class="text-gray-400 text-lg mb-8">Article not found or has been removed.</p>
        <a href="index.php" class="magnetic-btn inline-flex items-center gap-3 px-8 py-3.5 bg-gradient-to-r from-primary to-primary-700 text-white font-accent font-bold text-sm rounded-full">
            <i class="fas fa-home"></i> Go Home
        </a>
    </div>
</section>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>

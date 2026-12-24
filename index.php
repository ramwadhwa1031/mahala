<?php
require_once 'includes/config.php';
$currentPage = 'home';
$banners = getBanners();
$articles = getArticles(3);
require_once 'includes/header.php';
?>

<!-- ====== HERO ====== -->
<section class="hero-section relative overflow-hidden" style="height: 70vh; min-height: 500px;" id="home">
    <?php foreach ($banners as $i => $banner): ?>
    <div class="hero-slide <?= $i === 0 ? 'active' : '' ?>">
        <img src="<?= e($banner['image_path']) ?>" alt="<?= e($banner['title']) ?>" class="hero-slide-bg object-cover w-full h-full absolute inset-0" <?= $i === 0 ? 'loading="eager" fetchpriority="high"' : 'loading="lazy"' ?> width="1920" height="1080">
        <div class="absolute inset-0 bg-gradient-to-br from-navy-950/90 via-navy/70 to-primary/20 z-[1]"></div>
        <div class="relative z-[2] h-full flex items-center">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full pt-20">
                <div class="max-w-2xl">
                    <div class="hero-badge-anim inline-flex items-center gap-2.5 bg-white/10 backdrop-blur-md border border-white/10 rounded-full px-5 py-2 mb-7 opacity-0">
                        <span class="w-2 h-2 rounded-full bg-gold animate-pulse"></span>
                        <span class="font-accent text-[11px] font-semibold text-gold-300 tracking-[3px] uppercase">Est. May 2025 • Premium Food Courts</span>
                    </div>
                    <h1 class="hero-title-anim font-heading text-4xl sm:text-5xl lg:text-6xl xl:text-7xl font-bold text-white leading-[1.08] mb-6 opacity-0"><?= e($banner['title']) ?></h1>
                    <p class="hero-subtitle-anim text-white/70 text-base sm:text-lg leading-relaxed mb-10 max-w-lg opacity-0"><?= e($banner['subtitle']) ?></p>
                    <div class="flex flex-wrap gap-4">
                        <a href="<?= e($banner['cta_link'] ?? 'about.php') ?>" class="hero-btn-anim magnetic-btn inline-flex items-center gap-3 px-8 py-4 bg-gradient-to-r from-primary via-primary-600 to-gold text-white font-accent font-semibold text-sm tracking-wide rounded-full hover:shadow-xl hover:shadow-primary/30 transition-all duration-300 opacity-0"><?= e($banner['cta_text'] ?? 'Explore') ?> <i class="fas fa-arrow-right text-xs"></i></a>
                        <a href="contact.php" class="hero-btn-anim magnetic-btn inline-flex items-center gap-3 px-8 py-4 border-2 border-white/20 text-white font-accent font-semibold text-sm rounded-full hover:bg-white/10 hover:border-gold/50 transition-all duration-300 opacity-0 backdrop-blur-sm"><i class="fas fa-play text-xs"></i> Watch Our Story</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
    <div class="absolute bottom-10 left-1/2 -translate-x-1/2 z-10 flex gap-3">
        <?php foreach ($banners as $i => $_): ?>
        <button class="hero-dot w-3 h-3 rounded-full border-2 transition-all duration-300 <?= $i===0 ? 'active bg-gold border-gold' : 'bg-transparent border-white/30' ?>" data-slide="<?= $i ?>" aria-label="Go to slide <?= $i + 1 ?>"></button>
        <?php endforeach; ?>
    </div>
    <div class="hero-scroll-anim absolute bottom-10 right-10 z-10 hidden lg:flex flex-col items-center gap-3 text-white/40 opacity-0">
        <span class="font-accent text-[10px] tracking-[3px] uppercase rotate-90 origin-center translate-y-6">Scroll</span>
        <div class="w-px h-16 bg-gradient-to-b from-gold/60 to-transparent mt-8 relative overflow-hidden"><div class="w-full h-8 bg-white/60 absolute animate-bounce-slow"></div></div>
    </div>
    <div class="absolute top-1/4 right-10 w-64 h-64 rounded-full bg-primary/10 blur-3xl animate-float z-0"></div>
    <div class="absolute bottom-1/4 left-10 w-48 h-48 rounded-full bg-gold/10 blur-3xl animate-float-delayed z-0"></div>
</section>

<!-- ====== MARQUEE ====== -->
<div class="bg-navy-950 py-4 overflow-hidden relative z-20">
    <div class="marquee-container"><div class="marquee-track flex items-center gap-12">
        <?php for ($m=0;$m<2;$m++): ?>
        <span class="flex items-center gap-3 text-white/30 font-accent text-xs tracking-[4px] uppercase whitespace-nowrap"><span class="w-2 h-2 rounded-full bg-gold"></span>Premium Food Courts</span>
        <span class="flex items-center gap-3 text-white/30 font-accent text-xs tracking-[4px] uppercase whitespace-nowrap"><span class="w-2 h-2 rounded-full bg-primary"></span>10+ Stores</span>
        <span class="flex items-center gap-3 text-white/30 font-accent text-xs tracking-[4px] uppercase whitespace-nowrap"><span class="w-2 h-2 rounded-full bg-emerald"></span>Multi Cuisine</span>
        <span class="flex items-center gap-3 text-white/30 font-accent text-xs tracking-[4px] uppercase whitespace-nowrap"><span class="w-2 h-2 rounded-full bg-royal"></span>India & International</span>
        <span class="flex items-center gap-3 text-white/30 font-accent text-xs tracking-[4px] uppercase whitespace-nowrap"><span class="w-2 h-2 rounded-full bg-amber"></span>World Class Interiors</span>
        <?php endfor; ?>
    </div></div>
</div>

<!-- ====== STATS ====== -->
<section class="relative z-20 -mt-1">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8">
        <div class="gsap-reveal bg-white rounded-2xl shadow-2xl shadow-black/8 relative overflow-hidden">
            <div class="h-1.5 bg-gradient-to-r from-primary via-gold via-50% to-emerald"></div>
            <div class="p-8 sm:p-10 grid grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-0 lg:divide-x divide-gray-100">
                <?php
                $stats = [
                    ['10','+','Stores & Counting','fas fa-store','from-primary/10 to-rose-50','text-primary','border-primary/20'],
                    ['5','+','Cities Served','fas fa-map-marker-alt','from-royal-50 to-royal-100','text-royal','border-royal/20'],
                    ['200','+','Team Members','fas fa-users','from-emerald-50 to-emerald-100','text-emerald-600','border-emerald/20'],
                    ['50000','+','Happy Customers','fas fa-smile','from-amber-50 to-amber-100','text-amber-500','border-amber/20'],
                ];
                foreach ($stats as $s): ?>
                <div class="text-center px-4 py-2 group">
                    <div class="w-14 h-14 rounded-xl bg-gradient-to-br <?= $s[4] ?> border <?= $s[6] ?> flex items-center justify-center mx-auto mb-4 <?= $s[5] ?> text-xl group-hover:scale-110 group-hover:shadow-lg transition-all duration-300 feature-icon"><i class="<?= $s[3] ?>"></i></div>
                    <div class="font-accent text-3xl sm:text-4xl font-bold text-navy counter-number" data-counter="<?= $s[0] ?>" data-suffix="<?= $s[1] ?>">0</div>
                    <div class="font-accent text-[10px] font-semibold text-gray-400 tracking-[2px] uppercase mt-2"><?= $s[2] ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- ====== ABOUT ====== -->
<section class="py-20 lg:py-28 bg-white relative overflow-hidden" id="about">
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-gradient-radial from-primary/3 to-transparent rounded-full -translate-y-1/2 translate-x-1/2"></div>
    <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-gradient-radial from-gold/3 to-transparent rounded-full translate-y-1/2 -translate-x-1/2"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 items-center">
            <div class="gsap-reveal-left relative">
                <div class="img-reveal rounded-2xl overflow-hidden shadow-2xl shadow-black/10">
                    <img src="assets/images/default/about.png" alt="About Mahla Hospitality Interior" class="w-full h-[480px] object-cover" width="600" height="480" loading="lazy">
                </div>
                <div class="absolute -bottom-4 -right-4 w-48 h-48 border-4 border-gold/20 rounded-2xl -z-10"></div>
                <div class="absolute -bottom-6 -left-6 bg-gradient-to-br from-primary via-primary-600 to-gold text-white p-6 rounded-2xl shadow-xl shadow-primary/30 z-10">
                    <span class="font-accent text-4xl font-bold block leading-none">10+</span>
                    <span class="font-accent text-[10px] tracking-widest uppercase">Stores Running</span>
                </div>
            </div>
            <div class="gsap-reveal-right">
                <div class="section-label font-accent text-xs font-semibold tracking-[4px] uppercase text-primary mb-3">Who We Are</div>
                <h2 class="font-heading text-3xl sm:text-4xl lg:text-5xl font-bold text-navy leading-tight mb-6">Crafting Culinary <span class="text-gradient">Excellence</span> Since 2025</h2>
                <p class="text-gray-500 leading-relaxed mb-4"><strong class="text-navy">Mahla Hospitality Private Limited</strong> is one of India's largest and fastest growing QSR operators. Established on <strong class="text-navy">5th May 2025</strong>, we've expanded to <strong class="text-navy">10+ food court stores</strong> across multiple cities.</p>
                <p class="text-gray-500 leading-relaxed mb-8">Under our MDs — <strong class="text-navy">Mrs. Pramila</strong> and <strong class="text-navy">Mr. Anil Kumar</strong> — we've set new benchmarks in food court design, operations, and customer satisfaction.</p>
                <div class="grid grid-cols-2 gap-4 mb-8">
                    <?php foreach ([['fas fa-award','Premium Quality','text-primary bg-primary/5'],['fas fa-globe-asia','Multi-Cuisine','text-emerald-600 bg-emerald-50'],['fas fa-paint-brush','World-Class Design','text-royal bg-royal-50'],['fas fa-rocket','Rapid Growth','text-amber-500 bg-amber-50']] as $f): ?>
                    <div class="flex items-center gap-3 group cursor-default">
                        <div class="w-10 h-10 rounded-lg <?= $f[2] ?> flex items-center justify-center text-sm flex-shrink-0 feature-icon"><i class="<?= $f[0] ?>"></i></div>
                        <span class="font-accent font-semibold text-sm text-navy"><?= $f[1] ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
                <a href="about.php" class="magnetic-btn inline-flex items-center gap-3 px-7 py-3.5 bg-gradient-to-r from-primary to-primary-700 text-white font-accent font-semibold text-sm rounded-full hover:shadow-lg hover:shadow-primary/25 transition-all duration-300">Learn More <i class="fas fa-arrow-right text-xs"></i></a>
            </div>
        </div>
    </div>
</section>



<!-- ====== BRAND LOGOS — PREMIUM SHOWCASE ====== -->
<section class="py-24 lg:py-32 section-gradient-6 relative overflow-hidden">
    <div class="absolute top-0 left-1/4 w-[400px] h-[400px] bg-primary/5 rounded-full blur-[120px] pointer-events-none"></div>
    <div class="absolute bottom-0 right-1/4 w-[300px] h-[300px] bg-gold/5 rounded-full blur-[100px] pointer-events-none"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] border border-white/[0.015] rounded-full pointer-events-none z-0 opacity-40"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] border border-white/[0.01] rounded-full pointer-events-none z-0 opacity-30"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-20 gsap-reveal relative z-10">
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-8">
            <div>
                <div class="section-label font-accent text-[11px] font-bold tracking-[10px] uppercase text-gold/60 mb-6">The Mahla Portfolio</div>
                <h3 class="font-heading text-4xl lg:text-7xl font-black text-white uppercase tracking-tight leading-tight">Trusted <span class="text-gradient-gold">Brands</span></h3>
                <p class="text-white/30 max-w-lg mt-6 text-lg font-accent">15 signature brands, one extraordinary experience.</p>
            </div>
            <div class="flex items-center gap-6">
                <div class="bg-white/[0.06] backdrop-blur-md border border-white/10 rounded-2xl px-8 py-5 text-center">
                    <span class="font-accent text-3xl font-black text-gradient-gold block leading-none">15+</span>
                    <span class="text-white/30 text-[9px] font-accent uppercase tracking-[4px] font-bold mt-2 block">Brands</span>
                </div>
                <a href="brands.php" class="magnetic-btn px-7 py-4 border border-white/15 text-white/70 font-accent font-bold text-xs uppercase tracking-widest rounded-full hover:bg-white/10 hover:text-white hover:border-gold/40 transition-all duration-500 flex items-center gap-3">
                    View All <i class="fas fa-arrow-right text-[10px]"></i>
                </a>
            </div>
        </div>
        <div class="w-full h-px bg-gradient-to-r from-transparent via-white/10 to-transparent mt-12"></div>
    </div>
    
    <!-- Row 1: Left to Right -->
    <div class="brand-marquee-container relative z-10 mb-10">
        <div class="brand-marquee-track brand-marquee-ltr flex items-center gap-12">
            <?php
            $logoList = [
                ['Gelato Vinto','gelato-vinto','gelatovinto_logo_250x@2x.avif'],
                ['Moti Mahal','moti-mahal','moti-logo-resized.png'],
                ['Old Delhi','old-delhi','old-delhi.png'],
                ['Saanwara','saanwara','saanwara.jpg'],
                ['Chicago Pizza','chicago-pizza','chicago-pizza.png'],
                ['Fat Tiger','fat-tiger','fat-tiger.png'],
                ['Dimsum Box','dimsum-box','dimsum-box.png'],
                ['Advik Kerala Express','advik-kerala-express','advik.jpg'],
            ];
            for ($loop=0; $loop<3; $loop++):
            foreach ($logoList as $lg): ?>
            <a href="brand.php?slug=<?= $lg[1] ?>" class="brand-logo-item">
                <div class="brand-logo-glass">
                    <img src="assets/images/brands/<?= $lg[2] ?>" alt="<?= $lg[0] ?>" loading="lazy">
                </div>
                <span class="brand-logo-name"><?= $lg[0] ?></span>
            </a>
            <?php endforeach; endfor; ?>
        </div>
    </div>
    
    <!-- Row 2: Right to Left -->
    <div class="brand-marquee-container relative z-10">
        <div class="brand-marquee-track brand-marquee-rtl flex items-center gap-12">
            <?php
            $logoList2 = [
                ['Adhira & Appa Coffee','adhira-appa','adhira_appa.avif'],
                ['Tandoori Hut','tandoori-hut','tandori-hut.jpg'],
                ['City Veda Pav & Chai','city-veda-pav-chai','city_vada_pav.jpg'],
                ['Sub 91 India','sub-91-india','sub91.png'],
                ['Juice Guys','juice-guys','juice-guys.png'],
                ['Indo Kulfi','indo-kulfi','indokulfi.jpg'],
                ['The Belgian Xpress Waffle','belgian-xpress-waffle','the belgian_Waffle.webp'],
            ];
            for ($loop=0; $loop<3; $loop++):
            foreach ($logoList2 as $lg): ?>
            <a href="brand.php?slug=<?= $lg[1] ?>" class="brand-logo-item">
                <div class="brand-logo-glass">
                    <img src="assets/images/brands/<?= $lg[2] ?>" alt="<?= $lg[0] ?>" loading="lazy">
                </div>
                <span class="brand-logo-name"><?= $lg[0] ?></span>
            </a>
            <?php endforeach; endfor; ?>
        </div>
    </div>
</section>

<!-- ====== WHY CHOOSE US (NEW - COLORFUL) ====== -->
<section class="py-20 lg:py-28 section-gradient-1 relative overflow-hidden">
    <div class="absolute inset-0 dot-pattern opacity-20"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16 gsap-reveal">
            <div class="section-label font-accent text-xs font-semibold tracking-[4px] uppercase text-primary mb-3">Why Mahla</div>
            <h2 class="font-heading text-3xl sm:text-4xl lg:text-5xl font-bold text-navy mb-4">Why Partner <span class="text-gradient">With Us</span>?</h2>
            <p class="text-gray-400 max-w-xl mx-auto">Every aspect of our operation is designed for excellence.</p>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 gsap-stagger">
            <?php
            $whyUs = [
                ['fas fa-crown','Proven Model','10+ successful stores with a blueprint for scaling rapidly.','from-primary to-rose-500','shadow-primary/20'],
                ['fas fa-utensils','Multi-Brand Portfolio','15 curated brands under one roof for maximum footfall.','from-amber-400 to-amber-600','shadow-amber-500/20'],
                ['fas fa-chart-line','High ROI','Optimized operations delivering strong returns on investment.','from-emerald-400 to-emerald-600','shadow-emerald-500/20'],
                ['fas fa-shield-alt','Full Support','End-to-end support from interior design to operational training.','from-royal to-royal-600','shadow-royal/20'],
            ];
            foreach ($whyUs as $w): ?>
            <div class="gsap-child bg-white rounded-2xl p-7 shadow-sm hover:shadow-xl hover:-translate-y-3 transition-all duration-500 border border-gray-50 text-center group">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br <?= $w[3] ?> flex items-center justify-center mx-auto mb-5 text-white text-xl shadow-lg <?= $w[4] ?> group-hover:scale-110 group-hover:rotate-3 transition-all duration-300 feature-icon"><i class="<?= $w[0] ?>"></i></div>
                <h4 class="font-heading text-lg font-bold text-navy mb-2"><?= $w[1] ?></h4>
                <p class="text-gray-400 text-sm leading-relaxed"><?= $w[2] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>


    
<!-- ====== SIGNATURE CHRONICLES — THE ROYAL GASTRONOMY (EYE-CATCHING) ====== -->
<section class="py-24 lg:py-32 section-gradient-5 relative overflow-hidden" id="gastronomy">
    <div class="absolute inset-0 dot-pattern opacity-10"></div>
    <!-- Floating Motion Graphics -->
    <div class="absolute top-20 left-10 w-32 h-32 bg-primary/10 rounded-full blur-2xl animate-float" style="animation-delay: -2s;"></div>
    <div class="absolute bottom-20 right-10 w-48 h-48 bg-gold/10 rounded-full blur-3xl animate-float-slow"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] border border-primary/5 rounded-full pointer-events-none"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-8 mb-20 gsap-reveal">
            <div class="max-w-2xl">
                <div class="section-label font-accent text-xs font-semibold tracking-[6px] uppercase text-primary mb-4">Crafting Magic</div>
                <h2 class="font-heading text-4xl lg:text-5xl xl:text-6xl font-black text-navy leading-tight">Signature <span class="text-gradient">Chronicles</span></h2>
                <p class="text-gray-400 text-lg mt-6 leading-relaxed">Experience a curated journey through our most celebrated culinary creations — where passion meets plate in every bite.</p>
            </div>
            <div class="flex-shrink-0">
                <a href="brands.php" class="magnetic-btn px-8 py-4 bg-navy text-white font-accent font-bold text-xs uppercase tracking-widest rounded-full hover:bg-primary transition-colors flex items-center gap-3">Showcase Gallery <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>

        <div class="grid lg:grid-cols-2 gap-12 lg:gap-20">
            <!-- Left: Parallax Cards -->
            <div class="space-y-32">
                <!-- Signature 1: Moti Mahal -->
                <div class="gsap-reveal-left relative group">
                    <div class="relative rounded-[2.5rem] overflow-hidden shadow-2xl h-[500px]">
                        <img src="assets/images/brands/moti-mahal-main.png" alt="Moti Mahal Tandoori" class="w-full h-full object-cover parallax-bg group-hover:scale-110 transition-transform duration-[2s]">
                        <div class="absolute inset-x-0 bottom-0 p-8">
                            <div class="glass-card-darker rounded-3xl p-8 transform group-hover:-translate-y-2 transition-transform duration-500">
                                <div class="flex items-center gap-3 mb-4">
                                    <span class="px-4 py-1.5 bg-primary/20 backdrop-blur-md rounded-full text-white font-accent text-[10px] font-bold tracking-widest uppercase border border-primary/20">Royal Cuisine</span>
                                    <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center text-[#B71C1C]"><i class="fas fa-fire"></i></div>
                                </div>
                                <h3 class="font-heading text-3xl font-bold text-white mb-4">The Legend of Tandoor</h3>
                                <p class="text-white/70 mb-6 text-sm leading-relaxed max-w-sm">From Moti Mahal, the inventors of Butter Chicken and home to a century of authentic Mughlai heritage.</p>
                                <a href="brand.php?slug=moti-mahal" class="inline-flex items-center gap-2 text-primary font-accent text-xs font-bold uppercase tracking-widest group-hover:gap-4 transition-all">Explore Brand <i class="fas fa-arrow-right text-[10px]"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Signature 2: Gelato Vinto -->
                <div class="gsap-reveal-left relative group translate-x-12 lg:translate-x-20">
                    <div class="relative rounded-[2.5rem] overflow-hidden shadow-2xl h-[500px]">
                        <img src="assets/images/brands/gelato/image14.png" alt="Gelato Vinto Authentic Dolce" class="w-full h-full object-cover parallax-bg group-hover:scale-110 transition-transform duration-[2s]" style="filter: contrast(1.1) saturate(1.2);">
                        <div class="absolute inset-x-0 bottom-0 p-8">
                            <div class="glass-card-darker rounded-3xl p-8 transform group-hover:-translate-y-2 transition-transform duration-500">
                                <div class="flex items-center gap-3 mb-4">
                                    <span class="px-4 py-1.5 bg-[#E91E63]/20 backdrop-blur-md rounded-full text-white font-accent text-[10px] font-bold tracking-widest uppercase border border-[#E91E63]/20">Artisan Dolce</span>
                                    <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center text-[#E91E63]"><i class="fas fa-ice-cream"></i></div>
                                </div>
                                <h3 class="font-heading text-3xl font-bold text-white mb-4">Authentic Dolce Vita</h3>
                                <p class="text-white/70 mb-6 text-sm leading-relaxed max-w-sm">By Gelato Vinto, Italy's finest gelato traditions brought to life with 100% natural ingredients.</p>
                                <a href="brand.php?slug=gelato-vinto" class="inline-flex items-center gap-2 text-primary font-accent text-xs font-bold uppercase tracking-widest group-hover:gap-4 transition-all">Explore Brand <i class="fas fa-arrow-right text-[10px]"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Text & Parallax Cards -->
            <div class="lg:pt-48 space-y-32">
                <!-- Signature 3: Chicago Pizza -->
                <div class="gsap-reveal-right relative group">
                    <div class="relative rounded-[2.5rem] overflow-hidden shadow-2xl h-[500px]">
                        <img src="assets/images/brands/chicago-pizza-main.png" alt="Chicago Pizza Oven" class="w-full h-full object-cover parallax-bg group-hover:scale-110 transition-transform duration-[2s]">
                        <div class="absolute inset-x-0 bottom-0 p-8">
                            <div class="glass-card-darker rounded-3xl p-8 transform group-hover:-translate-y-2 transition-transform duration-500">
                                <div class="flex items-center gap-3 mb-4">
                                    <span class="px-4 py-1.5 bg-[#D32F2F]/20 backdrop-blur-md rounded-full text-white font-accent text-[10px] font-bold tracking-widest uppercase border border-[#D32F2F]/20">Deep Dish</span>
                                    <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center text-[#D32F2F]"><i class="fas fa-pizza-slice"></i></div>
                                </div>
                                <h3 class="font-heading text-3xl font-bold text-white mb-4">The Windy City Slice</h3>
                                <p class="text-white/70 mb-6 text-sm leading-relaxed max-w-sm">Chicago Pizza brings you iconic American deep-dish pizzas with thick buttery crusts and generous cheese.</p>
                                <a href="brand.php?slug=chicago-pizza" class="inline-flex items-center gap-2 text-primary font-accent text-xs font-bold uppercase tracking-widest group-hover:gap-4 transition-all">Explore Brand <i class="fas fa-arrow-right text-[10px]"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Info Card (Cool Stats/Facts) -->
                <div class="gsap-reveal-right">
                    <div class="mesh-gradient-crazy rounded-[2.5rem] p-10 lg:p-12 relative overflow-hidden group border border-gray-100 shadow-xl hover:shadow-2xl transition-all duration-500">
                        <h4 class="font-heading text-2xl font-bold text-navy mb-8 relative z-10">Culinary Intelligence</h4>
                        <div class="space-y-8 relative z-10">
                            <div class="flex items-center gap-6 group/item">
                                <div class="w-14 h-14 rounded-2xl bg-primary text-white flex items-center justify-center text-lg shadow-lg group-hover/item:scale-110 transition-all duration-300"><i class="fas fa-flask"></i></div>
                                <div><span class="block text-2xl font-bold text-navy">100%</span><span class="text-[10px] text-gray-400 uppercase tracking-widest font-accent font-bold">Fresh Ingredients</span></div>
                            </div>
                            <div class="flex items-center gap-6 group/item">
                                <div class="w-14 h-14 rounded-2xl bg-gold text-white flex items-center justify-center text-lg shadow-lg group-hover/item:scale-110 transition-all duration-300"><i class="fas fa-heart"></i></div>
                                <div><span class="block text-2xl font-bold text-navy">200k+</span><span class="text-[10px] text-gray-400 uppercase tracking-widest font-accent font-bold">Happy Palates Served</span></div>
                            </div>
                            <div class="flex items-center gap-6 group/item">
                                <div class="w-14 h-14 rounded-2xl bg-emerald text-white flex items-center justify-center text-lg shadow-lg group-hover/item:scale-110 transition-all duration-300"><i class="fas fa-clock"></i></div>
                                <div><span class="block text-2xl font-bold text-navy">48hr</span><span class="text-[10px] text-gray-400 uppercase tracking-widest font-accent font-bold">Slow Crafting Proccess</span></div>
                            </div>
                        </div>
                        <div class="mt-12 pt-8 border-t border-gray-100 relative z-10">
                            <p class="text-gray-400 text-xs italic font-accent tracking-wider font-bold">"Innovation in every ingredient, royalty in every plate."</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ====== OUR PROCESS (NEW - DARK COLORFUL) ====== -->
<section class="py-20 lg:py-28 section-gradient-4 relative overflow-hidden">
    <div class="absolute inset-x-0 top-0 h-24 bg-gradient-to-b from-white to-transparent opacity-10"></div>
    <div class="absolute inset-0 opacity-20" style="background: url('data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><circle cx=%2250%22 cy=%2250%22 r=%2240%22 fill=%22none%22 stroke=%22rgba(200,149,108,0.05)%22 stroke-width=%220.4%22/></svg>') repeat; background-size: 200px;"></div>
    <!-- Floating Graphics -->
    <div class="absolute top-1/4 left-10 w-24 h-24 bg-primary/20 rounded-full blur-3xl animate-float"></div>
    <div class="absolute bottom-1/4 right-10 w-32 h-32 bg-gold/20 rounded-full blur-3xl animate-float-slow" style="animation-delay: -3s;"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16 gsap-reveal">
            <div class="section-label font-accent text-xs font-semibold tracking-[4px] uppercase text-gold mb-3">How We Work</div>
            <h2 class="font-heading text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-4">Our <span class="text-gradient-gold">Process</span></h2>
            <p class="text-white/50 max-w-xl mx-auto">From concept to launch — a seamless journey to food court excellence.</p>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 gsap-stagger">
            <?php
            $process = [
                ['01','Site Selection','We identify premium high-footfall locations.','fas fa-map-pin','from-primary to-rose-500'],
                ['02','Design & Build','World-class interiors by our expert team.','fas fa-drafting-compass','from-amber-400 to-amber-600'],
                ['03','Brand Setup','Multi-brand kitchen setup & training.','fas fa-utensils','from-emerald-400 to-emerald-600'],
                ['04','Grand Launch','Marketing blitz & operational go-live.','fas fa-rocket','from-royal to-blue-500'],
            ];
            foreach ($process as $p): ?>
            <div class="gsap-child glass-card-dark rounded-2xl p-7 text-center hover:bg-white/10 hover:-translate-y-3 transition-all duration-500 group">
                <span class="font-accent text-5xl font-bold bg-gradient-to-b from-white/10 to-transparent bg-clip-text text-transparent block mb-4"><?= $p[0] ?></span>
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br <?= $p[4] ?> flex items-center justify-center mx-auto mb-5 text-white text-lg shadow-lg group-hover:scale-110 transition-all duration-300 feature-icon"><i class="<?= $p[3] ?>"></i></div>
                <h4 class="font-heading text-lg font-bold text-white mb-2"><?= $p[1] ?></h4>
                <p class="text-white/50 text-sm"><?= $p[2] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<!-- ====== BEYOND DINING — THE MAHLA EXPERIENCE (BENTO GRID - AMAZING) ====== -->
<section class="py-24 lg:py-32 mesh-gradient-crazy relative overflow-hidden" id="experience">
    <div class="absolute inset-0 dot-pattern opacity-10"></div>
    <!-- Interactive Background Shapes -->
    <div class="absolute top-0 right-1/4 w-[600px] h-[600px] bg-primary/5 rounded-full blur-[120px] animate-pulse"></div>
    <div class="absolute bottom-0 left-1/4 w-[500px] h-[500px] bg-gold/5 rounded-full blur-[100px] animate-pulse" style="animation-delay: -2s;"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16 lg:mb-24 gsap-reveal">
            <div class="section-label font-accent text-xs font-semibold tracking-[6px] uppercase text-primary mb-4">The Standard</div>
            <h2 class="font-heading text-4xl lg:text-5xl font-black text-navy border-b-4 border-primary/20 inline-block pb-4">Beyond <span class="text-gradient">Dining</span></h2>
            <p class="text-navy/60 max-w-xl mx-auto mt-8 text-lg font-bold">We don't just serve food; we curate environments, craft memories, and redefine hospitality through design and innovation.</p>
        </div>

        <!-- Bento Grid Layout -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 h-auto lg:h-[800px] gsap-stagger">
            
            <!-- Big Feature: Design -->
            <div class="md:col-span-8 md:row-span-1 gsap-child relative group rounded-[3rem] overflow-hidden shadow-2xl bg-navy-950">
                <img src="assets/images/default/hero-3.png" alt="Design" class="absolute inset-0 w-full h-full object-cover opacity-60 parallax-bg group-hover:scale-110 transition-transform duration-[3s]">
                <div class="absolute inset-0 bg-gradient-to-r from-navy-950 via-navy-950/40 to-transparent"></div>
                <div class="relative h-full p-10 lg:p-14 flex flex-col justify-center">
                    <div class="w-20 h-20 rounded-[2rem] bg-white/10 backdrop-blur-md border border-white/10 flex items-center justify-center text-gold text-3xl mb-8 group-hover:bg-gold group-hover:text-white transition-all duration-500 shadow-2xl"><i class="fas fa-drafting-compass"></i></div>
                    <h3 class="font-heading text-4xl lg:text-5xl font-bold text-white mb-6">World-Class <br><span class="text-gold">Interior Design</span></h3>
                    <p class="text-white/60 text-lg max-w-sm mb-10 leading-relaxed font-accent">Led by Mr. Satnam Singh, our dedicated interior team transforms empty spaces into Instagram-worthy culinary cathedrals.</p>
                    <div class="flex items-center gap-10">
                        <div class="flex flex-col"><span class="text-white font-bold text-3xl">100%</span><span class="text-white/40 text-[10px] uppercase font-accent tracking-[4px] font-bold">Exclusive Design</span></div>
                        <div class="w-px h-12 bg-white/20"></div>
                        <div class="flex flex-col"><span class="text-white font-bold text-3xl">Premium</span><span class="text-white/40 text-[10px] uppercase font-accent tracking-[4px] font-bold">Luxury Finish</span></div>
                    </div>
                </div>
            </div>

            <!-- Vertical Feature: Sustainability -->
            <div class="md:col-span-4 md:row-span-2 gsap-child relative group rounded-[3rem] overflow-hidden shadow-xl bg-gradient-to-br from-emerald-400 via-emerald-600 to-emerald-900">
                <div class="absolute inset-0 opacity-30 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')]"></div>
                <div class="relative h-full p-12 flex flex-col justify-between">
                    <div>
                        <div class="w-16 h-16 rounded-2xl bg-white/20 backdrop-blur-md border border-white/20 flex items-center justify-center text-white text-2xl mb-8 shadow-xl"><i class="fas fa-leaf"></i></div>
                        <h3 class="font-heading text-3xl font-bold text-white mb-4">Eco-Soul <br>Commitment</h3>
                        <p class="text-white/80 text-base leading-relaxed font-accent">Leading the green revolution in food courts with zero-plastic missions.</p>
                    </div>
                    <div class="mt-8">
                        <div class="relative w-full aspect-square rounded-[2rem] overflow-hidden shadow-2xl border-4 border-white/10 group-hover:border-white/30 transition-all duration-700">
                            <img src="assets/images/default/mission.png" alt="Eco" class="w-full h-full object-cover group-hover:scale-125 transition-all duration-[2s]">
                            <div class="absolute inset-0 bg-emerald-900/30 mix-blend-overlay"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Small Square: Tech -->
            <div class="md:col-span-4 md:row-span-1 gsap-child relative group rounded-[3rem] overflow-hidden shadow-xl glass-card border border-gray-100 p-10 flex flex-col justify-center text-center">
                <div class="relative z-10">
                    <div class="w-20 h-20 rounded-3xl bg-royal text-white flex items-center justify-center mx-auto mb-8 group-hover:rotate-[360deg] transition-transform duration-[1.5s] shadow-xl shadow-royal/30"><i class="fas fa-microchip text-3xl"></i></div>
                    <h4 class="font-heading text-2xl font-bold text-navy mb-4">Smart Kitchens</h4>
                    <p class="text-gray-500 text-sm px-4 font-accent">Edge-to-edge automation for precision cooking & reduced wait times.</p>
                </div>
                <div class="absolute bottom-6 left-1/2 -translate-x-1/2 w-16 h-1.5 bg-royal opacity-30 rounded-full group-hover:w-24 transition-all duration-500"></div>
            </div>

            <!-- Horizontal: Hospitality -->
            <div class="md:col-span-4 md:row-span-1 gsap-child relative group rounded-[3rem] overflow-hidden shadow-xl bg-white border border-gray-100 p-10 flex flex-col justify-center translate-y-0 hover:-translate-y-2 transition-all duration-500">
                <div class="absolute top-0 right-0 w-48 h-48 bg-primary/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                <div class="flex items-center gap-8">
                    <div class="w-20 h-20 rounded-[2rem] bg-gradient-to-br from-primary to-gold text-white flex items-center justify-center text-2xl flex-shrink-0 shadow-2xl shadow-primary/40"><i class="fas fa-handshake"></i></div>
                    <div>
                        <h4 class="font-heading text-2xl font-bold text-navy mb-2">The Mahla Warmth</h4>
                        <p class="text-gray-500 text-sm leading-relaxed font-accent">Dedicated to the highest standards of North Indian hospitality across every touchpoint.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ====== LEADERSHIP ====== -->
<section class="py-20 lg:py-28 bg-white relative" id="team">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 gsap-reveal">
            <div class="section-label font-accent text-xs font-semibold tracking-[4px] uppercase text-primary mb-3">Our People</div>
            <h2 class="font-heading text-3xl sm:text-4xl lg:text-5xl font-bold text-navy mb-4">Meet the <span class="text-gradient">Leadership</span></h2>
        </div>
        <div class="flex flex-wrap justify-center gap-10 lg:gap-16 mb-10">
            <?php foreach ([['Mrs. Pramila','Managing Director','pramila-md.jpeg'],['Mr. Anil Kumar','Managing Director','anil-md.jpeg']] as $d): ?>
            <div class="gsap-reveal-scale text-center max-w-xs">
                <div class="team-img-wrapper relative w-52 h-52 mx-auto mb-6">
                    <div class="w-full h-full rounded-full overflow-hidden border-4 border-cream-200 shadow-xl hover:border-gold transition-all duration-500 hover:shadow-gold/20 group">
                        <img src="assets/images/team/<?= $d[2] ?>" alt="<?= $d[0] ?>" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                    </div>
                </div>
                <h4 class="font-heading text-xl font-bold text-navy mb-1"><?= $d[0] ?></h4>
                <div class="font-accent text-xs font-semibold text-primary tracking-wider uppercase"><?= $d[1] ?></div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center gsap-reveal"><a href="team.php" class="magnetic-btn inline-flex items-center gap-3 px-8 py-3.5 border-2 border-navy/20 text-navy font-accent font-semibold text-sm rounded-full hover:bg-navy hover:text-white transition-all duration-300">View Full Team <i class="fas fa-arrow-right text-xs"></i></a></div>
    </div>
</section>

<!-- ====== MISSION & VISION (COLORFUL) ====== -->
<section class="py-20 lg:py-28 section-gradient-2 relative overflow-hidden" id="mission">
    <div class="absolute inset-0 dot-pattern opacity-15"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16 gsap-reveal">
            <div class="section-label font-accent text-xs font-semibold tracking-[4px] uppercase text-royal mb-3">Our Purpose</div>
            <h2 class="font-heading text-3xl sm:text-4xl lg:text-5xl font-bold text-navy mb-4">Mission & <span class="text-gradient-royal">Vision</span></h2>
        </div>
        <div class="grid md:grid-cols-3 gap-6 gsap-stagger">
            <?php
            $missions = [
                ['fas fa-bullseye','Our Mission','To be the most trusted food court operator in India.','from-primary to-rose-500','bg-primary/5 text-primary'],
                ['fas fa-eye','Our Vision','Expanding footprint across India and internationally.','from-royal to-blue-500','bg-royal-50 text-royal'],
                ['fas fa-globe','Global Reach','Strategically positioned for international expansion.','from-emerald-400 to-emerald-600','bg-emerald-50 text-emerald-600'],
            ];
            foreach ($missions as $mi): ?>
            <div class="gsap-child bg-white rounded-2xl p-8 shadow-sm border border-gray-50 hover:shadow-xl hover:-translate-y-3 transition-all duration-500 text-center group">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br <?= $mi[3] ?> flex items-center justify-center mx-auto mb-5 text-white text-2xl shadow-lg group-hover:scale-110 transition-all duration-300 feature-icon"><i class="<?= $mi[0] ?>"></i></div>
                <h4 class="font-heading text-xl font-bold text-navy mb-3"><?= $mi[1] ?></h4>
                <p class="text-gray-400 text-sm leading-relaxed"><?= $mi[2] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
        <!-- Values -->
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-10 gsap-stagger">
            <?php foreach ([['fas fa-heart','Integrity','from-primary'],['fas fa-leaf','Freshness','from-emerald-500'],['fas fa-handshake','Trust','from-amber-500'],['fas fa-lightbulb','Innovation','from-royal']] as $v): ?>
            <div class="gsap-child bg-white rounded-xl p-5 shadow-sm border border-gray-50 flex items-center gap-4 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br <?= $v[2] ?> to-transparent/50 flex items-center justify-center text-white text-sm flex-shrink-0 feature-icon"><i class="<?= $v[0] ?>"></i></div>
                <span class="font-accent font-semibold text-navy text-sm"><?= $v[1] ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ====== TESTIMONIALS (NEW) ====== -->
<section class="py-20 lg:py-28 bg-white relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 gsap-reveal">
            <div class="section-label font-accent text-xs font-semibold tracking-[4px] uppercase text-emerald-600 mb-3">Testimonials</div>
            <h2 class="font-heading text-3xl sm:text-4xl lg:text-5xl font-bold text-navy mb-4">What People <span class="text-gradient-emerald">Say</span></h2>
        </div>
        <div class="grid md:grid-cols-3 gap-6 gsap-stagger">
            <?php
            $testimonials = [
                ['The food court experience at Mahla is unlike anything I\'ve seen. Premium quality, clean interiors, and amazing variety!','Rajesh Sharma','Food Blogger','⭐⭐⭐⭐⭐','from-primary/5 to-rose-50'],
                ['Partnering with Mahla Hospitality was the best business decision. Their operational support is top-notch.','Priya Malhotra','Franchise Partner','⭐⭐⭐⭐⭐','from-royal-50 to-blue-50'],
                ['From the interiors to the food quality — everything screams premium. My family loves dining here every weekend!','Amit Verma','Regular Customer','⭐⭐⭐⭐⭐','from-emerald-50 to-green-50'],
            ];
            foreach ($testimonials as $t): ?>
            <div class="gsap-child testimonial-card bg-gradient-to-br <?= $t[4] ?> rounded-2xl p-8 border border-gray-100/50 hover:shadow-lg hover:-translate-y-2 transition-all duration-500">
                <div class="text-xl mb-4"><?= $t[3] ?></div>
                <p class="text-gray-600 text-sm leading-relaxed mb-6 italic">"<?= $t[0] ?>"</p>
                <div class="flex items-center gap-3 pt-4 border-t border-gray-200/50">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-primary to-gold flex items-center justify-center text-white font-accent font-bold text-sm"><?= strtoupper(substr($t[1],0,1)) ?></div>
                    <div><h6 class="font-accent font-semibold text-sm text-navy"><?= $t[1] ?></h6><p class="text-gray-400 text-xs"><?= $t[2] ?></p></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ====== ARTICLES ====== -->
<section class="py-20 lg:py-28 section-gradient-5 relative" id="articles">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 gsap-reveal">
            <div class="section-label font-accent text-xs font-semibold tracking-[4px] uppercase text-amber-600 mb-3">Latest News</div>
            <h2 class="font-heading text-3xl sm:text-4xl lg:text-5xl font-bold text-navy mb-4">News & <span class="text-gradient">Insights</span></h2>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8 gsap-stagger">
            <?php if (!empty($articles)): foreach ($articles as $a): ?>
            <div class="gsap-child bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-500 group flex flex-col border border-gray-50">
                <div class="relative h-48 overflow-hidden">
                    <img src="<?= e($a['image_path'] ?: 'assets/images/default/hero-1.png') ?>" alt="" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute top-4 left-4 bg-gradient-to-r from-primary to-primary-700 text-white font-accent text-[11px] font-semibold px-3 py-1.5 rounded-lg shadow"><?= date('d M Y', strtotime($a['created_at'])) ?></div>
                </div>
                <div class="p-6 flex flex-col flex-1">
                    <a href="article.php?slug=<?= e($a['slug']) ?>"><h4 class="font-heading text-lg font-bold text-navy mb-3 hover:text-primary transition-colors leading-snug"><?= e($a['title']) ?></h4></a>
                    <p class="text-gray-400 text-sm leading-relaxed flex-1 mb-4"><?= e($a['excerpt']) ?></p>
                    <a href="article.php?slug=<?= e($a['slug']) ?>" class="font-accent font-semibold text-xs text-primary flex items-center gap-1.5 hover:gap-3 transition-all uppercase tracking-wider">Read More <i class="fas fa-arrow-right text-[10px]"></i></a>
                </div>
            </div>
            <?php endforeach; else: ?>
            <?php foreach ([['Grand Opening: Our 10th Store','Celebrating a remarkable milestone.','18 Mar 2026','hero-1.png'],['Future of Food Courts','How modern food courts are reshaping dining.','15 Mar 2026','hero-3.png'],['Quality & Hygiene','The foundation of everything we do.','10 Mar 2026','about.png']] as $da): ?>
            <div class="gsap-child bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-500 group flex flex-col border border-gray-50">
                <div class="relative h-48 overflow-hidden"><img src="assets/images/default/<?= $da[3] ?>" alt="" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"><div class="absolute top-4 left-4 bg-gradient-to-r from-primary to-primary-700 text-white font-accent text-[11px] font-semibold px-3 py-1.5 rounded-lg shadow"><?= $da[2] ?></div></div>
                <div class="p-6"><h4 class="font-heading text-lg font-bold text-navy mb-3 leading-snug"><?= $da[0] ?></h4><p class="text-gray-400 text-sm leading-relaxed mb-4"><?= $da[1] ?></p><span class="font-accent font-semibold text-xs text-primary flex items-center gap-1.5 uppercase tracking-wider">Read More <i class="fas fa-arrow-right text-[10px]"></i></span></div>
            </div>
            <?php endforeach; endif; ?>
        </div>
        <div class="text-center mt-14 gsap-reveal"><a href="articles.php" class="magnetic-btn inline-flex items-center gap-3 px-8 py-3.5 border-2 border-primary text-primary font-accent font-semibold text-sm rounded-full hover:bg-primary hover:text-white transition-all duration-300">View All Articles <i class="fas fa-arrow-right text-xs"></i></a></div>
    </div>
</section>

<!-- ====== GALLERY (NEW) ====== -->
<section class="py-20 lg:py-28 bg-white relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 gsap-reveal">
            <div class="section-label font-accent text-xs font-semibold tracking-[4px] uppercase text-royal mb-3">Gallery</div>
            <h2 class="font-heading text-3xl sm:text-4xl lg:text-5xl font-bold text-navy mb-4">Life at <span class="text-gradient-royal">Mahla</span></h2>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 gsap-stagger">
            <?php foreach (['hero-1.png','hero-2.png','about.png','hero-3.png','mission.png','cta-bg.png','hero-1.png','hero-2.png'] as $gi => $gimg): ?>
            <div class="gsap-child relative rounded-xl overflow-hidden shadow-sm group <?= $gi===0 ? 'md:col-span-2 md:row-span-2 h-64 md:h-auto' : 'h-48' ?>">
                <img src="assets/images/default/<?= $gimg ?>" alt="Gallery" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-primary/60 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-500 flex items-end p-4">
                    <span class="text-white font-accent text-xs font-semibold tracking-wider"><i class="fas fa-images mr-1"></i> Mahla Hospitality</span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ====== CTA ====== -->
<section class="relative py-24 overflow-hidden">
    <div class="absolute inset-0" style="background: linear-gradient(135deg, #C41E3A 0%, #861224 40%, #7C3AED 100%);"></div>
    <div class="absolute inset-0 opacity-10" style="background: url('assets/images/default/cta-bg.png') center/cover;"></div>
    <div class="absolute top-0 right-0 w-[400px] h-[400px] bg-white/5 rounded-full -translate-y-1/2 translate-x-1/2"></div>
    <div class="absolute bottom-0 left-0 w-[300px] h-[300px] bg-white/5 rounded-full translate-y-1/2 -translate-x-1/2"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] border border-white/5 rounded-full animate-spin-slower"></div>
    <div class="max-w-3xl mx-auto px-4 text-center relative z-10 gsap-reveal">
        <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md rounded-full px-4 py-1.5 mb-6"><span class="w-2 h-2 rounded-full bg-gold animate-pulse"></span><span class="font-accent text-[10px] text-white/70 tracking-[3px] uppercase font-semibold">Join Our Network</span></div>
        <h2 class="font-heading text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-5">Ready for a <span class="text-gradient-gold">Premium Dining</span> Partnership?</h2>
        <p class="text-white/60 text-lg mb-10 max-w-xl mx-auto">Join 10+ successful stores. Let's build the future of food courts together.</p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="contact.php" class="magnetic-btn px-8 py-4 bg-white text-primary font-accent font-bold text-sm rounded-full hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex items-center gap-2"><i class="fas fa-phone-alt"></i> Contact Us</a>
            <a href="brands.php" class="magnetic-btn px-8 py-4 border-2 border-white/30 text-white font-accent font-bold text-sm rounded-full hover:bg-white/10 hover:border-white/60 transition-all duration-300 flex items-center gap-2"><i class="fas fa-utensils"></i> Our Brands</a>
        </div>
    </div>
</section>

<!-- ====== NEWSLETTER (NEW) ====== -->
<section class="py-16 section-gradient-3 relative">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 gsap-reveal">
        <div class="bg-white rounded-2xl p-8 sm:p-12 shadow-lg border border-gray-50 flex flex-col md:flex-row items-center gap-8">
            <div class="flex-1">
                <h3 class="font-heading text-2xl sm:text-3xl font-bold text-navy mb-2">Stay <span class="text-gradient">Updated</span></h3>
                <p class="text-gray-400 text-sm">Subscribe for the latest news, openings, and exclusive offers from Mahla Hospitality.</p>
            </div>
            <form class="flex-1 flex gap-3 w-full">
                <input type="email" placeholder="Enter your email" class="flex-1 px-5 py-3.5 bg-gray-50 border border-gray-200 rounded-xl font-body text-sm focus:border-primary focus:ring-2 focus:ring-primary/10 outline-none transition-all">
                <button type="submit" class="px-6 py-3.5 bg-gradient-to-r from-primary to-gold text-white font-accent font-bold text-sm rounded-xl hover:shadow-lg hover:shadow-primary/25 transition-all duration-300 whitespace-nowrap flex items-center gap-2"><i class="fas fa-bell"></i> Subscribe</button>
            </form>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

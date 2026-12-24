<?php require_once __DIR__ . '/config.php'; ?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Mahla Hospitality — Crafting Culinary Excellence') ?></title>
    <meta name="description" content="<?= e($pageDesc ?? 'Mahla Hospitality Private Limited — One of India\'s largest and fastest growing QSR operators.') ?>">
    <meta name="keywords" content="<?= e($pageKeywords ?? 'Mahla Hospitality, Food Court, QSR, Zirakpur, Punjab') ?>">
    <meta property="og:title" content="<?= e($pageTitle ?? 'Mahla Hospitality') ?>">
    <meta property="og:description" content="<?= e($pageDesc ?? '') ?>">
    <meta property="og:type" content="website">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,400;1,700&family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Production Tailwind CSS (pre-compiled, no runtime JS) -->
    <link rel="stylesheet" href="<?= $basePath ?? '' ?>assets/css/tailwind.min.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
    <link rel="stylesheet" href="<?= $basePath ?? '' ?>assets/css/premium.css">
</head>
<body class="font-body text-navy-900 bg-cream antialiased overflow-x-hidden">

<!-- ====== PRELOADER ====== -->
<div id="preloader" class="fixed inset-0 z-[9999] flex items-center justify-center" style="background: linear-gradient(135deg, #0A1628 0%, #1B2A4A 40%, #C41E3A 100%);">
    <div class="text-center preloader-content">
        <div class="relative w-28 h-28 mx-auto mb-6">
            <div class="absolute inset-0 border-[3px] border-gold/20 rounded-full"></div>
            <div class="absolute inset-0 border-[3px] border-transparent border-t-gold rounded-full animate-spin"></div>
            <div class="absolute inset-2 border-[3px] border-transparent border-b-primary-400 rounded-full animate-spin" style="animation-direction: reverse; animation-duration: 1.5s;"></div>
            <div class="absolute inset-0 flex items-center justify-center">
                <span class="text-white font-heading font-bold text-3xl">M</span>
            </div>
        </div>
        <h3 class="font-heading text-2xl font-bold text-white tracking-wide">Mahla <span class="text-gold">Hospitality</span></h3>
        <div class="mt-3 w-48 h-1 mx-auto bg-white/10 rounded-full overflow-hidden">
            <div class="h-full bg-gradient-to-r from-gold via-primary to-gold rounded-full animate-shimmer" style="background-size: 200% 100%; width: 100%;"></div>
        </div>
        <p class="text-white/40 text-xs font-accent mt-3 tracking-[4px] uppercase">Loading Experience</p>
    </div>
</div>

<!-- ====== NAVIGATION ====== -->
<nav id="mainNav" class="fixed top-0 left-0 right-0 z-[1000] transition-all duration-500 py-4 lg:py-5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between">
            <a href="<?= $basePath ?? '' ?>index.php" class="flex items-center gap-3 group">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-primary via-primary-600 to-gold flex items-center justify-center shadow-lg shadow-primary/30 group-hover:shadow-primary/50 transition-all duration-300 group-hover:scale-110">
                    <span class="text-white font-heading font-bold text-xl">M</span>
                </div>
                <div class="nav-brand-text">
                    <span class="font-heading text-xl font-bold leading-none">Mahla</span>
                    <span class="font-accent text-[10px] tracking-[3px] uppercase block text-gold-600 leading-none mt-0.5">Hospitality</span>
                </div>
            </a>

            <!-- Desktop Nav -->
            <div class="hidden lg:flex items-center gap-1">
                <?php
                $navItems = [
                    ['Home', 'index.php', 'home', false],
                    ['About', 'about.php', 'about', false],
                    ['Our Brands', 'brands.php', 'brands', true],
                    ['Leadership', 'team.php', 'team', false],
                    ['Blog', 'articles.php', 'blog', false],
                    ['Contact', 'contact.php', 'contact', false],
                ];
                $brandsList = [
                    ['Gelato Vinto', 'gelato-vinto', 'fas fa-ice-cream', '#E91E63', 'gelatovinto_logo_250x@2x.avif'],
                    ['Moti Mahal', 'moti-mahal', 'fas fa-fire', '#B71C1C', 'moti-logo-resized.png'],
                    ['Old Delhi', 'old-delhi', 'fas fa-mosque', '#795548', 'old-delhi.png'],
                    ['Saanwara', 'saanwara', 'fas fa-om', '#FF6F00', 'saanwara.jpg'],
                    ['Chicago Pizza', 'chicago-pizza', 'fas fa-pizza-slice', '#D32F2F', 'chicago-pizza.png'],
                    ['Fat Tiger', 'fat-tiger', 'fas fa-dragon', '#E65100', 'fat-tiger.png'],
                    ['Dimsum Box', 'dimsum-box', 'fas fa-box', '#00897B', 'dimsum-box.png'],
                    ['Advik Kerala Express', 'advik-kerala-express', 'fas fa-leaf', '#1B5E20', 'advik.jpg'],
                    ['Adhira & Appa Coffee', 'adhira-appa', 'fas fa-mug-hot', '#4E342E', 'adhira_appa.avif'],
                    ['Tandoori Hut', 'tandoori-hut', 'fas fa-fire-burner', '#BF360C', 'tandori-hut.jpg'],
                    ['City Veda Pav & Chai', 'city-veda-pav-chai', 'fas fa-mug-saucer', '#F57F17', 'city_vada_pav.jpg'],
                    ['Sub 91 India', 'sub-91-india', 'fas fa-hotdog', '#2E7D32', 'sub91.png'],
                    ['Juice Guys', 'juice-guys', 'fas fa-blender', '#43A047', 'juice-guys.png'],
                    ['Indo Kulfi', 'indo-kulfi', 'fas fa-candy-cane', '#6A1B9A', 'indokulfi.jpg'],
                    ['Belgian Xpress Waffle', 'belgian-xpress-waffle', 'fas fa-stroopwafel', '#4527A0', 'the belgian_Waffle.webp'],
                ];
                foreach ($navItems as $item):
                    $isActive = ($currentPage ?? '') === $item[2];
                ?>
                <?php if ($item[3]): ?>
                <div class="relative group">
                    <a href="<?= $basePath ?? '' ?><?= $item[1] ?>" class="nav-link relative px-4 py-2 font-accent text-[13px] font-semibold tracking-wide uppercase transition-all duration-300 flex items-center gap-1.5 <?= $isActive ? 'text-primary' : '' ?>">
                        <?= $item[0] ?> <i class="fas fa-chevron-down text-[8px] transition-transform duration-300 group-hover:rotate-180"></i>
                        <span class="absolute bottom-0 left-1/2 -translate-x-1/2 w-0 h-0.5 bg-gradient-to-r from-primary to-gold transition-all duration-300 group-hover:w-3/4 <?= $isActive ? '!w-3/4' : '' ?>"></span>
                    </a>
                    <div class="brand-dropdown absolute top-full left-1/2 -translate-x-1/2 pt-4 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 translate-y-2 group-hover:translate-y-0">
                        <div class="bg-white rounded-2xl shadow-2xl shadow-black/10 border border-gray-100/50 p-3 min-w-[520px]">
                            <div class="px-3 pt-2 pb-3 border-b border-gray-100 mb-2">
                                <span class="font-accent text-[10px] tracking-[3px] uppercase text-gray-400 font-semibold">Our 15+ Brands</span>
                            </div>
                            <div class="grid grid-cols-2 gap-x-2 max-h-[420px] overflow-y-auto pr-1 custom-scrollbar">
                            <?php foreach ($brandsList as $bl): ?>
                            <a href="<?= $basePath ?? '' ?>brand.php?slug=<?= $bl[1] ?>" class="flex items-center gap-2.5 px-2.5 py-2 rounded-xl hover:bg-gray-50 transition-all duration-200 group/item">
                                <div class="w-7 h-7 rounded-lg flex items-center justify-center flex-shrink-0 overflow-hidden bg-gray-50 p-0.5">
                                    <img src="<?= $basePath ?? '' ?>assets/images/brands/<?= $bl[4] ?>" alt="<?= $bl[0] ?> Logo" width="24" height="24" loading="lazy" style="width: 100%; height: 100%; object-fit: contain;">
                                </div>
                                <span class="font-accent text-xs font-medium text-navy group-hover/item:text-primary transition-colors truncate"><?= $bl[0] ?></span>
                            </a>
                            <?php endforeach; ?>
                            </div>
                            <div class="mt-2 pt-2 border-t border-gray-100">
                                <a href="<?= $basePath ?? '' ?>brands.php" class="flex items-center justify-center gap-2 px-3 py-2 rounded-xl bg-primary/5 text-primary font-accent text-xs font-semibold hover:bg-primary hover:text-white transition-all duration-200">View All Brands <i class="fas fa-arrow-right text-[9px]"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php else: ?>
                <a href="<?= $basePath ?? '' ?><?= $item[1] ?>" class="nav-link relative px-4 py-2 font-accent text-[13px] font-semibold tracking-wide uppercase transition-all duration-300 <?= $isActive ? 'text-primary' : '' ?>">
                    <?= $item[0] ?>
                    <span class="absolute bottom-0 left-1/2 -translate-x-1/2 w-0 h-0.5 bg-gradient-to-r from-primary to-gold transition-all duration-300 <?= $isActive ? '!w-3/4' : '' ?>"></span>
                </a>
                <?php endif; ?>
                <?php endforeach; ?>
                <a href="<?= $basePath ?? '' ?>contact.php" class="ml-4 px-6 py-2.5 bg-gradient-to-r from-primary via-primary-600 to-primary-700 text-white font-accent text-[13px] font-semibold tracking-wide rounded-full hover:shadow-lg hover:shadow-primary/40 hover:-translate-y-0.5 transition-all duration-300 flex items-center gap-2 relative overflow-hidden group">
                    <span class="relative z-10 flex items-center gap-2"><i class="fas fa-phone-alt text-xs"></i> Get in Touch</span>
                    <div class="absolute inset-0 bg-gradient-to-r from-gold to-primary opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                </a>
            </div>

            <!-- Mobile Toggle -->
            <button id="mobileToggle" class="lg:hidden relative w-10 h-10 flex items-center justify-center rounded-lg bg-white/10 backdrop-blur-sm border border-white/20" aria-label="Toggle Mobile Menu">
                <div class="hamburger-lines flex flex-col gap-1.5 w-5">
                    <span class="h-0.5 w-full rounded-full transition-all duration-300 origin-center"></span>
                    <span class="h-0.5 w-full rounded-full transition-all duration-300"></span>
                    <span class="h-0.5 w-3/4 rounded-full transition-all duration-300 origin-center ml-auto"></span>
                </div>
            </button>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="lg:hidden absolute top-full left-0 right-0 max-h-0 overflow-hidden transition-all duration-500" style="background: rgba(255,255,255,0.99); backdrop-filter: blur(20px); box-shadow: 0 20px 60px rgba(0,0,0,0.1);">
        <div class="max-w-7xl mx-auto px-5 py-5 space-y-1 border-t border-gray-100">
            <?php foreach ($navItems as $item): ?>
            <?php if ($item[3]): ?>
            <div class="px-3 py-3">
                <div class="flex items-center justify-between mb-3">
                    <span class="font-accent text-sm font-bold tracking-wide text-navy"><?= $item[0] ?></span>
                    <span class="font-accent text-[10px] text-gray-400 font-semibold uppercase tracking-wider">Our 15+ Brands</span>
                </div>
                <!-- 2-column grid for brands on mobile -->
                <div class="grid grid-cols-2 gap-x-3 gap-y-1 pl-1">
                    <?php foreach ($brandsList as $bl): ?>
                    <a href="<?= $basePath ?? '' ?>brand.php?slug=<?= $bl[1] ?>" class="flex items-center gap-2.5 py-1.5 transition-all duration-200">
                        <!-- Constrained logo container with existing classes + inline failsafe -->
                        <div class="w-7 h-7 rounded-lg flex items-center justify-center flex-shrink-0 overflow-hidden bg-gray-50" style="width: 28px; height: 28px; flex: 0 0 28px; padding: 2px;">
                            <img src="<?= $basePath ?? '' ?>assets/images/brands/<?= $bl[4] ?>" alt="<?= $bl[0] ?>" style="width: 100%; height: 100%; object-fit: contain;">
                        </div>
                        <!-- Brand name styled precisely -->
                        <span class="font-accent text-[11px] font-medium text-navy truncate"><?= $bl[0] ?></span>
                    </a>
                    <?php endforeach; ?>
                </div>
                <div class="mt-3">
                    <a href="<?= $basePath ?? '' ?>brands.php" class="flex items-center justify-center gap-2 py-2.5 rounded-xl bg-gray-50 text-primary font-accent text-xs font-bold border border-gray-100">
                        View All Brands <i class="fas fa-arrow-right text-[9px]"></i>
                    </a>
                </div>
            </div>
            <?php else: ?>
            <a href="<?= $basePath ?? '' ?><?= $item[1] ?>" class="block px-3 py-3 rounded-xl font-accent text-sm font-bold tracking-wide text-navy hover:bg-primary/5 hover:text-primary transition-all duration-200"><?= $item[0] ?></a>
            <?php endif; ?>
            <?php endforeach; ?>
            <div class="pt-3 border-t border-gray-100 mt-2">
                <a href="<?= $basePath ?? '' ?>contact.php" class="block text-center px-6 py-3 bg-gradient-to-r from-primary to-primary-700 text-white font-accent text-sm font-bold rounded-xl shadow-lg shadow-primary/20">
                    <i class="fas fa-phone-alt mr-2"></i> Contact Us
                </a>
            </div>
        </div>
    </div>
</nav>

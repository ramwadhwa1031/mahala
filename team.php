<?php
$currentPage = 'team';
$pageTitle = 'Leadership Team — Mahla Hospitality';
$pageDesc = 'Meet the visionary leaders driving Mahla Hospitality\'s mission to redefine food court experiences across India.';
require_once 'includes/header.php';
?>

<section class="inner-hero relative">
    <div class="inner-hero-shapes"><div class="shape-1"></div><div class="shape-2"></div><div class="shape-3"></div></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <nav class="flex items-center gap-2 text-sm mb-6 font-accent">
            <a href="index.php" class="text-gold hover:text-gold-300 transition-colors">Home</a>
            <i class="fas fa-chevron-right text-white/30 text-[10px]"></i>
            <span class="text-white/50">Leadership</span>
        </nav>
        <h1 class="font-heading text-4xl sm:text-5xl lg:text-6xl font-bold text-white">Our <span class="text-gradient-gold">Leadership</span></h1>
        <p class="text-white/60 text-lg mt-4 max-w-xl">The visionary leaders guiding our growth and success.</p>
    </div>
</section>

<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 gsap-reveal">
            <div class="section-label font-accent text-xs font-semibold tracking-[4px] uppercase text-primary mb-3">Managing Directors</div>
            <h2 class="font-heading text-3xl sm:text-4xl font-bold text-navy">The <span class="text-gradient">Founders</span></h2>
        </div>
        <div class="grid md:grid-cols-2 gap-12 lg:gap-20 max-w-5xl mx-auto">
            <?php foreach ([
                ['Mrs. Pramila','Managing Director & Co-Founder','pramila-md.jpeg','A visionary leader driving strategic vision and growth with unwavering dedication and innovative approach to food court management.'],
                ['Mr. Anil Kumar','Managing Director & Co-Founder','anil-md.jpeg','Spearheading expansion and operational excellence with hands-on leadership and commitment to quality across all locations.'],
            ] as $md): ?>
            <div class="gsap-reveal text-center">
                <div class="team-img-wrapper relative w-60 h-60 mx-auto mb-8">
                    <div class="w-full h-full rounded-full overflow-hidden border-4 border-cream-200 shadow-2xl hover:border-gold transition-all duration-500 hover:shadow-gold/20 group">
                        <img src="assets/images/team/<?= $md[2] ?>" alt="<?= $md[0] ?>" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                    </div>
                </div>
                <h3 class="font-heading text-2xl font-bold text-navy mb-2"><?= $md[0] ?></h3>
                <div class="font-accent text-xs font-semibold text-primary tracking-wider uppercase mb-4"><?= $md[1] ?></div>
                <p class="text-gray-500 text-sm leading-relaxed max-w-md mx-auto"><?= $md[3] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="py-20 section-gradient-2">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 gsap-reveal">
            <div class="section-label font-accent text-xs font-semibold tracking-[4px] uppercase text-royal mb-3">Key Team</div>
            <h2 class="font-heading text-3xl sm:text-4xl font-bold text-navy">Department <span class="text-gradient-royal">Heads</span></h2>
        </div>
        <div class="grid md:grid-cols-3 gap-8 max-w-5xl mx-auto gsap-stagger">
            <?php foreach ([
                ['Mr. Satnam Singh','Head of Interior Design','fas fa-drafting-compass','Leading the creative vision for every food court.','from-amber-400 to-amber-600'],
                ['Mr. Lalit Mohan','Head of Operations','fas fa-cogs','Overseeing end-to-end operations with a focus on efficiency.','from-emerald-400 to-emerald-600'],
                ['Mr. Sandeep Kumar','Operations Cell Head','fas fa-tasks','Ensuring highest standards of service and hygiene.','from-royal to-blue-500'],
            ] as $t): ?>
            <div class="gsap-child bg-white rounded-2xl p-8 text-center shadow-sm border border-gray-50 hover:shadow-xl hover:-translate-y-3 transition-all duration-500 group">
                <div class="w-20 h-20 rounded-2xl bg-gradient-to-br <?= $t[4] ?> flex items-center justify-center mx-auto mb-6 text-white text-2xl shadow-lg group-hover:scale-110 transition-all feature-icon"><i class="<?= $t[2] ?>"></i></div>
                <h4 class="font-heading text-lg font-bold text-navy mb-1"><?= $t[0] ?></h4>
                <div class="font-accent text-[11px] font-semibold text-gold-600 tracking-wider uppercase mb-4"><?= $t[1] ?></div>
                <p class="text-gray-400 text-sm leading-relaxed"><?= $t[3] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="relative py-16 overflow-hidden" style="background: linear-gradient(135deg, #C41E3A, #7C3AED);">
    <div class="max-w-4xl mx-auto px-4 text-center relative z-10 gsap-reveal">
        <h2 class="font-heading text-3xl sm:text-4xl font-bold text-white mb-5">Join Our Growing Team</h2>
        <p class="text-white/60 mb-8">Be part of India's fastest growing food court family.</p>
        <a href="contact.php" class="magnetic-btn inline-flex items-center gap-3 px-8 py-4 bg-white text-primary font-accent font-bold text-sm rounded-full hover:shadow-xl transition-all duration-300"><i class="fas fa-envelope"></i> Contact Us</a>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

<?php
$currentPage = 'about';
$pageTitle = 'About Us — Mahla Hospitality Private Limited';
$pageDesc = 'Learn about Mahla Hospitality — one of India\'s fastest growing QSR operators with 10+ food court stores across India.';
require_once 'includes/header.php';
?>

<!-- ====== HERO ====== -->
<section class="inner-hero relative lg:py-48" style="background: linear-gradient(135deg, #0A1628 0%, #1B2A4A 40%, #1E3A5F 70%, #2D4A7A 100%);">
    <div class="inner-hero-shapes"><div class="shape-1"></div><div class="shape-2"></div><div class="shape-3"></div></div>
    <div class="absolute top-20 right-[15%] w-48 h-48 bg-gold/10 rounded-full blur-[100px] animate-float"></div>
    <div class="absolute bottom-10 left-[10%] w-32 h-32 bg-primary/10 rounded-full blur-[80px] animate-float-slow"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center lg:text-left">
        <nav class="flex items-center justify-center lg:justify-start gap-2 text-sm mb-8 font-accent">
            <a href="index.php" class="text-gold hover:text-gold-300 transition-colors">Home</a>
            <i class="fas fa-chevron-right text-white/30 text-[10px]"></i>
            <span class="text-white/50">About Us</span>
        </nav>
        <h1 class="font-heading text-4xl sm:text-5xl lg:text-7xl font-black text-white leading-[1.1]">The <span class="text-gradient">Empire</span> Behind <br>The Experience</h1>
        <p class="text-white/60 text-lg mt-6 max-w-2xl mx-auto lg:mx-0 leading-relaxed font-accent">Discover how Mahla Hospitality is revolutionizing India's culinary landscape through design-led dining and uncompromised quality.</p>
        <div class="flex flex-wrap justify-center lg:justify-start gap-5 mt-12">
            <?php foreach ([['10+','Stores'],['2025','Est.'],['200+','Team'],['15','Brands'],['5+','Cities']] as $hs): ?>
            <div class="bg-white/10 backdrop-blur-md rounded-2xl px-6 py-4 border border-white/10 hover:border-gold/30 transition-all group">
                <span class="font-accent text-3xl font-black text-gold block leading-none group-hover:scale-110 transition-transform"><?= $hs[0] ?></span>
                <span class="text-white/40 text-[10px] font-accent uppercase tracking-[3px] font-bold mt-2 block"><?= $hs[1] ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ====== STATS BAR ====== -->
<section class="relative z-20 -mt-1">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8">
        <div class="gsap-reveal bg-white rounded-2xl shadow-2xl shadow-black/8 relative overflow-hidden">
            <div class="h-1.5 bg-gradient-to-r from-primary via-gold via-50% to-emerald"></div>
            <div class="p-8 sm:p-10 grid grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-0 lg:divide-x divide-gray-100">
                <?php
                $stats = [
                    ['10','+','Stores & Counting','fas fa-store','from-primary/10 to-rose-50','text-primary'],
                    ['5','+','Cities Served','fas fa-map-marker-alt','from-royal-50 to-royal-100','text-royal'],
                    ['200','+','Team Members','fas fa-users','from-emerald-50 to-emerald-100','text-emerald-600'],
                    ['50000','+','Happy Customers','fas fa-smile','from-amber-50 to-amber-100','text-amber-500'],
                ];
                foreach ($stats as $s): ?>
                <div class="text-center px-4 py-2 group">
                    <div class="w-14 h-14 rounded-xl bg-gradient-to-br <?= $s[4] ?> flex items-center justify-center mx-auto mb-4 <?= $s[5] ?> text-xl group-hover:scale-110 transition-all duration-300 feature-icon"><i class="<?= $s[3] ?>"></i></div>
                    <div class="font-accent text-3xl sm:text-4xl font-bold text-navy counter-number" data-counter="<?= $s[0] ?>" data-suffix="<?= $s[1] ?>">0</div>
                    <div class="font-accent text-[10px] font-semibold text-gray-400 tracking-[2px] uppercase mt-2"><?= $s[2] ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- ====== OUR STORY ====== -->
<section class="py-24 lg:py-32 bg-white relative overflow-hidden">
    <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-gradient-radial from-primary/3 to-transparent rounded-full -translate-y-1/2 translate-x-1/2"></div>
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
                <a href="contact.php" class="magnetic-btn inline-flex items-center gap-3 px-7 py-3.5 bg-gradient-to-r from-primary to-primary-700 text-white font-accent font-semibold text-sm rounded-full hover:shadow-lg hover:shadow-primary/25 transition-all duration-300">Partner With Us <i class="fas fa-arrow-right text-xs"></i></a>
            </div>
        </div>
    </div>
</section>

<!-- ====== BIG STATEMENT ====== -->
<section class="py-16 lg:py-24 mesh-gradient-crazy relative overflow-hidden">
    <div class="absolute inset-0 dot-pattern opacity-10"></div>
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 gsap-reveal text-center">
        <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-primary to-gold flex items-center justify-center text-white text-2xl mx-auto mb-8 shadow-lg"><i class="fas fa-quote-left"></i></div>
        <p class="about-statement">"We don't just build food courts — we create <span>culinary destinations</span> where world-class design meets exceptional cuisine, and every visit becomes <span>a memory worth sharing.</span>"</p>
        <div class="flex items-center justify-center gap-4 mt-10">
            <img src="assets/images/team/pramila-md.jpeg" alt="Mrs. Pramila" class="w-12 h-12 rounded-full object-cover object-top border-2 border-gold/30">
            <div class="text-left">
                <span class="font-accent font-bold text-sm text-navy block">Mrs. Pramila & Mr. Anil Kumar</span>
                <span class="font-accent text-xs text-gray-400">Managing Directors, Mahla Hospitality</span>
            </div>
        </div>
    </div>
</section>

<!-- ====== TIMELINE — CENTER LINE ALTERNATING ====== -->
<section class="py-20 lg:py-28 bg-white relative overflow-hidden">
    <div class="absolute inset-0 dot-pattern opacity-5"></div>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16 gsap-reveal">
            <div class="section-label font-accent text-xs font-semibold tracking-[4px] uppercase text-royal mb-3">Our Journey</div>
            <h2 class="font-heading text-3xl sm:text-4xl lg:text-5xl font-bold text-navy mb-4">The Mahla <span class="text-gradient-royal">Timeline</span></h2>
            <p class="text-gray-400 max-w-lg mx-auto mt-4">Every milestone in our rapid rise to becoming India's fastest growing food court empire.</p>
        </div>
        
        <div class="tl-center gsap-stagger">
            <!-- Center Line -->
            <div class="tl-center-line"></div>
            
            <?php 
            $timeline = [
                ['May 2025','Company Founded','Mahla Hospitality Private Limited was officially incorporated with a bold vision — to build premium multi-cuisine food court experiences that set new standards across India.','fas fa-flag','#C41E3A'],
                ['Jun 2025','First Store Launch','Our inaugural flagship food court opened with 3 signature brands under one premium roof. The response was overwhelming — oversubscribed from day one.','fas fa-store','#F59E0B'],
                ['Sep 2025','Rapid Expansion','Expanded to 5 stores across Punjab. Launched Gelato Vinto as a standalone premium brand. Team grew rapidly to 100+ dedicated members.','fas fa-chart-line','#10B981'],
                ['Jan 2026','10+ Stores Milestone','Crossed the landmark of 10 operational stores nationwide. Team expanded to 200+ members. Recognized as one of India\'s fastest growing QSR operators.','fas fa-trophy','#7C3AED'],
                ['2026+','International Vision','Strategic planning for international expansion is underway. Multiple new brand launches in the pipeline. The best is yet to come.','fas fa-globe','#C41E3A'],
            ];
            foreach ($timeline as $i => $tl): 
            $side = ($i % 2 === 0) ? 'left' : 'right';
            ?>
            <div class="gsap-child tl-row tl-row-<?= $side ?>">
                <!-- Card Side -->
                <div class="tl-card-wrap">
                    <div class="tl-card">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white text-sm shadow-md flex-shrink-0" style="background: <?= $tl[4] ?>"><i class="<?= $tl[3] ?>"></i></div>
                            <div>
                                <span class="font-accent text-[10px] font-bold tracking-[3px] uppercase" style="color: <?= $tl[4] ?>"><?= $tl[0] ?></span>
                                <h4 class="font-heading text-lg font-bold text-navy leading-tight"><?= $tl[1] ?></h4>
                            </div>
                        </div>
                        <p class="text-gray-400 text-sm leading-relaxed"><?= $tl[2] ?></p>
                    </div>
                </div>
                
                <!-- Center Dot -->
                <div class="tl-dot-col">
                    <div class="tl-dot" style="border-color: <?= $tl[4] ?>;"></div>
                </div>
                
                <!-- Empty spacer for opposite side -->
                <div class="tl-spacer"></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ====== LEADERSHIP ====== -->
<section class="py-20 lg:py-28 section-gradient-1 relative" id="team">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 gsap-reveal">
            <div class="section-label font-accent text-xs font-semibold tracking-[4px] uppercase text-primary mb-3">Our People</div>
            <h2 class="font-heading text-3xl sm:text-4xl lg:text-5xl font-bold text-navy mb-4">Meet the <span class="text-gradient">Leadership</span></h2>
            <p class="text-gray-400 max-w-lg mx-auto mt-4">The visionaries behind India's fastest growing food court company.</p>
        </div>
        <div class="flex flex-wrap justify-center gap-10 lg:gap-16 mb-10">
            <?php foreach ([['Mrs. Pramila','Managing Director','pramila-md.jpeg'],['Mr. Anil Kumar','Managing Director','anil-md.jpeg']] as $d): ?>
            <div class="gsap-reveal-scale text-center max-w-xs">
                <div class="team-img-wrapper relative w-52 h-52 mx-auto mb-6">
                    <div class="w-full h-full rounded-full overflow-hidden border-4 border-cream-200 shadow-xl hover:border-gold transition-all duration-500 hover:shadow-gold/20 group">
                        <img src="assets/images/team/<?= $d[2] ?>" alt="<?= $d[0] ?>" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500" loading="lazy">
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

<!-- ====== CORPORATE PROFILE ====== -->
<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 gsap-reveal">
            <div class="section-label font-accent text-xs font-semibold tracking-[4px] uppercase text-primary mb-3">Company Details</div>
            <h2 class="font-heading text-3xl sm:text-4xl lg:text-5xl font-bold text-navy">Corporate <span class="text-gradient">Profile</span></h2>
        </div>
        <div class="gsap-reveal corporate-glance-card p-2 lg:p-3">
            <div class="h-1 bg-gradient-to-r from-primary via-gold to-royal rounded-full mb-0"></div>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 relative z-10">
                <?php foreach ([
                    ['fas fa-building','Legal Name','Mahla Hospitality Private Limited','from-primary to-rose-500'],
                    ['fas fa-map-marker-alt','Registered Office','SCO 5-6, Old Kalka Highway, Gazipur, Zirakpur, Punjab','from-amber-400 to-amber-600'],
                    ['fas fa-calendar-alt','Established','5th May 2025','from-royal to-blue-500'],
                    ['fas fa-industry','Industry','Quick Service Restaurant (QSR) Operations','from-emerald-400 to-emerald-600'],
                    ['fas fa-store','Operational Scale','10+ Food Court Stores Nationwide','from-primary to-gold'],
                    ['fas fa-globe-asia','Expansion Plan','India + International Markets','from-blue-400 to-blue-600'],
                ] as $in): ?>
                <div class="corporate-glance-item p-7 lg:p-8 flex gap-5 items-start group">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br <?= $in[3] ?> flex items-center justify-center text-white text-lg flex-shrink-0 shadow-lg group-hover:scale-110 transition-all duration-300 feature-icon"><i class="<?= $in[0] ?>"></i></div>
                    <div>
                        <h5 class="font-accent font-semibold text-[10px] text-white/30 uppercase tracking-[3px] mb-2"><?= $in[1] ?></h5>
                        <p class="text-white font-semibold leading-relaxed text-[15px]"><?= $in[2] ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- ====== MISSION & VISION ====== -->
<section class="py-20 lg:py-28 section-gradient-4 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-primary/5 rounded-full blur-[120px]"></div>
    <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-gold/5 rounded-full blur-[100px]"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16 gsap-reveal">
            <div class="section-label font-accent text-xs font-semibold tracking-[4px] uppercase text-gold mb-3">Our Purpose</div>
            <h2 class="font-heading text-3xl sm:text-4xl lg:text-5xl font-bold text-white">Mission & <span class="text-gradient-gold">Vision</span></h2>
        </div>
        <div class="grid md:grid-cols-3 gap-6 gsap-stagger">
            <?php foreach ([
                ['fas fa-bullseye','Our Mission','To be India\'s most trusted and innovative food court operator — delivering premium dining experiences with unmatched quality and design.','from-primary to-rose-500'],
                ['fas fa-eye','Our Vision','To expand our footprint across India and internationally, making Mahla synonymous with world-class food court experiences.','from-royal to-blue-500'],
                ['fas fa-globe','Global Reach','Strategically positioned for international expansion — carrying our signature excellence to new markets worldwide.','from-emerald-400 to-emerald-600'],
            ] as $mi): ?>
            <div class="gsap-child glass-card-dark rounded-2xl p-8 text-center hover:bg-white/10 hover:-translate-y-3 transition-all duration-500 group">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br <?= $mi[3] ?> flex items-center justify-center mx-auto mb-5 text-white text-2xl shadow-lg group-hover:scale-110 transition-all duration-300 feature-icon"><i class="<?= $mi[0] ?>"></i></div>
                <h4 class="font-heading text-xl font-bold text-white mb-3"><?= $mi[1] ?></h4>
                <p class="text-white/50 text-sm leading-relaxed"><?= $mi[2] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
        <!-- Core Values -->
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-10 gsap-stagger">
            <?php foreach ([['fas fa-heart','Integrity','from-primary'],['fas fa-leaf','Freshness','from-emerald-500'],['fas fa-handshake','Trust','from-amber-500'],['fas fa-lightbulb','Innovation','from-royal']] as $v): ?>
            <div class="gsap-child bg-white/5 backdrop-blur-sm rounded-xl p-5 border border-white/5 flex items-center gap-4 hover:bg-white/10 hover:-translate-y-1 transition-all duration-300 group">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br <?= $v[2] ?> to-transparent/50 flex items-center justify-center text-white text-sm flex-shrink-0 feature-icon"><i class="<?= $v[0] ?>"></i></div>
                <span class="font-accent font-semibold text-white text-sm"><?= $v[1] ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ====== WHY CHOOSE MAHLA ====== -->
<section class="py-20 lg:py-28 section-gradient-3 relative overflow-hidden">
    <div class="absolute inset-0 dot-pattern opacity-10"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 items-center">
            <div class="gsap-reveal">
                <div class="section-label font-accent text-xs font-semibold tracking-[4px] uppercase text-emerald-600 mb-3">Why Choose Us</div>
                <h2 class="font-heading text-3xl sm:text-4xl font-bold text-navy leading-tight mb-6">The Mahla <span class="text-gradient-emerald">Advantage</span></h2>
                <p class="text-gray-500 leading-relaxed mb-8 text-[15px]">Whether you're a franchisee, investor, or customer — here's why Mahla Hospitality stands out.</p>
                <div class="space-y-4">
                    <?php foreach ([
                        ['fas fa-crown','Proven Business Model','10+ successful stores with a repeatable blueprint for rapid scaling.','from-primary to-rose-500'],
                        ['fas fa-drafting-compass','World-Class Interiors','Led by Mr. Satnam Singh, creating Instagram-worthy food court spaces.','from-amber-400 to-amber-600'],
                        ['fas fa-cogs','Operations Excellence','Peak efficiency at every store, every single day.','from-emerald-400 to-emerald-600'],
                        ['fas fa-users','End-to-End Support','From site selection to grand launch — we\'re with you at every step.','from-royal to-blue-500'],
                    ] as $adv): ?>
                    <div class="flex gap-4 items-start group hover:translate-x-2 transition-all duration-300 bg-white rounded-2xl p-5 border border-gray-100 shadow-sm hover:shadow-lg">
                        <div class="w-11 h-11 rounded-xl bg-gradient-to-br <?= $adv[3] ?> flex items-center justify-center text-white flex-shrink-0 shadow-lg group-hover:scale-110 transition-all feature-icon"><i class="<?= $adv[0] ?>"></i></div>
                        <div>
                            <h5 class="font-accent font-bold text-navy mb-1"><?= $adv[1] ?></h5>
                            <p class="text-gray-400 text-sm leading-relaxed"><?= $adv[2] ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="gsap-reveal-right">
                <div class="rounded-2xl overflow-hidden shadow-2xl"><img src="assets/images/default/mission.png" alt="Why Choose Us" class="w-full h-[350px] lg:h-[480px] object-cover" loading="lazy"></div>
            </div>
        </div>
    </div>
</section>

<!-- ====== CTA ====== -->
<section class="relative py-24 overflow-hidden">
    <div class="absolute inset-0" style="background: linear-gradient(135deg, #C41E3A 0%, #861224 40%, #7C3AED 100%);"></div>
    <div class="absolute inset-0 opacity-10" style="background: url('assets/images/default/cta-bg.png') center/cover;"></div>
    <div class="absolute top-0 right-0 w-[400px] h-[400px] bg-white/5 rounded-full -translate-y-1/2 translate-x-1/2"></div>
    <div class="absolute bottom-0 left-0 w-[300px] h-[300px] bg-white/5 rounded-full translate-y-1/2 -translate-x-1/2"></div>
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

<?php require_once 'includes/footer.php'; ?>

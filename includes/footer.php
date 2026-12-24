<!-- ====== QUERY POPUP FORM ====== -->
<div id="queryPopup" class="fixed inset-0 z-[2000] flex items-center justify-center p-4" style="opacity: 0; visibility: hidden; transition: all 0.5s ease;">
    <div class="absolute inset-0 backdrop-blur-sm" id="popupOverlay" style="background: rgba(10,22,40,0.6);"></div>
    <div class="relative bg-white rounded-3xl shadow-2xl max-w-md w-full overflow-hidden" id="popupCard" style="transform: scale(0.9); transition: transform 0.5s ease;">
        <div class="h-2 bg-gradient-to-r from-primary via-gold to-primary animate-gradient-x" style="background-size: 200% 100%;"></div>
        <button id="popupClose" class="absolute top-4 right-4 w-8 h-8 rounded-full bg-gray-100 hover:bg-primary hover:text-white text-gray-400 flex items-center justify-center transition-all duration-300 z-10 text-xs" aria-label="Close Inquiry Popup"><i class="fas fa-times"></i></button>
        <div class="p-6 sm:p-8">
            <div class="text-center mb-5">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-primary to-gold flex items-center justify-center mx-auto mb-3 shadow-lg shadow-primary/20"><i class="fas fa-concierge-bell text-white text-xl"></i></div>
                <h3 class="font-heading text-xl font-bold text-navy">Quick Inquiry</h3>
                <p class="text-gray-400 text-xs mt-1">Get a callback from our team within 30 minutes</p>
            </div>
            <form id="popupForm" class="space-y-3">
                <input type="text" name="name" required placeholder="Your Full Name" aria-label="Full Name" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl font-body text-sm focus:border-primary focus:ring-2 focus:ring-primary/10 outline-none transition-all placeholder:text-gray-400">
                <input type="tel" name="phone" required placeholder="Phone Number" aria-label="Phone Number" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl font-body text-sm focus:border-primary focus:ring-2 focus:ring-primary/10 outline-none transition-all placeholder:text-gray-400">
                <input type="email" name="email" placeholder="Email Address" aria-label="Email Address" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl font-body text-sm focus:border-primary focus:ring-2 focus:ring-primary/10 outline-none transition-all placeholder:text-gray-400">
                <select name="interest" aria-label="Inquiry Reason" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl font-body text-sm text-gray-500 focus:border-primary outline-none transition-all">
                    <option>Franchise Opportunity</option><option>Partnership Inquiry</option><option>General Question</option><option>Career Opportunity</option>
                </select>
                <textarea name="message" rows="2" placeholder="Your Message (optional)" aria-label="Your Message" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl font-body text-sm focus:border-primary focus:ring-2 focus:ring-primary/10 outline-none transition-all resize-none placeholder:text-gray-400"></textarea>
                <button type="submit" class="w-full py-3.5 bg-gradient-to-r from-primary via-primary-600 to-gold text-white font-accent font-bold text-sm tracking-wide rounded-xl hover:shadow-lg hover:shadow-primary/30 transition-all duration-300 flex items-center justify-center gap-2"><i class="fas fa-paper-plane"></i> Submit Inquiry</button>
            </form>
            <p class="text-center text-gray-300 text-[10px] font-accent mt-3 tracking-wider uppercase">We respect your privacy. No spam.</p>
        </div>
    </div>
</div>

<!-- ====== COOKIE CONSENT ====== -->
<div id="cookieConsent" class="fixed bottom-0 left-0 right-0 z-[1500] transition-all duration-700" style="transform: translateY(100%); opacity: 0;">
    <div class="mx-3 sm:mx-6 mb-4 sm:mb-6">
        <div class="max-w-5xl mx-auto bg-navy-950 rounded-2xl shadow-2xl shadow-black/20 border border-white/5 overflow-hidden">
            <div class="h-1 bg-gradient-to-r from-primary via-gold to-royal animate-gradient-x" style="background-size: 200% 100%;"></div>
            <div class="p-5 sm:p-6 flex flex-col sm:flex-row items-start sm:items-center gap-4">
                <div class="flex items-start gap-4 flex-1">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-gold to-amber-500 flex items-center justify-center flex-shrink-0 text-white shadow-lg"><i class="fas fa-cookie-bite"></i></div>
                    <div>
                        <h6 class="font-accent font-bold text-white text-sm mb-1">We Value Your Privacy 🍪</h6>
                        <p class="text-white/50 text-xs leading-relaxed">We use cookies and similar technologies to enhance your browsing experience, serve personalized content, and analyze our traffic. By clicking "Accept All", you consent to our use of cookies. <a href="#" class="text-gold hover:text-gold-300 underline transition-colors">Privacy Policy</a></p>
                    </div>
                </div>
                <div class="flex gap-2 flex-shrink-0 w-full sm:w-auto">
                    <button id="cookieDecline" class="flex-1 sm:flex-none px-5 py-2.5 border border-white/15 text-white/60 hover:text-white hover:border-white/30 font-accent text-xs font-semibold rounded-xl transition-all duration-300">Decline</button>
                    <button id="cookieAccept" class="flex-1 sm:flex-none px-5 py-2.5 bg-gradient-to-r from-primary to-gold text-white font-accent text-xs font-bold rounded-xl hover:shadow-lg hover:shadow-primary/30 transition-all duration-300">Accept All</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ====== FOOTER ====== -->
<footer class="relative overflow-hidden" style="background: linear-gradient(135deg, #0A1628 0%, #0F1F36 30%, #1B2A4A 60%, #162D4D 100%);">
    <div class="h-1.5 bg-gradient-to-r from-primary via-gold via-50% to-royal animate-gradient-x" style="background-size: 200% 100%;"></div>
    <div class="absolute top-20 right-0 w-[500px] h-[500px] bg-primary/5 rounded-full blur-[120px]"></div>
    <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-gold/5 rounded-full blur-[100px]"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-20 pb-8 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 lg:gap-8">
            <div class="lg:col-span-1">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-primary via-primary-600 to-gold flex items-center justify-center shadow-lg shadow-primary/20"><span class="text-white font-heading font-bold text-xl">M</span></div>
                    <div><span class="font-heading text-xl font-bold text-white">Mahla</span><span class="font-accent text-[10px] tracking-[3px] uppercase block text-gold">Hospitality</span></div>
                </div>
                <p class="text-white/50 text-sm leading-relaxed mb-6">One of India's largest and fastest growing QSR operators, delivering premium food court experiences across 10+ locations.</p>
                <div class="flex gap-3">
                    <?php
                    $socials = [['fab fa-facebook-f','#1877F2'],['fab fa-instagram','#E4405F'],['fab fa-twitter','#1DA1F2'],['fab fa-linkedin-in','#0A66C2'],['fab fa-youtube','#FF0000']];
                    foreach ($socials as $s): ?>
                    <a href="#" class="w-10 h-10 rounded-lg flex items-center justify-center text-white/50 hover:text-white transition-all duration-300 hover:-translate-y-1 hover:shadow-lg" style="background: rgba(255,255,255,0.05);" onmouseover="this.style.background='<?= $s[1] ?>'" onmouseout="this.style.background='rgba(255,255,255,0.05)'" aria-label="Social Media Link"><i class="<?= $s[0] ?>"></i></a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div>
                <h5 class="font-accent font-semibold text-white text-sm tracking-wider uppercase mb-6 relative pb-3">Quick Links<span class="absolute bottom-0 left-0 w-8 h-0.5 bg-gradient-to-r from-gold to-transparent rounded-full"></span></h5>
                <ul class="space-y-3">
                    <?php foreach ([['Home','index.php'],['About Us','about.php'],['Our Brands','brands.php'],['Leadership','team.php'],['Blog','articles.php'],['Contact Us','contact.php']] as $fl): ?>
                    <li><a href="<?= $basePath ?? '' ?><?= $fl[1] ?>" class="text-white/40 text-sm hover:text-gold hover:pl-2 transition-all duration-300 flex items-center gap-2 group"><span class="w-1.5 h-1.5 rounded-full bg-gold/0 group-hover:bg-gold transition-all"></span><?= $fl[0] ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div>
                <h5 class="font-accent font-semibold text-white text-sm tracking-wider uppercase mb-6 relative pb-3">Our Brands<span class="absolute bottom-0 left-0 w-8 h-0.5 bg-gradient-to-r from-primary to-transparent rounded-full"></span></h5>
                <ul class="space-y-3">
                    <?php foreach (['Gelato Vinto','Moti Mahal','Old Delhi','Chicago Pizza','Fat Tiger','Advik Kerala Express','Tandoori Hut','Juice Guys','Indo Kulfi','Belgian Xpress Waffle'] as $bl): ?>
                    <li><a href="<?= $basePath ?? '' ?>brands.php" class="text-white/40 text-sm hover:text-gold hover:pl-2 transition-all duration-300 flex items-center gap-2 group"><span class="w-1.5 h-1.5 rounded-full bg-primary/0 group-hover:bg-primary transition-all"></span><?= $bl ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div>
                <h5 class="font-accent font-semibold text-white text-sm tracking-wider uppercase mb-6 relative pb-3">Contact Info<span class="absolute bottom-0 left-0 w-8 h-0.5 bg-gradient-to-r from-emerald to-transparent rounded-full"></span></h5>
                <div class="space-y-4">
                    <div class="flex gap-3 items-start"><div class="w-9 h-9 rounded-lg bg-white/5 flex items-center justify-center text-primary flex-shrink-0 text-xs"><i class="fas fa-map-marker-alt"></i></div><p class="text-white/40 text-sm leading-relaxed">SCO 5-6, Old Kalka Highway, Gazipur, Zirakpur, Punjab</p></div>
                    <div class="flex gap-3 items-start"><div class="w-9 h-9 rounded-lg bg-white/5 flex items-center justify-center text-gold flex-shrink-0 text-xs"><i class="fas fa-phone-alt"></i></div><div class="text-white/40 text-sm"><a href="tel:+917087977737" class="hover:text-gold transition-colors block">+91 70879 77737</a><a href="tel:+917087977738" class="hover:text-gold transition-colors block">+91 70879 77738</a></div></div>
                    <div class="flex gap-3 items-start"><div class="w-9 h-9 rounded-lg bg-white/5 flex items-center justify-center text-emerald flex-shrink-0 text-xs"><i class="fas fa-envelope"></i></div><a href="mailto:info@mahlahospitality.com" class="text-white/40 text-sm hover:text-gold transition-colors">info@mahlahospitality.com</a></div>
                </div>
            </div>
        </div>

        <div class="border-t border-white/10 mt-16 pt-6 flex flex-col md:flex-row items-center justify-between gap-4">
            <p class="text-white/30 text-xs">&copy; <?= date('Y') ?> Mahla Hospitality Private Limited. All Rights Reserved.</p>
            <div class="flex gap-6 text-xs text-white/30">
                <a href="#" class="hover:text-gold transition-colors">Privacy</a>
                <a href="#" class="hover:text-gold transition-colors">Terms</a>
                <a href="#" class="hover:text-gold transition-colors">Sitemap</a>
            </div>
        </div>
    </div>
</footer>

<!-- ====== WHATSAPP ====== -->
<div id="whatsappFloat" class="fixed bottom-6 left-6 z-[999]">
    <button id="waToggle" class="w-14 h-14 rounded-full bg-[#25D366] text-white shadow-lg shadow-[#25D366]/30 flex items-center justify-center text-2xl hover:scale-110 transition-all duration-300 relative wa-pulse">
        <i class="fab fa-whatsapp"></i>
        <span class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 rounded-full text-[9px] flex items-center justify-center font-bold animate-pulse">2</span>
    </button>
    <div id="waNumbers" class="absolute bottom-16 left-0 space-y-2" style="opacity: 0; visibility: hidden; transform: translateY(10px); transition: all 0.4s ease;">
        <a href="https://wa.me/917087977737" target="_blank" class="flex items-center gap-3 bg-white rounded-full pl-3 pr-5 py-2.5 shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-0.5 group whitespace-nowrap">
            <div class="w-9 h-9 rounded-full bg-[#25D366] flex items-center justify-center text-white text-sm"><i class="fab fa-whatsapp"></i></div>
            <div><p class="text-[10px] text-gray-400 font-accent font-medium uppercase tracking-wider leading-none">Line 1</p><p class="text-sm font-semibold text-navy group-hover:text-[#25D366] transition-colors">70879 77737</p></div>
        </a>
        <a href="https://wa.me/917087977738" target="_blank" class="flex items-center gap-3 bg-white rounded-full pl-3 pr-5 py-2.5 shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-0.5 group whitespace-nowrap">
            <div class="w-9 h-9 rounded-full bg-[#25D366] flex items-center justify-center text-white text-sm"><i class="fab fa-whatsapp"></i></div>
            <div><p class="text-[10px] text-gray-400 font-accent font-medium uppercase tracking-wider leading-none">Line 2</p><p class="text-sm font-semibold text-navy group-hover:text-[#25D366] transition-colors">70879 77738</p></div>
        </a>
    </div>
</div>

<!-- ====== SCROLL TO TOP ====== -->
<button id="scrollTopBtn" class="fixed bottom-6 right-6 z-[999] w-12 h-12 rounded-full bg-gradient-to-r from-primary to-gold text-white shadow-lg shadow-primary/30 flex items-center justify-center transition-all duration-500 hover:-translate-y-1 hover:shadow-xl" style="opacity: 0; visibility: hidden; transform: translateY(16px);" aria-label="Scroll to Top">
    <i class="fas fa-chevron-up"></i>
</button>

<!-- ====== BACKGROUND AUDIO ====== -->
<div id="audioPlayer" class="fixed bottom-24 left-6 z-[998] opacity-0 translate-y-4 transition-all duration-700">
    <button id="toggleAudio" class="w-12 h-12 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white shadow-xl flex flex-col items-center justify-center hover:bg-white/20 transition-all group overflow-hidden relative" aria-label="Toggle Background Music">
        <i id="audioIcon" class="fas fa-volume-mute text-[10px] mb-1"></i>
        <div class="flex gap-[2px] items-end h-3">
            <span class="w-[2px] bg-gold animate-music-bar-1" aria-hidden="true"></span>
            <span class="w-[2px] bg-gold animate-music-bar-2" aria-hidden="true"></span>
            <span class="w-[2px] bg-gold animate-music-bar-3" aria-hidden="true"></span>
        </div>
    </button>
</div>
<audio id="bgAudio" loop preload="auto">
    <source src="audio/djovan-flute-of-the-infinite-sky-486758.mp3" type="audio/mpeg">
</audio>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const bgAudio = document.getElementById('bgAudio');
    const toggleBtn = document.getElementById('toggleAudio');
    const audioIcon = document.getElementById('audioIcon');
    const audioWrapper = document.getElementById('audioPlayer');

    // 0-50 Second Loop Constraint & Persistence
    bgAudio.addEventListener('timeupdate', function() {
        if (this.currentTime >= 50) {
            this.currentTime = 0;
            this.play();
        }
        // Save state for seamless transitions
        if (!bgAudio.paused) {
            localStorage.setItem('audioTime', bgAudio.currentTime);
        }
    });

    function updateUI() {
        if (bgAudio.paused) {
            audioIcon.classList.replace('fa-volume-up', 'fa-volume-mute');
            audioWrapper.classList.remove('playing');
        } else {
            audioIcon.classList.replace('fa-volume-mute', 'fa-volume-up');
            audioWrapper.classList.add('playing');
        }
    }

    toggleBtn.addEventListener('click', function() {
        if (bgAudio.paused) {
            bgAudio.play().then(updateUI).catch(console.error);
            localStorage.setItem('audioState', 'playing');
        } else {
            bgAudio.pause();
            updateUI();
            localStorage.setItem('audioState', 'paused');
            localStorage.removeItem('audioTime');
        }
    });

    // Handle initial state and browser restrictions
    const savedState = localStorage.getItem('audioState');
    const savedTime = localStorage.getItem('audioTime');
    
    if (savedTime) {
        bgAudio.currentTime = parseFloat(savedTime);
    }

    // Auto-show after delay
    setTimeout(() => {
        audioWrapper.classList.remove('opacity-0', 'translate-y-4');
    }, 2000);

    // Try to play on first user interaction if it was playing before
    const firstInteration = () => {
        if (savedState === 'playing' || !savedState) {
            bgAudio.play().then(updateUI).catch(() => {
                updateUI();
            });
        }
        document.removeEventListener('click', firstInteration);
        document.removeEventListener('scroll', firstInteration);
    };
    document.addEventListener('click', firstInteration);
    document.addEventListener('scroll', firstInteration);
});
</script>

<script src="<?= $basePath ?? '' ?>assets/js/animations.js"></script>
</body>
</html>

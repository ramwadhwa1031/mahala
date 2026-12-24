<?php
$currentPage = 'contact';
$pageTitle = 'Contact Us — Mahla Hospitality';
$pageDesc = 'Get in touch with Mahla Hospitality for franchise opportunities, partnerships, or inquiries.';
require_once 'includes/header.php';
?>

<section class="inner-hero relative" style="background: linear-gradient(135deg, #0A1628 0%, #1B2A4A 35%, #10B981 100%);">
    <div class="inner-hero-shapes"><div class="shape-1"></div><div class="shape-2"></div><div class="shape-3"></div></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <nav class="flex items-center gap-2 text-sm mb-6 font-accent">
            <a href="index.php" class="text-gold hover:text-gold-300 transition-colors">Home</a>
            <i class="fas fa-chevron-right text-white/30 text-[10px]"></i>
            <span class="text-white/50">Contact</span>
        </nav>
        <h1 class="font-heading text-4xl sm:text-5xl lg:text-6xl font-bold text-white">Get in <span class="text-gradient-gold">Touch</span></h1>
        <p class="text-white/60 text-lg mt-4 max-w-xl">We'd love to hear from you. Reach out anytime.</p>
    </div>
</section>

<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-5 gap-12 lg:gap-16">
            <div class="lg:col-span-2 gsap-reveal-left">
                <div class="section-label font-accent text-xs font-semibold tracking-[4px] uppercase text-primary mb-3">Contact Details</div>
                <h2 class="font-heading text-3xl font-bold text-navy mb-8">Let's <span class="text-gradient">Connect</span></h2>
                <div class="space-y-5 mb-10">
                    <?php foreach ([
                        ['fas fa-map-marker-alt','Corporate Office','SCO 5-6, Old Kalka Highway, Gazipur, Zirakpur, Punjab','from-primary to-rose-500'],
                        ['fas fa-phone-alt','Call Us','<a href="tel:+917087977737" class="hover:text-primary transition-colors">+91 70879 77737</a><br><a href="tel:+917087977738" class="hover:text-primary transition-colors">+91 70879 77738</a>','from-emerald-400 to-emerald-600'],
                        ['fas fa-envelope','Email Us','<a href="mailto:info@mahlahospitality.com" class="hover:text-primary transition-colors">info@mahlahospitality.com</a>','from-amber-400 to-amber-600'],
                        ['fas fa-clock','Working Hours','Mon - Sun: 10:00 AM - 11:00 PM','from-royal to-blue-500'],
                    ] as $ci): ?>
                    <div class="flex gap-4 items-start group">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br <?= $ci[3] ?> flex items-center justify-center text-white flex-shrink-0 shadow-lg group-hover:scale-110 transition-all feature-icon"><i class="<?= $ci[0] ?>"></i></div>
                        <div><h6 class="font-accent font-semibold text-sm text-navy mb-1"><?= $ci[1] ?></h6><p class="text-gray-400 text-sm leading-relaxed"><?= $ci[2] ?></p></div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <h6 class="font-accent font-semibold text-sm text-navy mb-4">Follow Us</h6>
                <div class="flex gap-3">
                    <a href="#" class="w-10 h-10 rounded-lg bg-primary/5 hover:bg-primary flex items-center justify-center text-primary hover:text-white transition-all duration-300 hover:-translate-y-1"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="w-10 h-10 rounded-lg bg-royal-50 hover:bg-royal flex items-center justify-center text-royal hover:text-white transition-all duration-300 hover:-translate-y-1"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="w-10 h-10 rounded-lg bg-blue-50 hover:bg-blue-500 flex items-center justify-center text-blue-500 hover:text-white transition-all duration-300 hover:-translate-y-1"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="w-10 h-10 rounded-lg bg-emerald-50 hover:bg-[#25D366] flex items-center justify-center text-emerald hover:text-white transition-all duration-300 hover:-translate-y-1"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
            <div class="lg:col-span-3 gsap-reveal-right">
                <div class="bg-gradient-to-br from-gray-50/50 to-primary/5 rounded-2xl p-8 sm:p-10 border border-gray-100">
                    <h3 class="font-heading text-2xl font-bold text-navy mb-2">Send Us a Message</h3>
                    <p class="text-gray-400 text-sm mb-8">We'll get back to you within 24 hours.</p>
                    <form class="space-y-5">
                        <div class="grid sm:grid-cols-2 gap-5">
                            <div><label class="block font-accent text-xs font-semibold text-navy mb-2 uppercase tracking-wider">Full Name</label><input type="text" required class="w-full px-4 py-3.5 bg-white border border-gray-200 rounded-xl font-body text-sm focus:border-primary focus:ring-2 focus:ring-primary/10 outline-none transition-all" placeholder="John Doe"></div>
                            <div><label class="block font-accent text-xs font-semibold text-navy mb-2 uppercase tracking-wider">Phone</label><input type="tel" class="w-full px-4 py-3.5 bg-white border border-gray-200 rounded-xl font-body text-sm focus:border-primary focus:ring-2 focus:ring-primary/10 outline-none transition-all" placeholder="+91 98765 43210"></div>
                        </div>
                        <div><label class="block font-accent text-xs font-semibold text-navy mb-2 uppercase tracking-wider">Email</label><input type="email" required class="w-full px-4 py-3.5 bg-white border border-gray-200 rounded-xl font-body text-sm focus:border-primary focus:ring-2 focus:ring-primary/10 outline-none transition-all" placeholder="john@example.com"></div>
                        <div><label class="block font-accent text-xs font-semibold text-navy mb-2 uppercase tracking-wider">Subject</label>
                            <select class="w-full px-4 py-3.5 bg-white border border-gray-200 rounded-xl font-body text-sm text-gray-500 focus:border-primary outline-none transition-all">
                                <option>General Inquiry</option><option>Franchise Opportunity</option><option>Partnership</option><option>Career</option><option>Feedback</option>
                            </select>
                        </div>
                        <div><label class="block font-accent text-xs font-semibold text-navy mb-2 uppercase tracking-wider">Message</label><textarea rows="4" required class="w-full px-4 py-3.5 bg-white border border-gray-200 rounded-xl font-body text-sm focus:border-primary focus:ring-2 focus:ring-primary/10 outline-none transition-all resize-none" placeholder="How can we help?"></textarea></div>
                        <button type="submit" class="magnetic-btn w-full sm:w-auto px-10 py-4 bg-gradient-to-r from-primary via-primary-600 to-gold text-white font-accent font-bold text-sm tracking-wide rounded-full hover:shadow-xl hover:shadow-primary/25 transition-all duration-300 flex items-center justify-center gap-3"><i class="fas fa-paper-plane"></i> Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="gsap-reveal">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
        <div class="rounded-2xl overflow-hidden shadow-xl border border-gray-100" style="height: 400px;">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3430.3!2d76.81!3d30.64!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMzDCsDM4JzI0LjAiTiA3NsKwNDgnMzYuMCJF!5e0!3m2!1sen!2sin!4v1" width="100%" height="100%" style="border:0;" loading="lazy" title="Location"></iframe>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

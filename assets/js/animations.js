/**
 * Mahla Hospitality — Premium Animations v4
 * GSAP + ScrollTrigger + Popup + Cookie + Motion
 * PRODUCTION-SAFE: No scroll conflicts, no auto-refresh
 */
(function() {
    'use strict';

    // Wait for DOM ready
    document.addEventListener('DOMContentLoaded', init);

    function init() {
        // Ensure GSAP is available
        if (typeof gsap === 'undefined') {
            console.warn('GSAP not loaded');
            showAllContent();
            return;
        }

        try {
            gsap.registerPlugin(ScrollTrigger);
        } catch(e) {
            console.warn('ScrollTrigger registration failed:', e);
            showAllContent();
            return;
        }

        // ============ PRELOADER ============
        var preloader = document.getElementById('preloader');
        if (preloader) {
            document.body.style.overflow = 'hidden';
            var hidePreloader = function() {
                preloader.classList.add('loaded');
                document.body.style.overflow = '';
                document.body.style.overflowX = 'hidden'; // prevent horizontal scroll
            };
            // Hide after load event + delay, or failsafe after 3s
            window.addEventListener('load', function() { setTimeout(hidePreloader, 800); });
            setTimeout(hidePreloader, 3000);
        }

        // ============ NAV ============
        var nav = document.getElementById('mainNav');
        var isInnerPage = !!document.querySelector('.inner-hero');
        var isMobile = window.innerWidth < 1024;
        var updateNav = function() {
            if (nav) nav.classList.toggle('scrolled', isMobile || isInnerPage || window.scrollY > 60);
        };
        window.addEventListener('scroll', updateNav, { passive: true });
        updateNav();

        // Mobile toggle
        var mobileToggle = document.getElementById('mobileToggle');
        var mobileMenu = document.getElementById('mobileMenu');
        var menuOpen = false;
        if (mobileToggle && mobileMenu) {
            mobileToggle.addEventListener('click', function() {
                menuOpen = !menuOpen;
                mobileMenu.style.maxHeight = menuOpen ? mobileMenu.scrollHeight + 'px' : '0';
                var spans = mobileToggle.querySelectorAll('span');
                if (menuOpen) {
                    spans[0].style.transform = 'rotate(45deg) translate(4px, 4px)';
                    spans[1].style.opacity = '0';
                    spans[2].style.transform = 'rotate(-45deg) translate(4px, -4px)';
                    spans[2].style.width = '100%';
                } else {
                    spans[0].style.transform = '';
                    spans[1].style.opacity = '1';
                    spans[2].style.transform = '';
                    spans[2].style.width = '75%';
                }
            });
        }

        // ============ HERO SLIDER ============
        var slides = document.querySelectorAll('.hero-slide');
        var dots = document.querySelectorAll('.hero-dot');
        if (slides.length > 1) {
            var current = 0, interval;
            var show = function(i) {
                slides.forEach(function(s, idx) { s.classList.toggle('active', idx === i); });
                dots.forEach(function(d, idx) { d.classList.toggle('active', idx === i); });
                current = i;
            };
            var next = function() { show((current + 1) % slides.length); };
            var start = function() { interval = setInterval(next, 5500); };
            var stop = function() { clearInterval(interval); };
            show(0);
            start();
            dots.forEach(function(d, i) {
                d.addEventListener('click', function() { stop(); show(i); start(); });
            });
            // Parallax on hero backgrounds
            window.addEventListener('scroll', function() {
                if (window.scrollY < window.innerHeight) {
                    document.querySelectorAll('.hero-slide-bg').forEach(function(bg) {
                        bg.style.transform = 'scale(1.15) translateY(' + (window.scrollY * 0.25) + 'px)';
                    });
                }
            }, { passive: true });
        }

        // ============ GSAP REVEALS ============
        gsap.utils.toArray('.gsap-reveal').forEach(function(el) {
            gsap.to(el, {
                y: 0, opacity: 1, duration: 0.9, ease: 'power3.out',
                scrollTrigger: { trigger: el, start: 'top 90%', toggleActions: 'play none none none' },
                delay: el.dataset.delay ? parseFloat(el.dataset.delay) : 0
            });
        });

        gsap.utils.toArray('.gsap-reveal-left').forEach(function(el) {
            gsap.to(el, { x: 0, opacity: 1, duration: 1, ease: 'power3.out', scrollTrigger: { trigger: el, start: 'top 90%' } });
        });

        gsap.utils.toArray('.gsap-reveal-right').forEach(function(el) {
            gsap.to(el, { x: 0, opacity: 1, duration: 1, ease: 'power3.out', scrollTrigger: { trigger: el, start: 'top 90%' } });
        });

        gsap.utils.toArray('.gsap-reveal-scale').forEach(function(el) {
            gsap.to(el, { scale: 1, opacity: 1, duration: 0.8, ease: 'back.out(1.7)', scrollTrigger: { trigger: el, start: 'top 90%' } });
        });

        gsap.utils.toArray('.gsap-stagger').forEach(function(container) {
            var children = container.querySelectorAll('.gsap-child');
            if (children.length) {
                gsap.fromTo(children,
                    { y: 50, opacity: 0 },
                    { y: 0, opacity: 1, duration: 0.7, stagger: 0.12, ease: 'power3.out', scrollTrigger: { trigger: container, start: 'top 85%' } }
                );
            }
        });

        // Fallback: if GSAP animations don't fire in 5s, show content
        setTimeout(showAllContent, 5000);

        // ============ COUNTERS ============
        document.querySelectorAll('[data-counter]').forEach(function(el) {
            var target = parseInt(el.dataset.counter);
            var suffix = el.dataset.suffix || '';
            ScrollTrigger.create({
                trigger: el, start: 'top 90%',
                onEnter: function() {
                    gsap.to({ val: 0 }, {
                        val: target, duration: 2.5, ease: 'power2.out',
                        onUpdate: function() { el.textContent = Math.floor(this.targets()[0].val).toLocaleString() + suffix; }
                    });
                },
                once: true
            });
        });

        // ============ IMAGE REVEALS ============
        gsap.utils.toArray('.img-reveal').forEach(function(el) {
            ScrollTrigger.create({ trigger: el, start: 'top 85%', onEnter: function() { el.classList.add('revealed'); }, once: true });
        });

        // ============ 3D TILT (desktop only) ============
        if (!isMobile) {
            document.querySelectorAll('.card-3d').forEach(function(card) {
                card.addEventListener('mousemove', function(e) {
                    var r = card.getBoundingClientRect();
                    card.style.transform = 'perspective(800px) rotateY(' + ((e.clientX - r.left) / r.width - 0.5) * 8 + 'deg) rotateX(' + -((e.clientY - r.top) / r.height - 0.5) * 8 + 'deg) translateY(-12px)';
                });
                card.addEventListener('mouseleave', function() { card.style.transform = ''; });
            });
            document.querySelectorAll('.magnetic-btn').forEach(function(btn) {
                btn.addEventListener('mousemove', function(e) {
                    var r = btn.getBoundingClientRect();
                    btn.style.transform = 'translate(' + (e.clientX - r.left - r.width / 2) * 0.2 + 'px, ' + (e.clientY - r.top - r.height / 2) * 0.2 + 'px)';
                });
                btn.addEventListener('mouseleave', function() { btn.style.transform = ''; });
            });
        }

        // ============ SCROLL TO TOP ============
        var scrollBtn = document.getElementById('scrollTopBtn');
        window.addEventListener('scroll', function() {
            var show = window.scrollY > 500;
            if (scrollBtn) {
                scrollBtn.style.opacity = show ? '1' : '0';
                scrollBtn.style.visibility = show ? 'visible' : 'hidden';
                scrollBtn.style.transform = show ? 'translateY(0)' : 'translateY(16px)';
            }
        }, { passive: true });
        if (scrollBtn) {
            scrollBtn.addEventListener('click', function() { window.scrollTo({ top: 0, behavior: 'smooth' }); });
        }

        // ============ WHATSAPP ============
        var waToggle = document.getElementById('waToggle');
        var waNumbers = document.getElementById('waNumbers');
        var waOpen = false;
        if (waToggle) {
            waToggle.addEventListener('click', function() {
                waOpen = !waOpen;
                if (waNumbers) {
                    waNumbers.style.opacity = waOpen ? '1' : '0';
                    waNumbers.style.visibility = waOpen ? 'visible' : 'hidden';
                    waNumbers.style.transform = waOpen ? 'translateY(0)' : 'translateY(10px)';
                }
            });
        }
        document.addEventListener('click', function(e) {
            if (waOpen && !e.target.closest('#whatsappFloat')) {
                waOpen = false;
                if (waNumbers) {
                    waNumbers.style.opacity = '0';
                    waNumbers.style.visibility = 'hidden';
                    waNumbers.style.transform = 'translateY(10px)';
                }
            }
        });

        // ============ POPUP FORM ============
        var popup = document.getElementById('queryPopup');
        var popupCard = document.getElementById('popupCard');
        var popupClose = document.getElementById('popupClose');
        var popupOverlay = document.getElementById('popupOverlay');

        var showPopup = function() {
            if (!popup) return;
            popup.style.opacity = '1';
            popup.style.visibility = 'visible';
            if (popupCard) popupCard.style.transform = 'scale(1)';
        };
        var closePopup = function() {
            if (!popup) return;
            popup.style.opacity = '0';
            popup.style.visibility = 'hidden';
            if (popupCard) popupCard.style.transform = 'scale(0.9)';
            sessionStorage.setItem('popupShown', '1');
        };

        if (popup && !sessionStorage.getItem('popupShown')) {
            setTimeout(showPopup, 4000);
        }
        if (popupClose) popupClose.addEventListener('click', closePopup);
        if (popupOverlay) popupOverlay.addEventListener('click', closePopup);
        document.addEventListener('keydown', function(e) { if (e.key === 'Escape') closePopup(); });

        var popupForm = document.getElementById('popupForm');
        if (popupForm) {
            popupForm.addEventListener('submit', function(e) {
                e.preventDefault();
                alert('Thank you! Our team will contact you shortly.');
                closePopup();
            });
        }

        // ============ COOKIE CONSENT ============
        var cookieBar = document.getElementById('cookieConsent');
        if (cookieBar && !localStorage.getItem('cookieConsent')) {
            setTimeout(function() {
                cookieBar.style.transform = 'translateY(0)';
                cookieBar.style.opacity = '1';
            }, 2000);
        }
        var closeCookie = function(val) {
            if (cookieBar) {
                cookieBar.style.transform = 'translateY(100%)';
                cookieBar.style.opacity = '0';
            }
            localStorage.setItem('cookieConsent', val);
        };
        var cookieAccept = document.getElementById('cookieAccept');
        var cookieDecline = document.getElementById('cookieDecline');
        if (cookieAccept) cookieAccept.addEventListener('click', function() { closeCookie('accepted'); });
        if (cookieDecline) cookieDecline.addEventListener('click', function() { closeCookie('declined'); });

        // ============ ANCHOR SCROLL ============
        document.querySelectorAll('a[href^="#"]').forEach(function(a) {
            a.addEventListener('click', function(e) {
                var target = this.getAttribute('href');
                if (target === '#' || target.length <= 1) return;
                var el = document.querySelector(target);
                if (el) {
                    e.preventDefault();
                    window.scrollTo({ top: el.offsetTop - 80, behavior: 'smooth' });
                }
            });
        });

        // ============ HERO TEXT ANIMATION ============
        if (document.querySelector('.hero-badge-anim')) {
            var heroTl = gsap.timeline({ delay: 1.5 });
            heroTl
                .fromTo('.hero-badge-anim', { y: 30, opacity: 0 }, { y: 0, opacity: 1, duration: 0.6 })
                .fromTo('.hero-title-anim', { y: 60, opacity: 0, clipPath: 'inset(100% 0 0 0)' }, { y: 0, opacity: 1, clipPath: 'inset(0% 0 0 0)', duration: 1, ease: 'power4.out' }, '-=0.2')
                .fromTo('.hero-subtitle-anim', { y: 30, opacity: 0 }, { y: 0, opacity: 1, duration: 0.7 }, '-=0.5')
                .fromTo('.hero-btn-anim', { y: 20, opacity: 0 }, { y: 0, opacity: 1, duration: 0.5, stagger: 0.15 }, '-=0.3')
                .fromTo('.hero-scroll-anim', { opacity: 0 }, { opacity: 1, duration: 0.5 }, '-=0.2');
        }

        // ============ TOP MARQUEE (text strip) ============
        // Only duplicate the small text marquee, NOT brand marquees
        document.querySelectorAll('.marquee-track').forEach(function(track) {
            // Safety: only clone if it's the small text marquee (not brand rows)
            if (!track.classList.contains('brand-marquee-ltr') && !track.classList.contains('brand-marquee-rtl')) {
                track.innerHTML += track.innerHTML;
            }
        });

        // ============ BRAND MARQUEE (separate CSS animation) ============
        // The brand marquee tracks already have enough items via PHP loops.
        // We just duplicate once for seamless loop.
        document.querySelectorAll('.brand-marquee-track').forEach(function(track) {
            track.innerHTML += track.innerHTML;
        });

        // ============ PARALLAX ============
        gsap.utils.toArray('.parallax-bg').forEach(function(el) {
            gsap.to(el, {
                yPercent: -15, ease: 'none',
                scrollTrigger: { trigger: el.parentElement, start: 'top bottom', end: 'bottom top', scrub: 1 }
            });
        });
    }

    // Show all hidden content (fallback)
    function showAllContent() {
        document.querySelectorAll('.gsap-reveal, .gsap-reveal-left, .gsap-reveal-right, .gsap-reveal-scale').forEach(function(el) {
            var style = window.getComputedStyle(el);
            if (parseFloat(style.opacity) < 0.1) {
                el.style.opacity = '1';
                el.style.transform = 'none';
            }
        });
    }
})();

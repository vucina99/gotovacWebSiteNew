(function () {
    "use strict";

    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* --------------------------------------------
       Header shadow + back-to-top button
    ---------------------------------------------*/
    function bindScroll() {
        if (window.__scrollBound) return;
        window.__scrollBound = true;

        var header = document.getElementById('siteHeader');
        var backTop = document.querySelector('.back-to-top');
        var ticking = false;

        function update() {
            var y = window.pageYOffset || document.documentElement.scrollTop;
            if (header) header.classList.toggle('is-scrolled', y > 10);
            if (backTop) backTop.classList.toggle('is-visible', y > 600);
            ticking = false;
        }

        window.addEventListener('scroll', function () {
            if (!ticking) {
                window.requestAnimationFrame(update);
                ticking = true;
            }
        }, { passive: true });
        update();

        if (backTop) {
            backTop.addEventListener('click', function (e) {
                e.preventDefault();
                window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
            });
        }
    }

    /* --------------------------------------------
       Close the mobile menu after a link is chosen
    ---------------------------------------------*/
    function bindOffcanvasClose() {
        if (window.__offcanvasBound) return;
        window.__offcanvasBound = true;

        document.addEventListener('click', function (e) {
            var link = e.target.closest && e.target.closest('#offcanvasNavbar a');
            if (!link) return;
            var el = document.getElementById('offcanvasNavbar');
            if (window.bootstrap && el) {
                var inst = window.bootstrap.Offcanvas.getInstance(el);
                if (inst) inst.hide();
            }
        });
    }

    /* --------------------------------------------
       Reveal on scroll (replaces WOW.js).
       Content is visible by default; only elements that start
       below the fold are hidden and then revealed.
    ---------------------------------------------*/
    var revealObserver = null;

    function initReveal() {
        var nodes = document.querySelectorAll('.wow:not([data-reveal]), .reveal:not([data-reveal])');
        if (!nodes.length) return;

        if (reduceMotion || !('IntersectionObserver' in window)) {
            nodes.forEach(function (el) { el.setAttribute('data-reveal', 'done'); });
            return;
        }

        if (!revealObserver) {
            revealObserver = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.setAttribute('data-reveal', 'done');
                        revealObserver.unobserve(entry.target);
                    }
                });
            }, { rootMargin: '0px 0px -8% 0px', threshold: 0.05 });
        }

        var vh = window.innerHeight || document.documentElement.clientHeight;
        nodes.forEach(function (el) {
            var r = el.getBoundingClientRect();
            if (r.top < vh && r.bottom > 0) {
                el.setAttribute('data-reveal', 'done');
            } else {
                el.setAttribute('data-reveal', 'pending');
                revealObserver.observe(el);
            }
        });
    }

    /* --------------------------------------------
       Counters (replaces waypoints + counterup)
    ---------------------------------------------*/
    function formatNumber(n) {
        var lang = document.documentElement.lang === 'en' ? 'en-US' : 'sr-RS';
        try { return new Intl.NumberFormat(lang).format(n); } catch (e) { return String(n); }
    }

    function animateCounter(el) {
        var target = parseInt(el.getAttribute('data-count'), 10);
        if (isNaN(target)) return;
        if (reduceMotion) { el.textContent = formatNumber(target); return; }

        var duration = 1600;
        var start = null;

        function step(ts) {
            if (!start) start = ts;
            var p = Math.min((ts - start) / duration, 1);
            var eased = 1 - Math.pow(1 - p, 3);
            el.textContent = formatNumber(Math.round(target * eased));
            if (p < 1) window.requestAnimationFrame(step);
        }
        window.requestAnimationFrame(step);
    }

    function initCounters() {
        var nodes = document.querySelectorAll('[data-count]:not([data-counted])');
        if (!nodes.length) return;

        nodes.forEach(function (el) { el.setAttribute('data-counted', '1'); });

        if (!('IntersectionObserver' in window)) return;

        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.6 });

        nodes.forEach(function (el) { io.observe(el); });
    }

    /* --------------------------------------------
       Owl carousels (jQuery plugin)
    ---------------------------------------------*/
    function initCarousels() {
        var $ = window.jQuery;
        if (!($ && $.fn && typeof $.fn.owlCarousel === 'function')) return;

        function safeInit(sel, opts) {
            $(sel).each(function () {
                var $el = $(this);
                if ($el.hasClass('owl-loaded')) return;
                $el.owlCarousel(opts);
                if (!opts.autoplay) return;
                /* Owl 2.2.1 drops its autoplay timer when it fires during a hover, touch or hidden tab,
                   and play() does not re-arm it while still "rotating"; restart it explicitly */
                var restart = function () {
                    $el.trigger('stop.owl.autoplay').trigger('play.owl.autoplay');
                };
                $el.on('mouseleave touchend touchcancel', restart);
                document.addEventListener('visibilitychange', function () {
                    if (document.hidden) return;
                    /* keep the hover pause if the pointer is still over the carousel */
                    if (window.matchMedia('(hover: hover)').matches && $el.is(':hover')) return;
                    restart();
                });
            });
        }

        safeInit('.testimonial-carousel', {
            autoplay: !reduceMotion,
            autoplayTimeout: 6000,
            autoplayHoverPause: !reduceMotion,
            smartSpeed: 900,
            dots: true,
            loop: true,
            margin: 24,
            responsive: {
                0: { items: 1 },
                768: { items: 2 },
                1200: { items: 3 }
            }
        });

        safeInit('.vendor-carousel', {
            loop: true,
            margin: 40,
            dots: false,
            autoplay: !reduceMotion,
            autoplayHoverPause: !reduceMotion,
            smartSpeed: 900,
            responsive: {
                0: { items: 2 },
                576: { items: 3 },
                768: { items: 5 },
                1200: { items: 7 }
            }
        });
    }

    /* --------------------------------------------
       Latin maxims gallery. The progress ring of the active
       coin is a CSS animation; its end advances the slide,
       so pausing the animation pauses autoplay.
    ---------------------------------------------*/
    function initMaxims() {
        document.querySelectorAll('[data-maxims]:not([data-ready])').forEach(function (root) {
            root.setAttribute('data-ready', '1');

            var slides = root.querySelectorAll('.maxim-slide');
            var arts = root.querySelectorAll('.maxims-art');
            var backs = root.querySelectorAll('.maxims-backdrop img');
            var coins = root.querySelectorAll('.maxims-coin');
            var stage = root.querySelector('.maxims-stage');
            var toggle = root.querySelector('.maxims-toggle');
            var count = slides.length;
            var current = 0;
            var stopped = reduceMotion;
            var hover = false, focus = false, offscreen = false;

            if (count < 2) return;
            /* with reduced motion there is no autoplay at all, so no Play button either */
            if (reduceMotion) root.classList.add('is-static');

            function restartProgress() {
                var ring = coins[current] && coins[current].querySelector('circle');
                if (!ring) return;
                ring.style.animation = 'none';
                void ring.getBoundingClientRect();
                ring.style.animation = '';
            }

            function sync() {
                root.classList.toggle('is-playing', !stopped);
                root.classList.toggle('is-held', hover || focus || offscreen);
                if (toggle) toggle.setAttribute('aria-pressed', stopped ? 'true' : 'false');
                /* announce slide changes while the visitor is in control */
                if (stage) stage.setAttribute('aria-live', stopped || focus ? 'polite' : 'off');
            }

            /* inactive artworks wait in data-src; fetch one step ahead so none rises in half-loaded */
            function warm(index) {
                var img = arts[(index + count) % count];
                if (img && img.getAttribute('data-src')) {
                    img.src = img.getAttribute('data-src');
                    img.removeAttribute('data-src');
                }
            }

            function show(index) {
                var previous = current;
                current = (index + count) % count;
                if (current === previous) return;
                slides.forEach(function (slide, i) {
                    var on = i === current;
                    slide.classList.toggle('is-active', on);
                    if (on) slide.removeAttribute('aria-hidden'); else slide.setAttribute('aria-hidden', 'true');
                });
                arts.forEach(function (img, i) {
                    img.classList.toggle('is-active', i === current);
                    img.classList.toggle('is-leaving', i === previous);
                });
                backs.forEach(function (img, i) { img.classList.toggle('is-active', i === current); });
                coins.forEach(function (coin, i) {
                    var on = i === current;
                    coin.classList.toggle('is-active', on);
                    if (on) coin.setAttribute('aria-current', 'true'); else coin.removeAttribute('aria-current');
                });
                warm(current);
                warm(current + 1);
            }

            root.addEventListener('animationend', function (e) {
                if (e.animationName !== 'maximProgress' || stopped) return;
                if (!coins[current] || !coins[current].contains(e.target)) return;
                show(current + 1);
            });

            root.addEventListener('click', function (e) {
                var coin = e.target.closest('.maxims-coin');
                var arrow = e.target.closest('[data-dir]');
                if (coin) show(parseInt(coin.getAttribute('data-go'), 10) || 0);
                else if (arrow) show(current + parseInt(arrow.getAttribute('data-dir'), 10));
                else if (e.target.closest('.maxims-toggle')) {
                    stopped = !stopped;
                    /* an explicit Play must not stay frozen by the hover/focus hold of the button itself */
                    if (!stopped) { hover = false; focus = false; }
                    sync();
                    restartProgress();
                }
            });

            root.addEventListener('keydown', function (e) {
                if (e.key === 'ArrowLeft') show(current - 1);
                else if (e.key === 'ArrowRight') show(current + 1);
            });

            root.addEventListener('mouseenter', function () { hover = true; sync(); });
            root.addEventListener('mouseleave', function () { hover = false; sync(); });
            root.addEventListener('focusin', function (e) {
                focus = true;
                /* keyboard users take control: rotation stays off until they press Play */
                var t = e.target;
                if (t && t.matches && t.matches(':focus-visible') && !t.closest('.maxims-toggle')) stopped = true;
                sync();
            });
            root.addEventListener('focusout', function (e) {
                if (!root.contains(e.relatedTarget)) { focus = false; sync(); }
            });

            var touchX = null, touchY = null;
            root.addEventListener('touchstart', function (e) {
                touchX = e.touches[0].clientX;
                touchY = e.touches[0].clientY;
            }, { passive: true });
            root.addEventListener('touchcancel', function () { touchX = null; }, { passive: true });
            root.addEventListener('touchend', function (e) {
                if (touchX === null) return;
                var dx = e.changedTouches[0].clientX - touchX;
                var dy = e.changedTouches[0].clientY - touchY;
                touchX = null;
                if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy) * 1.5) show(current + (dx < 0 ? 1 : -1));
            }, { passive: true });

            if ('IntersectionObserver' in window) {
                new IntersectionObserver(function (entries) {
                    offscreen = entries[0].intersectionRatio < 0.25;
                    if (!offscreen) { warm(current); warm(current + 1); }
                    sync();
                }, { threshold: [0, 0.25] }).observe(root);
            }

            root.classList.add('is-ready');
            sync();
            restartProgress();
        });
    }

    /* --------------------------------------------
       GLightbox (loaded only on the gallery page)
    ---------------------------------------------*/
    function initGLightbox() {
        if (typeof window.GLightbox !== 'function') return;
        var total = document.querySelectorAll('.glightbox').length;
        if (!total || (window.__glb && window.__glb.__count === total)) return;
        if (window.__glb && typeof window.__glb.destroy === 'function') {
            try { window.__glb.destroy(); } catch (_) {}
        }
        window.__glb = window.GLightbox({ selector: '.glightbox', touchNavigation: true, loop: true });
        window.__glb.__count = total;
    }

    /* --------------------------------------------
       reCAPTCHA is loaded only when a form approaches the viewport
    ---------------------------------------------*/
    function initLazyRecaptcha() {
        var widgets = document.querySelectorAll('.g-recaptcha');
        if (!widgets.length || window.__recaptchaRequested) return;

        function load() {
            if (window.__recaptchaRequested) return;
            window.__recaptchaRequested = true;
            var s = document.createElement('script');
            var lang = document.documentElement.lang === 'en' ? 'en' : 'hr';
            s.src = 'https://www.google.com/recaptcha/api.js?hl=' + lang;
            s.async = true;
            s.defer = true;
            document.head.appendChild(s);
        }

        if (!('IntersectionObserver' in window)) { load(); return; }

        var io = new IntersectionObserver(function (entries) {
            if (entries.some(function (e) { return e.isIntersecting; })) {
                load();
                io.disconnect();
            }
        }, { rootMargin: '600px 0px' });
        widgets.forEach(function (w) {
            io.observe(w);
            var form = w.closest('form');
            if (form) form.addEventListener('focusin', load, { once: true });
        });
    }

    /* --------------------------------------------
       Public init (safe to call multiple times)
    ---------------------------------------------*/
    window.templateInit = function () {
        bindScroll();
        bindOffcanvasClose();
        initReveal();
        initCounters();
        initCarousels();
        initMaxims();
        initGLightbox();
        initLazyRecaptcha();
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', window.templateInit);
    } else {
        window.templateInit();
    }
})();

/**
 * Flowly Hero Block – hero-block.js
 *
 * Pure translateY slot-machine animation.
 * The wrap dimensions come from the hidden .flowly-hero-sizer span in HTML,
 * so no JS measurement is needed. JS only toggles transforms.
 */
(function () {
    'use strict';

    var INTERVAL = 2500; // ms between slides

    function initHeroGradientAnimation() {
        var wrapper = document.querySelector('.flowly-hero-features-wrapper');
        if (!wrapper) return;

        // Fallback: if IntersectionObserver is not supported, run immediately.
        if (!('IntersectionObserver' in window)) {
            wrapper.classList.add('is-animated');
            return;
        }

        var hasAnimated = false;
        var observer = new IntersectionObserver(function (entries, obs) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting && !hasAnimated) {
                    hasAnimated = true;
                    wrapper.classList.add('is-animated');
                    obs.unobserve(wrapper);
                }
            });
        }, {
            threshold: 0.3
        });

        observer.observe(wrapper);
    }

    function initHeroSlider() {
        var wrappers = document.querySelectorAll('.flowly-hero-slide-wrap');

        wrappers.forEach(function (wrap) {
            var slides = Array.from(wrap.querySelectorAll('.flowly-hero-slide'));
            if (slides.length < 2) return;

            var current = 0;

            // Show first slide instantly (bypass transition for initial state).
            function init() {
                slides.forEach(function (slide) {
                    slide.style.transition = 'none';
                    slide.style.transform = 'translateY(110%)';
                    slide.style.opacity = '0';
                    slide.setAttribute('aria-hidden', 'true');
                });

                slides[0].style.transform = 'translateY(0)';
                slides[0].style.opacity = '1';
                slides[0].setAttribute('aria-hidden', 'false');

                // Re-enable transitions after two frames so the initial jump isn't animated.
                requestAnimationFrame(function () {
                    requestAnimationFrame(function () {
                        slides.forEach(function (slide) {
                            slide.style.transition = '';
                        });
                    });
                });
            }

            function next() {
                var prev = current;
                current = (current + 1) % slides.length;

                // ① Outgoing: slide upward out.
                slides[prev].style.transform = 'translateY(-110%)';
                slides[prev].style.opacity = '0';
                slides[prev].setAttribute('aria-hidden', 'true');

                // ② Incoming: position below, then slide up immediately.
                //    Force a style recalc between the two steps so the browser
                //    registers the starting position before animating.
                slides[current].style.transition = 'none';
                slides[current].style.transform = 'translateY(110%)';
                slides[current].style.opacity = '0';

                // Read offsetHeight to flush the style recalc (reflow).
                void slides[current].offsetHeight;

                slides[current].style.transition = '';
                slides[current].style.transform = 'translateY(0)';
                slides[current].style.opacity = '1';
                slides[current].setAttribute('aria-hidden', 'false');

                // ③ After outgoing transition ends, park it below (ready for next cycle).
                (function (el) {
                    el.addEventListener('transitionend', function handler(e) {
                        if (e.propertyName !== 'transform') return;
                        el.style.transition = 'none';
                        el.style.transform = 'translateY(110%)';
                        // Flush, then re-enable transitions.
                        void el.offsetHeight;
                        el.style.transition = '';
                        el.removeEventListener('transitionend', handler);
                    });
                })(slides[prev]);
            }

            init();
            setInterval(next, INTERVAL);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            initHeroSlider();
            initHeroGradientAnimation();
        });
    } else {
        initHeroSlider();
        initHeroGradientAnimation();
    }
})();

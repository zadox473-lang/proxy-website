document.addEventListener("DOMContentLoaded", () => {
    // Mobile Navigation
    const menuToggle = document.getElementById("menuToggle");
    const navLinks = document.getElementById("navLinks");

    if (menuToggle && navLinks) {
        menuToggle.addEventListener("click", () => {
            const isOpen = navLinks.classList.toggle("open");

            menuToggle.setAttribute("aria-expanded", String(isOpen));
            menuToggle.setAttribute(
                "aria-label",
                isOpen ? "Close navigation menu" : "Open navigation menu"
            );
        });

        // Close menu after clicking a navigation link
        navLinks.querySelectorAll("a").forEach((link) => {
            link.addEventListener("click", () => {
                navLinks.classList.remove("open");
                menuToggle.setAttribute("aria-expanded", "false");
                menuToggle.setAttribute("aria-label", "Open navigation menu");
            });
        });

        // Close menu when clicking outside
        document.addEventListener("click", (event) => {
            if (
                !menuToggle.contains(event.target) &&
                !navLinks.contains(event.target)
            ) {
                navLinks.classList.remove("open");
                menuToggle.setAttribute("aria-expanded", "false");
                menuToggle.setAttribute("aria-label", "Open navigation menu");
            }
        });
    }

    // Smooth scrolling for internal section links
    document.querySelectorAll('a[href*="#"]').forEach((link) => {
        link.addEventListener("click", (event) => {
            const url = new URL(link.href, window.location.href);

            if (
                url.pathname === window.location.pathname &&
                url.hash
            ) {
                const target = document.querySelector(url.hash);

                if (target) {
                    event.preventDefault();
                    target.scrollIntoView({
                        behavior: "smooth",
                        block: "start"
                    });
                }
            }
        });
    });
});

/* ==========================================
   PROXY — FLOATING FIRE PARTICLES
========================================== */

(() => {
    const hero = document.querySelector('.px-hero, .hero');

    if (!hero || hero.querySelector('.proxy-particles')) return;

    const container = document.createElement('div');
    container.className = 'proxy-particles';
    container.setAttribute('aria-hidden', 'true');
    hero.prepend(container);

    const particleCount = window.innerWidth < 600 ? 18 : 38;

    for (let i = 0; i < particleCount; i++) {
        const particle = document.createElement('span');

        particle.className = 'proxy-ember';

        const size = Math.random() * 3 + 1;
        const duration = Math.random() * 9 + 7;
        const delay = Math.random() * -15;

        particle.style.left = Math.random() * 100 + '%';
        particle.style.bottom = Math.random() * 100 + '%';
        particle.style.width = size + 'px';
        particle.style.height = size + 'px';
        particle.style.animationDuration = duration + 's';
        particle.style.animationDelay = delay + 's';

        container.appendChild(particle);
    }
})();

/* ==========================================
   PROXY — PREMIUM INTERACTIONS
========================================== */

(() => {
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // 1. Reveal on scroll
    const revealEls = document.querySelectorAll('.reveal');
    if (revealEls.length) {
        if ('IntersectionObserver' in window && !reduce) {
            const io = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('in');
                        io.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

            revealEls.forEach((el, i) => {
                el.style.transitionDelay = (i % 4) * 70 + 'ms';
                io.observe(el);
            });
        } else {
            revealEls.forEach((el) => el.classList.add('in'));
        }
    }

    // 2. Cursor-follow glow on cards
    const glowSel = '[data-glow], .px-card, .px-panel, .about-service-card, .approach-item, ' +
        '.platform-card, .process-card, .process-item, .payment-card, .product-card';
    document.querySelectorAll(glowSel).forEach((card) => {
        card.addEventListener('pointermove', (e) => {
            const r = card.getBoundingClientRect();
            card.style.setProperty('--mx', (e.clientX - r.left) + 'px');
            card.style.setProperty('--my', (e.clientY - r.top) + 'px');
        });
        card.addEventListener('pointerleave', () => {
            card.style.removeProperty('--mx');
            card.style.removeProperty('--my');
        });
    });

    // 3. Testimonial slider (arrows hide automatically if only one quote)
    const wrap = document.getElementById('quoteWrap');
    if (wrap) {
        const quotes = wrap.querySelectorAll('.px-quote');
        let index = 0;

        if (quotes.length < 2) {
            wrap.classList.add('single');
        } else {
            const show = (n) => {
                index = (n + quotes.length) % quotes.length;
                quotes.forEach((q, i) => q.classList.toggle('is-active', i === index));
            };
            wrap.querySelectorAll('.px-q-nav').forEach((btn) => {
                btn.addEventListener('click', () => show(index + Number(btn.dataset.dir)));
            });
            if (!reduce) setInterval(() => show(index + 1), 7000);
        }
    }
})();

/* Keep the active nav link visible in the scrollable mobile nav */
(() => {
    const active = document.querySelector('.nav-pill > a.active, .nav-drop.is-active');
    const pill = document.querySelector('.nav-pill');
    if (active && pill && pill.scrollWidth > pill.clientWidth) {
        pill.scrollLeft = active.offsetLeft - 16;
    }
})();

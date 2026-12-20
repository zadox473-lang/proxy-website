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
    const pill = document.querySelector('.nav-pill');
    const active = document.querySelector('.nav-pill > a.active');
    if (!pill || !active || pill.scrollWidth <= pill.clientWidth) return;
    const p = pill.getBoundingClientRect();
    const a = active.getBoundingClientRect();
    if (a.left < p.left || a.right > p.right) {
        pill.scrollLeft += a.left - p.left - 12;
    }
})();

/* ==========================================
   HERO — icons orbit around the hooded person
   (front half passes in front, back half behind)
========================================== */
(() => {
    const orbit = document.querySelector('.px-orbit3d');
    if (!orbit) return;

    const sats = Array.from(orbit.querySelectorAll('.px-s3'));
    const n = sats.length;
    if (!n) return;

    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const CX = 50, CY = 56;        // centre of the orbit (% of the art box)
    const RX = 46, RY = 15;        // horizontal / vertical radius
    const TILT = -8 * Math.PI / 180;
    const SPEED = (Math.PI * 2) / 30000; // one full turn every 30s

    let t = 0;
    let last = performance.now();
    let visible = true;

    const place = () => {
        const cosT = Math.cos(TILT), sinT = Math.sin(TILT);

        sats.forEach((el, i) => {
            const a = t + (i * Math.PI * 2) / n;
            const px = RX * Math.cos(a);
            const py = RY * Math.sin(a);          // py > 0 => front side

            const x = CX + px * cosT - py * sinT;
            const y = CY + px * sinT + py * cosT;
            const depth = (Math.sin(a) + 1) / 2;  // 0 = back, 1 = front

            el.style.left = x + '%';
            el.style.top = y + '%';
            el.style.transform = 'translate(-50%, -50%) scale(' + (0.72 + 0.38 * depth).toFixed(3) + ')';
            el.style.opacity = (0.55 + 0.45 * depth).toFixed(3);
            el.style.zIndex = Math.sin(a) > 0 ? 4 : 2;
        });
    };

    place();
    if (reduce) return;

    if ('IntersectionObserver' in window) {
        new IntersectionObserver((entries) => {
            visible = entries[0].isIntersecting;
        }).observe(orbit);
    }

    const tick = (now) => {
        const dt = now - last;
        last = now;
        if (visible) {
            t += dt * SPEED;
            place();
        }
        requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
})();

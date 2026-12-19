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
    const hero = document.querySelector('.hero');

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

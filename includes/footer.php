<?php require_once __DIR__ . '/icons.php'; ?>
<footer class="site-footer">
    <div class="container">

        <div class="footer-pill">
            <a href="/index.php" class="logo" aria-label="PROXY home">
                <svg class="logo-mark" viewBox="0 0 48 48" aria-hidden="true">
                    <defs>
                        <linearGradient id="lg2" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0" stop-color="#ff5a73"/>
                            <stop offset="1" stop-color="#d4002a"/>
                        </linearGradient>
                    </defs>
                    <path d="M8 40 14 8h17c7 0 11 4 10 10-.8 5-4.500 8-9.500 8.500L40 40h-9.500l-7-13H18l-2.500 13z"
                          fill="url(#lg2)"/>
                    <path d="M19 15h10c3 0 4.500 1.500 4.200 3.800-.4 2.300-2 3.400-4.700 3.400H18z" fill="#080204"/>
                </svg>
                <span class="logo-text">
                    <b>PROXY<span>.</span></b>
                    <small>Digital Services Hub</small>
                </span>
            </a>

            <nav class="footer-links" aria-label="Footer navigation">
                <a href="/index.php">Home</a>
                <a href="/index.php#services">Services</a>
                <a href="/about.php">About</a>
                <a href="/products.php">Products</a>
                <a href="/payments.php">Payments</a>
                <a href="/contact.php">Contact</a>
            </nav>

            <div class="footer-social">
                <a href="https://t.me/revulet" target="_blank" rel="noopener noreferrer"
                   aria-label="PROXY on Telegram">
                    <?= proxy_icon('telegram', 'ico') ?>
                </a>
            </div>
        </div>

        <div class="footer-bar">
            <span>&copy; <?= date('Y') ?> PROXY. All rights reserved.</span>

            <span class="footer-note">
                <?= proxy_icon('lock', 'ico') ?> Secure
                <i></i>
                <?= proxy_icon('globe', 'ico') ?> Global
            </span>

            <a href="https://t.me/revulet" target="_blank" rel="noopener noreferrer" class="footer-contact">
                <?= proxy_icon('send', 'ico') ?> Contact: @revulet
            </a>
        </div>

        <p class="footer-disclaimer">
            All services are subject to applicable platform policies.
        </p>

    </div>
</footer>

<script src="/assets/js/main.js?v=20261219" defer></script>

</body>
</html>

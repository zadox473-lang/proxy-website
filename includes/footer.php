<?php require_once __DIR__ . '/icons.php'; ?>
<footer class="site-footer px-foot">
    <div class="container">

        <div class="px-foot-grid">

            <!-- Brand -->
            <div class="px-foot-brand">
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

                <p>
                    Professional digital solutions, social media assistance
                    and custom development services for clients worldwide.
                </p>

                <a href="https://t.me/revulet" target="_blank" rel="noopener noreferrer"
                   class="px-btn px-btn-red px-btn-sm">
                    <?= proxy_icon('send', 'ico') ?> Chat on Telegram
                </a>
            </div>

            <!-- Quick links -->
            <nav class="px-foot-col" aria-label="Quick links">
                <h4>Quick Links</h4>
                <a href="/index.php">Home</a>
                <a href="/about.php">About Us</a>
                <a href="/products.php">Products</a>
                <a href="/payments.php">Payment Methods</a>
                <a href="/contact.php">Contact</a>
            </nav>

            <!-- Services -->
            <nav class="px-foot-col" aria-label="Services">
                <h4>Our Services</h4>
                <a href="/services/verification.php">Verification Support</a>
                <a href="/services/recovery.php">Account Recovery</a>
                <a href="/services/removal.php">Removal Assistance</a>
                <a href="/services/development.php">Development Solutions</a>
            </nav>

            <!-- Contact -->
            <div class="px-foot-col px-foot-contact">
                <h4>Get in Touch</h4>

                <a href="https://t.me/revulet" target="_blank" rel="noopener noreferrer" class="px-foot-item">
                    <span><?= proxy_icon('telegram', 'ico') ?></span>
                    <div><b>@revulet</b><small>Official Telegram</small></div>
                </a>

                <div class="px-foot-item">
                    <span><?= proxy_icon('clock', 'ico') ?></span>
                    <div><b>0–72 Hours</b><small>Fast turnaround</small></div>
                </div>

                <div class="px-foot-item">
                    <span><?= proxy_icon('globe', 'ico') ?></span>
                    <div><b>Worldwide</b><small>Global availability</small></div>
                </div>
            </div>

        </div>

        <div class="px-foot-bottom">
            <p>&copy; <?= date('Y') ?> PROXY. All rights reserved.</p>

            <p class="px-foot-note">
                <?= proxy_icon('lock', 'ico') ?> Secure
                <i></i>
                <?= proxy_icon('globe', 'ico') ?> Global
            </p>

            <a href="#home" class="px-totop" aria-label="Back to top"
               onclick="window.scrollTo({top:0,behavior:'smooth'});return false;">
                <?= proxy_icon('chevron', 'ico') ?>
            </a>
        </div>

        <p class="px-foot-disclaimer">
            All services are subject to applicable platform policies.
            Always verify payment details through our official Telegram account @revulet.
        </p>

    </div>
</footer>

<script src="/assets/js/main.js?v=20261219" defer></script>

</body>
</html>

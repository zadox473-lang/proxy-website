<?php
$page_title = "PROXY | Social Media Solutions";
include __DIR__ . '/includes/header.php';
?>

<main class="px-home">

<!-- =====================  HERO  ===================== -->
<section class="px-hero" id="home">
    <div class="px-hero-glow" aria-hidden="true"></div>

    <div class="container px-hero-grid">

        <div class="px-hero-copy">
            <span class="px-pill reveal">
                <i></i> Professional <b>•</b> Secure <b>•</b> Reliable
            </span>

            <h1 class="px-brand reveal" aria-label="PROXY">
                <span>PR</span><span class="red">OX</span><span>Y</span>
            </h1>

            <p class="px-hero-title reveal">
                Your Trusted Hub for<br>
                <em>Social Media</em> Solutions.
            </p>

            <p class="px-hero-text reveal">
                From account assistance to specialized services,
                we focus on reliability, professionalism, and results.
            </p>

            <div class="px-actions reveal">
                <a href="https://t.me/revulet" target="_blank" rel="noopener noreferrer"
                   class="px-btn px-btn-red">
                    <?= proxy_icon('send', 'ico') ?> Contact on Telegram <?= proxy_icon('arrow', 'ico') ?>
                </a>
                <a href="#services" class="px-btn px-btn-ghost">
                    <?= proxy_icon('grid', 'ico') ?> Explore Services <?= proxy_icon('arrow', 'ico') ?>
                </a>
            </div>

            <div class="px-stats reveal">
                <div class="px-stat">
                    <span class="px-stat-ico"><?= proxy_icon('bolt', 'ico') ?></span>
                    <div><strong>100K+</strong><small>Transactions</small></div>
                </div>
                <div class="px-stat">
                    <span class="px-stat-ico"><?= proxy_icon('verify', 'ico') ?></span>
                    <div><strong>Trusted</strong><small>Worldwide</small></div>
                </div>
                <div class="px-stat">
                    <span class="px-stat-ico"><?= proxy_icon('clock', 'ico') ?></span>
                    <div><strong>0–72h</strong><small>Fast Service</small></div>
                </div>
            </div>
        </div>

        <!-- Hero artwork: globe + shield + orbiting platforms -->
        <div class="px-art reveal" aria-hidden="true">
            <div class="px-art-aura"></div>

            <svg class="px-globe" viewBox="0 0 400 400">
                <defs>
                    <radialGradient id="gbFill" cx="35%" cy="30%" r="75%">
                        <stop offset="0" stop-color="#ff4d68" stop-opacity=".35"/>
                        <stop offset=".55" stop-color="#7a0016" stop-opacity=".25"/>
                        <stop offset="1" stop-color="#1a0006" stop-opacity=".1"/>
                    </radialGradient>
                </defs>
                <circle cx="200" cy="200" r="190" fill="url(#gbFill)" stroke="#ff2a4a" stroke-opacity=".55" stroke-width="1.5"/>
                <g fill="none" stroke="#ff3355" stroke-opacity=".35" stroke-width="1">
                    <ellipse cx="200" cy="200" rx="190" ry="60"/>
                    <ellipse cx="200" cy="200" rx="190" ry="120"/>
                    <ellipse cx="200" cy="200" rx="60" ry="190"/>
                    <ellipse cx="200" cy="200" rx="120" ry="190"/>
                    <line x1="200" y1="10" x2="200" y2="390"/>
                    <line x1="10" y1="200" x2="390" y2="200"/>
                </g>
                <g fill="#ff4d68">
                    <circle cx="120" cy="120" r="2.500"/><circle cx="290" cy="150" r="2.500"/>
                    <circle cx="260" cy="290" r="2.500"/><circle cx="90" cy="250" r="2.500"/>
                    <circle cx="200" cy="70" r="2"/><circle cx="330" cy="230" r="2"/>
                </g>
            </svg>

            <div class="px-ring px-ring-a"></div>
            <div class="px-ring px-ring-b"></div>

            <svg class="px-shield" viewBox="0 0 220 260">
                <defs>
                    <linearGradient id="shA" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0" stop-color="#ff5d75"/>
                        <stop offset="1" stop-color="#b1001f"/>
                    </linearGradient>
                    <linearGradient id="shB" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0" stop-color="#3a0610"/>
                        <stop offset="1" stop-color="#120206"/>
                    </linearGradient>
                </defs>
                <path d="M110 8 204 44v82c0 62-40 104-94 126C56 230 16 188 16 126V44z"
                      fill="url(#shA)"/>
                <path d="M110 24 190 54v72c0 52-33 88-80 107-47-19-80-55-80-107V54z"
                      fill="url(#shB)" stroke="#ff4d68" stroke-opacity=".7" stroke-width="2"/>
                <rect x="100" y="76" width="20" height="78" rx="9" fill="#ff3355"/>
                <circle cx="110" cy="182" r="11" fill="#ff3355"/>
            </svg>

            <span class="px-badge b-ig"><?= proxy_icon('instagram', 'ico') ?></span>
            <span class="px-badge b-yt"><?= proxy_icon('youtube', 'ico') ?></span>
            <span class="px-badge b-tt"><?= proxy_icon('tiktok', 'ico') ?></span>
            <span class="px-badge b-x"><?= proxy_icon('x', 'ico') ?></span>
            <span class="px-badge b-tg"><?= proxy_icon('telegram', 'ico') ?></span>
            <span class="px-badge b-tg2"><?= proxy_icon('telegram', 'ico') ?></span>
            <span class="px-badge b-dc"><?= proxy_icon('discord', 'ico') ?></span>
        </div>

    </div>
</section>


<!-- =====================  SERVICES  ===================== -->
<section class="px-section" id="services">
    <div class="container">

        <div class="px-title reveal">
            <span class="px-kicker"><i></i> OUR SERVICES <i></i></span>
            <h2>Premium <em>Digital Services</em></h2>
            <p>Tailored solutions for your social media needs.</p>
        </div>

        <div class="px-cards">

            <a href="/services/verification.php" class="px-card reveal" data-glow>
                <span class="px-card-bg"><?= proxy_icon('instagram', 'ico') ?></span>
                <span class="px-card-ico"><?= proxy_icon('verify', 'ico') ?></span>
                <h3>Verification Support</h3>
                <p>Get your accounts verified across major platforms.</p>
                <span class="px-more">Learn More <?= proxy_icon('arrow', 'ico') ?></span>
            </a>

            <a href="/services/recovery.php" class="px-card reveal" data-glow>
                <span class="px-card-bg"><?= proxy_icon('lock', 'ico') ?></span>
                <span class="px-card-ico"><?= proxy_icon('refresh', 'ico') ?></span>
                <h3>Account Recovery</h3>
                <p>Recover your accounts quickly and securely.</p>
                <span class="px-more">Learn More <?= proxy_icon('arrow', 'ico') ?></span>
            </a>

            <a href="/services/removal.php" class="px-card reveal" data-glow>
                <span class="px-card-bg"><?= proxy_icon('shield', 'ico') ?></span>
                <span class="px-card-ico"><?= proxy_icon('trash', 'ico') ?></span>
                <h3>Removal Assistance</h3>
                <p>Remove unwanted content and reviews.</p>
                <span class="px-more">Learn More <?= proxy_icon('arrow', 'ico') ?></span>
            </a>

            <a href="/services/development.php" class="px-card reveal" data-glow>
                <span class="px-card-bg"><?= proxy_icon('code', 'ico') ?></span>
                <span class="px-card-ico"><?= proxy_icon('code', 'ico') ?></span>
                <h3>Development Solutions</h3>
                <p>Custom bots, websites &amp; automation tools.</p>
                <span class="px-more">Learn More <?= proxy_icon('arrow', 'ico') ?></span>
            </a>

        </div>
    </div>
</section>


<!-- =====================  WHY CHOOSE  ===================== -->
<section class="px-section px-why" id="about">
    <div class="container px-why-grid">

        <div class="px-why-copy reveal">
            <h2>Why Choose <em>PROXY</em></h2>
            <p class="px-why-sub">Professional. Reliable. Ahead.</p>
            <p class="px-why-text">
                We are more than just a service provider —<br>
                we are your partner in the digital world.
            </p>

            <div class="px-feats">
                <div class="px-feat">
                    <span><?= proxy_icon('clock', 'ico') ?></span>
                    <div><b>Fast Turnaround</b><small>(0–72 Hours)</small></div>
                </div>
                <div class="px-feat">
                    <span><?= proxy_icon('headset', 'ico') ?></span>
                    <div><b>Expert Support</b><small>(24/7)</small></div>
                </div>
                <div class="px-feat">
                    <span><?= proxy_icon('userlock', 'ico') ?></span>
                    <div><b>Secure &amp; Confidential</b></div>
                </div>
                <div class="px-feat">
                    <span><?= proxy_icon('dollar', 'ico') ?></span>
                    <div><b>Competitive Pricing</b></div>
                </div>
            </div>

            <a href="/about.php" class="px-btn px-btn-ghost px-btn-sm">
                About Us <?= proxy_icon('arrow', 'ico') ?>
            </a>
        </div>

        <!-- Desk-setup artwork -->
        <div class="px-setup reveal" aria-hidden="true">
            <svg viewBox="0 0 640 380" class="px-setup-svg">
                <defs>
                    <filter id="glowF" x="-30%" y="-30%" width="160%" height="160%">
                        <feGaussianBlur stdDeviation="6" result="b"/>
                        <feMerge><feMergeNode in="b"/><feMergeNode in="SourceGraphic"/></feMerge>
                    </filter>
                    <linearGradient id="scr" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0" stop-color="#1b0a10"/>
                        <stop offset="1" stop-color="#07030a"/>
                    </linearGradient>
                    <radialGradient id="floorG" cx="50%" cy="50%" r="50%">
                        <stop offset="0" stop-color="#ff1f44" stop-opacity=".55"/>
                        <stop offset="1" stop-color="#ff1f44" stop-opacity="0"/>
                    </radialGradient>
                </defs>

                <ellipse cx="320" cy="335" rx="300" ry="38" fill="url(#floorG)"/>

                <!-- left monitor -->
                <g transform="translate(40 60) skewY(6)">
                    <rect width="170" height="150" rx="8" fill="url(#scr)" stroke="#ff3355" stroke-opacity=".7" stroke-width="2"/>
                    <g fill="#ff3355" fill-opacity=".55">
                        <rect x="14" y="16" width="60" height="6" rx="3"/>
                        <rect x="14" y="34" width="110" height="4" rx="2" fill-opacity=".3"/>
                        <rect x="14" y="46" width="90" height="4" rx="2" fill-opacity=".3"/>
                        <rect x="14" y="58" width="120" height="4" rx="2" fill-opacity=".3"/>
                        <rect x="14" y="78" width="40" height="50" rx="4" fill-opacity=".25"/>
                        <rect x="62" y="96" width="40" height="32" rx="4" fill-opacity=".35"/>
                        <rect x="110" y="86" width="40" height="42" rx="4" fill-opacity=".5"/>
                    </g>
                </g>

                <!-- right monitor -->
                <g transform="translate(430 50) skewY(-6)">
                    <rect width="170" height="160" rx="8" fill="url(#scr)" stroke="#ff3355" stroke-opacity=".7" stroke-width="2"/>
                    <g fill="#ff3355" fill-opacity=".5">
                        <circle cx="30" cy="30" r="12" fill-opacity=".35"/>
                        <rect x="52" y="22" width="80" height="6" rx="3"/>
                        <rect x="52" y="34" width="50" height="4" rx="2" fill-opacity=".3"/>
                        <rect x="14" y="62" width="142" height="4" rx="2" fill-opacity=".3"/>
                        <rect x="14" y="74" width="120" height="4" rx="2" fill-opacity=".3"/>
                        <rect x="14" y="98" width="142" height="40" rx="5" fill-opacity=".2"/>
                        <polyline points="20,130 50,114 78,122 108,104 148,110" fill="none" stroke="#ff4d68" stroke-width="2.500"/>
                    </g>
                </g>

                <!-- centre monitor -->
                <g filter="url(#glowF)">
                    <rect x="215" y="28" width="210" height="170" rx="10" fill="url(#scr)" stroke="#ff2a4a" stroke-width="3"/>
                </g>
                <path d="M300 168 316 70h42c18 0 29 10 26 25-2 12-10 20-22 22l20 51h-26l-16-45h-10l-8 45z"
                      fill="#ff2a4a" filter="url(#glowF)" opacity=".95"/>
                <path d="M328 90h20c8 0 12 3 11 9-1 6-5 9-12 9h-21z" fill="#12040a"/>
                <rect x="302" y="198" width="36" height="42" fill="#190810"/>
                <rect x="268" y="238" width="104" height="9" rx="4" fill="#2a0c14" stroke="#ff3355" stroke-opacity=".6"/>

                <!-- keyboard -->
                <g transform="translate(180 268)">
                    <rect width="280" height="34" rx="6" fill="#12060a" stroke="#ff3355" stroke-opacity=".7" stroke-width="1.500"/>
                    <g fill="#ff3355" fill-opacity=".55">
                        <rect x="10" y="7" width="22" height="7" rx="2"/><rect x="36" y="7" width="22" height="7" rx="2"/>
                        <rect x="62" y="7" width="22" height="7" rx="2"/><rect x="88" y="7" width="22" height="7" rx="2"/>
                        <rect x="114" y="7" width="22" height="7" rx="2"/><rect x="140" y="7" width="22" height="7" rx="2"/>
                        <rect x="166" y="7" width="22" height="7" rx="2"/><rect x="192" y="7" width="22" height="7" rx="2"/>
                        <rect x="218" y="7" width="22" height="7" rx="2"/><rect x="244" y="7" width="26" height="7" rx="2"/>
                        <rect x="10" y="19" width="34" height="7" rx="2"/><rect x="50" y="19" width="170" height="7" rx="2"/>
                        <rect x="226" y="19" width="44" height="7" rx="2"/>
                    </g>
                </g>

                <!-- headphones -->
                <g transform="translate(535 262)" filter="url(#glowF)">
                    <path d="M4 38C4 14 18 2 36 2s32 12 32 36" fill="none" stroke="#ff3355" stroke-width="5" stroke-linecap="round"/>
                    <rect x="0" y="34" width="14" height="26" rx="6" fill="#1a0810" stroke="#ff3355" stroke-width="2"/>
                    <rect x="58" y="34" width="14" height="26" rx="6" fill="#1a0810" stroke="#ff3355" stroke-width="2"/>
                </g>

                <!-- speaker left -->
                <g transform="translate(70 252)">
                    <rect width="62" height="80" rx="8" fill="#12060a" stroke="#ff3355" stroke-opacity=".6" stroke-width="1.500"/>
                    <circle cx="31" cy="30" r="14" fill="none" stroke="#ff3355" stroke-opacity=".8" stroke-width="2"/>
                    <circle cx="31" cy="30" r="5" fill="#ff3355" fill-opacity=".7"/>
                    <circle cx="31" cy="60" r="9" fill="none" stroke="#ff3355" stroke-opacity=".6" stroke-width="2"/>
                </g>
            </svg>
        </div>

    </div>
</section>


<!-- =====================  PLATFORMS + PAYMENTS  ===================== -->
<section class="px-section px-duo" id="platforms">
    <div class="container px-duo-grid">

        <div class="px-panel reveal" data-glow>
            <h3>Supported Platforms</h3>
            <p>Assistance for all major platforms.</p>

            <div class="px-icons">
                <span class="px-tile t-ig"  title="Instagram"><?= proxy_icon('instagram', 'ico') ?></span>
                <span class="px-tile t-x"   title="X / Twitter"><?= proxy_icon('x', 'ico') ?></span>
                <span class="px-tile t-tt"  title="TikTok"><?= proxy_icon('tiktok', 'ico') ?></span>
                <span class="px-tile t-yt"  title="YouTube"><?= proxy_icon('youtube', 'ico') ?></span>
                <span class="px-tile t-tg"  title="Telegram"><?= proxy_icon('telegram', 'ico') ?></span>
                <span class="px-tile t-dc"  title="Discord"><?= proxy_icon('discord', 'ico') ?></span>
                <span class="px-tile t-wa"  title="WhatsApp"><?= proxy_icon('whatsapp', 'ico') ?></span>
                <span class="px-tile t-sc"  title="Snapchat"><?= proxy_icon('snapchat', 'ico') ?></span>
                <span class="px-tile t-fb"  title="Facebook"><?= proxy_icon('facebook', 'ico') ?></span>
                <span class="px-tile t-more" title="Reddit, Google Reviews, Gmail and more">
                    <?= proxy_icon('plus', 'ico') ?><small>More</small>
                </span>
            </div>
        </div>

        <div class="px-panel reveal" data-glow id="payments">
            <h3>Payment Methods</h3>
            <p>Flexible and secure payment options.</p>

            <div class="px-icons px-pay">
                <span class="px-tile p-btc" title="Bitcoin">₿</span>
                <span class="px-tile p-eth" title="Ethereum">
                    <svg class="ico" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 2 5 12.200 12 16.300l7-4.100z" fill="currentColor"/>
                        <path d="M12 17.500 5 13.400 12 22l7-8.600z" fill="currentColor" opacity=".7"/>
                    </svg>
                </span>
                <span class="px-tile p-usdt" title="USDT">₮</span>
                <span class="px-tile p-pp" title="PayPal"><b>P</b></span>
                <span class="px-tile p-st" title="Stripe"><b>stripe</b></span>
                <span class="px-tile p-inr" title="INR">₹</span>
                <span class="px-tile t-more">
                    <?= proxy_icon('plus', 'ico') ?><small>More</small>
                </span>
            </div>
        </div>

    </div>
</section>


<!-- =====================  TRUST + TESTIMONIALS  ===================== -->
<section class="px-section px-trust-sec" id="testimonials">
    <div class="container px-trust-grid">

        <div class="px-panel px-trust reveal" data-glow>
            <h3>Trusted by Thousands</h3>
            <p>Join a growing community of satisfied clients.</p>

            <div class="px-rating">
                <div class="px-avatars" aria-hidden="true">
                    <span>A</span><span>R</span><span>M</span><span>S</span><span>K</span>
                </div>
                <div class="px-score">
                    <div class="px-stars" aria-label="4.9 out of 5">
                        <?php for ($i = 0; $i < 5; $i++): ?>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l3 6.500 7 .8-5.200 4.800 1.500 7L12 17.500 5.700 21l1.500-7L2 9.300l7-.8z"/></svg>
                        <?php endfor; ?>
                        <b>4.9/5</b>
                    </div>
                    <small>Client Satisfaction</small>
                </div>
            </div>
        </div>

        <div class="px-panel px-quotes reveal" data-glow>
            <h3>Client Testimonials</h3>

            <div class="px-quote-wrap" id="quoteWrap">
                <button class="px-q-nav" type="button" data-dir="-1" aria-label="Previous testimonial">
                    <?= proxy_icon('left', 'ico') ?>
                </button>

                <div class="px-quote-list">
                    <figure class="px-quote is-active">
                        <blockquote>
                            “PROXY is the most professional service I've used.
                            Super fast, secure and reliable. Highly recommended!”
                        </blockquote>
                        <figcaption>
                            <span class="px-q-av">T</span> — Trusted Client
                        </figcaption>
                    </figure>
                    <!-- Add more <figure class="px-quote"> blocks here; arrows appear automatically. -->
                </div>

                <button class="px-q-nav" type="button" data-dir="1" aria-label="Next testimonial">
                    <?= proxy_icon('right', 'ico') ?>
                </button>
            </div>
        </div>

    </div>
</section>


<!-- =====================  CONTACT CTA  ===================== -->
<section class="px-section px-cta" id="contact">
    <div class="container">
        <div class="px-cta-box reveal" data-glow>
            <span class="px-kicker"><i></i> LET'S CONNECT <i></i></span>
            <h2>Have a Project in <em>Mind?</em></h2>
            <p>
                Get in touch with PROXY to discuss your requirements
                and explore suitable solutions.
            </p>
            <a href="https://t.me/revulet" target="_blank" rel="noopener noreferrer"
               class="px-btn px-btn-red">
                <?= proxy_icon('send', 'ico') ?> Contact on Telegram <?= proxy_icon('arrow', 'ico') ?>
            </a>
            <div class="px-handle">Official Telegram: <strong>@revulet</strong></div>
        </div>
    </div>
</section>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

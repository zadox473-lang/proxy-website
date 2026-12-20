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

        <!-- Hero artwork: photo + orbiting platforms -->
        <div class="px-art px-art3 reveal" aria-hidden="true">
            <div class="px-art-aura"></div>
            <img class="px-bg3" src="/assets/img/proxy-globe.jpg?v=1" alt="" width="1600" height="900" fetchpriority="high">
            <div class="px-ring3"></div>
            <img class="px-person" src="/assets/img/proxy-hooded.webp?v=1" alt="" width="875" height="900">
            <div class="px-orbit3d">
                <span class="px-s3"><i class="px-s3-in t-ig"><?= proxy_icon('instagram', 'ico') ?></i></span>
                <span class="px-s3"><i class="px-s3-in t-yt"><?= proxy_icon('youtube', 'ico') ?></i></span>
                <span class="px-s3"><i class="px-s3-in t-tt"><?= proxy_icon('tiktok', 'ico') ?></i></span>
                <span class="px-s3"><i class="px-s3-in t-x"><?= proxy_icon('x', 'ico') ?></i></span>
                <span class="px-s3"><i class="px-s3-in t-tg"><?= proxy_icon('telegram', 'ico') ?></i></span>
                <span class="px-s3"><i class="px-s3-in t-dc"><?= proxy_icon('discord', 'ico') ?></i></span>
                <span class="px-s3"><i class="px-s3-in t-wa"><?= proxy_icon('whatsapp', 'ico') ?></i></span>
                <span class="px-s3"><i class="px-s3-in t-sc"><?= proxy_icon('snapchat', 'ico') ?></i></span>
            </div>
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
            <img class="px-desk-img" src="/assets/img/proxy-desk.jpg?v=1" alt="" width="1500" height="635" loading="lazy">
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

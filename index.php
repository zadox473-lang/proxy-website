<?php
$page_title = "PROXY | Social Media Solutions";
include __DIR__ . '/includes/header.php';
?>

<main>

<!-- HERO SECTION -->
<section class="hero" id="home">
    <div class="hero-glow"></div>

    <div class="hero-content">
        <span class="eyebrow">
            <span class="status-dot"></span>
            PROFESSIONAL DIGITAL SERVICES
        </span>

        <h1>
            Your Trusted Hub for
            <span class="gradient-text">Social Media</span>
            Solutions.
        </h1>

        <p class="hero-description">
            Professional assistance for social media verification,
            account recovery, content removal requests and custom
            digital development solutions.
        </p>

        <div class="hero-actions">
            <a href="https://t.me/revulet" class="btn btn-primary"
               target="_blank" rel="noopener noreferrer">
                Contact PROXY <span>↗</span>
            </a>

            <a href="#services" class="btn btn-secondary">
                Explore Services <span>↓</span>
            </a>
        </div>

        <div class="hero-trust">
            <span>✓ Professional Assistance</span>
            <span>✓ Platform-Specific Support</span>
            <span>✓ Global Availability</span>
        </div>
    </div>

    <div class="hero-visual">
        <div class="visual-orbit orbit-one"></div>
        <div class="visual-orbit orbit-two"></div>

        <div class="visual-card">
            <div class="visual-icon">P</div>
            <span class="visual-label">DIGITAL SOLUTIONS</span>
            <h2>PROXY</h2>
            <p>Professional. Reliable. Digital.</p>

            <div class="visual-line"></div>

            <div class="visual-bottom">
                <span>GLOBAL SERVICES</span>
                <span class="visual-live">● ACTIVE</span>
            </div>
        </div>
    </div>
</section>


<!-- SERVICES SECTION -->
<section class="section services-section" id="services">

    <div class="section-heading">
        <span class="eyebrow">WHAT WE OFFER</span>
        <h2>Our Core <span class="gradient-text">Services</span></h2>
        <p>
            Comprehensive digital solutions designed around
            your requirements.
        </p>
    </div>

    <div class="service-grid">

        <a href="services/verification.php" class="service-card">
            <div class="service-icon">✦</div>
            <span class="service-number">01 / SERVICE</span>
            <h3>Verification Support</h3>
            <p>
                Platform-specific verification assistance
                for personal, business and creator accounts.
            </p>
            <span class="service-link">Explore Service ↗</span>
        </a>

        <a href="services/recovery.php" class="service-card">
            <div class="service-icon">↻</div>
            <span class="service-number">02 / SERVICE</span>
            <h3>Account Recovery</h3>
            <p>
                Assistance with account access issues
                through appropriate platform recovery processes.
            </p>
            <span class="service-link">Explore Service ↗</span>
        </a>

        <a href="services/removal.php" class="service-card">
            <div class="service-icon">⌫</div>
            <span class="service-number">03 / SERVICE</span>
            <h3>Removal Assistance</h3>
            <p>
                Policy-based content and review removal
                request assistance.
            </p>
            <span class="service-link">Explore Service ↗</span>
        </a>

        <a href="services/development.php" class="service-card">
            <div class="service-icon">&lt;/&gt;</div>
            <span class="service-number">04 / SERVICE</span>
            <h3>Development Solutions</h3>
            <p>
                Custom Telegram bots, websites, API
                integrations and automation solutions.
            </p>
            <span class="service-link">Explore Service ↗</span>
        </a>

    </div>
</section>


<!-- ABOUT SECTION -->
<section class="section about-section" id="about">

    <div class="about-content">
        <span class="eyebrow">ABOUT OUR BRAND</span>

        <h2>
            Why Choose <span class="gradient-text">PROXY?</span>
        </h2>

        <p>
            PROXY is a digital services brand focused on
            professional social media assistance and
            customized technology solutions.
        </p>

        <p>
            We emphasize transparent communication,
            platform-specific processes and a professional
            approach to every inquiry.
        </p>

        <a href="about.php" class="text-link">
            Discover More About Us ↗
        </a>
    </div>

    <div class="about-features">
        <div class="feature-item">
            <span>01</span>
            <div>
                <h3>Professional Approach</h3>
                <p>Clear communication and organized service handling.</p>
            </div>
        </div>

        <div class="feature-item">
            <span>02</span>
            <div>
                <h3>Customized Solutions</h3>
                <p>Services tailored to individual requirements.</p>
            </div>
        </div>

        <div class="feature-item">
            <span>03</span>
            <div>
                <h3>Global Accessibility</h3>
                <p>International inquiries and digital support.</p>
            </div>
        </div>
    </div>

</section>


<!-- PLATFORMS SECTION -->
<section class="section platforms-section" id="platforms">

    <div class="section-heading">
        <span class="eyebrow">OUR COVERAGE</span>
        <h2>Supported <span class="gradient-text">Platforms</span></h2>
        <p>Explore the platforms covered by our service categories.</p>
    </div>

    <div class="platform-list">
        <?php
        $platforms = [
            'Instagram', 'Facebook', 'X / Twitter',
            'TikTok', 'YouTube', 'Telegram',
            'Discord', 'WhatsApp', 'Snapchat',
            'Reddit', 'Google Reviews', 'Gmail'
        ];

        foreach ($platforms as $platform):
        ?>
            <div class="platform-item">
                <span class="platform-dot"></span>
                <?= htmlspecialchars($platform, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endforeach; ?>
    </div>

    <p class="platform-note">
        Availability depends on the selected service and
        the respective platform's policies.
    </p>

</section>


<!-- PAYMENT SECTION -->
<section class="section payment-section" id="payments">

    <div class="payment-box">
        <div>
            <span class="eyebrow">GLOBAL PAYMENTS</span>
            <h2>Flexible <span class="gradient-text">Payment Options</span></h2>
            <p>
                International payment arrangements available
                depending on service and transaction requirements.
            </p>
        </div>

        <div class="payment-options">
            <div class="payment-item">
                <span>₿</span>
                <p>Cryptocurrency</p>
            </div>

            <div class="payment-item">
                <span>$</span>
                <p>USD</p>
            </div>

            <div class="payment-item">
                <span>₹</span>
                <p>INR</p>
            </div>
        </div>
    </div>

</section>


<!-- CONTACT SECTION -->
<section class="section contact-section" id="contact">

    <span class="eyebrow">LET'S CONNECT</span>

    <h2>
        Have a Project in <span class="gradient-text">Mind?</span>
    </h2>

    <p>
        Get in touch with PROXY to discuss your requirements
        and explore suitable solutions.
    </p>

    <a href="https://t.me/revulet"
       class="btn btn-primary"
       target="_blank"
       rel="noopener noreferrer">
        Contact on Telegram ↗
    </a>

    <div class="contact-handle">
        Official Telegram: <strong>@revulet</strong>
    </div>

</section>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

<?php
require_once __DIR__ . '/config/database.php';

$page_title = 'PROXY | Premium Digital Solutions';

$services = [];
$result = $conn->query(
    "SELECT id, title, description, category
     FROM services
     WHERE status = 'active'
     ORDER BY id DESC
     LIMIT 8"
);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $services[] = $row;
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<main class="home-page">

<section class="home-hero">
    <div class="container hero-inner">
        <span class="home-tag">INDEPENDENT DIGITAL SOLUTIONS</span>

        <h1>
            Digital Support.<br>
            <span>Built Around You.</span>
        </h1>

        <p>
            Professional digital assistance, development and
            technology solutions — delivered with a focus on
            clarity, reliability and client support.
        </p>

        <div class="hero-actions">
            <a href="/contact.php" class="home-btn">Get Started ↗</a>
            <a href="#services" class="home-btn secondary">Explore Services</a>
        </div>

        <div class="hero-trust">
            <span>● Client-focused support</span>
            <span>● Worldwide inquiries</span>
            <span>● Custom solutions</span>
        </div>
    </div>
</section>

<section class="home-services container" id="services">
    <div class="home-heading">
        <span class="home-tag">WHAT WE OFFER</span>
        <h2>Our Services</h2>
        <p>Explore our available digital solutions.</p>
    </div>

    <div class="home-service-grid">

        <?php if (!empty($services)): ?>
            <?php foreach ($services as $service): ?>
                <article class="home-service-card">
                    <span class="service-category">
                        <?= htmlspecialchars($service['category'] ?: 'DIGITAL SOLUTION', ENT_QUOTES, 'UTF-8') ?>
                    </span>

                    <h3>
                        <?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?>
                    </h3>

                    <p>
                        <?= htmlspecialchars($service['description'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                    </p>

                    <a href="/contact.php">Enquire Now ↗</a>
                </article>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-services">
                <h3>Services Coming Soon</h3>
                <p>Our available services will appear here shortly.</p>
            </div>
        <?php endif; ?>

    </div>
</section>

<section class="home-about">
    <div class="container about-inner">
        <div>
            <span class="home-tag">ABOUT PROXY</span>
            <h2>Technology meets<br><span>practical solutions.</span></h2>
        </div>

        <div>
            <p>
                PROXY focuses on digital assistance, development
                and technology-driven solutions. Every inquiry is
                reviewed to understand the client's requirements
                and identify an appropriate approach.
            </p>
            <a href="/about.php" class="text-link">Discover PROXY ↗</a>
        </div>
    </div>
</section>

<section class="home-platforms container" id="platforms">
    <div class="home-heading">
        <span class="home-tag">PLATFORM EXPERIENCE</span>
        <h2>Digital Ecosystem</h2>
        <p>Support and development inquiries across popular platforms.</p>
    </div>

    <div class="platform-list">
        <span>Instagram</span>
        <span>Facebook</span>
        <span>Telegram</span>
        <span>Discord</span>
        <span>YouTube</span>
        <span>TikTok</span>
        <span>X</span>
        <span>WhatsApp</span>
        <span>Reddit</span>
        <span>Google</span>
    </div>
</section>

<section class="home-cta" id="payments">
    <div class="container">
        <span class="home-tag">LET'S WORK TOGETHER</span>
        <h2>Have a project in mind?</h2>
        <p>Tell us what you need. Let's discuss the right solution.</p>

        <a href="https://t.me/revulet"
           target="_blank"
           rel="noopener noreferrer"
           class="home-btn">Contact Official Telegram ↗</a>

        <a href="/payments.php" class="payment-link">View Payment Information →</a>
    </div>
</section>

</main>

<style>
.home-hero {
    padding: 125px 0 110px;
    background: radial-gradient(ellipse at 75% 20%,rgba(220,30,50,.18),transparent 48%),#080808;
}
.hero-inner { max-width: 1050px; }
.home-tag {
    color: #ff354d;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 2.5px;
}
.home-hero h1 {
    color: #fff;
    font-size: clamp(43px,8vw,82px);
    line-height: 1.05;
    margin: 25px 0;
    font-weight: 850;
}
.home-hero h1 span,.about-inner h2 span { color:#ff354d; }
.home-hero p {
    max-width: 590px;
    color: #aaa;
    font-size: 16px;
    line-height: 1.9;
}
.hero-actions {
    display:flex;
    gap:14px;
    flex-wrap:wrap;
    margin-top:32px;
}
.home-btn {
    display:inline-block;
    padding:15px 24px;
    border-radius:7px;
    background:#ed263f;
    color:#fff;
    text-decoration:none;
    font-weight:750;
    transition:.25s;
}
.home-btn:hover { transform:translateY(-3px); background:#ff4057; }
.home-btn.secondary {
    background:#171717;
    border:1px solid #333;
}
.hero-trust {
    display:flex;
    flex-wrap:wrap;
    gap:24px;
    margin-top:45px;
    color:#888;
    font-size:12px;
}
.home-services,.home-platforms {
    padding-top:90px;
    padding-bottom:95px;
}
.home-heading { text-align:center; margin-bottom:42px; }
.home-heading h2 {
    color:#fff;
    font-size:clamp(29px,5vw,43px);
    margin:14px 0;
}
.home-heading p { color:#999; line-height:1.7; }
.home-service-grid {
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:20px;
}
.home-service-card {
    padding:29px;
    border:1px solid #252525;
    border-radius:12px;
    background:linear-gradient(145deg,#151515,#0a0a0a);
    transition:.3s;
}
.home-service-card:hover {
    border-color:#ed263f;
    transform:translateY(-5px);
}
.service-category {
    color:#ff354d;
    font-size:10px;
    font-weight:800;
    letter-spacing:1.8px;
}
.home-service-card h3 { color:#fff; margin:17px 0 12px; }
.home-service-card p {
    color:#999;
    font-size:14px;
    line-height:1.8;
    min-height:75px;
}
.home-service-card a,.text-link {
    display:inline-block;
    margin-top:14px;
    color:#ff5367;
    text-decoration:none;
    font-weight:750;
    font-size:13px;
}
.empty-services {
    grid-column:1/-1;
    text-align:center;
    padding:40px;
    color:#aaa;
    background:#111;
    border:1px solid #292929;
    border-radius:10px;
}
.empty-services h3 { color:#fff; }
.home-about { padding:85px 0; background:#101010; }
.about-inner {
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:55px;
    align-items:center;
}
.about-inner h2 {
    color:#fff;
    font-size:clamp(30px,5vw,48px);
    line-height:1.2;
}
.about-inner p {
    color:#aaa;
    line-height:1.9;
}
.platform-list {
    display:flex;
    flex-wrap:wrap;
    justify-content:center;
    gap:13px;
}
.platform-list span {
    padding:13px 19px;
    color:#ddd;
    background:#141414;
    border:1px solid #292929;
    border-radius:7px;
    font-size:13px;
}
.home-cta {
    padding:95px 20px;
    text-align:center;
    background:radial-gradient(ellipse at center,rgba(220,30,50,.17),transparent 65%);
}
.home-cta h2 { color:#fff; font-size:clamp(30px,5vw,46px); margin:17px 0; }
.home-cta p { color:#999; margin-bottom:28px; }
.payment-link {
    display:block;
    margin-top:22px;
    color:#aaa;
    text-decoration:none;
    font-size:13px;
}
@media(max-width:800px) {
    .home-service-grid { grid-template-columns:repeat(2,1fr); }
    .about-inner { grid-template-columns:1fr; gap:20px; }
}
@media(max-width:550px) {
    .home-hero { padding:85px 0; }
    .home-service-grid { grid-template-columns:1fr; }
    .hero-trust { flex-direction:column; gap:12px; }
}
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

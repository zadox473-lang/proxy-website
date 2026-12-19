<?php
require_once __DIR__ . '/icons.php';

$page_title = $page_title ?? 'PROXY | Digital Solutions';
$current_page = basename($_SERVER['PHP_SELF'] ?? 'index.php');
$in_services = strpos($_SERVER['PHP_SELF'] ?? '', '/services/') !== false;
$asset_v = '20261219';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') ?></title>

    <meta name="description" content="PROXY provides professional digital solutions, development, account assistance and social media services.">
    <meta name="theme-color" content="#050204">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Exo+2:ital,wght@1,800;1,900&family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/assets/css/style.css?v=<?= $asset_v ?>">
    <link rel="stylesheet" href="/assets/css/premium.css?v=<?= $asset_v ?>">

    <script>document.documentElement.classList.add('js');</script>
</head>
<body>

<div class="px-bg" aria-hidden="true"></div>

<header class="site-header">
    <div class="container navbar">

        <a href="/index.php" class="logo" aria-label="PROXY home">
            <svg class="logo-mark" viewBox="0 0 48 48" aria-hidden="true">
                <defs>
                    <linearGradient id="lg1" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0" stop-color="#ff5a73"/>
                        <stop offset="1" stop-color="#d4002a"/>
                    </linearGradient>
                </defs>
                <path d="M8 40 14 8h17c7 0 11 4 10 10-.8 5-4.500 8-9.500 8.500L40 40h-9.500l-7-13H18l-2.500 13z"
                      fill="url(#lg1)"/>
                <path d="M19 15h10c3 0 4.500 1.500 4.200 3.800-.4 2.300-2 3.400-4.700 3.400H18z" fill="#080204"/>
            </svg>
            <span class="logo-text">
                <b>PROXY<span>.</span></b>
                <small>Digital Services Hub</small>
            </span>
        </a>

        <button
            class="menu-toggle"
            id="menuToggle"
            type="button"
            aria-label="Open navigation menu"
            aria-expanded="false"
            aria-controls="navLinks"
        >
            <span></span>
            <span></span>
            <span></span>
        </button>

        <nav class="nav-links" id="navLinks">
            <div class="nav-pill">
                <a href="/index.php"
                   class="<?= $current_page === 'index.php' && !$in_services ? 'active' : '' ?>">
                    <?= proxy_icon('home', 'ico nav-ico') ?> Home
                </a>

                <div class="nav-drop <?= $in_services ? 'is-active' : '' ?>">
                    <a href="/index.php#services" class="nav-drop-trigger">
                        Services <?= proxy_icon('chevron', 'ico chev') ?>
                    </a>
                    <div class="nav-drop-menu">
                        <a href="/services/verification.php">Verification Support</a>
                        <a href="/services/recovery.php">Account Recovery</a>
                        <a href="/services/removal.php">Removal Assistance</a>
                        <a href="/services/development.php">Development Solutions</a>
                    </div>
                </div>

                <a href="/about.php"
                   class="<?= $current_page === 'about.php' ? 'active' : '' ?>">About</a>

                <a href="/products.php"
                   class="<?= $current_page === 'products.php' ? 'active' : '' ?>">Products</a>

                <a href="/payments.php"
                   class="<?= $current_page === 'payments.php' ? 'active' : '' ?>">Payments</a>

                <a href="/index.php#testimonials">Testimonials</a>

                <a href="/contact.php"
                   class="<?= $current_page === 'contact.php' ? 'active' : '' ?>">Contact</a>
            </div>

<a href="https://t.me/revulet"
               target="_blank"
               rel="noopener noreferrer"
               class="nav-contact"
               aria-label="Contact on Telegram @revulet">
                <?= proxy_icon('telegram', 'ico') ?><span class="nav-contact-text">@revulet</span>
            </a>
        </nav>

    </div>
</header>

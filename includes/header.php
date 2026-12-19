<?php
$page_title = $page_title ?? 'PROXY | Digital Solutions';
$current_page = basename($_SERVER['PHP_SELF'] ?? 'index.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') ?></title>

    <meta name="description" content="PROXY — Your Trusted Hub for Social Media Solutions. Professional verification, recovery, removal & development services.">
    <meta name="theme-color" content="#050505">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/premium.css">
</head>
<body>

<header class="site-header">
    <div class="container navbar">

        <a href="/index.php" class="logo">
            <span class="logo-mark">R</span>
            <span class="logo-text">
                <strong>PROXY</strong>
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
            <a href="/index.php" class="<?= $current_page === 'index.php' ? 'active' : '' ?>">
                <span class="nav-icon">⌂</span> Home
            </a>
            <a href="/index.php#services">Services</a>
            <a href="/about.php" class="<?= $current_page === 'about.php' ? 'active' : '' ?>">About</a>
            <a href="/index.php#platforms">Platforms</a>
            <a href="/contact.php" class="<?= $current_page === 'contact.php' ? 'active' : '' ?>">Contact</a>

            <a href="https://t.me/revulet" class="nav-contact" target="_blank" rel="noopener noreferrer">
                Contact on Telegram <span>↗</span>
            </a>
        </nav>

    </div>
</header>

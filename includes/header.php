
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

    <meta name="description" content="PROXY provides professional digital solutions, development, account assistance and social media services.">

    <meta name="theme-color" content="#080808">

    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

<header class="site-header">
    <div class="container navbar">

        <a href="/index.php" class="logo">
            PROXY<span>.</span>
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
            <a href="/index.php"
               class="<?= $current_page === 'index.php' ? 'active' : '' ?>">
                Home
            </a>

            <a href="/about.php"
               class="<?= $current_page === 'about.php' ? 'active' : '' ?>">
                About
            </a>

            <a href="/index.php#services">Services</a>
            <a href="/index.php#platforms">Platforms</a>
            <a href="/index.php#payments">Payments</a>
            <a href="/products.php">Products</a>
            <a href="/payments.php">Payment Methods</a>

            <a href="/contact.php" class="nav-contact">
                Contact Us <span>↗</span>
            </a>
        </nav>

    </div>
</header>

<?php
$pageTitle = isset($pageTitle) ? $pageTitle : 'Aprik Collado Funeral Services';
$activePage = isset($activePage) ? $activePage : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#18313a">
    <meta name="description" content="Aprik Collado Funeral Services provides compassionate, dignified funeral care and guidance for families.">
    <title><?= e($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(appUrl('/assets/css/site.css')) ?>">
    <script src="<?= e(appUrl('/assets/js/site.js')) ?>" defer></script>
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>
<div class="topbar"><div class="container topbar-inner"><span>Here for you, every step of the way</span><a href="tel:+639156242974">24-hour care line <strong>0915 624 2974</strong></a></div></div>
<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="<?= e(appUrl('/index.php')) ?>" aria-label="Aprik Collado Funeral Services home"><span class="brand-mark" aria-hidden="true">A<span>+</span>C</span><span class="brand-copy"><strong>Aprik Collado</strong><small>FUNERAL SERVICES</small></span></a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-nav"><span></span><span></span><span></span><span class="sr-only">Open menu</span></button>
        <nav id="primary-nav" class="primary-nav" aria-label="Main navigation">
            <a class="<?= $activePage === 'home' ? 'active' : '' ?>" href="<?= e(appUrl('/index.php')) ?>">Home</a>
            <a class="<?= $activePage === 'obituaries' ? 'active' : '' ?>" href="<?= e(appUrl('/obituaries.php')) ?>">Obituaries</a>
            <a class="<?= $activePage === 'services' ? 'active' : '' ?>" href="<?= e(appUrl('/services.php')) ?>">Services</a>
            <a class="<?= $activePage === 'contact' ? 'active' : '' ?>" href="<?= e(appUrl('/contact.php')) ?>">Contact</a>
            <a class="nav-cta" href="<?= e(appUrl('/contact.php#immediate-need')) ?>">We’re here to help <span aria-hidden="true">↗</span></a>
        </nav>
    </div>
</header>
<main id="main">

<?php
// assets/header.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="description" content="<?= SITE_NAME ?> – Launch your business online with professional website packages tailored for South African SMEs.">
    <meta name="keywords" content="website design, South Africa, digital agency, SME, business website, LaunchLayer">
    <meta name="author" content="<?= SITE_NAME ?>">
    <meta property="og:title" content="<?= SITE_NAME ?>">
    <meta property="og:description" content="Professional website packages for South African businesses.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= url() ?>">
    <meta property="og:image" content="<?= asset('images/og-image.jpg') ?>">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="canonical" href="<?= url() ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300..700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <?= css('style.css') ?>
    <?= css('app.css') ?>
</head>
<body>

<header>
    <nav class="navbar" id="navbar">
        <div class="container">
            <div class="logo">
                <a href="<?= url() ?>"><?= SITE_NAME ?></a>
            </div>
            <div class="hamburger" id="hamburger">
                <i class="fas fa-bars"></i>
            </div>
            <ul class="nav-links" id="navLinks">
                <li><a href="<?= url() ?>">Home</a></li>
                <li><a href="<?= url('industries.php') ?>">Industries</a></li>
                <li><a href="<?= url('billing/plans.php') ?>">Plans</a></li>
                <li><a href="<?= url('pages/contact.php') ?>">Contact</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="<?= url('app/dashboard.php') ?>">Dashboard</a></li>
                    <li><a href="<?= url('auth/logout.php') ?>">Logout</a></li>
                <?php else: ?>
                    <li><a href="<?= url('auth/login.php') ?>">Login</a></li>
                    <li><a href="<?= url('auth/register.php') ?>">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
</header>
<?php
require_once '../includes/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Us – <?= SITE_NAME ?></title>
    <?= css('style.css') ?>
    <?= css('app.css') ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <?php include '../assets/header.php'; ?>
    <main>
        <div class="container">
            <div class="auth-card" style="max-width: 800px; margin: 2rem auto; text-align: center;">
                <h1>About <?= SITE_NAME ?></h1>
                <p>We are a South African digital agency dedicated to helping businesses establish a powerful online presence. With our tailored website packages, we empower township startups, SMEs, and growing companies to succeed in the digital economy.</p>
                <p>Founded in 2024, LaunchLayer Digital has already helped over 150 businesses go online, with a 98% client satisfaction rate. Our mission is to make professional web solutions accessible and affordable for every South African entrepreneur.</p>
                <i class="fas fa-handshake" style="font-size: 3rem; color: var(--primary); margin: 1rem 0;"></i>
                <p>Ready to launch your business online? <a href="/billing/plans.php" class="btn-primary">Get Started</a></p>
            </div>
        </div>
    </main>
    <?php include '../assets/footer.php'; ?>
</body>
</html>
<?php
require_once '../includes/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Privacy Policy – <?= SITE_NAME ?></title>
    <?= css('style.css') ?>
    <?= css('app.css') ?>
</head>
<body>
    <?php include '../assets/header.php'; ?>
    <main>
        <div class="container">
            <div class="auth-card" style="max-width: 800px; margin: 2rem auto;">
                <h1>Privacy Policy</h1>
                <p>Your privacy is important to us. This policy explains how we collect, use, and protect your personal information.</p>
                <h3>Information We Collect</h3>
                <ul>
                    <li>Personal details: name, email, phone number (when you register or purchase).</li>
                    <li>Usage data: how you interact with our site.</li>
                    <li>Payment information: processed securely via PayFast; we do not store card details.</li>
                </ul>
                <h3>How We Use Your Information</h3>
                <ul>
                    <li>To provide and maintain our services.</li>
                    <li>To notify you about changes to our services.</li>
                    <li>To improve customer support.</li>
                    <li>To send occasional marketing emails (with opt‑out option).</li>
                </ul>
                <h3>Data Security</h3>
                <p>We implement industry-standard security measures to protect your data. However, no method of transmission over the Internet is 100% secure.</p>
                <h3>Your Rights</h3>
                <p>You have the right to access, correct, or delete your personal data. Contact us at <a href="mailto:privacy@launchlayer.co.za">privacy@launchlayer.co.za</a>.</p>
                <p><small>Last updated: <?= date('F j, Y') ?></small></p>
            </div>
        </div>
    </main>
    <?php include '../assets/footer.php'; ?>
</body>
</html>
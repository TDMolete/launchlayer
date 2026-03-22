<?php
require_once '../includes/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cookie Policy – <?= SITE_NAME ?></title>
    <?= css('style.css') ?>
    <?= css('app.css') ?>
</head>
<body>
    <?php include '../assets/header.php'; ?>
    <main>
        <div class="container">
            <div class="auth-card" style="max-width: 800px; margin: 2rem auto;">
                <h1>Cookie Policy</h1>
                <p>This website uses cookies to enhance your browsing experience. By using our site, you consent to the use of cookies.</p>
                <h3>What are cookies?</h3>
                <p>Cookies are small text files stored on your device that help us remember your preferences and improve site functionality.</p>
                <h3>How we use cookies</h3>
                <ul>
                    <li>Essential cookies: Required for site operation (e.g., login, cart).</li>
                    <li>Analytics cookies: Help us understand how visitors interact with our site.</li>
                    <li>Functional cookies: Remember your preferences (e.g., language).</li>
                </ul>
                <h3>Managing cookies</h3>
                <p>You can disable cookies in your browser settings, but some features may not work correctly.</p>
                <p><small>Last updated: <?= date('F j, Y') ?></small></p>
            </div>
        </div>
    </main>
    <?php include '../assets/footer.php'; ?>
</body>
</html>
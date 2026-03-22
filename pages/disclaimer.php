<?php
require_once '../includes/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Disclaimer – <?= SITE_NAME ?></title>
    <?= css('style.css') ?>
    <?= css('app.css') ?>
</head>
<body>
    <?php include '../assets/header.php'; ?>
    <main>
        <div class="container">
            <div class="auth-card" style="max-width: 800px; margin: 2rem auto;">
                <h1>Disclaimer</h1>
                <p>The information provided on this website is for general informational purposes only. While we strive to keep the information up-to-date and correct, we make no representations or warranties of any kind, express or implied, about the completeness, accuracy, reliability, suitability, or availability with respect to the website or the information, products, services, or related graphics contained on the website for any purpose.</p>
                <p>Any reliance you place on such information is therefore strictly at your own risk. In no event will we be liable for any loss or damage arising from the use of this website.</p>
                <p>Through this website you are able to link to other websites which are not under our control. We have no control over the nature, content and availability of those sites.</p>
                <p><small>Last updated: <?= date('F j, Y') ?></small></p>
            </div>
        </div>
    </main>
    <?php include '../assets/footer.php'; ?>
</body>
</html>
<?php
require_once '../includes/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Terms of Service – <?= SITE_NAME ?></title>
    <?= css('style.css') ?>
    <?= css('app.css') ?>
</head>
<body>
    <?php include '../assets/header.php'; ?>
    <main>
        <div class="container">
            <div class="auth-card" style="max-width: 800px; margin: 2rem auto;">
                <h1>Terms of Service</h1>
                <p>By accessing this website, you agree to be bound by these terms of service.</p>
                <h3>1. Services</h3>
                <p>We offer website development packages as described on our site. All work is performed by our team, and delivery times are estimates.</p>
                <h3>2. Payments</h3>
                <p>Payments are processed via PayFast. All prices include VAT (15%). Once payment is confirmed, work begins.</p>
                <h3>3. Refund Policy</h3>
                <p>We offer a 30-day money-back guarantee if you are unsatisfied with our service. Refunds are processed within 14 days.</p>
                <h3>4. Intellectual Property</h3>
                <p>Upon full payment, you own the final website design. Our code and underlying framework remain our property.</p>
                <h3>5. Limitation of Liability</h3>
                <p>We are not liable for any indirect or consequential damages arising from the use of our services.</p>
                <p><small>Last updated: <?= date('F j, Y') ?></small></p>
            </div>
        </div>
    </main>
    <?php include '../assets/footer.php'; ?>
</body>
</html>
<?php
require_once '../includes/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>FAQs – <?= SITE_NAME ?></title>
    <?= css('style.css') ?>
    <?= css('app.css') ?>
</head>
<body>
    <?php include '../assets/header.php'; ?>
    <main>
        <div class="container">
            <div class="auth-card" style="max-width: 800px; margin: 2rem auto;">
                <h1>Frequently Asked Questions</h1>
                <div class="faq-item">
                    <h3>How long does it take to build a website?</h3>
                    <p>Most projects are completed within 2 weeks, depending on the package complexity.</p>
                </div>
                <div class="faq-item">
                    <h3>Do I need technical skills to manage my website?</h3>
                    <p>No! We provide an easy-to-use dashboard, and our support team is always available to help.</p>
                </div>
                <div class="faq-item">
                    <h3>What payment methods do you accept?</h3>
                    <p>We accept credit/debit cards via PayFast (South Africa's leading payment gateway).</p>
                </div>
                <div class="faq-item">
                    <h3>Can I upgrade my package later?</h3>
                    <p>Yes, you can upgrade anytime. Just contact our support team and we'll handle the transition.</p>
                </div>
                <div class="faq-item">
                    <h3>Do you offer ongoing support?</h3>
                    <p>Absolutely! All packages include 24/7 support via WhatsApp and email.</p>
                </div>
                <div class="faq-item">
                    <h3>What if I'm not satisfied?</h3>
                    <p>Your satisfaction is guaranteed. We offer a 30-day money-back guarantee.</p>
                </div>
            </div>
        </div>
    </main>
    <?php include '../assets/footer.php'; ?>
</body>
</html>
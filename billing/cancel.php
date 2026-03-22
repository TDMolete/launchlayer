<?php
require_once '../includes/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Cancelled – <?= SITE_NAME ?></title>
    <?= css('style.css') ?>
    <?= css('app.css') ?>
</head>
<body>
    <?php include '../assets/header.php'; ?>
    <main>
        <div class="container">
            <div class="auth-card" style="text-align:center">
                <i class="fas fa-times-circle" style="font-size:4rem; color:var(--accent); margin-bottom:1rem;"></i>
                <h1>Payment Cancelled</h1>
                <p>You have cancelled the payment. You can continue shopping or try again later.</p>
                <p><a href="/billing/cart.php" class="btn-primary mt-3">Return to Cart</a></p>
            </div>
        </div>
    </main>
    <?php include '../assets/footer.php'; ?>
</body>
</html>
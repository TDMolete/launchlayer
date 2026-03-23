<?php
// billing/cancel.php – Payment cancelled page
require_once '../includes/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Cancelled – <?= SITE_NAME ?></title>
    <?= css('style.css') ?>
    <?= css('app.css') ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <?php include '../assets/header.php'; ?>
    <main>
        <div class="container">
            <div class="auth-container">
                <div class="auth-card glass-card" style="text-align: center; max-width: 500px;">
                    <i class="fas fa-times-circle" style="font-size: 4rem; color: var(--accent-orange); margin-bottom: 1rem;"></i>
                    <h1>Payment Cancelled</h1>
                    <p>You have cancelled the payment. No charges have been made to your account.</p>
                    <div class="cart-actions" style="justify-content: center; gap: 1rem;">
                        <a href="/billing/cart.php" class="btn-secondary">Return to Cart</a>
                        <a href="/billing/plans.php" class="btn-primary">Browse Plans</a>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <?php include '../assets/footer.php'; ?>
</body>
</html>
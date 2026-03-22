<?php
require_once '../includes/config.php';
require_once '../includes/classes/Auth.php';
require_once '../includes/classes/Subscription.php';
require_once '../includes/classes/Payment.php';

$auth = new Auth();
$auth->requireLogin();

$orderId = (int)($_GET['m_payment_id'] ?? 0);
if ($orderId) {
    $sub = new Subscription();
    $order = $sub->getOrder($orderId);
    if ($order && $order['user_id'] == $_SESSION['user_id']) {
        if ($_GET['payment_status'] === 'COMPLETE') {
            $sub->updateOrderStatus($orderId, 'paid');
            $payment = new Payment();
            $payment->createPayment($orderId, $_GET['amount_gross'] ?? $order['total'], $_GET['pf_payment_id'] ?? null);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Confirmation – <?= SITE_NAME ?></title>
    <?= css('style.css') ?>
    <?= css('app.css') ?>
</head>
<body>
    <?php include '../assets/header.php'; ?>
    <main>
        <div class="container">
            <div class="auth-card" style="text-align:center">
                <i class="fas fa-check-circle" style="font-size:4rem; color:var(--primary); margin-bottom:1rem;"></i>
                <h1>Payment Successful!</h1>
                <p>Thank you for your purchase. Your order has been confirmed.</p>
                <p>You can view your orders in your <a href="/app/dashboard.php">dashboard</a>.</p>
                <a href="/" class="btn-primary mt-3">Return Home</a>
            </div>
        </div>
    </main>
    <?php include '../assets/footer.php'; ?>
</body>
</html>
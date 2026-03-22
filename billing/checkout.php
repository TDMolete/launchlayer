<?php
require_once '../includes/config.php';
require_once '../includes/classes/Auth.php';
require_once '../includes/classes/Subscription.php';

$auth = new Auth();
$auth->requireLogin();

$sub = new Subscription();
$user = $auth->getUser();

$cart = $_SESSION['cart'] ?? [];
$cartItems = [];
$subtotal = 0;
foreach ($cart as $pkgId) {
    $pkg = $sub->getPackage($pkgId);
    if ($pkg) {
        $cartItems[] = $pkg;
        $subtotal += $pkg['price'];
    }
}
if (empty($cartItems)) {
    set_flash('error', 'Your cart is empty.');
    redirect('/billing/cart.php');
}

$discount = 0;
$couponCode = null;
if (isset($_SESSION['coupon'])) {
    $coupon = $_SESSION['coupon'];
    $discount = $subtotal * $coupon['discount_percent'] / 100;
    $couponCode = $coupon['code'];
}
$vat = ($subtotal - $discount) * 0.15;
$total = $subtotal - $discount + $vat;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf($_POST['csrf_token'] ?? '')) {
        set_flash('error', 'Invalid request.');
        redirect('/billing/checkout.php');
    }

    // Create order (one package for simplicity)
    $package = $cartItems[0];
    $orderId = $sub->createOrder($user['id'], $package['id'], $total, $couponCode, $discount, $vat);
    if ($orderId) {
        unset($_SESSION['cart']);
        unset($_SESSION['coupon']);
        redirect('/billing/pay.php?order=' . $orderId);
    } else {
        set_flash('error', 'Order creation failed.');
        redirect('/billing/checkout.php');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout – <?= SITE_NAME ?></title>
    <?= css('style.css') ?>
    <?= css('app.css') ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <?php include '../assets/header.php'; ?>
    <main>
        <div class="container">
            <h1>Checkout</h1>

            <div class="checkout-container">
                <div class="checkout-form">
                    <h3>Billing Information</h3>
                    <form method="post">
                        <?= csrf_field() ?>
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" value="<?= htmlspecialchars($user['name']) ?>" disabled>
                        </div>
                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" value="<?= htmlspecialchars($user['email']) ?>" disabled>
                        </div>
                        <button type="submit" class="btn-primary btn-block">Place Order</button>
                    </form>
                </div>

                <div class="checkout-summary">
                    <h3>Order Summary</h3>
                    <div class="order-items">
                        <?php foreach ($cartItems as $item): ?>
                            <div class="order-item">
                                <span><?= htmlspecialchars($item['industry_name'] . ' – ' . $item['tier']) ?></span>
                                <span><?= format_price($item['price']) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span><?= format_price($subtotal) ?></span>
                    </div>
                    <?php if ($discount > 0): ?>
                        <div class="summary-row">
                            <span>Discount</span>
                            <span>-<?= format_price($discount) ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="summary-row">
                        <span>VAT (15%)</span>
                        <span><?= format_price($vat) ?></span>
                    </div>
                    <div class="summary-row total">
                        <span>Total</span>
                        <span><?= format_price($total) ?></span>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <?php include '../assets/footer.php'; ?>
</body>
</html>
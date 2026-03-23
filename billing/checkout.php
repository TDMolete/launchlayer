<?php
require_once '../includes/config.php';
require_once '../includes/classes/Auth.php';
require_once '../includes/classes/Subscription.php';

$auth = new Auth();
$auth->requireLogin();

$sub = new Subscription();
$user = $auth->getUser();

// Process cart items
$cart = $_SESSION['cart'] ?? [];
$cartItems = [];
$subtotal = 0;
$hasSubscription = false;
$subscriptionDetails = [];

foreach ($cart as $item) {
    if (is_int($item)) {
        $item = ['package_id' => $item, 'pricing_type' => 'once_off'];
    }
    $package = $sub->getPackage($item['package_id']);
    if ($package) {
        $price = ($item['pricing_type'] === 'subscription')
                 ? ($package['monthly_price'] ?? $package['price'] * 0.10)
                 : $package['price'];
        $cartItems[] = [
            'id' => $package['id'],
            'name' => $package['industry_name'] . ' – ' . $package['tier'],
            'price' => $price,
            'pricing_type' => $item['pricing_type'],
            'monthly_price' => ($item['pricing_type'] === 'subscription') ? $price : null
        ];
        $subtotal += $price;
        if ($item['pricing_type'] === 'subscription') {
            $hasSubscription = true;
            $subscriptionDetails[] = [
                'name' => $package['industry_name'] . ' – ' . $package['tier'],
                'monthly' => $price
            ];
        }
    }
}
if (empty($cartItems)) {
    set_flash('error', 'Your cart is empty.');
    redirect('/billing/cart.php');
}

// Apply coupon if set in session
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

    // For simplicity, we assume one package per order (or combine multiple? We'll combine into one order with a single package)
   // In checkout.php, before creating the order:
        $specsJson = json_encode($_SESSION['specs'] ?? []);
        $orderId = $sub->createOrder(
            $user['id'],
            $firstItem['id'],
            $total,
            $couponCode,
            $discount,
            $vat,
            $firstItem['pricing_type'],
            $firstItem['monthly_price'],
            $specsJson
    );
    if ($orderId) {
        // Clear cart and coupon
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
                        <div class="form-group">
                            <label>Address (optional)</label>
                            <textarea rows="2" name="address" placeholder="Street, City, Postal Code"></textarea>
                        </div>
                        <?php if ($hasSubscription): ?>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> You are purchasing a <strong>monthly subscription</strong>. You will be billed the first month today, and subsequent months will be automatically charged. You may cancel anytime in your dashboard.
                            </div>
                        <?php endif; ?>
                        <button type="submit" class="btn-primary btn-block">Place Order & Pay</button>
                    </form>
                </div>

                <div class="checkout-summary">
                    <h3>Order Summary</h3>
                    <div class="order-items">
                        <?php foreach ($cartItems as $item): ?>
                            <div class="order-item">
                                <span><?= htmlspecialchars($item['name']) ?></span>
                                <span><?= format_price($item['price']) ?></span>
                            </div>
                            <div class="order-item-meta">
                                <small><?= $item['pricing_type'] === 'subscription' ? 'Monthly recurring' : 'One-time payment' ?></small>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="summary-row"><span>Subtotal</span><span><?= format_price($subtotal) ?></span></div>
                    <?php if ($discount > 0): ?>
                        <div class="summary-row"><span>Discount</span><span>-<?= format_price($discount) ?></span></div>
                    <?php endif; ?>
                    <div class="summary-row"><span>VAT (15%)</span><span><?= format_price($vat) ?></span></div>
                    <div class="summary-row total"><span>Total due now</span><span><?= format_price($total) ?></span></div>
                    <div class="legal-note">
                        <small>By placing this order, you agree to our <a href="/pages/terms.php" target="_blank">Terms of Service</a> and <a href="/pages/privacy.php" target="_blank">Privacy Policy</a>. South African consumers have a 7-day cooling-off period (CPA) for once-off purchases. For subscriptions, you may cancel at any time.</small>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <?php include '../assets/footer.php'; ?>
</body>
</html>
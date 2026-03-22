<?php
require_once '../includes/config.php';
require_once '../includes/classes/Subscription.php';
require_once '../includes/classes/Coupon.php';

$sub = new Subscription();

// Get cart items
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

// Apply coupon
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['apply_coupon'])) {
    $code = sanitize($_POST['coupon_code']);
    $couponModel = new Coupon();
    $coupon = $couponModel->findByCode($code);
    if ($coupon && strtotime($coupon['expiry_date']) >= time() && $coupon['used_count'] < $coupon['usage_limit']) {
        $_SESSION['coupon'] = $coupon;
        set_flash('success', 'Coupon applied!');
    } else {
        set_flash('error', 'Invalid or expired coupon.');
    }
    redirect('/billing/cart.php');
}

// Remove item
if (isset($_GET['remove'])) {
    $index = (int)$_GET['remove'];
    if (isset($_SESSION['cart'][$index])) {
        array_splice($_SESSION['cart'], $index, 1);
        set_flash('success', 'Item removed.');
        redirect('/billing/cart.php');
    }
}

// Calculate totals
$discount = 0;
$coupon = null;
if (isset($_SESSION['coupon'])) {
    $coupon = $_SESSION['coupon'];
    $discount = $subtotal * $coupon['discount_percent'] / 100;
}
$vat = ($subtotal - $discount) * 0.15;
$total = $subtotal - $discount + $vat;

$flash = get_flash('success') ?: get_flash('error');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shopping Cart – <?= SITE_NAME ?></title>
    <?= css('style.css') ?>
    <?= css('app.css') ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <?php include '../assets/header.php'; ?>
    <main>
        <div class="container">
            <h1>Shopping Cart</h1>
            <?php if ($flash): ?>
                <div class="alert alert-<?= strpos($flash, 'success') !== false ? 'success' : 'error' ?>"><?= $flash ?></div>
            <?php endif; ?>

            <?php if (empty($cartItems)): ?>
                <p>Your cart is empty. <a href="plans.php">Browse plans</a></p>
            <?php else: ?>
                <div class="cart-container">
                    <div class="cart-items">
                        <table class="cart-table">
                            <thead>
                                <tr>
                                    <th>Package</th>
                                    <th>Price</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cartItems as $index => $item): ?>
                                    <tr>
                                        <td class="cart-item-details">
                                            <h4><?= htmlspecialchars($item['industry_name'] . ' – ' . $item['tier']) ?></h4>
                                        </td>
                                        <td class="cart-item-price"><?= format_price($item['price']) ?></td>
                                        <td><a href="?remove=<?= $index ?>" class="cart-item-remove"><i class="fas fa-trash-alt"></i></a></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="cart-summary">
                        <h3>Order Summary</h3>
                        <div class="summary-row">
                            <span>Subtotal</span>
                            <span><?= format_price($subtotal) ?></span>
                        </div>
                        <?php if ($discount > 0): ?>
                            <div class="summary-row">
                                <span>Discount (<?= $coupon['discount_percent'] ?>% off)</span>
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

                        <form method="post" class="coupon-form">
                            <input type="text" name="coupon_code" placeholder="Coupon code">
                            <button type="submit" name="apply_coupon">Apply</button>
                        </form>

                        <div class="cart-actions">
                            <a href="plans.php" class="btn-secondary">Continue Shopping</a>
                            <a href="checkout.php" class="btn-primary">Proceed to Checkout</a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>
    <?php include '../assets/footer.php'; ?>
</body>
</html>
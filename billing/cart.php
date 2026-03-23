<?php
require_once '../includes/config.php';
require_once '../includes/classes/Subscription.php';
require_once '../includes/classes/Coupon.php';

$sub = new Subscription();

// Get cart items (now with pricing_type)
$cart = $_SESSION['cart'] ?? [];
$cartItems = [];
$subtotal = 0;
$hasSubscription = false;

foreach ($cart as $item) {
    if (is_int($item)) {
        // Old format (plain package ID) – convert to new format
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
        if ($item['pricing_type'] === 'subscription') $hasSubscription = true;
    }
}

// Apply coupon
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['apply_coupon'])) {
    $code = sanitize($_POST['coupon_code']);
    $coupon = $sub->validateCoupon($code);
    if ($coupon) {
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
                                    <th>Type</th>
                                    <th>Action</th>
                                 </thead>
                            <tbody>
                                <?php foreach ($cartItems as $index => $item): ?>
                                    <tr data-index="<?= $index ?>">
                                        <td class="cart-item-details">
                                            <h4><?= htmlspecialchars($item['name']) ?></h4>
                                         </td>
                                        <td class="cart-item-price"><?= format_price($item['price']) ?></td>
                                        <td>
                                            <?php if ($item['pricing_type'] === 'subscription'): ?>
                                                <span class="badge badge-success">Monthly</span>
                                            <?php else: ?>
                                                <span class="badge badge-info">One‑time</span>
                                            <?php endif; ?>
                                        </td>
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
                            <span>Total due now</span>
                            <span><?= format_price($total) ?></span>
                        </div>

                        <form method="post" class="coupon-form">
                            <input type="text" name="coupon_code" placeholder="Coupon code">
                            <button type="submit" name="apply_coupon">Apply</button>
                        </form>

                        <?php if ($hasSubscription): ?>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> You have a monthly subscription in your cart. You will be billed today for the first month and then recurringly.
                            </div>
                        <?php endif; ?>

                        <div class="legal-note">
                            <small>South African consumers: You have a <strong>7‑day cooling‑off period</strong> (Consumer Protection Act) for once‑off purchases. For subscriptions, you may cancel anytime. <a href="/pages/terms.php">Terms</a> apply.</small>
                        </div>

                        <div class="cart-actions">
                            <a href="plans.php" class="btn-secondary">Continue Shopping</a>
                            <a href="specify.php" class="btn-primary">Proceed to Specifications</a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>
    <?php include '../assets/footer.php'; ?>
</body>
</html>
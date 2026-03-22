<?php
require_once '../includes/config.php';
require_once '../includes/classes/Auth.php';
require_once '../includes/classes/Subscription.php';
require_once '../includes/classes/Payment.php';
$auth = new Auth();
$auth->requireLogin();
$sub = new Subscription();
$userId = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf($_POST['csrf_token'])) {
        setFlash('error', 'Invalid CSRF token');
    } else if (empty($_SESSION['cart'])) {
        setFlash('error', 'No package selected');
    } else {
        $packageId = (int)$_SESSION['cart'][0];
        $package = $sub->getPackage($packageId);
        if ($package) {
            $total = $package['price'];
            // Coupon logic
            $discount = 0;
            $couponCode = trim($_POST['coupon'] ?? '');
            if (!empty($couponCode)) {
                try {
$db = Database::getInstance();
$stmt = $db->prepare("SELECT discount_percent FROM coupons WHERE code = ? AND expires_at > NOW() AND uses_left > 0");
                    $stmt->execute([$couponCode]);
                    $coupon = $stmt->fetch(PDO::FETCH_ASSOC);
                    if ($coupon) {
                        $discount = $total * ($coupon['discount_percent'] / 100);
                        // Decrement uses
$stmt = $db->prepare("UPDATE coupons SET uses_left = uses_left - 1 WHERE code = ?");
                        $stmt->execute([$couponCode]);
                    } else {
                        setFlash('error', 'Invalid or expired coupon');
                        redirect('/billing/subscribe.php');
                    }
                } catch (Exception $e) {
                    log_error('Coupon validation failed', ['coupon' => $couponCode, 'error' => $e->getMessage()]);
                    setFlash('error', 'Coupon validation error');
                    redirect('/billing/subscribe.php');
                }
            }
            $vat = $total * 0.15; // 15% VAT
            $finalTotal = $total - $discount + $vat;
            $orderId = $sub->createOrder($userId, $packageId, $total, $couponCode, $discount, $vat);
            $paymentId = (new Payment())->createPayment($orderId, $finalTotal);
            unset($_SESSION['cart']);
            $user = $auth->getUser();
            echo generate_payfast_form($orderId, $finalTotal, $package['tier'] . ' Package', $user['name'], $user['email']);
            exit;
        }
    }
    redirect('/billing/subscribe.php');
}

$industries = $sub->getAllIndustries();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Subscribe – <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../assets/header.php'; ?>
    <main class="container">
        <h1>Review Subscription</h1>
        <?php if ($errors = getFlash('error')): ?>
            <?php foreach ($errors as $error): ?>
                <div class="alert error"><?= htmlspecialchars($error) ?></div>
            <?php endforeach; ?>
        <?php endif; ?>
        <div class="checkout-form">
            <?php if (!empty($_SESSION['cart'])): ?>
                <?php $pkg = $sub->getPackage((int)$_SESSION['cart'][0]); ?>
                <h3>Selected: <?= htmlspecialchars($pkg['tier'] ?? 'Package') ?> - <?= format_price($pkg['price'] ?? 0) ?></h3>
            <?php endif; ?>
            <form method="post">
                <?= csrf_token_input(); ?>
                <input type="text" name="coupon" placeholder="Coupon code (optional)"><br>
                <button type="submit" class="btn-primary">Proceed to Payment</button>
            </form>
        </div>
    </main>
    <?php include '../assets/footer.php'; ?>
</body>
</html>


<?php
// billing/pay.php
require_once '../includes/config.php';
require_once '../includes/classes/Auth.php';
require_once '../includes/classes/Subscription.php';

$auth = new Auth();
$auth->requireLogin();

$orderId = (int)($_GET['order'] ?? 0);
if (!$orderId) {
    set_flash('error', 'Invalid order.');
    redirect('/billing/cart.php');
}

$sub = new Subscription();
$order = $sub->getOrder($orderId);
if (!$order || $order['user_id'] != $_SESSION['user_id']) {
    set_flash('error', 'Order not found.');
    redirect('/billing/cart.php');
}

// Check if already paid (avoid double payment)
if ($order['status'] === 'paid') {
    set_flash('info', 'This order has already been paid.');
    redirect('/app/dashboard.php');
}

$user = $auth->getUser();

// Determine pricing type and amount
$isSubscription = ($order['pricing_type'] === 'subscription');
$amount = $order['total']; // first payment amount
$monthlyPrice = $order['monthly_price'] ?? null;

// Build PayFast data array
$pfData = [
    'merchant_id' => PF_MERCHANT_ID,
    'merchant_key' => PF_MERCHANT_KEY,
    'return_url' => PF_RETURN_URL,
    'cancel_url' => PF_CANCEL_URL,
    'notify_url' => PF_NOTIFY_URL,
    'm_payment_id' => $orderId,
    'amount' => number_format($amount, 2, '.', ''),
    'item_name' => $order['industry_name'] . ' - ' . $order['tier'],
    'name_first' => $user['name'],
    'email_address' => $user['email'],
];

// Add subscription parameters if needed
if ($isSubscription && $monthlyPrice > 0) {
    $pfData['subscription_type'] = '1';
    $pfData['recurring_amount'] = number_format($monthlyPrice, 2, '.', '');
    $pfData['frequency'] = '3';      // 3 = monthly (PayFast codes)
    $pfData['cycles'] = '0';         // 0 = indefinite
    $pfData['billing_date'] = date('Y-m-d'); // first payment today
}

// Optional passphrase
if (defined('PF_PASSPHRASE') && PF_PASSPHRASE) {
    $pfData['passphrase'] = PF_PASSPHRASE;
}

// Determine action URL
$action = PF_SANDBOX ? 'https://sandbox.payfast.co.za/eng/process' : 'https://www.payfast.co.za/eng/process';

// Build form
$formHtml = '<form action="' . $action . '" method="post" id="payfast_form">';
foreach ($pfData as $key => $val) {
    $formHtml .= '<input type="hidden" name="' . $key . '" value="' . htmlspecialchars($val) . '">';
}
$formHtml .= '<button type="submit" class="btn-primary">Pay Now</button>';
$formHtml .= '</form>';

// Redirect automatically via JS
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Redirecting to PayFast...</title>
    <style>
        body {
            background: #0A0A2A;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            font-family: 'Inter', sans-serif;
            color: white;
            text-align: center;
        }
        .loader {
            text-align: center;
        }
        .spinner {
            border: 4px solid rgba(255,255,255,0.3);
            border-top: 4px solid var(--primary);
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 20px auto;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="loader">
        <div class="spinner"></div>
        <p>Redirecting to secure payment gateway...</p>
        <?= $formHtml ?>
    </div>
    <script>document.getElementById('payfast_form').submit();</script>
</body>
</html>
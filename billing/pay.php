<?php
require_once '../includes/config.php';
require_once '../includes/classes/Auth.php';
require_once '../includes/classes/Subscription.php';

$auth = new Auth();
$auth->requireLogin();

$orderId = (int)($_GET['order'] ?? 0);
if (!$orderId) {
    redirect('/billing/cart.php');
}

$sub = new Subscription();
$order = $sub->getOrder($orderId);
if (!$order || $order['user_id'] != $_SESSION['user_id']) {
    die('Invalid order.');
}

$user = $auth->getUser();
$itemName = $order['industry_name'] . ' - ' . $order['tier'];
$amount = $order['total'];
$firstName = $user['name'];
$email = $user['email'];

$payfastForm = generate_payfast_form($orderId, $amount, $itemName, $firstName, $email);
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
    </div>
    <?= $payfastForm ?>
    <script>document.getElementById('payfast_form').submit();</script>
</body>
</html>
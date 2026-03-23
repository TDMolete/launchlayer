<?php
// billing/webhook.php – PayFast ITN endpoint
require_once '../includes/config.php';
require_once '../includes/classes/Subscription.php';
require_once '../includes/classes/Payment.php';

// Helper to verify PayFast signature
function verifyPayfastSignature($data, $passphrase = null) {
    $signature = $data['signature'] ?? '';
    unset($data['signature']);
    ksort($data);
    $pfOutput = '';
    foreach ($data as $key => $val) {
        if ($val !== '' && $key !== 'signature') {
            $pfOutput .= $key . '=' . urlencode(trim($val)) . '&';
        }
    }
    $pfOutput = rtrim($pfOutput, '&');
    if ($passphrase !== null) {
        $pfOutput .= '&passphrase=' . urlencode(trim($passphrase));
    }
    $calcSignature = md5($pfOutput);
    return $calcSignature === $signature;
}

// Log incoming data (for debugging)
file_put_contents(__DIR__ . '/payfast.log', date('Y-m-d H:i:s') . " - ITN: " . json_encode($_POST) . "\n", FILE_APPEND);

$data = $_POST;
$orderId = $data['m_payment_id'] ?? 0;
$paymentStatus = $data['payment_status'] ?? '';

// Verify signature (if passphrase is set, use it; otherwise just check existence)
$passphrase = defined('PF_PASSPHRASE') ? PF_PASSPHRASE : null;
if (!verifyPayfastSignature($data, $passphrase)) {
    file_put_contents(__DIR__ . '/payfast.log', date('Y-m-d H:i:s') . " - Signature verification failed\n", FILE_APPEND);
    http_response_code(400);
    echo 'Invalid signature';
    exit;
}

if ($orderId && $paymentStatus === 'COMPLETE') {
    $sub = new Subscription();
    $order = $sub->getOrder($orderId);
    if ($order && $order['status'] === 'pending') {
        $sub->updateOrderStatus($orderId, 'paid');
        $payment = new Payment();
        $payment->createPayment($orderId, $data['amount_gross'], $data['pf_payment_id']);
        // Optional: send confirmation email
        // send_order_confirmation($order['user_id'], $orderId);
        file_put_contents(__DIR__ . '/payfast.log', date('Y-m-d H:i:s') . " - Order $orderId marked paid\n", FILE_APPEND);
    } else {
        file_put_contents(__DIR__ . '/payfast.log', date('Y-m-d H:i:s') . " - Order $orderId already processed or invalid\n", FILE_APPEND);
    }
} else {
    file_put_contents(__DIR__ . '/payfast.log', date('Y-m-d H:i:s') . " - Incomplete or failed payment\n", FILE_APPEND);
}

// Always respond with OK
echo 'OK';
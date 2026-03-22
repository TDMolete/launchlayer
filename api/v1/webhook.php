<?php
require_once '../../includes/config.php';
require_once '../../includes/classes/Database.php';
require_once '../../includes/classes/Subscription.php';
require_once '../../includes/classes/Payment.php';

// Log all incoming data for debugging
file_put_contents(__DIR__ . '/payfast.log', date('Y-m-d H:i:s') . ' - ' . json_encode($_POST) . "\n", FILE_APPEND);

$data = $_POST;
$orderId = $data['m_payment_id'] ?? 0;
$paymentStatus = $data['payment_status'] ?? '';

if ($orderId && $paymentStatus === 'COMPLETE') {
    $sub = new Subscription();
    $order = $sub->getOrder($orderId);
    if ($order && $order['status'] === 'pending') {
        $sub->updateOrderStatus($orderId, 'paid');
        $payment = new Payment();
        $payment->createPayment($orderId, $data['amount_gross'], $data['pf_payment_id']);
        // Optional: send email notification
        // sendOrderConfirmation($order['user_id'], $orderId);
    }
}
// Always respond with 'OK' to acknowledge receipt
echo 'OK';
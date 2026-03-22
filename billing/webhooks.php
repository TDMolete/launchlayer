<?php
require_once '../includes/config.php';
require_once '../includes/classes/Subscription.php';
require_once '../includes/classes/Payment.php';

$data = $_POST;
// Log incoming data (for debugging)
file_put_contents(__DIR__ . '/payfast.log', date('Y-m-d H:i:s') . ' - ' . json_encode($data) . "\n", FILE_APPEND);

$orderId = $data['m_payment_id'] ?? 0;
$paymentStatus = $data['payment_status'] ?? '';

if ($orderId && $paymentStatus === 'COMPLETE') {
    $sub = new Subscription();
    $order = $sub->getOrder($orderId);
    if ($order && $order['status'] === 'pending') {
        $sub->updateOrderStatus($orderId, 'paid');
        $payment = new Payment();
        $payment->createPayment($orderId, $data['amount_gross'], $data['pf_payment_id']);
        // Optional: send confirmation email
        // send_order_confirmation($order['user_id'], $orderId);
    }
}
echo 'OK';
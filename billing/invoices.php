<?php
require_once '../includes/config.php';
require_once '../includes/classes/Auth.php';
require_once '../includes/classes/Subscription.php';
require_once '../includes/classes/Payment.php';

$auth = new Auth();
$sub = new Subscription();
$paymentModel = new Payment();

// Handle PayFast return (if m_payment_id present)
if (isset($_GET['m_payment_id'])) {
    $orderId = (int)$_GET['m_payment_id'];
    $paymentStatus = $_GET['payment_status'] ?? '';
    $amount = $_GET['amount_gross'] ?? null;
    $transactionId = $_GET['pf_payment_id'] ?? null;

    // Log for debugging (optional)
    file_put_contents(__DIR__ . '/payfast.log', date('Y-m-d H:i:s') . " - Return: " . json_encode($_GET) . "\n", FILE_APPEND);

    if ($orderId && $paymentStatus === 'COMPLETE') {
        $order = $sub->getOrder($orderId);
        if ($order && $order['status'] === 'pending') {
            // Update order status
            $sub->updateOrderStatus($orderId, 'paid');
            // Record payment
            $paymentModel->createPayment($orderId, $amount, $transactionId);
            // Optionally send confirmation email
            // send_order_confirmation($order['user_id'], $orderId);
            set_flash('success', 'Payment successful! Your order has been confirmed.');
        } else {
            set_flash('info', 'This order has already been processed.');
        }
        // Redirect to the invoice page for this order (so user can view)
        redirect('/billing/invoices.php?order=' . $orderId);
    } else {
        set_flash('error', 'Payment was not successful. Please try again or contact support.');
        redirect('/billing/cart.php');
    }
}

// If viewing a specific order invoice
if (isset($_GET['order'])) {
    $orderId = (int)$_GET['order'];
    $auth->requireLogin(); // must be logged in
    $order = $sub->getOrder($orderId);
    if (!$order || $order['user_id'] != $_SESSION['user_id']) {
        set_flash('error', 'Order not found.');
        redirect('/app/dashboard.php');
    }
    // Get payment details (optional)
    $payment = $paymentModel->getPaymentByOrder($orderId);
    $user = $auth->getUser();
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Invoice #<?= $orderId ?> – <?= SITE_NAME ?></title>
        <?= css('style.css') ?>
        <?= css('app.css') ?>
        <style>
            .invoice-container {
                max-width: 800px;
                margin: 2rem auto;
            }
            .invoice-header {
                display: flex;
                justify-content: space-between;
                margin-bottom: 2rem;
                border-bottom: 1px solid var(--border-soft);
                padding-bottom: 1rem;
            }
            .invoice-details {
                margin-bottom: 2rem;
            }
            .invoice-items {
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 2rem;
            }
            .invoice-items th, .invoice-items td {
                padding: 0.75rem;
                text-align: left;
                border-bottom: 1px solid var(--border-soft);
            }
            .invoice-total {
                text-align: right;
                font-weight: bold;
            }
            .invoice-specs {
                background: var(--bg-cloud);
                padding: 1rem;
                border-radius: var(--radius-md);
                margin-top: 2rem;
            }
        </style>
    </head>
    <body>
        <?php include '../assets/header.php'; ?>
        <main>
            <div class="container">
                <div class="invoice-container">
                    <div class="invoice-header">
                        <div>
                            <h1>Invoice</h1>
                            <p>Order #<?= $orderId ?></p>
                        </div>
                        <div class="text-right">
                            <img src="<?= asset('images/logo.png') ?>" alt="<?= SITE_NAME ?>" style="max-height: 50px;">
                        </div>
                    </div>
                    <div class="invoice-details">
                        <p><strong>Date:</strong> <?= format_date($order['created_at']) ?></p>
                        <p><strong>Status:</strong> <span class="badge badge-<?= $order['status'] ?>"><?= ucfirst($order['status']) ?></span></p>
                        <p><strong>Customer:</strong> <?= htmlspecialchars($user['name']) ?></p>
                        <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
                    </div>
                    <table class="invoice-items">
                        <thead>
                            <tr><th>Description</th><th>Amount</th> </thead>
                        <tbody>
                            <tr>
                                <td><?= htmlspecialchars($order['industry_name'] . ' – ' . $order['tier']) ?>
                                    <?php if ($order['pricing_type'] === 'subscription'): ?>
                                        <br><small>Monthly subscription (recurring)</small>
                                    <?php endif; ?>
                                </td>
                                <td><?= format_price($order['total']) ?></td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="invoice-total">
                        <strong>Total:</strong> <?= format_price($order['total']) ?>
                    </div>
                    <?php if ($order['specs']): ?>
                        <div class="invoice-specs">
                            <h3>Website Specifications</h3>
                            <pre><?= json_encode($order['specs'], JSON_PRETTY_PRINT) ?></pre>
                        </div>
                    <?php endif; ?>
                    <div class="text-center mt-3">
                        <a href="/app/dashboard.php" class="btn-secondary">Back to Dashboard</a>
                        <a href="#" class="btn-primary" onclick="window.print();">Print Invoice</a>
                    </div>
                </div>
            </div>
        </main>
        <?php include '../assets/footer.php'; ?>
    </body>
    </html>
    <?php
    exit;
}

// If no order ID and no PayFast data, redirect to dashboard
set_flash('error', 'Invalid invoice request.');
redirect('/app/dashboard.php');
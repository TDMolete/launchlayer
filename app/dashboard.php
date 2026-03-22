<?php
require_once '../includes/config.php';
require_once '../includes/classes/Auth.php';
require_once '../includes/classes/Subscription.php';
$auth = new Auth();
$auth->requireLogin();
$sub = new Subscription();
$orders = $sub->getUserOrders($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard – <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <?php include '../assets/header.php'; ?>
    <main>
        <div class="container">
            <h1>My Dashboard</h1>
            <h2>My Orders</h2>
            <?php if (empty($orders)): ?>
                <p>You haven't purchased any packages yet. <a href="../billing/plans.php">Browse plans</a></p>
            <?php else: ?>
                <table border="1" cellpadding="10">
                    <thead>
                        <tr><th>Order ID</th><th>Package</th><th>Amount</th><th>Status</th><th>Date</th><th>Invoice</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                        <tr>
                            <td>#<?= $order['id'] ?></td>
                            <td><?= htmlspecialchars($order['industry_name'] ?? '') ?> – <?= htmlspecialchars($order['tier'] ?? '') ?></td>
                            <td><?= format_price($order['total']) ?></td>
                            <td><?= ucfirst($order['status']) ?></td>
                            <td><?= date('d M Y', strtotime($order['created_at'])) ?></td>
                            <td><a href="../billing/invoices.php?order=<?= $order['id'] ?>">View Invoice</a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </main>
    <?php include '../assets/footer.php'; ?>
</body>
</html>


<?php
require_once '../includes/config.php';
require_once '../includes/classes/Auth.php';
require_once '../includes/classes/Subscription.php';

$auth = new Auth();
$auth->requireLogin();

// Redirect admin to admin panel
if ($auth->isAdmin()) redirect('/admin/index.php');

$sub = new Subscription();
$user = $auth->getUser();
$orders = $sub->getUserOrders($_SESSION['user_id']);

// Stats
$totalOrders = count($orders);
$totalSpent = array_sum(array_column($orders, 'total'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard – <?= SITE_NAME ?></title>
    <?= css('style.css') ?>
    <?= css('app.css') ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="dashboard-layout">
        <?php include '../assets/sidebar.php'; ?>
        <main class="main-content">
            <h1>Welcome, <?= htmlspecialchars($user['name']) ?></h1>
            <div class="stats-grid">
                <div class="stat-card">
                    <i class="fas fa-shopping-cart"></i>
                    <h3>Total Orders</h3>
                    <div class="stat-number"><?= $totalOrders ?></div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-chart-line"></i>
                    <h3>Total Spent</h3>
                    <div class="stat-number"><?= format_price($totalSpent) ?></div>
                </div>
            </div>

            <h2>Recent Orders</h2>
            <?php if (empty($orders)): ?>
                <p>You have no orders yet. <a href="/billing/plans.php">Browse packages</a></p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr><th>Order ID</th><th>Package</th><th>Amount</th><th>Status</th><th>Date</th><th>Invoice</th> </thead>
                        <tbody>
                            <?php foreach (array_slice($orders, 0, 5) as $order): ?>
                            <tr>
                                <td>#<?= $order['id'] ?></td>
                                <td><?= htmlspecialchars($order['industry_name'] . ' – ' . $order['tier']) ?></td>
                                <td><?= format_price($order['total']) ?></td>
                                <td><span class="badge badge-<?= $order['status'] ?>"><?= ucfirst($order['status']) ?></span></td>
                                <td><?= format_date($order['created_at']) ?></td>
                                <td><a href="invoice.php?order=<?= $order['id'] ?>" class="btn-small">View PDF</a></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
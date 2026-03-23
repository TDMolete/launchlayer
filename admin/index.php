<?php
require_once '../includes/config.php';
require_once '../includes/classes/Auth.php';
require_once '../includes/classes/Subscription.php';

$auth = new Auth();
$auth->requireAdmin();

$db = Database::getInstance();

// Stats
$totalUsers = $db->query("SELECT COUNT(*) FROM users WHERE role='customer'")->fetchColumn();
$totalOrders = $db->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalRevenue = $db->query("SELECT SUM(total) FROM orders WHERE status='paid'")->fetchColumn();
$pendingOrders = $db->query("SELECT COUNT(*) FROM orders WHERE status='pending'")->fetchColumn();

// Recent orders
$recentOrders = $db->query("SELECT o.*, u.name as user_name, p.tier, i.name as industry_name 
                            FROM orders o 
                            JOIN users u ON o.user_id = u.id 
                            JOIN pricing_packages p ON o.package_id = p.id 
                            JOIN industries i ON p.industry_id = i.id 
                            ORDER BY o.created_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard – <?= SITE_NAME ?></title>
    <?= css('style.css') ?>
    <?= css('app.css') ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="dashboard-layout">
        <?php include '../assets/sidebar.php'; ?>
        <main class="main-content">
            <h1>Admin Dashboard</h1>
            <div class="stats-grid">
                <div class="stat-card">
                    <i class="fas fa-users"></i>
                    <h3>Total Customers</h3>
                    <div class="stat-number"><?= $totalUsers ?></div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-shopping-cart"></i>
                    <h3>Total Orders</h3>
                    <div class="stat-number"><?= $totalOrders ?></div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-chart-line"></i>
                    <h3>Revenue</h3>
                    <div class="stat-number"><?= format_price($totalRevenue) ?></div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-clock"></i>
                    <h3>Pending Orders</h3>
                    <div class="stat-number"><?= $pendingOrders ?></div>
                </div>
            </div>

            <h2>Recent Orders</h2>
            <?php if (empty($recentOrders)): ?>
                <p>No orders yet.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr><th>ID</th><th>Customer</th><th>Package</th><th>Amount</th><th>Status</th><th>Date</th><th>Action</th> </thead>
                        <tbody>
                            <?php foreach ($recentOrders as $order): ?>
                            <tr>
                                <td>#<?= $order['id'] ?></td>
                                <td><?= htmlspecialchars($order['user_name']) ?></td>
                                <td><?= htmlspecialchars($order['industry_name'] . ' – ' . $order['tier']) ?></td>
                                <td><?= format_price($order['total']) ?></td>
                                <td><span class="badge badge-<?= $order['status'] ?>"><?= ucfirst($order['status']) ?></span></td>
                                <td><?= format_date($order['created_at']) ?></td>
                                <td><a href="order-details.php?id=<?= $order['id'] ?>" class="btn-small">View</a></td>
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
<?php
require_once '../includes/config.php';
require_once '../includes/classes/Auth.php';
require_once '../includes/classes/Subscription.php';

$auth = new Auth();
$auth->requireAdmin(); // ensures logged in as admin

$sub = new Subscription();
$db = Database::getInstance();

// Fetch stats
$totalUsers = $db->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();
$totalOrders = $db->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalRevenue = $db->query("SELECT SUM(total) FROM orders WHERE status = 'paid'")->fetchColumn();
$pendingOrders = $db->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();

// Recent orders
$recentOrders = $db->query("SELECT o.*, u.name as user_name, p.tier, i.name as industry_name FROM orders o JOIN users u ON o.user_id = u.id JOIN pricing_packages p ON o.package_id = p.id JOIN industries i ON p.industry_id = i.id ORDER BY o.created_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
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
    <?php include '../assets/header.php'; ?>
    <main>
        <div class="container">
            <h1>Admin Dashboard</h1>
            <div class="admin-stats">
                <div class="admin-card">
                    <i class="fas fa-users"></i>
                    <div class="number"><?= $totalUsers ?></div>
                    <p>Customers</p>
                </div>
                <div class="admin-card">
                    <i class="fas fa-shopping-cart"></i>
                    <div class="number"><?= $totalOrders ?></div>
                    <p>Total Orders</p>
                </div>
                <div class="admin-card">
                    <i class="fas fa-chart-line"></i>
                    <div class="number"><?= format_price($totalRevenue) ?></div>
                    <p>Revenue</p>
                </div>
                <div class="admin-card">
                    <i class="fas fa-clock"></i>
                    <div class="number"><?= $pendingOrders ?></div>
                    <p>Pending Orders</p>
                </div>
            </div>

            <h2>Recent Orders</h2>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr><th>Order ID</th><th>Customer</th><th>Package</th><th>Amount</th><th>Status</th><th>Date</th><th>Action</th> </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentOrders as $order): ?>
                            <tr>
                                <td>#<?= $order['id'] ?></td>
                                <td><?= htmlspecialchars($order['user_name']) ?></td>
                                <td><?= htmlspecialchars($order['industry_name'] . ' – ' . $order['tier']) ?></td>
                                <td><?= format_price($order['total']) ?></td>
                                <td><?= ucfirst($order['status']) ?></td>
                                <td><?= format_date($order['created_at']) ?></td>
                                <td><a href="order-details.php?id=<?= $order['id'] ?>" class="btn-small">View</a></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($recentOrders)): ?>
                            <tr><td colspan="7">No orders found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="mt-3 text-center">
                <a href="users.php" class="btn-primary">Manage Users</a>
                <a href="plans.php" class="btn-primary">Manage Plans</a>
                <a href="metrics.php" class="btn-primary">View Metrics</a>
            </div>
        </div>
    </main>
    <?php include '../assets/footer.php'; ?>
</body>
</html>
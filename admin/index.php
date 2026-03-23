<?php
require_once '../includes/config.php';
require_once '../includes/classes/Auth.php';
require_once '../includes/classes/Subscription.php';

$auth = new Auth();
$auth->requireAdmin();

$sub = new Subscription();
$db = Database::getInstance();

// Stats
$totalUsers = $db->query("SELECT COUNT(*) FROM users WHERE role='customer'")->fetchColumn();
$totalOrders = $db->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalRevenue = $db->query("SELECT SUM(total) FROM orders WHERE status='paid'")->fetchColumn();
$pendingOrders = $db->query("SELECT COUNT(*) FROM orders WHERE status='pending'")->fetchColumn();

// Recent orders with user details
$recentOrders = $db->query("SELECT o.*, u.name as user_name, p.tier, i.name as industry_name 
                            FROM orders o 
                            JOIN users u ON o.user_id = u.id 
                            JOIN pricing_packages p ON o.package_id = p.id 
                            JOIN industries i ON p.industry_id = i.id 
                            ORDER BY o.created_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);

// Simple monthly revenue (last 6 months)
$monthlyRevenue = $db->query("SELECT DATE_FORMAT(created_at, '%b %Y') as month, SUM(total) as revenue 
                              FROM orders WHERE status='paid' 
                              GROUP BY month ORDER BY created_at DESC LIMIT 6")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard – <?= SITE_NAME ?></title>
    <?= css('style.css') ?>
    <?= css('app.css') ?>
    <?= css('responsive.css') ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="dashboard-layout">
        <?php include '../assets/sidebar.php'; ?>
        <main class="main-content">
            <button class="sidebar-toggle" id="sidebarToggle" aria-label="Open sidebar">
                <i class="fas fa-bars"></i>
            </button>

            <div class="welcome-header slide-up">
                <h1>Admin Dashboard</h1>
                <p>Welcome back, <?= htmlspecialchars($_SESSION['user_name']) ?></p>
            </div>

            <!-- Stats Grid -->
            <div class="stats-grid fade-in">
                <div class="stat-card glass-card">
                    <i class="fas fa-users"></i>
                    <h3>Total Customers</h3>
                    <div class="stat-number"><?= $totalUsers ?></div>
                </div>
                <div class="stat-card glass-card">
                    <i class="fas fa-shopping-cart"></i>
                    <h3>Total Orders</h3>
                    <div class="stat-number"><?= $totalOrders ?></div>
                </div>
                <div class="stat-card glass-card">
                    <i class="fas fa-chart-line"></i>
                    <h3>Revenue</h3>
                    <div class="stat-number"><?= format_price($totalRevenue) ?></div>
                </div>
                <div class="stat-card glass-card">
                    <i class="fas fa-clock"></i>
                    <h3>Pending Orders</h3>
                    <div class="stat-number"><?= $pendingOrders ?></div>
                </div>
            </div>

            <!-- Two‑Column Layout -->
            <div class="dashboard-grid">
                <!-- Revenue Chart (simple bar) -->
                <div class="dashboard-card glass-card fade-in">
                    <div class="card-header">
                        <h2>Monthly Revenue (last 6 months)</h2>
                    </div>
                    <div class="revenue-chart">
                        <?php if ($monthlyRevenue): ?>
                            <div class="chart-bars">
                                <?php foreach (array_reverse($monthlyRevenue) as $row): ?>
                                    <div class="chart-bar">
                                        <div class="bar" style="height: <?= min(100, ($row['revenue'] / max(array_column($monthlyRevenue, 'revenue'))) * 100) ?>px;"></div>
                                        <span><?= $row['month'] ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p>No revenue data yet.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Recent Orders -->
                <div class="dashboard-card glass-card fade-in">
                    <div class="card-header">
                        <h2>Recent Orders</h2>
                        <a href="/admin/orders.php" class="btn-small">View All</a>
                    </div>
                    <div class="table-responsive">
                        <table class="data-table compact">
                            <thead>
                                <tr><th>ID</th><th>Customer</th><th>Package</th><th>Amount</th><th>Status</th><th>Date</th> </thead>
                            <tbody>
                                <?php foreach ($recentOrders as $order): ?>
                                <tr>
                                    <td>#<?= $order['id'] ?></td>
                                    <td><?= htmlspecialchars($order['user_name']) ?></td>
                                    <td><?= htmlspecialchars($order['industry_name'] . ' – ' . $order['tier']) ?></td>
                                    <td><?= format_price($order['total']) ?></td>
                                    <td><span class="badge badge-<?= $order['status'] ?>"><?= ucfirst($order['status']) ?></span></td>
                                    <td><?= format_date($order['created_at']) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="dashboard-card glass-card slide-up">
                <div class="card-header">
                    <h2>Quick Admin Actions</h2>
                </div>
                <div class="quick-actions-grid">
                    <a href="/admin/users.php" class="action-card">
                        <i class="fas fa-users"></i>
                        <span>Manage Users</span>
                    </a>
                    <a href="/admin/plans.php" class="action-card">
                        <i class="fas fa-tag"></i>
                        <span>Manage Plans</span>
                    </a>
                    <a href="/admin/metrics.php" class="action-card">
                        <i class="fas fa-chart-bar"></i>
                        <span>Analytics</span>
                    </a>
                    <a href="/admin/settings.php" class="action-card">
                        <i class="fas fa-cog"></i>
                        <span>Settings</span>
                    </a>
                    <a href="/pages/learn.php" class="action-card">
                        <i class="fas fa-book"></i>
                        <span>Learn</span>
                    </a>
                </div>
            </div>
        </main>
    </div>

    <?= js('dashboard.js') ?>
</body>
</html>
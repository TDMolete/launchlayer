<?php
require_once '../includes/config.php';
require_once '../includes/classes/Auth.php';
require_once '../includes/classes/Subscription.php';

$auth = new Auth();
$auth->requireLogin();

if ($auth->isAdmin()) redirect('/admin/index.php');

$sub = new Subscription();
$user = $auth->getUser();
$orders = $sub->getUserOrders($_SESSION['user_id']);

$totalOrders = count($orders);
$totalSpent = array_sum(array_column($orders, 'total'));

// Prepare data for recent orders
$recentOrders = array_slice($orders, 0, 5);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard – <?= SITE_NAME ?></title>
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

            <!-- Welcome Header -->
            <div class="welcome-header slide-up">
                <h1>Welcome back, <?= htmlspecialchars($user['name']) ?> 👋</h1>
                <p>Here's what's happening with your digital presence.</p>
            </div>

            <!-- Stats Grid -->
            <div class="stats-grid fade-in">
                <div class="stat-card glass-card">
                    <i class="fas fa-shopping-cart"></i>
                    <h3>Total Orders</h3>
                    <div class="stat-number"><?= $totalOrders ?></div>
                </div>
                <div class="stat-card glass-card">
                    <i class="fas fa-chart-line"></i>
                    <h3>Total Spent</h3>
                    <div class="stat-number"><?= format_price($totalSpent) ?></div>
                </div>
                <div class="stat-card glass-card">
                    <i class="fas fa-clock"></i>
                    <h3>Account Age</h3>
                    <div class="stat-number"><?= floor((time() - strtotime($user['created_at'])) / 86400) ?> days</div>
                </div>
                <div class="stat-card glass-card">
                    <i class="fas fa-rocket"></i>
                    <h3>Active Packages</h3>
                    <div class="stat-number"><?= count(array_filter($orders, fn($o) => $o['status'] === 'paid')) ?></div>
                </div>
            </div>

            <!-- Two‑Column Layout -->
            <div class="dashboard-grid">
                <!-- Recent Orders Section -->
                <div class="dashboard-card glass-card fade-in">
                    <div class="card-header">
                        <h2>Recent Orders</h2>
                        <a href="/billing/invoices.php" class="btn-small">View All</a>
                    </div>
                    <?php if (empty($recentOrders)): ?>
                        <p>You have no orders yet. <a href="/billing/plans.php">Browse packages</a></p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="data-table compact">
                                <thead>
                                    <tr><th>Order ID</th><th>Package</th><th>Amount</th><th>Status</th><th>Date</th><th>Invoice</th> </thead>
                                <tbody>
                                    <?php foreach ($recentOrders as $order): ?>
                                    <tr>
                                        <td>#<?= $order['id'] ?></td>
                                        <td><?= htmlspecialchars($order['industry_name'] . ' – ' . $order['tier']) ?></td>
                                        <td><?= format_price($order['total']) ?></td>
                                        <td><span class="badge badge-<?= $order['status'] ?>"><?= ucfirst($order['status']) ?></span></td>
                                        <td><?= format_date($order['created_at']) ?></td>
                                        <td><a href="invoice.php?order=<?= $order['id'] ?>" class="btn-small"><i class="fas fa-download"></i> PDF</a></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Quick Actions -->
                <div class="dashboard-card glass-card fade-in">
                    <div class="card-header">
                        <h2>Quick Actions</h2>
                    </div>
                    <div class="quick-actions-grid">
                        <a href="profile.php" class="action-card">
                            <i class="fas fa-user-edit"></i>
                            <span>Update Profile</span>
                        </a>
                        <a href="integrations.php" class="action-card">
                            <i class="fas fa-plug"></i>
                            <span>Integrations</span>
                        </a>
                        <a href="settings.php" class="action-card">
                            <i class="fas fa-book"></i>
                            <span>Settings</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Activity Feed (optional) -->
            <div class="dashboard-card glass-card slide-up">
                <div class="card-header">
                    <h2>Recent Activity</h2>
                </div>
                <div class="activity-feed">
                    <div class="activity-item">
                        <i class="fas fa-check-circle"></i>
                        <div>
                            <strong>Account created</strong>
                            <p><?= format_date($user['created_at']) ?></p>
                        </div>
                    </div>
                    <?php if ($totalOrders > 0): ?>
                    <div class="activity-item">
                        <i class="fas fa-credit-card"></i>
                        <div>
                            <strong>Last order</strong>
                            <p><?= format_date($orders[0]['created_at']) ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <?= js('dashboard.js') ?>
</body>
</html>
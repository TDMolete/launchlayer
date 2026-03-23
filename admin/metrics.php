<?php
require_once '../includes/config.php';
require_once '../includes/classes/Auth.php';

$auth = new Auth();
$auth->requireAdmin();

$db = Database::getInstance();

// Monthly orders (last 12 months)
$monthlyOrders = $db->query("SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as total 
                              FROM orders 
                              WHERE created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH) 
                              GROUP BY month ORDER BY month")->fetchAll(PDO::FETCH_ASSOC);

// Monthly revenue (last 12 months)
$monthlyRevenue = $db->query("SELECT DATE_FORMAT(created_at, '%Y-%m') as month, SUM(total) as revenue 
                               FROM orders 
                               WHERE status='paid' AND created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH) 
                               GROUP BY month ORDER BY month")->fetchAll(PDO::FETCH_ASSOC);

// Popular industries (by order count)
$popularIndustries = $db->query("SELECT i.name, COUNT(o.id) as orders 
                                  FROM industries i 
                                  JOIN pricing_packages p ON i.id = p.industry_id 
                                  JOIN orders o ON p.id = o.package_id 
                                  GROUP BY i.id 
                                  ORDER BY orders DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);

// Package tier performance
$tierPerformance = $db->query("SELECT p.tier, COUNT(o.id) as orders, SUM(o.total) as revenue 
                                FROM pricing_packages p 
                                JOIN orders o ON p.id = o.package_id 
                                GROUP BY p.tier")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Analytics – <?= SITE_NAME ?></title>
    <?= css('style.css') ?>
    <?= css('app.css') ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="dashboard-layout">
        <?php include '../assets/sidebar.php'; ?>
        <main class="main-content">
            <h1>Analytics Dashboard</h1>
            <div class="stats-grid">
                <div class="stat-card">
                    <i class="fas fa-chart-line"></i>
                    <h3>Total Orders (12m)</h3>
                    <div class="stat-number"><?= array_sum(array_column($monthlyOrders, 'total')) ?></div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-chart-bar"></i>
                    <h3>Total Revenue (12m)</h3>
                    <div class="stat-number"><?= format_price(array_sum(array_column($monthlyRevenue, 'revenue'))) ?></div>
                </div>
            </div>

            <div class="grid-2">
                <div class="card">
                    <h3>Monthly Orders</h3>
                    <canvas id="ordersChart" height="200"></canvas>
                </div>
                <div class="card">
                    <h3>Monthly Revenue (ZAR)</h3>
                    <canvas id="revenueChart" height="200"></canvas>
                </div>
            </div>
            <div class="grid-2 mt-3">
                <div class="card">
                    <h3>Popular Industries</h3>
                    <canvas id="industriesChart" height="200"></canvas>
                </div>
                <div class="card">
                    <h3>Package Tier Performance</h3>
                    <canvas id="tierChart" height="200"></canvas>
                </div>
            </div>
        </main>
    </div>

    <script>
        const months = <?= json_encode(array_column($monthlyOrders, 'month')) ?>;
        const ordersData = <?= json_encode(array_column($monthlyOrders, 'total')) ?>;
        const revenueData = <?= json_encode(array_column($monthlyRevenue, 'revenue')) ?>;
        const industries = <?= json_encode(array_column($popularIndustries, 'name')) ?>;
        const industryOrders = <?= json_encode(array_column($popularIndustries, 'orders')) ?>;
        const tiers = <?= json_encode(array_column($tierPerformance, 'tier')) ?>;
        const tierOrders = <?= json_encode(array_column($tierPerformance, 'orders')) ?>;

        // Orders Chart
        new Chart(document.getElementById('ordersChart'), {
            type: 'line',
            data: {
                labels: months,
                datasets: [{
                    label: 'Orders',
                    data: ordersData,
                    borderColor: '#1DBF73',
                    backgroundColor: 'rgba(29,191,115,0.1)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: { responsive: true, maintainAspectRatio: true }
        });

        // Revenue Chart
        new Chart(document.getElementById('revenueChart'), {
            type: 'bar',
            data: {
                labels: months,
                datasets: [{
                    label: 'Revenue (ZAR)',
                    data: revenueData,
                    backgroundColor: '#ff8c42',
                    borderRadius: 4
                }]
            },
            options: { responsive: true }
        });

        // Industries Chart
        new Chart(document.getElementById('industriesChart'), {
            type: 'pie',
            data: {
                labels: industries,
                datasets: [{
                    data: industryOrders,
                    backgroundColor: ['#1DBF73', '#ff8c42', '#3b82f6', '#ef4444', '#8b5cf6']
                }]
            },
            options: { responsive: true }
        });

        // Tier Performance Chart
        new Chart(document.getElementById('tierChart'), {
            type: 'bar',
            data: {
                labels: tiers,
                datasets: [{
                    label: 'Orders',
                    data: tierOrders,
                    backgroundColor: '#1DBF73',
                    borderRadius: 4
                }]
            },
            options: { responsive: true }
        });
    </script>
</body>
</html>
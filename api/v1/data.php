<?php
require_once '../../includes/config.php';
require_once '../../includes/classes/Auth.php';
require_once '../../includes/classes/Database.php';

header('Content-Type: application/json');

$auth = new Auth();
$apiKey = $_SERVER['HTTP_X_API_KEY'] ?? null;
$validApiKey = defined('API_KEY') ? API_KEY : 'dev_key';
$isAuthenticated = false;

if ($apiKey && $apiKey === $validApiKey) {
    $isAuthenticated = true;
} elseif ($auth->isLoggedIn() && $auth->isAdmin()) {
    $isAuthenticated = true;
}

if (!$isAuthenticated) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$db = Database::getInstance();

// Get basic stats
$totalOrders = $db->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalRevenue = $db->query("SELECT SUM(total) FROM orders WHERE status='paid'")->fetchColumn();
$totalCustomers = $db->query("SELECT COUNT(*) FROM users WHERE role='customer'")->fetchColumn();

// Orders per month (last 12 months)
$monthlyOrders = $db->query("SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as count FROM orders WHERE created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH) GROUP BY month ORDER BY month")->fetchAll(PDO::FETCH_ASSOC);

// Revenue per month (paid orders)
$monthlyRevenue = $db->query("SELECT DATE_FORMAT(created_at, '%Y-%m') as month, SUM(total) as revenue FROM orders WHERE status='paid' AND created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH) GROUP BY month ORDER BY month")->fetchAll(PDO::FETCH_ASSOC);

// Popular industries (by orders)
$popularIndustries = $db->query("SELECT i.name, COUNT(o.id) as orders FROM industries i JOIN pricing_packages p ON i.id = p.industry_id JOIN orders o ON p.id = o.package_id GROUP BY i.id ORDER BY orders DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);

// Package tier distribution
$tierDistribution = $db->query("SELECT p.tier, COUNT(o.id) as orders FROM pricing_packages p JOIN orders o ON p.id = o.package_id GROUP BY p.tier")->fetchAll(PDO::FETCH_ASSOC);

$response = [
    'stats' => [
        'total_orders' => (int)$totalOrders,
        'total_revenue' => (float)$totalRevenue,
        'total_customers' => (int)$totalCustomers,
    ],
    'monthly_orders' => $monthlyOrders,
    'monthly_revenue' => $monthlyRevenue,
    'popular_industries' => $popularIndustries,
    'tier_distribution' => $tierDistribution,
];

echo json_encode($response);
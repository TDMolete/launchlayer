<?php
// ajax/change-plan.php – AJAX endpoint to add a package to cart (with pricing type)
require_once '../includes/config.php';
require_once '../includes/classes/Auth.php';
require_once '../includes/classes/Subscription.php';

header('Content-Type: application/json');

$auth = new Auth();
if (!$auth->isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Validate CSRF token
$csrfToken = $_POST['csrf_token'] ?? '';
if (!validate_csrf($csrfToken)) {
    http_response_code(403);
    echo json_encode(['error' => 'Invalid CSRF token']);
    exit;
}

$packageId = (int)($_POST['package_id'] ?? 0);
$pricingType = $_POST['pricing_type'] ?? 'once_off';

if (!$packageId) {
    http_response_code(400);
    echo json_encode(['error' => 'Package ID required']);
    exit;
}

// Verify package exists
$sub = new Subscription();
$package = $sub->getPackage($packageId);
if (!$package) {
    http_response_code(404);
    echo json_encode(['error' => 'Package not found']);
    exit;
}

// Add to cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
$_SESSION['cart'][] = [
    'package_id' => $packageId,
    'pricing_type' => $pricingType
];

echo json_encode(['success' => true, 'message' => 'Package added to cart']);
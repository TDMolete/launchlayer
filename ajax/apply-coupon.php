<?php
// ajax/apply-coupon.php – AJAX endpoint to apply a coupon
require_once '../includes/config.php';
require_once '../includes/classes/Subscription.php';

header('Content-Type: application/json');

$sub = new Subscription();

// Validate CSRF token
$csrfToken = $_POST['csrf_token'] ?? '';
if (!validate_csrf($csrfToken)) {
    http_response_code(403);
    echo json_encode(['error' => 'Invalid CSRF token']);
    exit;
}

$code = sanitize($_POST['code'] ?? '');
if (empty($code)) {
    http_response_code(400);
    echo json_encode(['error' => 'Coupon code required']);
    exit;
}

$coupon = $sub->validateCoupon($code);
if ($coupon) {
    $_SESSION['coupon'] = $coupon;
    echo json_encode(['success' => true, 'message' => 'Coupon applied']);
} else {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid or expired coupon']);
}
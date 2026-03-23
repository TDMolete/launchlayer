<?php
// ajax/update-profile.php – AJAX endpoint to update user profile (name, email, etc.)
require_once '../includes/config.php';
require_once '../includes/classes/Auth.php';
require_once '../includes/classes/Database.php';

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

$name = sanitize($_POST['name'] ?? '');
$email = sanitize($_POST['email'] ?? '');

if (empty($name) || empty($email)) {
    http_response_code(400);
    echo json_encode(['error' => 'Name and email are required']);
    exit;
}

$db = Database::getInstance();

// Check if email already exists for another user
$stmt = $db->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
$stmt->execute([$email, $_SESSION['user_id']]);
if ($stmt->fetch()) {
    http_response_code(409);
    echo json_encode(['error' => 'Email already in use']);
    exit;
}

// Update user
$stmt = $db->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
$success = $stmt->execute([$name, $email, $_SESSION['user_id']]);

if ($success) {
    // Update session data
    $_SESSION['user_name'] = $name;
    $_SESSION['user_email'] = $email;
    echo json_encode(['success' => true, 'message' => 'Profile updated']);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Update failed']);
}
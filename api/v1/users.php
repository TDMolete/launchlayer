<?php
require_once '../../includes/config.php';
require_once '../../includes/classes/Auth.php';
require_once '../../includes/classes/Database.php';

header('Content-Type: application/json');

$auth = new Auth();

// Check authentication (API key or session)
$apiKey = $_SERVER['HTTP_X_API_KEY'] ?? null;
$validApiKey = defined('API_KEY') ? API_KEY : 'dev_key'; // define in config
$isAuthenticated = false;
if ($apiKey && $apiKey === $validApiKey) {
    $isAuthenticated = true;
} elseif ($auth->isLoggedIn()) {
    $isAuthenticated = true;
}

if (!$isAuthenticated) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Determine user ID (from session or request)
$userId = $auth->isLoggedIn() ? $_SESSION['user_id'] : null;
if (!$userId && isset($_GET['user_id'])) {
    $userId = (int)$_GET['user_id'];
    // Admin-only: allow fetching other users
    if ($userId !== $_SESSION['user_id'] && (!$auth->isAdmin())) {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // Fetch user data
    $db = Database::getInstance();
    $stmt = $db->prepare("SELECT id, name, email, role, verified, created_at FROM users WHERE id = ?");
    $stmt->execute([$userId ?: $_SESSION['user_id']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$user) {
        http_response_code(404);
        echo json_encode(['error' => 'User not found']);
        exit;
    }
    echo json_encode($user);
} elseif ($method === 'PUT') {
    // Update user profile
    $input = json_decode(file_get_contents('php://input'), true);
    $name = $input['name'] ?? null;
    $email = $input['email'] ?? null;
    $password = $input['password'] ?? null;

    $db = Database::getInstance();
    $updates = [];
    $params = [];

    if ($name) {
        $updates[] = 'name = ?';
        $params[] = $name;
    }
    if ($email) {
        // Check if email is taken by another user
        $stmt = $db->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->execute([$email, $userId]);
        if ($stmt->fetch()) {
            http_response_code(409);
            echo json_encode(['error' => 'Email already in use']);
            exit;
        }
        $updates[] = 'email = ?';
        $params[] = $email;
    }
    if ($password) {
        $updates[] = 'password = ?';
        $params[] = password_hash($password, PASSWORD_DEFAULT);
    }
    if (empty($updates)) {
        http_response_code(400);
        echo json_encode(['error' => 'No fields to update']);
        exit;
    }

    $params[] = $userId;
    $sql = "UPDATE users SET " . implode(', ', $updates) . " WHERE id = ?";
    $stmt = $db->prepare($sql);
    $success = $stmt->execute($params);

    if ($success) {
        echo json_encode(['success' => true, 'message' => 'User updated']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Update failed']);
    }
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}
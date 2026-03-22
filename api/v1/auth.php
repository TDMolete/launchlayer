<?php
require_once '../../includes/config.php';
require_once '../../includes/classes/Auth.php';
require_once '../../includes/classes/Database.php';

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
if ($method !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$email = $input['email'] ?? '';
$password = $input['password'] ?? '';

$auth = new Auth();
if ($auth->login($email, $password)) {
    // Generate an API key (store in database for user)
    $apiKey = bin2hex(random_bytes(32));
    $db = Database::getInstance();
    $stmt = $db->prepare("UPDATE users SET api_key = :key WHERE id = :id");
    $stmt->execute(['key' => $apiKey, 'id' => $_SESSION['user_id']]);

    echo json_encode([
        'success' => true,
        'api_key' => $apiKey,
        'user' => [
            'id' => $_SESSION['user_id'],
            'name' => $_SESSION['user_name'],
            'role' => $_SESSION['user_role']
        ]
    ]);
} else {
    http_response_code(401);
    echo json_encode(['error' => 'Invalid credentials']);
}
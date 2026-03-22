<?php
header('Content-Type: application/json');
echo json_encode([
    'name' => 'LaunchLayer Digital API',
    'version' => '1.0',
    'endpoints' => [
        '/api/v1/users' => 'User management (GET, PUT)',
        '/api/v1/data' => 'Analytics data (GET)',
        '/api/v1/webhook' => 'PayFast ITN (POST)',
        '/api/v1/auth' => 'Login (POST)'
    ]
]);
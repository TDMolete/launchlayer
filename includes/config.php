<?php
// ======================================================
// LaunchLayer Digital – Configuration File
// ======================================================

// Load environment variables from .env file
$envFile = __DIR__ . '/../.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue; // skip comments
        if (strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);
            if (!empty($key)) {
                putenv("$key=$value");
                $_ENV[$key] = $value;
            }
        }
    }
}

// Helper to get environment variable with default
function env($key, $default = null) {
    $value = getenv($key);
    if ($value === false) {
        $value = $_ENV[$key] ?? null;
    }
    return $value !== null ? $value : $default;
}

// Load Composer autoloader (if vendor folder exists)
$composerAutoload = __DIR__ . '/../vendor/autoload.php';
if (file_exists($composerAutoload)) {
    require_once $composerAutoload;
}

// ---------------------------
// Define Constants
// ---------------------------
define('APP_ENV', env('APP_ENV', 'development'));
define('APP_DEBUG', env('APP_DEBUG', 'true') === 'true');
define('SITE_URL', rtrim(env('APP_URL', 'http://localhost/launchlayer'), '/'));
define('SITE_NAME', env('APP_NAME', 'LaunchLayer Digital'));

// Database
define('DB_HOST', env('DB_HOST', 'localhost'));
define('DB_NAME', env('DB_NAME', 'launchlayer'));
define('DB_USER', env('DB_USER', 'root'));
define('DB_PASS', env('DB_PASS', ''));
define('DB_CHARSET', env('DB_CHARSET', 'utf8mb4'));

// PayFast
define('PF_MERCHANT_ID', env('PF_MERCHANT_ID', '10000100'));
define('PF_MERCHANT_KEY', env('PF_MERCHANT_KEY', '46f0cd694581a'));
define('PF_PASSPHRASE', env('PF_PASSPHRASE', ''));
define('PF_SANDBOX', env('PF_SANDBOX', 'true') === 'true');
define('PF_RETURN_URL', env('PF_RETURN_URL', '/billing/invoices.php'));
define('PF_CANCEL_URL', env('PF_CANCEL_URL', '/billing/cancel.php'));
define('PF_NOTIFY_URL', env('PF_NOTIFY_URL', '/api/v1/webhook.php'));

// Email (SMTP)
define('SMTP_HOST', env('MAIL_HOST', 'smtp.gmail.com'));
define('SMTP_PORT', env('MAIL_PORT', 587));
define('SMTP_USER', env('MAIL_USERNAME', ''));
define('SMTP_PASS', env('MAIL_PASSWORD', ''));
define('SMTP_ENCRYPTION', env('MAIL_ENCRYPTION', 'tls'));
define('SMTP_FROM', env('MAIL_FROM', 'noreply@launchlayer.co.za'));
define('SMTP_FROM_NAME', env('MAIL_FROM_NAME', SITE_NAME));

// Session
define('SESSION_LIFETIME', (int)env('SESSION_LIFETIME', 120));
define('SESSION_NAME', env('SESSION_NAME', 'launchlayer_session'));

// API Key
define('API_KEY', env('API_KEY', 'dev_api_key_12345'));

spl_autoload_register(function ($class) {
    $prefix = 'LaunchLayer\\';
    $base_dir = __DIR__ . '/classes/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

// Error reporting (respect APP_DEBUG)
if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Set timezone
date_default_timezone_set('Africa/Johannesburg');

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(SESSION_LIFETIME * 60, '/');
    session_name(SESSION_NAME);
    session_start();
}

// Load helper functions
require_once __DIR__ . '/functions.php';
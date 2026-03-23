<?php
// ======================================================
// LaunchLayer Digital – Enhanced Helper Functions
// ======================================================

// ========== Debugging ==========
/**
 * Dump and die – for debugging only
 */
function dd(...$vars) {
    echo '<pre style="background:#f4f4f4; border:1px solid #ccc; padding:1rem; margin:1rem; border-radius:4px; font-family:monospace;">';
    foreach ($vars as $var) {
        var_dump($var);
        echo "\n\n";
    }
    echo '</pre>';
    die();
}

// ========== Configuration Helper ==========
/**
 * Get a configuration value (if using config array)
 * @param string $key Dot notation (e.g., 'app.name')
 * @param mixed $default
 * @return mixed
 */
function config($key, $default = null) {
    static $config = null;
    if ($config === null) {
        $configFile = __DIR__ . '/config.php';
        if (file_exists($configFile)) {
            $config = require $configFile;
        } else {
            $config = [];
        }
    }
    $keys = explode('.', $key);
    $value = $config;
    foreach ($keys as $segment) {
        if (!isset($value[$segment])) return $default;
        $value = $value[$segment];
    }
    return $value;
}

// ========== CSRF Protection ==========
/**
 * Generate or retrieve CSRF token
 * @return string
 */
function csrf_token() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validate CSRF token
 * @param string $token
 * @return bool
 */
function validate_csrf($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Output a hidden CSRF field
 * @return string
 */
function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

// ========== Flash Messages ==========
/**
 * Set a flash message
 * @param string $type (success, error, info, warning)
 * @param string $message
 */
function set_flash($type, $message) {
    $_SESSION['flash'][$type] = $message;
}

/**
 * Get flash message and clear it
 * @param string $type
 * @param bool $clear
 * @return string|null
 */
function get_flash($type, $clear = true) {
    if (isset($_SESSION['flash'][$type])) {
        $msg = $_SESSION['flash'][$type];
        if ($clear) unset($_SESSION['flash'][$type]);
        return $msg;
    }
    return null;
}

/**
 * Display all flash messages as HTML
 * @return string
 */
function display_flash() {
    $output = '';
    $types = ['success', 'error', 'info', 'warning'];
    foreach ($types as $type) {
        $msg = get_flash($type);
        if ($msg) {
            $output .= '<div class="alert alert-' . $type . '">' . $msg . '</div>';
        }
    }
    return $output;
}

// ========== URL & Redirect ==========
/**
 * Generate an absolute URL
 * @param string $path Relative path (e.g., 'auth/login')
 * @return string
 */
function url($path = '') {
    $base = rtrim(SITE_URL, '/');
    if (empty($path)) return $base;
    return $base . '/' . ltrim($path, '/');
}

/**
 * Redirect to another URL
 * @param string $url
 * @param int $statusCode
 */
function redirect($url, $statusCode = 302) {
    http_response_code($statusCode);
    header('Location: ' . url($url));
    exit;
}

/**
 * Redirect back to previous page
 */
function back() {
    $referer = $_SERVER['HTTP_REFERER'] ?? '/';
    header('Location: ' . $referer);
    exit;
}

// ========== Asset Helpers ==========
/**
 * Generate asset URL
 * @param string $path
 * @return string
 */
function asset($path) {
    return url('assets/' . ltrim($path, '/'));
}

/**
 * Generate CSS link tag
 * @param string $file
 * @return string
 */
function css($file) {
    return '<link rel="stylesheet" href="' . asset('css/' . $file) . '">';
}

/**
 * Generate JS script tag
 * @param string $file
 * @return string
 */
function js($file) {
    return '<script src="' . asset('js/' . $file) . '"></script>';
}

// ========== String Helpers ==========
/**
 * Sanitize input (recursive)
 * @param mixed $data
 * @return mixed
 */
function sanitize($data) {
    if (is_array($data)) return array_map('sanitize', $data);
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * Format price (ZAR)
 * @param float $price
 * @param bool $withSymbol
 * @return string
 */
function format_price($price, $withSymbol = true) {
    // Handle null or non-numeric values
    if ($price === null || !is_numeric($price)) {
        $price = 0;
    }
    $formatted = number_format((float)$price, 2);
    return $withSymbol ? 'R' . $formatted : $formatted;
}

/**
 * Format date
 * @param string $date MySQL datetime
 * @param string $format
 * @return string
 */
function format_date($date, $format = 'd M Y') {
    return date($format, strtotime($date));
}

/**
 * Truncate string
 * @param string $string
 * @param int $length
 * @param string $suffix
 * @return string
 */
function truncate($string, $length = 100, $suffix = '...') {
    if (strlen($string) <= $length) return $string;
    return substr($string, 0, $length) . $suffix;
}

// ========== Email Helpers (PHPMailer optional) ==========
/**
 * Send email using PHPMailer if available, otherwise fallback to mail()
 * @param string $to
 * @param string $subject
 * @param string $body HTML body
 * @param array $attachments Optional file paths
 * @return bool
 */
function sendMail($to, $subject, $body, $attachments = []) {
    // Try to use PHPMailer if installed
    if (class_exists('PHPMailer\PHPMailer\PHPMailer')) {
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host       = SMTP_HOST;
            $mail->SMTPAuth   = true;
            $mail->Username   = SMTP_USER;
            $mail->Password   = SMTP_PASS;
            $mail->SMTPSecure = SMTP_ENCRYPTION;
            $mail->Port       = SMTP_PORT;

            // Recipients
            $mail->setFrom(SMTP_FROM, SMTP_FROM_NAME);
            $mail->addAddress($to);

            // Content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $body;
            $mail->AltBody = strip_tags($body);

            // Attachments
            foreach ($attachments as $file) {
                if (file_exists($file)) $mail->addAttachment($file);
            }

            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Mail error: " . $mail->ErrorInfo);
            return false;
        }
    } else {
        // Fallback to native mail()
        $headers = "From: " . SMTP_FROM_NAME . " <" . SMTP_FROM . ">\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        return mail($to, $subject, $body, $headers);
    }
}

/**
 * Send order confirmation email
 * @param int $userId
 * @param int $orderId
 * @return bool
 */
function send_order_confirmation($userId, $orderId) {
    $db = Database::getInstance();
    $stmt = $db->prepare("SELECT u.name, u.email, o.total, o.created_at, p.tier, i.name as industry_name
                           FROM users u
                           JOIN orders o ON u.id = o.user_id
                           JOIN pricing_packages p ON o.package_id = p.id
                           JOIN industries i ON p.industry_id = i.id
                           WHERE u.id = ? AND o.id = ?");
    $stmt->execute([$userId, $orderId]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$data) return false;

    $subject = "Order Confirmation #$orderId – " . SITE_NAME;
    $body = "<h1>Thank you for your purchase!</h1>";
    $body .= "<p>Hi {$data['name']},</p>";
    $body .= "<p>Your order #$orderId has been confirmed. Details:</p>";
    $body .= "<ul>";
    $body .= "<li>Package: {$data['industry_name']} – {$data['tier']}</li>";
    $body .= "<li>Total: " . format_price($data['total']) . "</li>";
    $body .= "<li>Date: " . format_date($data['created_at']) . "</li>";
    $body .= "</ul>";
    $body .= "<p>You can view your order in your dashboard: " . url('app/dashboard.php') . "</p>";
    $body .= "<p>Thank you for choosing " . SITE_NAME . "!</p>";

    return sendMail($data['email'], $subject, $body);
}

// ========== PayFast Helpers ==========
/**
 * Generate PayFast payment form
 * @param int $orderId
 * @param float $amount
 * @param string $itemName
 * @param string $firstName
 * @param string $email
 * @return string
 */
function generate_payfast_form($orderId, $amount, $itemName, $firstName, $email, $isSubscription = false, $monthlyPrice = null) {
    $data = [
        'merchant_id' => PF_MERCHANT_ID,
        'merchant_key' => PF_MERCHANT_KEY,
        'return_url' => PF_RETURN_URL,
        'cancel_url' => PF_CANCEL_URL,
        'notify_url' => PF_NOTIFY_URL,
        'm_payment_id' => $orderId,
        'amount' => number_format($amount, 2, '.', ''),
        'item_name' => $itemName,
        'name_first' => $firstName,
        'email_address' => $email,
    ];
    if ($isSubscription && $monthlyPrice) {
        $data['subscription_type'] = '1';
        $data['recurring_amount'] = number_format($monthlyPrice, 2, '.', '');
        $data['frequency'] = '3'; // monthly
        $data['cycles'] = '0';    // infinite
        $data['billing_date'] = date('Y-m-d');
    }
    if (PF_PASSPHRASE) {
        $data['passphrase'] = PF_PASSPHRASE;
    }
    $action = PF_SANDBOX ? 'https://sandbox.payfast.co.za/eng/process' : 'https://www.payfast.co.za/eng/process';
    $html = '<form action="' . $action . '" method="post" id="payfast_form">';
    foreach ($data as $key => $val) {
        $html .= '<input type="hidden" name="' . $key . '" value="' . htmlspecialchars($val) . '">';
    }
    $html .= '<button type="submit" class="btn-primary">Pay Now</button></form>';
    return $html;
}

// ========== Logging & Analytics ==========
/**
 * Log an action for analytics
 * @param string $event
 * @param int|null $industryId
 * @param int|null $packageId
 * @param int|null $userId
 * @return bool
 */
function log_analytics($event, $industryId = null, $packageId = null, $userId = null) {
    $db = Database::getInstance();
    $stmt = $db->prepare("INSERT INTO analytics_logs (event_type, industry_id, package_id, user_id) VALUES (?, ?, ?, ?)");
    return $stmt->execute([$event, $industryId, $packageId, $userId ?: ($_SESSION['user_id'] ?? null)]);
}

/**
 * Get client IP address
 * @return string
 */
function get_client_ip() {
    $ip = '';
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } elseif (!empty($_SERVER['REMOTE_ADDR'])) {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}

// ========== Gravatar Helper ==========
/**
 * Get Gravatar URL
 * @param string $email
 * @param int $size
 * @return string
 */
function gravatar($email, $size = 80) {
    $hash = md5(strtolower(trim($email)));
    return "https://www.gravatar.com/avatar/$hash?s=$size&d=mp";
}

// ========== Random Helpers ==========
/**
 * Generate a random password
 * @param int $length
 * @return string
 */
function random_password($length = 12) {
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_-=+';
    return substr(str_shuffle($chars), 0, $length);
}

/**
 * Generate a unique slug from string
 * @param string $string
 * @return string
 */
function slugify($string) {
    $string = preg_replace('/[^a-z0-9-]/', '-', strtolower(trim($string)));
    $string = preg_replace('/-+/', '-', $string);
    return trim($string, '-');
}

// ========== PDF Generation (placeholder) ==========
/**
 * Generate invoice PDF (requires dompdf or similar)
 * @param array $order
 * @param array $user
 * @return string|bool PDF content or false
 */
function generate_invoice_pdf($order, $user) {
    // This is a placeholder – integrate with a PDF library like Dompdf
    // Return PDF content or save to file
    // For now, just return a success indicator
    return true;
}
function current_page($page) {
    return strpos($_SERVER['REQUEST_URI'], $page) !== false;
}
// Add this function to functions.php
function is_active_menu($pattern) {
    if (empty($pattern)) return false;
    return strpos($_SERVER['REQUEST_URI'], $pattern) !== false;
}
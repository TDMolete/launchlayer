<?php
require_once 'Database.php';

class Auth {
    private $db;
    private $logFile = __DIR__ . '/../../logs/auth.log';

    public function __construct() {
        $this->db = Database::getInstance();
        $this->initSession();
        $this->ensureLogDirectory();
    }

    /**
     * Ensure the logs directory exists
     */
    private function ensureLogDirectory() {
        $logDir = dirname($this->logFile);
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0777, true);
        }
    }

    /**
     * Initialize session with custom parameters
     */
    private function initSession() {
        if (session_status() === PHP_SESSION_NONE) {
            session_set_cookie_params(SESSION_LIFETIME * 60, '/', null, false, true);
            session_name(SESSION_NAME);
            session_start();
        }
    }

    /**
     * Log authentication events
     */
    private function log($message, $level = 'INFO') {
        $logDir = dirname($this->logFile);
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0777, true);
        }
        $log = date('Y-m-d H:i:s') . " [$level] $message | IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'unknown') . " | UA: " . ($_SERVER['HTTP_USER_AGENT'] ?? 'unknown') . PHP_EOL;
        error_log($log, 3, $this->logFile);
    }

    /**
     * Login user
     * @param string $email
     * @param string $password
     * @param bool $remember
     * @return bool
     */
    public function login($email, $password, $remember = false) {
        $this->log("Login attempt for: $email");
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['login_time'] = time();

            if ($remember) {
                $token = bin2hex(random_bytes(32));
                // Check if column exists before using
                $this->addColumnIfMissing('users', 'remember_token', 'VARCHAR(100) NULL');
                $stmt = $this->db->prepare("UPDATE users SET remember_token = :token WHERE id = :id");
                $stmt->execute(['token' => $token, 'id' => $user['id']]);
                setcookie('remember_token', $token, time() + 86400 * 30, '/', '', false, true);
            }

            $this->log("Login successful for: $email");
            return true;
        }

        $this->log("Login failed for: $email", 'WARNING');
        return false;
    }

    /**
     * Logout user
     */
    public function logout() {
        if ($this->isLoggedIn()) {
            $this->log("Logout for user ID: " . $_SESSION['user_id']);
            $this->addColumnIfMissing('users', 'remember_token', 'VARCHAR(100) NULL');
            $stmt = $this->db->prepare("UPDATE users SET remember_token = NULL WHERE id = :id");
            $stmt->execute(['id' => $_SESSION['user_id']]);
        }
        setcookie('remember_token', '', time() - 3600, '/');
        session_destroy();
        $this->log("Session destroyed.");
    }

    /**
     * Check if user is logged in
     * @return bool
     */
    public function isLoggedIn() {
        if (isset($_SESSION['user_id']) && isset($_SESSION['login_time'])) {
            // Check session timeout
            if (time() - $_SESSION['login_time'] > SESSION_LIFETIME * 60) {
                $this->log("Session expired for user ID: " . $_SESSION['user_id'], 'WARNING');
                $this->logout();
                return false;
            }
            return true;
        }

        // Check remember token
        if (isset($_COOKIE['remember_token'])) {
            $this->log("Attempting auto-login via remember token");
            return $this->loginWithToken($_COOKIE['remember_token']);
        }

        return false;
    }

    /**
     * Login via remember token
     * @param string $token
     * @return bool
     */
    private function loginWithToken($token) {
        $this->addColumnIfMissing('users', 'remember_token', 'VARCHAR(100) NULL');
        $stmt = $this->db->prepare("SELECT * FROM users WHERE remember_token = :token");
        $stmt->execute(['token' => $token]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['login_time'] = time();
            $this->log("Auto-login successful for: {$user['email']}");
            return true;
        }
        $this->log("Invalid remember token", 'WARNING');
        return false;
    }

    /**
     * Register new user
     * @param string $name
     * @param string $email
     * @param string $password
     * @param string $role
     * @return int|false
     */
    public function register($name, $email, $password, $role = 'customer') {
        $this->log("Registration attempt for: $email");
        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        if ($stmt->fetch()) {
            $this->log("Registration failed – email exists: $email", 'WARNING');
            return false;
        }

        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("INSERT INTO users (name, email, password, role) VALUES (:name, :email, :password, :role)");
        $success = $stmt->execute([
            'name' => $name,
            'email' => $email,
            'password' => $hashed,
            'role' => $role
        ]);

        if ($success) {
            $userId = $this->db->lastInsertId();
            $this->log("Registration successful for: $email (ID: $userId)");
            return $userId;
        }
        $this->log("Registration failed – DB error for: $email", 'ERROR');
        return false;
    }

    /**
     * Get current user data
     * @return array|null
     */
    public function getUser() {
        if (!$this->isLoggedIn()) return null;
        $stmt = $this->db->prepare("SELECT id, name, email, role, verified, created_at FROM users WHERE id = :id");
        $stmt->execute(['id' => $_SESSION['user_id']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$user) {
            $this->log("User not found in DB but session exists: {$_SESSION['user_id']}", 'ERROR');
            $this->logout();
            return null;
        }
        return $user;
    }

    /**
     * Check if current user is admin
     * @return bool
     */
    public function isAdmin() {
        $user = $this->getUser();
        return $user && $user['role'] === 'admin';
    }

    /**
     * Require login; redirect if not logged in
     * @param string $redirectTo
     */
    public function requireLogin($redirectTo = '/auth/login.php') {
        if (!$this->isLoggedIn()) {
            $this->log("Unauthorized access attempt to protected page", 'WARNING');
            set_flash('error', 'Please login to access this page.');
            redirect($redirectTo);
        }
    }

    /**
     * Require admin role; redirect if not admin
     * @param string $redirectTo
     */
    public function requireAdmin($redirectTo = '/') {
        $this->requireLogin('/auth/login.php');
        if (!$this->isAdmin()) {
            $this->log("Unauthorized admin access attempt by user ID: " . ($_SESSION['user_id'] ?? 'unknown'), 'WARNING');
            set_flash('error', 'Access denied. Admin privileges required.');
            redirect($redirectTo);
        }
    }

    /**
     * Safely add a column to a table if it doesn't exist
     * @param string $table
     * @param string $column
     * @param string $definition
     */
    private function addColumnIfMissing($table, $column, $definition) {
        try {
            $stmt = $this->db->prepare("SHOW COLUMNS FROM $table LIKE :column");
            $stmt->execute(['column' => $column]);
            if (!$stmt->fetch()) {
                $this->db->exec("ALTER TABLE $table ADD COLUMN $column $definition");
                $this->log("Added missing column `$column` to table `$table`");
            }
        } catch (PDOException $e) {
            $this->log("Failed to add column `$column` to table `$table`: " . $e->getMessage(), 'ERROR');
        }
    }
}
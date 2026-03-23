<?php
require_once 'Database.php';

class Auth {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
        $this->initSession();
    }

    private function initSession() {
        if (session_status() === PHP_SESSION_NONE) {
            session_set_cookie_params(SESSION_LIFETIME * 60, '/');
            session_name(SESSION_NAME);
            session_start();
        }
    }

    /**
     * Login user with optional remember‑me token.
     */
    public function login($email, $password, $remember = false) {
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
                $stmt = $this->db->prepare("UPDATE users SET remember_token = :token WHERE id = :id");
                $stmt->execute(['token' => $token, 'id' => $user['id']]);
                setcookie('remember_token', $token, time() + 86400 * 30, '/', '', false, true);
            }
            return true;
        }
        return false;
    }

    /**
     * Logout: destroy session and remove remember token.
     */
    public function logout() {
        if ($this->isLoggedIn()) {
            $stmt = $this->db->prepare("UPDATE users SET remember_token = NULL WHERE id = :id");
            $stmt->execute(['id' => $_SESSION['user_id']]);
        }
        setcookie('remember_token', '', time() - 3600, '/');
        session_destroy();
    }

    /**
     * Check if user is logged in (session or remember token).
     */
    public function isLoggedIn() {
        if (isset($_SESSION['user_id']) && isset($_SESSION['login_time'])) {
            // Optional: check session timeout
            if (time() - $_SESSION['login_time'] > SESSION_LIFETIME * 60) {
                $this->logout();
                return false;
            }
            return true;
        }
        if (isset($_COOKIE['remember_token'])) {
            return $this->loginWithToken($_COOKIE['remember_token']);
        }
        return false;
    }

    /**
     * Attempt to login using a remember token.
     */
    private function loginWithToken($token) {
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
            return true;
        }
        return false;
    }

    /**
     * Register a new user with optional extra fields (business_name, phone, industry_id, package_id).
     */
    public function register($name, $email, $password, $role = 'customer', $extra = []) {
        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        if ($stmt->fetch()) return false;

        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (name, email, password, role";
        $placeholders = ":name, :email, :password, :role";
        $params = [
            'name' => $name,
            'email' => $email,
            'password' => $hashed,
            'role' => $role
        ];

        // Allowed extra fields
        $allowedExtra = ['business_name', 'phone', 'industry_id', 'package_id'];
        foreach ($allowedExtra as $field) {
            if (isset($extra[$field])) {
                $sql .= ", $field";
                $placeholders .= ", :$field";
                $params[$field] = $extra[$field];
            }
        }
        $sql .= ") VALUES ($placeholders)";
        $stmt = $this->db->prepare($sql);
        $success = $stmt->execute($params);
        return $success ? $this->db->lastInsertId() : false;
    }

    /**
     * Get current user data from database.
     */
public function getUser() {
    if (!$this->isLoggedIn()) return null;
    $user = Database::fetchOne("SELECT id, name, email, role, verified, created_at,
                                       business_name, business_reg_no, industry_id, package_tier, phone,
                                       public_description, public_address, public_website, public_social
                                FROM users WHERE id = ?", [$_SESSION['user_id']]);
    if (!$user) {
        $this->log("User not found in DB but session exists: {$_SESSION['user_id']}", 'ERROR');
        $this->logout();
        return null;
    }
    return $user;
}

    /**
     * Check if current user is admin.
     */
    public function isAdmin() {
        $user = $this->getUser();
        return $user && $user['role'] === 'admin';
    }

    /**
     * Require login (redirect if not).
     */
    public function requireLogin($redirectTo = '/auth/login.php') {
        if (!$this->isLoggedIn()) {
            set_flash('error', 'Please login to access this page.');
            redirect($redirectTo);
        }
    }

    /**
     * Require admin role (redirect if not admin).
     */
    public function requireAdmin($redirectTo = '/') {
        $this->requireLogin();
        if (!$this->isAdmin()) {
            set_flash('error', 'Access denied. Admin privileges required.');
            redirect($redirectTo);
        }
    }

    /**
     * Request password reset: generate token, store, and send email.
     */
    public function requestPasswordReset($email) {
        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$user) {
            // Security: return true to avoid email enumeration
            return true;
        }

        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

        $stmt = $this->db->prepare("DELETE FROM password_resets WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $user['id']]);

        $stmt = $this->db->prepare("INSERT INTO password_resets (user_id, token, expires_at) VALUES (:user_id, :token, :expires_at)");
        $stmt->execute([
            'user_id' => $user['id'],
            'token' => $token,
            'expires_at' => $expires
        ]);

        $resetLink = SITE_URL . "/auth/verify.php?token=$token";
        $subject = "Reset Your Password – " . SITE_NAME;
        $body = "<h1>Password Reset Request</h1>
                 <p>Hello,</p>
                 <p>We received a request to reset your password. Click the link below to create a new password:</p>
                 <p><a href='$resetLink' style='display: inline-block; padding: 10px 20px; background: #1DBF73; color: white; text-decoration: none; border-radius: 8px;'>Reset Password</a></p>
                 <p>If you didn't request this, please ignore this email.</p>
                 <p>This link will expire in 1 hour.</p>";

        return sendMail($email, $subject, $body);
    }

    /**
     * Verify if a reset token is valid and not expired.
     */
    public function verifyResetToken($token) {
        $stmt = $this->db->prepare("SELECT user_id FROM password_resets WHERE token = :token AND expires_at > NOW()");
        $stmt->execute(['token' => $token]);
        return $stmt->fetch() !== false;
    }

    /**
     * Reset password using a valid token.
     */
    public function resetPassword($token, $newPassword) {
        $stmt = $this->db->prepare("SELECT user_id FROM password_resets WHERE token = :token AND expires_at > NOW()");
        $stmt->execute(['token' => $token]);
        $reset = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$reset) return false;

        $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("UPDATE users SET password = :password WHERE id = :user_id");
        $stmt->execute(['password' => $hashed, 'user_id' => $reset['user_id']]);

        // Delete used token
        $stmt = $this->db->prepare("DELETE FROM password_resets WHERE token = :token");
        $stmt->execute(['token' => $token]);

        return true;
    }
}
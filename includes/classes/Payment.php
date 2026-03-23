<?php
// includes/classes/Payment.php
require_once 'Database.php';

class Payment {
    private $db;
    private $logFile = __DIR__ . '/../../logs/payments.log';

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Log payment events for debugging
     */
    private function log($message, $level = 'INFO') {
        $logDir = dirname($this->logFile);
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0777, true);
        }
        $log = date('Y-m-d H:i:s') . " [$level] $message" . PHP_EOL;
        error_log($log, 3, $this->logFile);
    }

    /**
     * Create a new payment record
     */
    public function createPayment($orderId, $amount, $transactionId = null, $paymentMethod = 'payfast') {
        try {
            $stmt = $this->db->prepare("INSERT INTO payments (order_id, payment_method, amount, transaction_id, status) 
                                        VALUES (?, ?, ?, ?, 'pending')");
            $stmt->execute([$orderId, $paymentMethod, $amount, $transactionId]);
            $id = $this->db->lastInsertId();
            $this->log("Created payment ID $id for order $orderId, amount $amount, transaction $transactionId");
            return $id;
        } catch (PDOException $e) {
            $this->log("Failed to create payment: " . $e->getMessage(), 'ERROR');
            return false;
        }
    }

    /**
     * Update payment status and optionally transaction ID
     */
    public function updatePaymentStatus($paymentId, $status, $transactionId = null) {
        try {
            $sql = "UPDATE payments SET status = ?";
            $params = [$status];
            if ($transactionId) {
                $sql .= ", transaction_id = ?";
                $params[] = $transactionId;
            }
            $sql .= " WHERE id = ?";
            $params[] = $paymentId;
            $stmt = $this->db->prepare($sql);
            $success = $stmt->execute($params);
            if ($success) {
                $this->log("Updated payment $paymentId to status $status" . ($transactionId ? " (transaction $transactionId)" : ""));
            }
            return $success;
        } catch (PDOException $e) {
            $this->log("Failed to update payment $paymentId: " . $e->getMessage(), 'ERROR');
            return false;
        }
    }

    /**
     * Get a single payment by ID
     */
    public function getPayment($id) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM payments WHERE id = ?");
            $stmt->execute([$id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            $this->log("Failed to fetch payment $id: " . $e->getMessage(), 'ERROR');
            return false;
        }
    }

    /**
     * Get the latest payment for an order
     */
    public function getPaymentByOrder($orderId) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM payments WHERE order_id = ? ORDER BY created_at DESC LIMIT 1");
            $stmt->execute([$orderId]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            $this->log("Failed to fetch payment for order $orderId: " . $e->getMessage(), 'ERROR');
            return false;
        }
    }

    /**
     * Get payment by transaction ID (e.g., PayFast pf_payment_id)
     */
    public function getPaymentByTransaction($transactionId) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM payments WHERE transaction_id = ?");
            $stmt->execute([$transactionId]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            $this->log("Failed to fetch payment by transaction $transactionId: " . $e->getMessage(), 'ERROR');
            return false;
        }
    }

    /**
     * Get all payments for a specific user (via orders)
     */
    public function getPaymentsByUser($userId) {
        try {
            $stmt = $this->db->prepare("SELECT p.*, o.id as order_id, o.total as order_total, o.status as order_status
                                        FROM payments p
                                        JOIN orders o ON p.order_id = o.id
                                        WHERE o.user_id = ?
                                        ORDER BY p.created_at DESC");
            $stmt->execute([$userId]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            $this->log("Failed to fetch payments for user $userId: " . $e->getMessage(), 'ERROR');
            return false;
        }
    }

    /**
     * Get all payments (admin) – optionally limited
     */
    public function getAllPayments($limit = null) {
        try {
            $sql = "SELECT p.*, o.user_id, u.name as user_name, u.email as user_email
                    FROM payments p
                    JOIN orders o ON p.order_id = o.id
                    JOIN users u ON o.user_id = u.id
                    ORDER BY p.created_at DESC";
            if ($limit) {
                $sql .= " LIMIT " . (int)$limit;
            }
            $stmt = $this->db->query($sql);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            $this->log("Failed to fetch all payments: " . $e->getMessage(), 'ERROR');
            return false;
        }
    }

    /**
     * Update a payment record with arbitrary fields (e.g., status, transaction_id)
     */
    public function updatePayment($id, $data) {
        try {
            $fields = [];
            $params = [];
            foreach ($data as $key => $value) {
                $fields[] = "$key = ?";
                $params[] = $value;
            }
            if (empty($fields)) return false;
            $params[] = $id;
            $sql = "UPDATE payments SET " . implode(', ', $fields) . " WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            $success = $stmt->execute($params);
            if ($success) {
                $this->log("Updated payment $id with fields: " . implode(', ', array_keys($data)));
            }
            return $success;
        } catch (PDOException $e) {
            $this->log("Failed to update payment $id: " . $e->getMessage(), 'ERROR');
            return false;
        }
    }
}
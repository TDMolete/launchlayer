<?php
require_once 'Database.php';

class Payment {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function createPayment($orderId, $amount, $transactionId = null) {
        $stmt = $this->db->prepare("INSERT INTO payments (order_id, amount, transaction_id, status) VALUES (?, ?, ?, 'pending')");
        $stmt->execute([$orderId, $amount, $transactionId]);
        return $this->db->lastInsertId();
    }

    public function updatePaymentStatus($paymentId, $status, $transactionId = null) {
        $sql = "UPDATE payments SET status = ?";
        $params = [$status];
        if ($transactionId) {
            $sql .= ", transaction_id = ?";
            $params[] = $transactionId;
        }
        $sql .= " WHERE id = ?";
        $params[] = $paymentId;
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    public function getPaymentByOrder($orderId) {
        $stmt = $this->db->prepare("SELECT * FROM payments WHERE order_id = ? ORDER BY created_at DESC LIMIT 1");
        $stmt->execute([$orderId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getPaymentsByUser($userId) {
        $stmt = $this->db->prepare("SELECT p.*, o.total FROM payments p JOIN orders o ON p.order_id = o.id WHERE o.user_id = ? ORDER BY p.created_at DESC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getPaymentsByOrder($orderId) {
        $stmt = $this->db->prepare("SELECT * FROM payments WHERE order_id = ? ORDER BY created_at DESC");
        $stmt->execute([$orderId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
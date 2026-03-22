<?php
require_once 'Database.php';

class Coupon {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function findByCode($code) {
        $stmt = $this->db->prepare("SELECT * FROM coupons WHERE code = ? AND expiry_date >= CURDATE()");
        $stmt->execute([$code]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function incrementUsage($id) {
        $stmt = $this->db->prepare("UPDATE coupons SET used_count = used_count + 1 WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
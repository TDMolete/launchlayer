<?php
// includes/classes/Coupon.php
require_once 'Database.php';

class Coupon {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Validate a coupon code and return its data if valid.
     * @param string $code
     * @return array|false
     */
    public function validate($code) {
        $stmt = $this->db->prepare("SELECT * FROM coupons WHERE code = ? AND expiry_date >= CURDATE()");
        $stmt->execute([$code]);
        $coupon = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($coupon && $coupon['used_count'] < $coupon['usage_limit']) {
            return $coupon;
        }
        return false;
    }

    /**
     * Find coupon by code (without usage/expiry check, for admin).
     * @param string $code
     * @return array|false
     */
    public function findByCode($code) {
        $stmt = $this->db->prepare("SELECT * FROM coupons WHERE code = ?");
        $stmt->execute([$code]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Apply a coupon: increase used_count and return the new count.
     * @param int $couponId
     * @return bool
     */
    public function incrementUsage($couponId) {
        $stmt = $this->db->prepare("UPDATE coupons SET used_count = used_count + 1 WHERE id = ?");
        return $stmt->execute([$couponId]);
    }

    /**
     * Get all coupons (admin).
     * @return array
     */
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM coupons ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get a single coupon by ID.
     * @param int $id
     * @return array|false
     */
    public function get($id) {
        $stmt = $this->db->prepare("SELECT * FROM coupons WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Create a new coupon.
     * @param string $code
     * @param int $discountPercent
     * @param string $expiryDate (Y-m-d)
     * @param int $usageLimit
     * @return bool
     */
    public function create($code, $discountPercent, $expiryDate, $usageLimit = 1) {
        $stmt = $this->db->prepare("INSERT INTO coupons (code, discount_percent, expiry_date, usage_limit) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$code, $discountPercent, $expiryDate, $usageLimit]);
    }

    /**
     * Update an existing coupon.
     * @param int $id
     * @param string $code
     * @param int $discountPercent
     * @param string $expiryDate
     * @param int $usageLimit
     * @return bool
     */
    public function update($id, $code, $discountPercent, $expiryDate, $usageLimit) {
        $stmt = $this->db->prepare("UPDATE coupons SET code = ?, discount_percent = ?, expiry_date = ?, usage_limit = ? WHERE id = ?");
        return $stmt->execute([$code, $discountPercent, $expiryDate, $usageLimit, $id]);
    }

    /**
     * Delete a coupon.
     * @param int $id
     * @return bool
     */
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM coupons WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
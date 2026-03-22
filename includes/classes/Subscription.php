<?php
require_once 'Database.php';

class Subscription {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    // Industries
    public function getAllIndustries() {
        $stmt = $this->db->query("SELECT * FROM industries ORDER BY category, name");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getIndustry($id) {
        $stmt = $this->db->prepare("SELECT * FROM industries WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Packages
    public function getAllPackages() {
        $stmt = $this->db->query("SELECT p.*, i.name as industry_name FROM pricing_packages p JOIN industries i ON p.industry_id = i.id ORDER BY p.id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getPackagesByIndustry($industryId) {
        $stmt = $this->db->prepare("SELECT * FROM pricing_packages WHERE industry_id = ?");
        $stmt->execute([$industryId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getPackage($id) {
        $stmt = $this->db->prepare("SELECT p.*, i.name as industry_name FROM pricing_packages p JOIN industries i ON p.industry_id = i.id WHERE p.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Orders
    public function createOrder($userId, $packageId, $total, $couponCode = null, $discount = 0, $vat = 0) {
        $stmt = $this->db->prepare("INSERT INTO orders (user_id, package_id, total, coupon_code, discount, vat, status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
        $stmt->execute([$userId, $packageId, $total, $couponCode, $discount, $vat]);
        return $this->db->lastInsertId();
    }

    public function updateOrderStatus($orderId, $status) {
        $stmt = $this->db->prepare("UPDATE orders SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $orderId]);
    }

    public function getOrder($orderId) {
        $stmt = $this->db->prepare("SELECT o.*, p.tier, p.price, i.name as industry_name FROM orders o JOIN pricing_packages p ON o.package_id = p.id JOIN industries i ON p.industry_id = i.id WHERE o.id = ?");
        $stmt->execute([$orderId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getUserOrders($userId) {
        $stmt = $this->db->prepare("SELECT o.*, p.tier, p.price, i.name as industry_name FROM orders o JOIN pricing_packages p ON o.package_id = p.id JOIN industries i ON p.industry_id = i.id WHERE o.user_id = ? ORDER BY o.created_at DESC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Coupons
    public function validateCoupon($code) {
        $stmt = $this->db->prepare("SELECT * FROM coupons WHERE code = ? AND expiry_date >= CURDATE()");
        $stmt->execute([$code]);
        $coupon = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($coupon && $coupon['used_count'] < $coupon['usage_limit']) {
            return $coupon;
        }
        return false;
    }

    public function incrementCouponUsage($couponId) {
        $stmt = $this->db->prepare("UPDATE coupons SET used_count = used_count + 1 WHERE id = ?");
        return $stmt->execute([$couponId]);
    }

    // Admin functions
    public function createIndustry($name, $category, $description) {
        $stmt = $this->db->prepare("INSERT INTO industries (name, category, description) VALUES (?, ?, ?)");
        return $stmt->execute([$name, $category, $description]);
    }

    public function updateIndustry($id, $name, $category, $description) {
        $stmt = $this->db->prepare("UPDATE industries SET name = ?, category = ?, description = ? WHERE id = ?");
        return $stmt->execute([$name, $category, $description, $id]);
    }

    public function deleteIndustry($id) {
        $stmt = $this->db->prepare("DELETE FROM industries WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function createPackage($industryId, $tier, $price, $features, $outcomes) {
        $stmt = $this->db->prepare("INSERT INTO pricing_packages (industry_id, tier, price, features, outcomes) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$industryId, $tier, $price, $features, $outcomes]);
    }

    public function updatePackage($id, $industryId, $tier, $price, $features, $outcomes) {
        $stmt = $this->db->prepare("UPDATE pricing_packages SET industry_id = ?, tier = ?, price = ?, features = ?, outcomes = ? WHERE id = ?");
        return $stmt->execute([$industryId, $tier, $price, $features, $outcomes, $id]);
    }

    public function deletePackage($id) {
        $stmt = $this->db->prepare("DELETE FROM pricing_packages WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function createCoupon($code, $discountPercent, $expiryDate, $usageLimit = 1) {
        $stmt = $this->db->prepare("INSERT INTO coupons (code, discount_percent, expiry_date, usage_limit) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$code, $discountPercent, $expiryDate, $usageLimit]);
    }

    public function updateCoupon($id, $code, $discountPercent, $expiryDate, $usageLimit) {
        $stmt = $this->db->prepare("UPDATE coupons SET code = ?, discount_percent = ?, expiry_date = ?, usage_limit = ? WHERE id = ?");
        return $stmt->execute([$code, $discountPercent, $expiryDate, $usageLimit, $id]);
    }

    public function deleteCoupon($id) {
        $stmt = $this->db->prepare("DELETE FROM coupons WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
<?php
class Subscription {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    // ---------- Industry Categories ----------
    public function getAllCategories() {
        $stmt = $this->db->query("SELECT * FROM industry_categories ORDER BY name");
        return $stmt->fetchAll();
    }

    public function getCategory($id) {
        $stmt = $this->db->prepare("SELECT * FROM industry_categories WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // ---------- Industries ----------
    public function getAllIndustries() {
        $stmt = $this->db->query("SELECT i.*, c.name as category_name 
                                  FROM industries i 
                                  JOIN industry_categories c ON i.category_id = c.id 
                                  ORDER BY c.name, i.name");
        return $stmt->fetchAll();
    }

    public function getIndustriesByCategory($categoryId) {
        $stmt = $this->db->prepare("SELECT i.*, c.name as category_name 
                                    FROM industries i 
                                    JOIN industry_categories c ON i.category_id = c.id 
                                    WHERE i.category_id = ? 
                                    ORDER BY i.name");
        $stmt->execute([$categoryId]);
        return $stmt->fetchAll();
    }

    public function getIndustry($id) {
        $stmt = $this->db->prepare("SELECT i.*, c.name as category_name 
                                    FROM industries i 
                                    JOIN industry_categories c ON i.category_id = c.id 
                                    WHERE i.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // ---------- Packages ----------
    public function getAllPackages() {
        $stmt = $this->db->query("SELECT p.*, i.name as industry_name, i.category_id, c.name as category_name 
                                  FROM pricing_packages p 
                                  JOIN industries i ON p.industry_id = i.id 
                                  JOIN industry_categories c ON i.category_id = c.id 
                                  ORDER BY p.id DESC");
        return $stmt->fetchAll();
    }

    public function getPackagesByIndustry($industryId) {
        $stmt = $this->db->prepare("SELECT p.*, i.name as industry_name, i.category_id, c.name as category_name 
                                    FROM pricing_packages p 
                                    JOIN industries i ON p.industry_id = i.id 
                                    JOIN industry_categories c ON i.category_id = c.id 
                                    WHERE p.industry_id = ? 
                                    ORDER BY FIELD(p.tier, 'Basic', 'Standard', 'Pro')");
        $stmt->execute([$industryId]);
        return $stmt->fetchAll();
    }

    public function getPackage($id) {
        $stmt = $this->db->prepare("SELECT p.*, i.name as industry_name, i.category_id, c.name as category_name 
                                    FROM pricing_packages p 
                                    JOIN industries i ON p.industry_id = i.id 
                                    JOIN industry_categories c ON i.category_id = c.id 
                                    WHERE p.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // ---------- Orders ----------
    public function createOrder($userId, $packageId, $total, $couponCode = null, $discount = 0, $vat = 0, $pricingType = 'once_off', $monthlyPrice = null, $specs = null) {
        $stmt = $this->db->prepare("INSERT INTO orders (user_id, package_id, total, coupon_code, discount, vat, pricing_type, monthly_price, specs, status) 
                                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
        $success = $stmt->execute([$userId, $packageId, $total, $couponCode, $discount, $vat, $pricingType, $monthlyPrice, $specs]);
        return $success ? $this->db->lastInsertId() : false;
    }

    public function updateOrderStatus($orderId, $status) {
        $stmt = $this->db->prepare("UPDATE orders SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $orderId]);
    }

    public function getOrder($orderId) {
        $stmt = $this->db->prepare("SELECT o.*, p.tier, p.price, i.name as industry_name 
                                    FROM orders o 
                                    JOIN pricing_packages p ON o.package_id = p.id 
                                    JOIN industries i ON p.industry_id = i.id 
                                    WHERE o.id = ?");
        $stmt->execute([$orderId]);
        $order = $stmt->fetch();
        if ($order && $order['specs']) {
            $order['specs'] = json_decode($order['specs'], true);
        }
        return $order;
    }

    public function getUserOrders($userId) {
        $stmt = $this->db->prepare("SELECT o.*, p.tier, p.price, i.name as industry_name 
                                    FROM orders o 
                                    JOIN pricing_packages p ON o.package_id = p.id 
                                    JOIN industries i ON p.industry_id = i.id 
                                    WHERE o.user_id = ? 
                                    ORDER BY o.created_at DESC");
        $stmt->execute([$userId]);
        $orders = $stmt->fetchAll();
        foreach ($orders as &$order) {
            if ($order['specs']) $order['specs'] = json_decode($order['specs'], true);
        }
        return $orders;
    }

    // Admin: get all orders with user info
    public function getAllOrders($limit = null) {
        $sql = "SELECT o.*, u.name as user_name, u.email as user_email, p.tier, i.name as industry_name
                FROM orders o 
                JOIN users u ON o.user_id = u.id 
                JOIN pricing_packages p ON o.package_id = p.id 
                JOIN industries i ON p.industry_id = i.id 
                ORDER BY o.created_at DESC";
        if ($limit) $sql .= " LIMIT " . (int)$limit;
        $stmt = $this->db->query($sql);
        $orders = $stmt->fetchAll();
        foreach ($orders as &$order) {
            if ($order['specs']) $order['specs'] = json_decode($order['specs'], true);
        }
        return $orders;
    }

    // ---------- Coupons ----------
    public function validateCoupon($code) {
        $stmt = $this->db->prepare("SELECT * FROM coupons WHERE code = ? AND expiry_date >= CURDATE()");
        $stmt->execute([$code]);
        $coupon = $stmt->fetch();
        if ($coupon && $coupon['used_count'] < $coupon['usage_limit']) {
            return $coupon;
        }
        return false;
    }

    public function incrementCouponUsage($couponId) {
        $stmt = $this->db->prepare("UPDATE coupons SET used_count = used_count + 1 WHERE id = ?");
        return $stmt->execute([$couponId]);
    }

    // ---------- Admin CRUD ----------
    public function createIndustry($name, $categoryId, $description) {
        $stmt = $this->db->prepare("INSERT INTO industries (name, category_id, description) VALUES (?, ?, ?)");
        return $stmt->execute([$name, $categoryId, $description]);
    }

    public function updateIndustry($id, $name, $categoryId, $description) {
        $stmt = $this->db->prepare("UPDATE industries SET name = ?, category_id = ?, description = ? WHERE id = ?");
        return $stmt->execute([$name, $categoryId, $description, $id]);
    }

    public function deleteIndustry($id) {
        $stmt = $this->db->prepare("DELETE FROM industries WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function createPackage($industryId, $tier, $price, $features, $outcomes, $monthlyPrice = null) {
        $stmt = $this->db->prepare("INSERT INTO pricing_packages (industry_id, tier, price, monthly_price, features, outcomes) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$industryId, $tier, $price, $monthlyPrice, $features, $outcomes]);
    }

    public function updatePackage($id, $industryId, $tier, $price, $features, $outcomes, $monthlyPrice = null) {
        $stmt = $this->db->prepare("UPDATE pricing_packages SET industry_id = ?, tier = ?, price = ?, monthly_price = ?, features = ?, outcomes = ? WHERE id = ?");
        return $stmt->execute([$industryId, $tier, $price, $monthlyPrice, $features, $outcomes, $id]);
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

    // ---------- Analytics ----------
    public function getMonthlyOrders($months = 12) {
        $stmt = $this->db->prepare("SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as total 
                                    FROM orders 
                                    WHERE created_at >= DATE_SUB(NOW(), INTERVAL ? MONTH) 
                                    GROUP BY month ORDER BY month");
        $stmt->execute([$months]);
        return $stmt->fetchAll();
    }

    public function getMonthlyRevenue($months = 12) {
        $stmt = $this->db->prepare("SELECT DATE_FORMAT(created_at, '%Y-%m') as month, SUM(total) as revenue 
                                    FROM orders 
                                    WHERE status='paid' AND created_at >= DATE_SUB(NOW(), INTERVAL ? MONTH) 
                                    GROUP BY month ORDER BY month");
        $stmt->execute([$months]);
        return $stmt->fetchAll();
    }

    public function getPopularIndustries($limit = 5) {
        $stmt = $this->db->prepare("SELECT i.name, COUNT(o.id) as orders 
                                    FROM industries i 
                                    JOIN pricing_packages p ON i.id = p.industry_id 
                                    JOIN orders o ON p.id = o.package_id 
                                    GROUP BY i.id 
                                    ORDER BY orders DESC LIMIT ?");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    public function getTierPerformance() {
        $stmt = $this->db->query("SELECT p.tier, COUNT(o.id) as orders, SUM(o.total) as revenue 
                                  FROM pricing_packages p 
                                  JOIN orders o ON p.id = o.package_id 
                                  GROUP BY p.tier");
        return $stmt->fetchAll();
    }
}
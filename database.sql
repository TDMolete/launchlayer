-- Active: 1766503103147@@127.0.0.1@3306@launchlayer
-- ======================================================
-- LaunchLayer Digital – Complete Database Reset with Samples
-- ======================================================

SET FOREIGN_KEY_CHECKS = 0;

-- Drop tables if they exist
DROP TABLE IF EXISTS `customer_preferences`;
DROP TABLE IF EXISTS `analytics_logs`;
DROP TABLE IF EXISTS `payments`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `pricing_packages`;
DROP TABLE IF EXISTS `industries`;
DROP TABLE IF EXISTS `industry_categories`;
DROP TABLE IF EXISTS `coupons`;
DROP TABLE IF EXISTS `password_resets`;
DROP TABLE IF EXISTS `users`;

SET FOREIGN_KEY_CHECKS = 1;

-- ======================================================
-- 1. USERS
-- ======================================================
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) UNIQUE NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('customer','admin') DEFAULT 'customer',
  `verified` TINYINT DEFAULT 0,
  `verification_token` VARCHAR(64) NULL,
  `remember_token` VARCHAR(100) NULL,
  `api_key` VARCHAR(64) NULL UNIQUE,
  `business_name` VARCHAR(100) NULL,
  `business_reg_no` VARCHAR(50) NULL,
  `industry_id` INT NULL,
  `package_tier` VARCHAR(20) NULL,
  `phone` VARCHAR(20) NULL,
  `public_description` TEXT NULL,
  `public_address` VARCHAR(255) NULL,
  `public_website` VARCHAR(255) NULL,
  `public_social` VARCHAR(255) NULL,
  `notifications` TINYINT DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample users
-- Admin (password: admin123)
INSERT INTO `users` (`name`, `email`, `password`, `role`, `verified`) VALUES
('Admin', 'admin@launchlayer.co.za', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1);

-- Customer (password: customer123)
INSERT INTO `users` (`name`, `email`, `password`, `role`, `verified`, `business_name`, `phone`) VALUES
('John Doe', 'customer@example.com', '$2y$10$Ht2Hqy3D2L7y4gS9G8z5IuW6QpR7sT8U9V0W1X2Y3Z4A5B6C7D8E9F0', 'customer', 1, 'Acme Ltd', '0712345678');

-- ======================================================
-- 2. INDUSTRY CATEGORIES
-- ======================================================
CREATE TABLE `industry_categories` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `description` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `industry_categories` (`name`, `description`) VALUES
('Retail & E‑commerce', 'Businesses that sell products directly to consumers.'),
('Food & Hospitality', 'Restaurants, catering, hotels, and food services.'),
('Professional Services', 'Accounting, legal, consulting, and expert services.'),
('Health & Beauty', 'Salons, spas, fitness, and wellness.'),
('Real Estate & Property', 'Agencies, property management, developers.'),
('Logistics & Transport', 'Delivery, couriers, fleet management.'),
('Education & Training', 'Schools, tutors, online courses.'),
('Creative & Design', 'Graphic design, photography, creative agencies.'),
('Automotive', 'Car dealerships, repair shops.'),
('Technology & IT', 'Software, IT support, tech startups.');

-- ======================================================
-- 3. INDUSTRIES (with category links)
-- ======================================================
CREATE TABLE `industries` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `category_id` INT NOT NULL,
  `description` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`category_id`) REFERENCES `industry_categories`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `industries` (`name`, `category_id`, `description`) VALUES
-- Retail
('Fashion Boutique', 1, 'Clothing, accessories, and footwear.'),
('Electronics Store', 1, 'Consumer electronics and gadgets.'),
('Home Decor', 1, 'Furniture and interior design.'),
-- Food
('Fine Dining Restaurant', 2, 'Upscale restaurant with reservations.'),
('Coffee Shop', 2, 'Local café with takeaway.'),
('Catering Service', 2, 'Event and corporate catering.'),
-- Professional
('Accounting Firm', 3, 'Tax, audit, and advisory.'),
('Law Office', 3, 'Legal services.'),
('Marketing Agency', 3, 'Digital marketing and branding.'),
-- Health
('Hair Salon', 4, 'Styling, colouring, treatments.'),
('Spa & Wellness', 4, 'Massage, facials, relaxation.'),
('Fitness Studio', 4, 'Gym and group classes.'),
-- Real Estate
('Real Estate Agency', 5, 'Property sales and rentals.'),
('Property Management', 5, 'Residential/commercial management.'),
-- Logistics
('Courier Service', 6, 'Same‑day and express delivery.'),
('Freight Forwarding', 6, 'International and local freight.'),
-- Education
('Language School', 7, 'Foreign language courses.'),
('Online Coding Academy', 7, 'Programming and web development.'),
-- Creative
('Graphic Design Studio', 8, 'Logo, branding, print.'),
('Photography', 8, 'Portrait, event, commercial.'),
-- Automotive
('Car Dealership', 9, 'New and used vehicle sales.'),
('Auto Repair Shop', 9, 'Mechanical and body repairs.'),
-- Technology
('IT Support', 10, 'Help desk and network services.'),
('SaaS Startup', 10, 'Software as a service provider.');

-- ======================================================
-- 4. PRICING PACKAGES (for all industries)
-- ======================================================
CREATE TABLE `pricing_packages` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `industry_id` INT NOT NULL,
  `tier` ENUM('Basic', 'Standard', 'Pro') NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  `monthly_price` DECIMAL(10,2) DEFAULT NULL,
  `features` TEXT NOT NULL,
  `outcomes` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`industry_id`) REFERENCES `industries`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert packages for all industries
INSERT INTO `pricing_packages` (`industry_id`, `tier`, `price`, `monthly_price`, `features`, `outcomes`)
SELECT i.id, tiers.tier, tiers.price, tiers.monthly_price, tiers.features, tiers.outcomes
FROM industries i
CROSS JOIN (
    SELECT 'Basic' AS tier, 2999.00 AS price, 299.00 AS monthly_price,
           '{"pages":"1-3","whatsapp":true,"seo":"basic","gallery":true}' AS features,
           'Establish your online presence with a professional starter site.' AS outcomes
    UNION ALL
    SELECT 'Standard', 5999.00, 599.00,
           '{"pages":"multi-page","analytics":true,"leads":true,"booking":false}' AS features,
           'Grow your business with lead generation and analytics.' AS outcomes
    UNION ALL
    SELECT 'Pro', 12999.00, 1299.00,
           '{"ecommerce":true,"crm":true,"automation":true,"inventory":true}' AS features,
           'Full automation and e‑commerce for scaling your operations.' AS outcomes
) AS tiers;

-- ======================================================
-- 5. ORDERS
-- ======================================================
CREATE TABLE `orders` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `package_id` INT NOT NULL,
  `total` DECIMAL(10,2) NOT NULL,
  `coupon_code` VARCHAR(50) DEFAULT NULL,
  `discount` DECIMAL(10,2) DEFAULT 0.00,
  `vat` DECIMAL(10,2) DEFAULT 0.00,
  `pricing_type` ENUM('once_off','subscription') DEFAULT 'once_off',
  `monthly_price` DECIMAL(10,2) DEFAULT NULL,
  `specs` TEXT NULL,
  `status` ENUM('pending','paid','failed','cancelled') DEFAULT 'pending',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE RESTRICT,
  FOREIGN KEY (`package_id`) REFERENCES `pricing_packages`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ======================================================
-- 6. PAYMENTS
-- ======================================================
CREATE TABLE `payments` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `order_id` INT NOT NULL,
  `payment_method` VARCHAR(50) DEFAULT 'payfast',
  `amount` DECIMAL(10,2) NOT NULL,
  `transaction_id` VARCHAR(100) DEFAULT NULL,
  `status` ENUM('pending','completed','failed') DEFAULT 'pending',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample payments
INSERT INTO `payments` (`order_id`, `amount`, `transaction_id`, `status`)
SELECT id, total, CONCAT('PF-', id, '-ABC'), 'completed' FROM orders WHERE status = 'paid';

-- ======================================================
-- 7. COUPONS
-- ======================================================
CREATE TABLE `coupons` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `code` VARCHAR(50) UNIQUE NOT NULL,
  `discount_percent` INT NOT NULL CHECK (`discount_percent` BETWEEN 1 AND 100),
  `expiry_date` DATE NOT NULL,
  `usage_limit` INT DEFAULT 1,
  `used_count` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `coupons` (`code`, `discount_percent`, `expiry_date`, `usage_limit`) VALUES
('WELCOME10', 10, DATE_ADD(CURDATE(), INTERVAL 30 DAY), 50),
('SAVE20', 20, DATE_ADD(CURDATE(), INTERVAL 60 DAY), 20),
('LAUNCH15', 15, DATE_ADD(CURDATE(), INTERVAL 90 DAY), 100);

-- ======================================================
-- 8. PASSWORD RESETS
-- ======================================================
CREATE TABLE `password_resets` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `token` VARCHAR(100) NOT NULL,
  `expires_at` DATETIME NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  INDEX `idx_token` (`token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ======================================================
-- 9. ANALYTICS LOGS
-- ======================================================
CREATE TABLE `analytics_logs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `event_type` VARCHAR(50) NOT NULL,
  `industry_id` INT DEFAULT NULL,
  `package_id` INT DEFAULT NULL,
  `user_id` INT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`industry_id`) REFERENCES `industries`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`package_id`) REFERENCES `pricing_packages`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample logs
INSERT INTO `analytics_logs` (`event_type`, `industry_id`, `package_id`, `user_id`) VALUES
('industry_view', 1, NULL, 2),
('package_view', 1, (SELECT id FROM pricing_packages WHERE industry_id=1 AND tier='Basic'), 2),
('cart_add', 1, (SELECT id FROM pricing_packages WHERE industry_id=1 AND tier='Basic'), 2),
('order_placed', 1, (SELECT id FROM pricing_packages WHERE industry_id=1 AND tier='Basic'), 2),
('industry_view', 4, NULL, 2),
('package_view', 4, (SELECT id FROM pricing_packages WHERE industry_id=4 AND tier='Standard'), 2),
('coupon_applied', NULL, NULL, 2);

-- ======================================================
-- 10. CUSTOMER PREFERENCES
-- ======================================================
CREATE TABLE `customer_preferences` (
  `user_id` INT PRIMARY KEY,
  `industry_id` INT DEFAULT NULL,
  `notifications` BOOLEAN DEFAULT TRUE,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`industry_id`) REFERENCES `industries`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `customer_preferences` (`user_id`, `industry_id`, `notifications`) VALUES
(2, 1, 1);
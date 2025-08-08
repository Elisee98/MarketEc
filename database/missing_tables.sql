-- MarketHub Missing Database Tables and Columns
-- Run this SQL to add missing tables and columns

-- Create activity_logs table
CREATE TABLE IF NOT EXISTS `activity_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `description` text,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_action` (`action`),
  KEY `idx_created_at` (`created_at`),
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create category_images table
CREATE TABLE IF NOT EXISTS `category_images` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) NOT NULL,
  `image_url` varchar(500) NOT NULL,
  `alt_text` varchar(255) DEFAULT NULL,
  `is_primary` tinyint(1) DEFAULT 0,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_category_id` (`category_id`),
  KEY `idx_is_primary` (`is_primary`),
  FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create contact_inquiries table
CREATE TABLE IF NOT EXISTS `contact_inquiries` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `inquiry_type` varchar(50) DEFAULT 'general',
  `status` enum('new','in_progress','resolved','closed') DEFAULT 'new',
  `admin_notes` text,
  `responded_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`),
  KEY `idx_inquiry_type` (`inquiry_type`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create customer_profiles table
CREATE TABLE IF NOT EXISTS `customer_profiles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_id` int(11) NOT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` enum('male','female','other') DEFAULT NULL,
  `newsletter_subscribed` tinyint(1) DEFAULT 0,
  `preferred_language` varchar(10) DEFAULT 'en',
  `marketing_consent` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `customer_id` (`customer_id`),
  FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create payments table
CREATE TABLE IF NOT EXISTS `payments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `payment_reference` varchar(100) DEFAULT NULL,
  `gateway_transaction_id` varchar(255) DEFAULT NULL,
  `status` enum('pending','completed','failed','refunded','cancelled') DEFAULT 'pending',
  `gateway_response` text,
  `processed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_order_id` (`order_id`),
  KEY `idx_customer_id` (`customer_id`),
  KEY `idx_status` (`status`),
  KEY `idx_payment_reference` (`payment_reference`),
  FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Add missing columns to products table
ALTER TABLE `products` 
ADD COLUMN IF NOT EXISTS `original_price` decimal(10,2) DEFAULT NULL AFTER `price`,
ADD COLUMN IF NOT EXISTS `discount_percentage` decimal(5,2) DEFAULT 0 AFTER `original_price`,
ADD COLUMN IF NOT EXISTS `is_featured` tinyint(1) DEFAULT 0 AFTER `discount_percentage`,
ADD COLUMN IF NOT EXISTS `meta_title` varchar(255) DEFAULT NULL AFTER `is_featured`,
ADD COLUMN IF NOT EXISTS `meta_description` text DEFAULT NULL AFTER `meta_title`,
ADD COLUMN IF NOT EXISTS `tags` text DEFAULT NULL AFTER `meta_description`;

-- Add missing columns to users table
ALTER TABLE `users` 
ADD COLUMN IF NOT EXISTS `email_verification_token` varchar(255) DEFAULT NULL AFTER `password_hash`,
ADD COLUMN IF NOT EXISTS `email_verified_at` timestamp NULL DEFAULT NULL AFTER `email_verification_token`,
ADD COLUMN IF NOT EXISTS `password_reset_token` varchar(255) DEFAULT NULL AFTER `email_verified_at`,
ADD COLUMN IF NOT EXISTS `password_reset_expires` timestamp NULL DEFAULT NULL AFTER `password_reset_token`,
ADD COLUMN IF NOT EXISTS `last_login_at` timestamp NULL DEFAULT NULL AFTER `password_reset_expires`,
ADD COLUMN IF NOT EXISTS `login_attempts` int(11) DEFAULT 0 AFTER `last_login_at`,
ADD COLUMN IF NOT EXISTS `locked_until` timestamp NULL DEFAULT NULL AFTER `login_attempts`;

-- Add missing columns to orders table
ALTER TABLE `orders`
ADD COLUMN IF NOT EXISTS `payment_date` timestamp NULL DEFAULT NULL AFTER `payment_status`,
ADD COLUMN IF NOT EXISTS `payment_reference` varchar(100) DEFAULT NULL AFTER `payment_date`,
ADD COLUMN IF NOT EXISTS `special_instructions` text DEFAULT NULL AFTER `payment_reference`,
ADD COLUMN IF NOT EXISTS `tracking_number` varchar(100) DEFAULT NULL AFTER `special_instructions`,
ADD COLUMN IF NOT EXISTS `shipped_at` timestamp NULL DEFAULT NULL AFTER `tracking_number`,
ADD COLUMN IF NOT EXISTS `delivered_at` timestamp NULL DEFAULT NULL AFTER `shipped_at`,
ADD COLUMN IF NOT EXISTS `shipping_cost` decimal(10,2) DEFAULT 0.00 AFTER `delivered_at`,
ADD COLUMN IF NOT EXISTS `tax_amount` decimal(10,2) DEFAULT 0.00 AFTER `shipping_cost`,
ADD COLUMN IF NOT EXISTS `discount_amount` decimal(10,2) DEFAULT 0.00 AFTER `tax_amount`,
ADD COLUMN IF NOT EXISTS `notes` text DEFAULT NULL AFTER `discount_amount`;

-- Add missing columns to categories table
ALTER TABLE `categories`
ADD COLUMN IF NOT EXISTS `image_url` varchar(500) DEFAULT NULL AFTER `description`,
ADD COLUMN IF NOT EXISTS `icon` varchar(50) DEFAULT NULL AFTER `image_url`,
ADD COLUMN IF NOT EXISTS `sort_order` int(11) DEFAULT 0 AFTER `icon`,
ADD COLUMN IF NOT EXISTS `is_featured` tinyint(1) DEFAULT 0 AFTER `sort_order`,
ADD COLUMN IF NOT EXISTS `meta_title` varchar(255) DEFAULT NULL AFTER `is_featured`,
ADD COLUMN IF NOT EXISTS `meta_description` text DEFAULT NULL AFTER `meta_title`;

-- Add missing columns to vendor_stores table
ALTER TABLE `vendor_stores`
ADD COLUMN IF NOT EXISTS `description` text DEFAULT NULL AFTER `store_name`,
ADD COLUMN IF NOT EXISTS `logo_url` varchar(500) DEFAULT NULL AFTER `description`,
ADD COLUMN IF NOT EXISTS `banner_url` varchar(500) DEFAULT NULL AFTER `logo_url`,
ADD COLUMN IF NOT EXISTS `phone` varchar(20) DEFAULT NULL AFTER `banner_url`,
ADD COLUMN IF NOT EXISTS `email` varchar(255) DEFAULT NULL AFTER `phone`,
ADD COLUMN IF NOT EXISTS `website` varchar(500) DEFAULT NULL AFTER `email`,
ADD COLUMN IF NOT EXISTS `social_media` text DEFAULT NULL AFTER `website`,
ADD COLUMN IF NOT EXISTS `business_hours` text DEFAULT NULL AFTER `social_media`,
ADD COLUMN IF NOT EXISTS `delivery_areas` text DEFAULT NULL AFTER `business_hours`,
ADD COLUMN IF NOT EXISTS `minimum_order` decimal(10,2) DEFAULT NULL AFTER `delivery_areas`,
ADD COLUMN IF NOT EXISTS `delivery_fee` decimal(10,2) DEFAULT NULL AFTER `minimum_order`,
ADD COLUMN IF NOT EXISTS `rating` decimal(3,2) DEFAULT 0.00 AFTER `delivery_fee`,
ADD COLUMN IF NOT EXISTS `total_reviews` int(11) DEFAULT 0 AFTER `rating`,
ADD COLUMN IF NOT EXISTS `total_sales` int(11) DEFAULT 0 AFTER `total_reviews`,
ADD COLUMN IF NOT EXISTS `is_featured` tinyint(1) DEFAULT 0 AFTER `total_sales`,
ADD COLUMN IF NOT EXISTS `status` enum('active','inactive','suspended') DEFAULT 'active' AFTER `is_featured`;

-- Create vendor_applications table
CREATE TABLE IF NOT EXISTS `vendor_applications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `business_name` varchar(255) NOT NULL,
  `business_type` varchar(100) DEFAULT NULL,
  `business_license` varchar(255) DEFAULT NULL,
  `tax_id` varchar(100) DEFAULT NULL,
  `business_address` text DEFAULT NULL,
  `business_phone` varchar(20) DEFAULT NULL,
  `business_email` varchar(255) DEFAULT NULL,
  `business_description` text DEFAULT NULL,
  `years_in_business` int(11) DEFAULT NULL,
  `website_url` varchar(500) DEFAULT NULL,
  `social_media_links` text DEFAULT NULL,
  `product_categories` text DEFAULT NULL,
  `expected_monthly_sales` decimal(10,2) DEFAULT NULL,
  `bank_account_name` varchar(255) DEFAULT NULL,
  `bank_account_number` varchar(100) DEFAULT NULL,
  `bank_name` varchar(255) DEFAULT NULL,
  `bank_branch` varchar(255) DEFAULT NULL,
  `application_status` enum('pending','approved','rejected','under_review') DEFAULT 'pending',
  `admin_notes` text DEFAULT NULL,
  `reviewed_by` int(11) DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`),
  KEY `idx_application_status` (`application_status`),
  KEY `idx_submitted_at` (`submitted_at`),
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create password_resets table
CREATE TABLE IF NOT EXISTS `password_resets` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `expires_at` timestamp NOT NULL,
  `used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_email` (`email`),
  KEY `idx_token` (`token`),
  KEY `idx_expires_at` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create sessions table
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(128) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_last_activity` (`last_activity`),
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create login_attempts table
CREATE TABLE IF NOT EXISTS `login_attempts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `user_agent` text,
  `success` tinyint(1) DEFAULT 0,
  `attempted_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_email` (`email`),
  KEY `idx_ip_address` (`ip_address`),
  KEY `idx_attempted_at` (`attempted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create notifications table
CREATE TABLE IF NOT EXISTS `notifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `type` varchar(50) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `data` text DEFAULT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_type` (`type`),
  KEY `idx_read_at` (`read_at`),
  KEY `idx_created_at` (`created_at`),
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create system_settings table
CREATE TABLE IF NOT EXISTS `system_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `setting_type` enum('string','integer','boolean','json','text') DEFAULT 'string',
  `description` text DEFAULT NULL,
  `is_public` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default system settings
INSERT IGNORE INTO `system_settings` (`setting_key`, `setting_value`, `setting_type`, `description`, `is_public`) VALUES
('site_name', 'MarketHub', 'string', 'Website name', 1),
('site_description', 'Multi-Vendor E-Commerce Platform for Musanze District', 'string', 'Website description', 1),
('site_email', 'info@markethub.rw', 'string', 'Main contact email', 1),
('site_phone', '+250 788 123 456', 'string', 'Main contact phone', 1),
('currency_code', 'RWF', 'string', 'Default currency code', 1),
('currency_symbol', 'RWF', 'string', 'Currency symbol', 1),
('tax_rate', '18.00', 'string', 'Default tax rate percentage', 0),
('shipping_cost', '2000', 'string', 'Default shipping cost', 0),
('vendor_commission', '5.00', 'string', 'Vendor commission percentage', 0),
('max_upload_size', '5242880', 'integer', 'Maximum file upload size in bytes (5MB)', 0),
('allowed_image_types', 'jpg,jpeg,png,gif,webp', 'string', 'Allowed image file extensions', 0),
('email_verification_required', '0', 'boolean', 'Require email verification for new accounts', 0),
('vendor_auto_approval', '0', 'boolean', 'Automatically approve vendor applications', 0),
('product_auto_approval', '0', 'boolean', 'Automatically approve new products', 0),
('maintenance_mode', '0', 'boolean', 'Enable maintenance mode', 0);

-- Update existing data to set original_price where missing
UPDATE `products` SET `original_price` = `price` WHERE `original_price` IS NULL;

-- Add some sample category images
INSERT IGNORE INTO `category_images` (`category_id`, `image_url`, `alt_text`, `is_primary`) 
SELECT `id`, 'assets/images/categories/default.jpg', CONCAT(`name`, ' category'), 1 
FROM `categories` 
WHERE `id` NOT IN (SELECT `category_id` FROM `category_images` WHERE `is_primary` = 1);

-- Create indexes for better performance
CREATE INDEX IF NOT EXISTS `idx_products_original_price` ON `products` (`original_price`);
CREATE INDEX IF NOT EXISTS `idx_products_discount` ON `products` (`discount_percentage`);
CREATE INDEX IF NOT EXISTS `idx_products_featured` ON `products` (`is_featured`);
CREATE INDEX IF NOT EXISTS `idx_categories_featured` ON `categories` (`is_featured`);
CREATE INDEX IF NOT EXISTS `idx_categories_sort` ON `categories` (`sort_order`);
CREATE INDEX IF NOT EXISTS `idx_users_email_verified` ON `users` (`email_verified_at`);
CREATE INDEX IF NOT EXISTS `idx_users_last_login` ON `users` (`last_login_at`);
CREATE INDEX IF NOT EXISTS `idx_orders_payment_date` ON `orders` (`payment_date`);
CREATE INDEX IF NOT EXISTS `idx_orders_tracking` ON `orders` (`tracking_number`);

-- Contact messages table for responsive contact form
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `user_type` enum('customer','vendor','potential_vendor','other') NOT NULL,
  `status` enum('new','read','replied','closed') DEFAULT 'new',
  `admin_notes` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_contact_messages_status` (`status`),
  KEY `idx_contact_messages_user_type` (`user_type`),
  KEY `idx_contact_messages_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Add missing columns to user_addresses table
ALTER TABLE `user_addresses` ADD COLUMN IF NOT EXISTS `full_name` varchar(255) DEFAULT NULL AFTER `user_id`;
ALTER TABLE `user_addresses` ADD COLUMN IF NOT EXISTS `phone` varchar(20) DEFAULT NULL AFTER `country`;

-- Add missing columns to orders table for improved checkout
ALTER TABLE `orders` ADD COLUMN IF NOT EXISTS `shipping_address_id` int(11) DEFAULT NULL AFTER `customer_id`;
ALTER TABLE `orders` ADD COLUMN IF NOT EXISTS `billing_address_id` int(11) DEFAULT NULL AFTER `shipping_address_id`;
ALTER TABLE `orders` ADD COLUMN IF NOT EXISTS `subtotal` decimal(10,2) DEFAULT NULL AFTER `total_amount`;
ALTER TABLE `orders` ADD COLUMN IF NOT EXISTS `shipping_cost` decimal(10,2) DEFAULT 0.00 AFTER `subtotal`;
ALTER TABLE `orders` ADD COLUMN IF NOT EXISTS `tax_amount` decimal(10,2) DEFAULT 0.00 AFTER `shipping_cost`;
ALTER TABLE `orders` ADD COLUMN IF NOT EXISTS `order_number` varchar(50) DEFAULT NULL AFTER `id`;
ALTER TABLE `orders` ADD COLUMN IF NOT EXISTS `special_instructions` text DEFAULT NULL AFTER `notes`;

-- Add foreign key constraints for address relationships
ALTER TABLE `orders` ADD CONSTRAINT `fk_orders_shipping_address`
  FOREIGN KEY (`shipping_address_id`) REFERENCES `user_addresses`(`id`) ON DELETE SET NULL;
ALTER TABLE `orders` ADD CONSTRAINT `fk_orders_billing_address`
  FOREIGN KEY (`billing_address_id`) REFERENCES `user_addresses`(`id`) ON DELETE SET NULL;

-- Add indexes for better performance
CREATE INDEX IF NOT EXISTS `idx_orders_order_number` ON `orders` (`order_number`);
CREATE INDEX IF NOT EXISTS `idx_orders_shipping_address` ON `orders` (`shipping_address_id`);
CREATE INDEX IF NOT EXISTS `idx_orders_billing_address` ON `orders` (`billing_address_id`);
CREATE INDEX IF NOT EXISTS `idx_user_addresses_user_default` ON `user_addresses` (`user_id`, `is_default`);

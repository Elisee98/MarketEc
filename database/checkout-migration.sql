-- Checkout System Database Migration
-- This script adds the necessary columns for the improved checkout system

-- Add missing columns to user_addresses table
ALTER TABLE `user_addresses` 
ADD COLUMN IF NOT EXISTS `full_name` varchar(255) DEFAULT NULL AFTER `user_id`,
ADD COLUMN IF NOT EXISTS `phone` varchar(20) DEFAULT NULL AFTER `country`;

-- Add missing columns to orders table
ALTER TABLE `orders` 
ADD COLUMN IF NOT EXISTS `order_number` varchar(50) DEFAULT NULL AFTER `id`,
ADD COLUMN IF NOT EXISTS `shipping_address_id` int(11) DEFAULT NULL AFTER `customer_id`,
ADD COLUMN IF NOT EXISTS `billing_address_id` int(11) DEFAULT NULL AFTER `shipping_address_id`,
ADD COLUMN IF NOT EXISTS `subtotal` decimal(10,2) DEFAULT NULL AFTER `total_amount`,
ADD COLUMN IF NOT EXISTS `shipping_cost` decimal(10,2) DEFAULT 0.00 AFTER `subtotal`,
ADD COLUMN IF NOT EXISTS `tax_amount` decimal(10,2) DEFAULT 0.00 AFTER `shipping_cost`,
ADD COLUMN IF NOT EXISTS `special_instructions` text DEFAULT NULL;

-- Add indexes for better performance
CREATE INDEX IF NOT EXISTS `idx_orders_order_number` ON `orders` (`order_number`);
CREATE INDEX IF NOT EXISTS `idx_orders_shipping_address` ON `orders` (`shipping_address_id`);
CREATE INDEX IF NOT EXISTS `idx_orders_billing_address` ON `orders` (`billing_address_id`);
CREATE INDEX IF NOT EXISTS `idx_user_addresses_user_default` ON `user_addresses` (`user_id`, `is_default`);

-- Update existing orders with order numbers if they don't have them
UPDATE `orders` 
SET `order_number` = CONCAT('ORD-', DATE_FORMAT(`created_at`, '%Y%m%d'), '-', UPPER(SUBSTRING(MD5(CONCAT(`id`, `created_at`)), 1, 6)))
WHERE `order_number` IS NULL OR `order_number` = '';

-- Insert sample addresses for testing (only if no addresses exist)
INSERT IGNORE INTO `user_addresses` (`user_id`, `full_name`, `address_line_1`, `city`, `state`, `postal_code`, `country`, `phone`, `is_default`, `created_at`)
SELECT 
    u.id,
    u.username,
    'Sample Address Line 1',
    'Musanze',
    'Northern Province',
    '12345',
    'Rwanda',
    '+250 XXX XXX XXX',
    1,
    NOW()
FROM `users` u 
WHERE u.user_type = 'customer' 
AND NOT EXISTS (SELECT 1 FROM `user_addresses` ua WHERE ua.user_id = u.id)
LIMIT 10;

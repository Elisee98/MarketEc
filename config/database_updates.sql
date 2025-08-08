-- Database Updates for MarketHub Vendor System
-- Run these queries to add missing columns and tables

-- First, ensure categories table exists with proper structure
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL UNIQUE,
    description TEXT,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Add image_url column to products table if it doesn't exist
ALTER TABLE products ADD COLUMN IF NOT EXISTS image_url VARCHAR(255) DEFAULT NULL;

-- Add additional product columns if they don't exist
ALTER TABLE products ADD COLUMN IF NOT EXISTS brand VARCHAR(100) DEFAULT NULL;
ALTER TABLE products ADD COLUMN IF NOT EXISTS sku VARCHAR(50) DEFAULT NULL;
ALTER TABLE products ADD COLUMN IF NOT EXISTS weight DECIMAL(8,2) DEFAULT NULL;
ALTER TABLE products ADD COLUMN IF NOT EXISTS dimensions VARCHAR(100) DEFAULT NULL;
ALTER TABLE products ADD COLUMN IF NOT EXISTS tags TEXT DEFAULT NULL;
ALTER TABLE products ADD COLUMN IF NOT EXISTS compare_price DECIMAL(10,2) DEFAULT NULL;

-- Create vendor_stores table for store information
CREATE TABLE IF NOT EXISTS vendor_stores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vendor_id INT NOT NULL,
    store_name VARCHAR(255) NOT NULL,
    store_description TEXT,
    store_email VARCHAR(255),
    phone VARCHAR(20),
    address TEXT,
    logo_url VARCHAR(255),
    business_name VARCHAR(255),
    business_type ENUM('individual', 'company', 'cooperative') DEFAULT 'individual',
    tax_id VARCHAR(100),
    business_license VARCHAR(100),
    business_description TEXT,
    shipping_fee DECIMAL(10,2) DEFAULT 1000,
    free_shipping_threshold DECIMAL(10,2) DEFAULT 50000,
    processing_time VARCHAR(10) DEFAULT '1',
    delivery_time VARCHAR(10) DEFAULT '1-2',
    shipping_policy TEXT,
    status ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_vendor_store (vendor_id)
);

-- Create product_images table for multiple images per product
CREATE TABLE IF NOT EXISTS product_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    image_url VARCHAR(255) NOT NULL,
    is_primary BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Create order_notes table for vendor notes on orders
CREATE TABLE IF NOT EXISTS order_notes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    vendor_id INT DEFAULT NULL,
    admin_id INT DEFAULT NULL,
    note TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (vendor_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Add tracking information to orders table
ALTER TABLE orders ADD COLUMN IF NOT EXISTS tracking_number VARCHAR(100) DEFAULT NULL;
ALTER TABLE orders ADD COLUMN IF NOT EXISTS carrier VARCHAR(50) DEFAULT NULL;

-- Add additional user columns for profile management
ALTER TABLE users ADD COLUMN IF NOT EXISTS avatar VARCHAR(255) DEFAULT NULL;
ALTER TABLE users ADD COLUMN IF NOT EXISTS date_of_birth DATE DEFAULT NULL;
ALTER TABLE users ADD COLUMN IF NOT EXISTS gender ENUM('male', 'female', 'other') DEFAULT NULL;
ALTER TABLE users ADD COLUMN IF NOT EXISTS language VARCHAR(10) DEFAULT 'en';
ALTER TABLE users ADD COLUMN IF NOT EXISTS timezone VARCHAR(50) DEFAULT 'Africa/Kigali';
ALTER TABLE users ADD COLUMN IF NOT EXISTS currency VARCHAR(10) DEFAULT 'RWF';
ALTER TABLE users ADD COLUMN IF NOT EXISTS date_format VARCHAR(20) DEFAULT 'Y-m-d';

-- Add vendor_id to order_items if it doesn't exist
ALTER TABLE order_items ADD COLUMN IF NOT EXISTS vendor_id INT DEFAULT NULL;

-- Add foreign key constraints safely (ignore if they already exist)
-- Note: We'll add these one by one to handle existing constraints gracefully

-- Create activity_logs table for tracking vendor activities
CREATE TABLE IF NOT EXISTS activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    action VARCHAR(100) NOT NULL,
    description TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Add indexes for better performance
CREATE INDEX IF NOT EXISTS idx_products_vendor_status ON products(vendor_id, status);
CREATE INDEX IF NOT EXISTS idx_products_category ON products(category_id);
CREATE INDEX IF NOT EXISTS idx_order_items_vendor ON order_items(vendor_id);
CREATE INDEX IF NOT EXISTS idx_orders_status ON orders(status);
CREATE INDEX IF NOT EXISTS idx_orders_payment_status ON orders(payment_status);
CREATE INDEX IF NOT EXISTS idx_activity_logs_user ON activity_logs(user_id);

-- Update existing order_items to have vendor_id based on product
UPDATE order_items oi 
JOIN products p ON oi.product_id = p.id 
SET oi.vendor_id = p.vendor_id 
WHERE oi.vendor_id IS NULL;

-- Insert sample categories if they don't exist
INSERT IGNORE INTO categories (name, description, status) VALUES
('Electronics', 'Electronic devices and gadgets', 'active'),
('Clothing', 'Fashion and apparel', 'active'),
('Home & Garden', 'Home improvement and garden supplies', 'active'),
('Books', 'Books and educational materials', 'active'),
('Sports', 'Sports and fitness equipment', 'active'),
('Food & Beverages', 'Food items and drinks', 'active'),
('Health & Beauty', 'Health and beauty products', 'active'),
('Automotive', 'Car parts and accessories', 'active'),
('Toys & Games', 'Toys and gaming products', 'active'),
('Office Supplies', 'Office and business supplies', 'active');

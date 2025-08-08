<?php
/**
 * Verify Sample Products for Vendor Sage
 * This script shows all products added for vendor sage
 */

require_once '../config/config.php';

echo "<h2>Product Verification for Vendor Sage</h2>";

try {
    // Find vendor sage
    $vendor = $database->fetch("SELECT * FROM users WHERE email LIKE '%sage%' OR first_name LIKE '%sage%' LIMIT 1");
    
    if (!$vendor) {
        echo "❌ Vendor 'sage' not found<br>";
        exit;
    }
    
    $vendor_id = $vendor['id'];
    echo "<h3>Vendor Information</h3>";
    echo "<p><strong>Name:</strong> {$vendor['first_name']} {$vendor['last_name']}</p>";
    echo "<p><strong>Email:</strong> {$vendor['email']}</p>";
    echo "<p><strong>User Type:</strong> {$vendor['user_type']}</p>";
    echo "<p><strong>Status:</strong> {$vendor['status']}</p>";
    
    // Get vendor store
    $store = $database->fetch("SELECT * FROM vendor_stores WHERE vendor_id = ?", [$vendor_id]);
    if ($store) {
        echo "<h3>Store Information</h3>";
        echo "<p><strong>Store Name:</strong> " . ($store['store_name'] ?? 'Not set') . "</p>";
        echo "<p><strong>Description:</strong> " . ($store['store_description'] ?? 'Not set') . "</p>";
        echo "<p><strong>Business Type:</strong> " . ($store['business_type'] ?? 'Not set') . "</p>";
        echo "<p><strong>Shipping Fee:</strong> " . ($store['shipping_fee'] ?? 'Not set') . " RWF</p>";
        echo "<p><strong>Free Shipping Threshold:</strong> " . ($store['free_shipping_threshold'] ?? 'Not set') . " RWF</p>";
    } else {
        echo "<h3>Store Information</h3>";
        echo "<p><em>No store information found. Store will be created automatically.</em></p>";
    }
    
    // Get all products
    $products = $database->fetchAll(
        "SELECT p.*, c.name as category_name, 
                COUNT(pi.id) as image_count,
                GROUP_CONCAT(pi.image_url) as image_urls
         FROM products p 
         LEFT JOIN categories c ON p.category_id = c.id
         LEFT JOIN product_images pi ON p.id = pi.product_id
         WHERE p.vendor_id = ? 
         GROUP BY p.id
         ORDER BY p.created_at DESC", 
        [$vendor_id]
    );
    
    echo "<h3>Products Summary</h3>";
    echo "<p><strong>Total Products:</strong> " . count($products) . "</p>";
    
    if (count($products) > 0) {
        echo "<table border='1' cellpadding='10' cellspacing='0' style='border-collapse: collapse; width: 100%; margin-top: 20px;'>";
        echo "<tr style='background: #f8f9fa;'>";
        echo "<th>ID</th>";
        echo "<th>Name</th>";
        echo "<th>Brand</th>";
        echo "<th>Category</th>";
        echo "<th>Price</th>";
        echo "<th>Stock</th>";
        echo "<th>Status</th>";
        echo "<th>Images</th>";
        echo "</tr>";
        
        $total_value = 0;
        $total_stock = 0;
        
        foreach ($products as $product) {
            $total_value += $product['price'] * $product['stock_quantity'];
            $total_stock += $product['stock_quantity'];
            
            echo "<tr>";
            echo "<td>{$product['id']}</td>";
            echo "<td><strong>{$product['name']}</strong></td>";
            echo "<td>{$product['brand']}</td>";
            echo "<td>{$product['category_name']}</td>";
            echo "<td>" . number_format($product['price'], 2) . " RWF</td>";
            echo "<td>{$product['stock_quantity']}</td>";
            echo "<td><span style='color: " . ($product['status'] === 'active' ? 'green' : 'orange') . ";'>{$product['status']}</span></td>";
            echo "<td>{$product['image_count']} images</td>";
            echo "</tr>";
        }
        
        echo "</table>";
        
        echo "<h3>Inventory Summary</h3>";
        echo "<p><strong>Total Inventory Value:</strong> " . number_format($total_value, 2) . " RWF</p>";
        echo "<p><strong>Total Stock Items:</strong> " . number_format($total_stock) . "</p>";
        echo "<p><strong>Average Product Price:</strong> " . number_format($total_value / $total_stock, 2) . " RWF</p>";
        
        // Product categories breakdown
        $categories = $database->fetchAll(
            "SELECT c.name, COUNT(p.id) as product_count, SUM(p.stock_quantity) as total_stock
             FROM categories c
             LEFT JOIN products p ON c.id = p.category_id AND p.vendor_id = ?
             WHERE c.id IN (SELECT DISTINCT category_id FROM products WHERE vendor_id = ?)
             GROUP BY c.id, c.name",
            [$vendor_id, $vendor_id]
        );
        
        echo "<h3>Products by Category</h3>";
        echo "<table border='1' cellpadding='10' cellspacing='0' style='border-collapse: collapse; margin-top: 10px;'>";
        echo "<tr style='background: #f8f9fa;'>";
        echo "<th>Category</th>";
        echo "<th>Products</th>";
        echo "<th>Total Stock</th>";
        echo "</tr>";
        
        foreach ($categories as $category) {
            echo "<tr>";
            echo "<td>{$category['name']}</td>";
            echo "<td>{$category['product_count']}</td>";
            echo "<td>{$category['total_stock']}</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        // Brand breakdown
        $brands = $database->fetchAll(
            "SELECT brand, COUNT(*) as product_count, SUM(stock_quantity) as total_stock, AVG(price) as avg_price
             FROM products 
             WHERE vendor_id = ? AND brand IS NOT NULL
             GROUP BY brand
             ORDER BY product_count DESC",
            [$vendor_id]
        );
        
        echo "<h3>Products by Brand</h3>";
        echo "<table border='1' cellpadding='10' cellspacing='0' style='border-collapse: collapse; margin-top: 10px;'>";
        echo "<tr style='background: #f8f9fa;'>";
        echo "<th>Brand</th>";
        echo "<th>Products</th>";
        echo "<th>Total Stock</th>";
        echo "<th>Avg Price</th>";
        echo "</tr>";
        
        foreach ($brands as $brand) {
            echo "<tr>";
            echo "<td><strong>{$brand['brand']}</strong></td>";
            echo "<td>{$brand['product_count']}</td>";
            echo "<td>{$brand['total_stock']}</td>";
            echo "<td>" . number_format($brand['avg_price'], 2) . " RWF</td>";
            echo "</tr>";
        }
        echo "</table>";
        
    } else {
        echo "<p>No products found for this vendor.</p>";
    }
    
    echo "<h3>Quick Actions</h3>";
    echo "<p>";
    echo "<a href='login-sage.php' style='background: #10b981; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; margin-right: 10px;'>Login as Sage</a>";
    echo "<a href='spa-dashboard.php' style='background: #3b82f6; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; margin-right: 10px;'>Vendor Dashboard</a>";
    echo "<a href='../index.php' style='background: #8b5cf6; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;'>Customer Store</a>";
    echo "</p>";
    
} catch (Exception $e) {
    echo "<h3>❌ Error</h3>";
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>

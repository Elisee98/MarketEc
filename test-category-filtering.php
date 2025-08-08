<?php
/**
 * Test Category Filtering
 * Comprehensive test of category filtering functionality
 */

require_once 'config/config.php';

echo "<h1>🧪 Testing Category Filtering</h1>";

// Test each category
$categories = $database->fetchAll("SELECT id, name, slug FROM categories WHERE status = 'active' ORDER BY name");

echo "<h2>📊 Category Product Counts</h2>";

echo "<table border='1' style='border-collapse: collapse; width: 100%; margin: 20px 0;'>";
echo "<tr style='background: #f8f9fa;'>";
echo "<th style='padding: 10px;'>Category</th>";
echo "<th style='padding: 10px;'>Slug</th>";
echo "<th style='padding: 10px;'>Total Products</th>";
echo "<th style='padding: 10px;'>Active Products</th>";
echo "<th style='padding: 10px;'>Visible to Customers</th>";
echo "<th style='padding: 10px;'>Test Link</th>";
echo "</tr>";

foreach ($categories as $category) {
    // Total products in category
    $total = $database->fetch(
        "SELECT COUNT(*) as count FROM products WHERE category_id = ?",
        [$category['id']]
    )['count'];
    
    // Active products in category
    $active = $database->fetch(
        "SELECT COUNT(*) as count FROM products WHERE category_id = ? AND status = 'active'",
        [$category['id']]
    )['count'];
    
    // Products visible to customers (active products from active vendors)
    $visible = $database->fetch(
        "SELECT COUNT(*) as count FROM products p 
         INNER JOIN users u ON p.vendor_id = u.id 
         WHERE p.category_id = ? AND p.status = 'active' AND u.status = 'active' AND u.user_type = 'vendor'",
        [$category['id']]
    )['count'];
    
    $total_color = $total > 0 ? '#007bff' : '#6c757d';
    $active_color = $active > 0 ? '#28a745' : '#dc3545';
    $visible_color = $visible > 0 ? '#28a745' : '#dc3545';
    
    echo "<tr>";
    echo "<td style='padding: 8px;'>{$category['name']}</td>";
    echo "<td style='padding: 8px;'>{$category['slug']}</td>";
    echo "<td style='padding: 8px; color: {$total_color}; font-weight: bold;'>{$total}</td>";
    echo "<td style='padding: 8px; color: {$active_color}; font-weight: bold;'>{$active}</td>";
    echo "<td style='padding: 8px; color: {$visible_color}; font-weight: bold;'>{$visible}</td>";
    echo "<td style='padding: 8px;'>";
    if ($category['slug']) {
        echo "<a href='products.php?category={$category['slug']}' style='color: #007bff; text-decoration: none;'>Test →</a>";
    } else {
        echo "No slug";
    }
    echo "</td>";
    echo "</tr>";
}
echo "</table>";

// Test specific queries
echo "<h2>🔍 Query Testing</h2>";

// Test Fashion & Clothing specifically
echo "<h3>Fashion & Clothing Category Test</h3>";
try {
    $fashion_products = $database->fetchAll(
        "SELECT p.id, p.name, p.status, u.username, u.status as vendor_status
         FROM products p
         INNER JOIN users u ON p.vendor_id = u.id
         LEFT JOIN categories c ON p.category_id = c.id
         WHERE c.slug = 'fashion' AND p.status = 'active' AND u.status = 'active' AND u.user_type = 'vendor'"
    );
    
    echo "<p><strong>Fashion products found:</strong> " . count($fashion_products) . "</p>";
    
    if (!empty($fashion_products)) {
        echo "<ul>";
        foreach ($fashion_products as $product) {
            echo "<li>{$product['name']} (by {$product['username']})</li>";
        }
        echo "</ul>";
    } else {
        echo "<p style='color: #dc3545;'>❌ No fashion products found!</p>";
        
        // Debug: Check what's in the fashion category
        $debug_fashion = $database->fetchAll(
            "SELECT p.id, p.name, p.status, u.username, u.status as vendor_status, c.name as category_name
             FROM products p
             LEFT JOIN users u ON p.vendor_id = u.id
             LEFT JOIN categories c ON p.category_id = c.id
             WHERE c.slug = 'fashion'"
        );
        
        echo "<p><strong>Debug - All products in fashion category:</strong></p>";
        echo "<ul>";
        foreach ($debug_fashion as $product) {
            echo "<li>{$product['name']} - Product Status: {$product['status']}, Vendor: {$product['username']}, Vendor Status: {$product['vendor_status']}</li>";
        }
        echo "</ul>";
    }
} catch (Exception $e) {
    echo "<p style='color: #dc3545;'>❌ Error testing fashion category: " . $e->getMessage() . "</p>";
}

// Test the exact query used in products.php
echo "<h3>Products.php Query Test</h3>";
try {
    $category_slug = 'fashion';
    $where_conditions = [
        "p.status = 'active'",
        "u.status = 'active'", 
        "u.user_type = 'vendor'"
    ];
    $params = [];
    
    if ($category_slug) {
        $where_conditions[] = "c.slug = ?";
        $params[] = $category_slug;
    }
    
    $where_clause = implode(' AND ', $where_conditions);
    
    $test_query = "
        SELECT p.id, p.name, p.price, p.image_url, p.stock_quantity, p.compare_price, p.vendor_id,
               u.username as vendor_name, vs.store_name, c.name as category_name
        FROM products p
        INNER JOIN users u ON p.vendor_id = u.id
        LEFT JOIN vendor_stores vs ON u.id = vs.vendor_id
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE $where_clause
        ORDER BY p.created_at DESC
        LIMIT 10
    ";
    
    $test_results = $database->fetchAll($test_query, $params);
    
    echo "<p><strong>Products.php query results:</strong> " . count($test_results) . " products</p>";
    
    if (!empty($test_results)) {
        echo "<ul>";
        foreach ($test_results as $product) {
            echo "<li>{$product['name']} - RWF " . number_format($product['price']) . " (Category: {$product['category_name']})</li>";
        }
        echo "</ul>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: #dc3545;'>❌ Error testing products.php query: " . $e->getMessage() . "</p>";
}

// Test all categories
echo "<h2>🎯 Quick Category Tests</h2>";
echo "<div style='display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin: 20px 0;'>";

foreach ($categories as $category) {
    if ($category['slug']) {
        $count = $database->fetch(
            "SELECT COUNT(*) as count FROM products p 
             INNER JOIN users u ON p.vendor_id = u.id 
             LEFT JOIN categories c ON p.category_id = c.id
             WHERE c.slug = ? AND p.status = 'active' AND u.status = 'active' AND u.user_type = 'vendor'",
            [$category['slug']]
        )['count'];
        
        $color = $count > 0 ? '#28a745' : '#dc3545';
        $status = $count > 0 ? 'Working' : 'No Products';
        
        echo "<div style='background: white; border: 2px solid {$color}; padding: 15px; border-radius: 8px; text-align: center;'>";
        echo "<h4 style='margin: 0 0 10px 0; color: {$color};'>{$category['name']}</h4>";
        echo "<p style='margin: 0 0 10px 0; color: #666;'>{$count} products</p>";
        echo "<p style='margin: 0 0 15px 0; color: {$color}; font-weight: bold;'>{$status}</p>";
        echo "<a href='products.php?category={$category['slug']}' style='background: {$color}; color: white; padding: 8px 12px; text-decoration: none; border-radius: 4px; font-size: 12px;'>Test Category</a>";
        echo "</div>";
    }
}

echo "</div>";

echo "<h2>🚀 Quick Navigation</h2>";
echo "<div style='display: flex; gap: 15px; flex-wrap: wrap; margin: 20px 0;'>";
echo "<a href='index.php' style='background: #28a745; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;'>🏠 Homepage</a>";
echo "<a href='products.php' style='background: #007bff; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;'>🛍️ All Products</a>";
echo "<a href='products.php?category=fashion' style='background: #e91e63; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;'>👗 Fashion Test</a>";
echo "</div>";

?>

<style>
body { 
    font-family: Arial, sans-serif; 
    padding: 20px; 
    line-height: 1.6; 
    max-width: 1200px; 
    margin: 0 auto; 
    background: #f8f9fa;
}
h1 { 
    color: #007bff; 
    text-align: center; 
    margin-bottom: 30px; 
}
h2 { 
    color: #333; 
    border-bottom: 2px solid #007bff; 
    padding-bottom: 5px; 
    margin-top: 30px; 
}
h3 {
    color: #495057;
    margin-top: 25px;
}
table {
    font-size: 14px;
}
th {
    background: #f8f9fa !important;
}
</style>

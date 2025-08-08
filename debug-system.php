<?php
/**
 * Complete System Debug and Fix
 * Comprehensive review and fix of the entire MarketHub system
 */

require_once 'config/config.php';

echo "<h1>🔧 MarketHub System Debug & Fix</h1>";

echo "<h2>📊 Current Database State</h2>";

try {
    // Check all vendors
    echo "<h3>👥 All Vendors Status</h3>";
    $vendors = $database->fetchAll(
        "SELECT u.id, u.username, u.user_type, u.status as user_status, u.created_at,
                vs.store_name, vs.status as store_status, vs.created_at as store_created
         FROM users u 
         LEFT JOIN vendor_stores vs ON u.id = vs.vendor_id 
         WHERE u.user_type = 'vendor' 
         ORDER BY u.id"
    );
    
    echo "<table border='1' style='border-collapse: collapse; width: 100%; margin: 20px 0;'>";
    echo "<tr style='background: #f8f9fa;'>";
    echo "<th style='padding: 10px;'>ID</th>";
    echo "<th style='padding: 10px;'>Username</th>";
    echo "<th style='padding: 10px;'>User Status</th>";
    echo "<th style='padding: 10px;'>Store Name</th>";
    echo "<th style='padding: 10px;'>Store Status</th>";
    echo "<th style='padding: 10px;'>User Created</th>";
    echo "<th style='padding: 10px;'>Store Created</th>";
    echo "</tr>";
    
    foreach ($vendors as $vendor) {
        $user_color = $vendor['user_status'] === 'active' ? '#28a745' : '#dc3545';
        $store_color = $vendor['store_status'] === 'approved' ? '#28a745' : '#ffc107';
        
        echo "<tr>";
        echo "<td style='padding: 8px;'>{$vendor['id']}</td>";
        echo "<td style='padding: 8px;'>{$vendor['username']}</td>";
        echo "<td style='padding: 8px; color: {$user_color}; font-weight: bold;'>{$vendor['user_status']}</td>";
        echo "<td style='padding: 8px;'>" . ($vendor['store_name'] ?: 'No Store') . "</td>";
        echo "<td style='padding: 8px; color: {$store_color}; font-weight: bold;'>" . ($vendor['store_status'] ?: 'No Status') . "</td>";
        echo "<td style='padding: 8px;'>" . date('M j, Y', strtotime($vendor['created_at'])) . "</td>";
        echo "<td style='padding: 8px;'>" . ($vendor['store_created'] ? date('M j, Y', strtotime($vendor['store_created'])) : 'N/A') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Check products by vendor
    echo "<h3>📦 Products by Vendor</h3>";
    $product_stats = $database->fetchAll(
        "SELECT u.id, u.username, u.status as user_status, vs.status as store_status,
                COUNT(p.id) as total_products,
                COUNT(CASE WHEN p.status = 'active' THEN 1 END) as active_products
         FROM users u 
         LEFT JOIN vendor_stores vs ON u.id = vs.vendor_id
         LEFT JOIN products p ON u.id = p.vendor_id
         WHERE u.user_type = 'vendor'
         GROUP BY u.id
         ORDER BY total_products DESC"
    );
    
    echo "<table border='1' style='border-collapse: collapse; width: 100%; margin: 20px 0;'>";
    echo "<tr style='background: #f8f9fa;'>";
    echo "<th style='padding: 10px;'>Vendor</th>";
    echo "<th style='padding: 10px;'>User Status</th>";
    echo "<th style='padding: 10px;'>Store Status</th>";
    echo "<th style='padding: 10px;'>Total Products</th>";
    echo "<th style='padding: 10px;'>Active Products</th>";
    echo "</tr>";
    
    foreach ($product_stats as $stat) {
        echo "<tr>";
        echo "<td style='padding: 8px;'>{$stat['username']}</td>";
        echo "<td style='padding: 8px;'>{$stat['user_status']}</td>";
        echo "<td style='padding: 8px;'>" . ($stat['store_status'] ?: 'No Status') . "</td>";
        echo "<td style='padding: 8px;'>{$stat['total_products']}</td>";
        echo "<td style='padding: 8px;'>{$stat['active_products']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Check what products are visible to customers
    echo "<h3>👁️ Products Visible to Customers</h3>";
    $visible_products = $database->fetchAll(
        "SELECT p.id, p.name, p.status as product_status, u.username, u.status as user_status, vs.store_name, vs.status as store_status
         FROM products p
         LEFT JOIN users u ON p.vendor_id = u.id
         LEFT JOIN vendor_stores vs ON u.id = vs.vendor_id
         WHERE p.status = 'active' 
           AND u.status = 'active' 
           AND u.user_type = 'vendor'
         ORDER BY p.created_at DESC
         LIMIT 10"
    );
    
    echo "<table border='1' style='border-collapse: collapse; width: 100%; margin: 20px 0;'>";
    echo "<tr style='background: #f8f9fa;'>";
    echo "<th style='padding: 10px;'>Product</th>";
    echo "<th style='padding: 10px;'>Vendor</th>";
    echo "<th style='padding: 10px;'>Store</th>";
    echo "<th style='padding: 10px;'>User Status</th>";
    echo "<th style='padding: 10px;'>Store Status</th>";
    echo "</tr>";
    
    foreach ($visible_products as $product) {
        echo "<tr>";
        echo "<td style='padding: 8px;'>{$product['name']}</td>";
        echo "<td style='padding: 8px;'>{$product['username']}</td>";
        echo "<td style='padding: 8px;'>" . ($product['store_name'] ?: 'No Store') . "</td>";
        echo "<td style='padding: 8px;'>{$product['user_status']}</td>";
        echo "<td style='padding: 8px;'>" . ($product['store_status'] ?: 'No Status') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<p><strong>Total visible products:</strong> " . count($visible_products) . "</p>";
    
} catch (Exception $e) {
    echo "<div style='background: #f8d7da; padding: 15px; border-radius: 5px;'>";
    echo "<strong>Error:</strong> " . $e->getMessage();
    echo "</div>";
}

echo "<h2>🔧 System Fixes</h2>";

echo "<h3>1. Fix Vendor Store Statuses</h3>";
try {
    // Update all vendor stores for active vendors to approved status
    $updated = $database->execute(
        "UPDATE vendor_stores vs 
         JOIN users u ON vs.vendor_id = u.id 
         SET vs.status = 'approved' 
         WHERE u.status = 'active' AND u.user_type = 'vendor' AND vs.status != 'approved'"
    );
    echo "✅ Updated vendor store statuses for active vendors<br>";
} catch (Exception $e) {
    echo "❌ Error updating vendor stores: " . $e->getMessage() . "<br>";
}

echo "<h3>2. Ensure All Created Vendors Have Stores</h3>";
try {
    // Get vendors without stores
    $vendors_without_stores = $database->fetchAll(
        "SELECT u.id, u.username 
         FROM users u 
         LEFT JOIN vendor_stores vs ON u.id = vs.vendor_id 
         WHERE u.user_type = 'vendor' AND vs.id IS NULL"
    );
    
    foreach ($vendors_without_stores as $vendor) {
        $store_name = ucfirst($vendor['username']) . " Store";
        $database->execute(
            "INSERT INTO vendor_stores (vendor_id, store_name, store_description, status, created_at) 
             VALUES (?, ?, ?, 'approved', NOW())",
            [$vendor['id'], $store_name, "Store for " . $vendor['username'], 'approved']
        );
        echo "✅ Created store for vendor: {$vendor['username']}<br>";
    }
    
    if (empty($vendors_without_stores)) {
        echo "ℹ️ All vendors already have stores<br>";
    }
} catch (Exception $e) {
    echo "❌ Error creating vendor stores: " . $e->getMessage() . "<br>";
}

echo "<h3>3. Test Admin User Management Functions</h3>";
try {
    // Check if admin user exists
    $admin = $database->fetch("SELECT * FROM users WHERE user_type = 'admin' LIMIT 1");
    if ($admin) {
        echo "✅ Admin user exists: {$admin['username']}<br>";
    } else {
        echo "❌ No admin user found<br>";
    }
    
    // Check pending users
    $pending_count = $database->fetch("SELECT COUNT(*) as count FROM users WHERE status = 'pending'")['count'];
    echo "ℹ️ Pending users: {$pending_count}<br>";
    
} catch (Exception $e) {
    echo "❌ Error checking admin: " . $e->getMessage() . "<br>";
}

echo "<h3>4. Verify Product Display Queries</h3>";
try {
    // Test the exact query used in index.php
    $featured_products = $database->fetchAll(
        "SELECT p.id, p.name, p.price, p.image_url, p.vendor_id, u.username as vendor_name, vs.store_name
         FROM products p
         LEFT JOIN users u ON p.vendor_id = u.id
         LEFT JOIN vendor_stores vs ON u.id = vs.vendor_id
         WHERE p.status = 'active' 
           AND u.status = 'active' 
           AND u.user_type = 'vendor'
         ORDER BY p.created_at DESC
         LIMIT 8"
    );
    
    echo "✅ Featured products query works: " . count($featured_products) . " products found<br>";
    
    // Test the exact query used in products.php
    $all_products = $database->fetchAll(
        "SELECT COUNT(DISTINCT p.id) as total
         FROM products p
         LEFT JOIN categories c ON p.category_id = c.id
         LEFT JOIN users u ON p.vendor_id = u.id
         WHERE p.status = 'active'
           AND u.status = 'active' 
           AND u.user_type = 'vendor'"
    );
    
    echo "✅ Products page query works: " . $all_products[0]['total'] . " total products<br>";
    
} catch (Exception $e) {
    echo "❌ Error testing queries: " . $e->getMessage() . "<br>";
}

echo "<h2>📊 Final System Status</h2>";

try {
    $final_stats = [
        'total_users' => $database->fetch("SELECT COUNT(*) as count FROM users")['count'],
        'active_vendors' => $database->fetch("SELECT COUNT(*) as count FROM users WHERE user_type = 'vendor' AND status = 'active'")['count'],
        'approved_stores' => $database->fetch("SELECT COUNT(*) as count FROM vendor_stores WHERE status = 'approved'")['count'],
        'active_products' => $database->fetch("SELECT COUNT(*) as count FROM products WHERE status = 'active'")['count'],
        'visible_products' => $database->fetch(
            "SELECT COUNT(*) as count FROM products p 
             LEFT JOIN users u ON p.vendor_id = u.id 
             WHERE p.status = 'active' AND u.status = 'active' AND u.user_type = 'vendor'"
        )['count']
    ];
    
    echo "<div style='display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin: 20px 0;'>";
    
    $colors = ['#007bff', '#28a745', '#17a2b8', '#ffc107', '#6f42c1'];
    $i = 0;
    foreach ($final_stats as $label => $value) {
        $color = $colors[$i % count($colors)];
        echo "<div style='background: white; border: 2px solid {$color}; padding: 15px; border-radius: 8px; text-align: center;'>";
        echo "<h3 style='margin: 0; color: {$color}; font-size: 1.5rem;'>{$value}</h3>";
        echo "<p style='margin: 5px 0 0 0; color: #666; text-transform: capitalize;'>" . str_replace('_', ' ', $label) . "</p>";
        echo "</div>";
        $i++;
    }
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div style='background: #f8d7da; padding: 15px; border-radius: 5px;'>";
    echo "<strong>Error getting final stats:</strong> " . $e->getMessage();
    echo "</div>";
}

echo "<h2>🚀 Test Links</h2>";
echo "<div style='display: flex; gap: 15px; flex-wrap: wrap; margin: 20px 0;'>";
echo "<a href='index.php' style='background: #28a745; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;'>🏠 Homepage</a>";
echo "<a href='products.php' style='background: #007bff; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;'>🛍️ Products</a>";
echo "<a href='vendors.php' style='background: #17a2b8; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;'>🏪 Vendors</a>";
echo "<a href='admin-login-test.php' style='background: #ffc107; color: black; padding: 10px 15px; text-decoration: none; border-radius: 5px;'>👑 Admin Login</a>";
echo "<a href='admin/spa-dashboard.php' style='background: #6f42c1; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;'>⚙️ Admin Panel</a>";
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

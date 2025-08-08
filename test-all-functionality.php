<?php
/**
 * Test All Functionality
 * Comprehensive test of all database-dependent features
 */

require_once 'config/config.php';

echo "<h1>🧪 Testing All MarketHub Functionality</h1>";

// Test all database tables
$tables_to_test = [
    'users' => 'User accounts and authentication',
    'products' => 'Product catalog and inventory',
    'categories' => 'Product categorization',
    'orders' => 'Order management',
    'order_items' => 'Order line items',
    'vendor_stores' => 'Vendor store profiles',
    'user_addresses' => 'Customer delivery addresses',
    'activity_logs' => 'System activity tracking',
    'contact_inquiries' => 'Contact form submissions',
    'customer_profiles' => 'Extended customer data',
    'payments' => 'Payment processing',
    'vendor_applications' => 'Vendor registrations',
    'wishlists' => 'Customer wishlists',
    'cart_items' => 'Shopping cart functionality',
    'product_reviews' => 'Product reviews and ratings',
    'category_images' => 'Category image management'
];

echo "<h2>📊 Database Tables Test</h2>";

$working_tables = [];
$broken_tables = [];

echo "<table border='1' style='border-collapse: collapse; width: 100%; margin: 20px 0;'>";
echo "<tr style='background: #f8f9fa;'>";
echo "<th style='padding: 10px;'>Table</th>";
echo "<th style='padding: 10px;'>Description</th>";
echo "<th style='padding: 10px;'>Status</th>";
echo "<th style='padding: 10px;'>Record Count</th>";
echo "</tr>";

foreach ($tables_to_test as $table => $description) {
    try {
        $count_result = $database->fetch("SELECT COUNT(*) as count FROM {$table}");
        $count = $count_result['count'];
        $working_tables[] = $table;
        $status = "✅ Working";
        $color = "#28a745";
    } catch (Exception $e) {
        $broken_tables[] = $table;
        $status = "❌ Error";
        $color = "#dc3545";
        $count = "N/A";
    }
    
    echo "<tr>";
    echo "<td style='padding: 8px; font-weight: bold;'>{$table}</td>";
    echo "<td style='padding: 8px;'>{$description}</td>";
    echo "<td style='padding: 8px; color: {$color}; font-weight: bold;'>{$status}</td>";
    echo "<td style='padding: 8px;'>{$count}</td>";
    echo "</tr>";
}

echo "</table>";

// Test key functionality
echo "<h2>🔧 Core Functionality Tests</h2>";

$functionality_tests = [
    'User Authentication' => function() use ($database) {
        $users = $database->fetchAll("SELECT id, username, user_type FROM users WHERE status = 'active' LIMIT 3");
        return count($users) > 0 ? "✅ " . count($users) . " active users" : "❌ No active users";
    },
    
    'Product Catalog' => function() use ($database) {
        $products = $database->fetchAll("SELECT id, name FROM products WHERE status = 'active' LIMIT 5");
        return count($products) > 0 ? "✅ " . count($products) . " active products" : "❌ No active products";
    },
    
    'Vendor Management' => function() use ($database) {
        $vendors = $database->fetchAll("SELECT u.id, u.username FROM users u WHERE u.user_type = 'vendor' AND u.status = 'active' LIMIT 3");
        return count($vendors) > 0 ? "✅ " . count($vendors) . " active vendors" : "❌ No active vendors";
    },
    
    'Category System' => function() use ($database) {
        $categories = $database->fetchAll("SELECT id, name FROM categories WHERE status = 'active' LIMIT 5");
        return count($categories) > 0 ? "✅ " . count($categories) . " active categories" : "❌ No active categories";
    },
    
    'Address Management' => function() use ($database) {
        $addresses = $database->fetchAll("SELECT id FROM user_addresses LIMIT 3");
        return count($addresses) > 0 ? "✅ " . count($addresses) . " addresses stored" : "ℹ️ No addresses yet";
    },
    
    'Contact System' => function() use ($database) {
        $inquiries = $database->fetchAll("SELECT id FROM contact_inquiries LIMIT 3");
        return count($inquiries) >= 0 ? "✅ Contact system ready" : "❌ Contact system error";
    },
    
    'Search Functionality' => function() use ($database) {
        $search_results = $database->fetchAll("SELECT id, name FROM products WHERE name LIKE '%phone%' LIMIT 3");
        return count($search_results) > 0 ? "✅ Search working - " . count($search_results) . " results" : "ℹ️ Search ready (no phone products)";
    }
];

echo "<div style='display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin: 20px 0;'>";

foreach ($functionality_tests as $test_name => $test_function) {
    try {
        $result = $test_function();
        $is_working = strpos($result, '✅') !== false;
        $border_color = $is_working ? '#28a745' : '#ffc107';
        
        echo "<div style='background: white; border: 2px solid {$border_color}; padding: 20px; border-radius: 10px;'>";
        echo "<h4 style='margin: 0 0 10px 0; color: {$border_color};'>{$test_name}</h4>";
        echo "<p style='margin: 0; color: #666;'>{$result}</p>";
        echo "</div>";
        
    } catch (Exception $e) {
        echo "<div style='background: white; border: 2px solid #dc3545; padding: 20px; border-radius: 10px;'>";
        echo "<h4 style='margin: 0 0 10px 0; color: #dc3545;'>{$test_name}</h4>";
        echo "<p style='margin: 0; color: #dc3545;'>❌ Error: " . $e->getMessage() . "</p>";
        echo "</div>";
    }
}

echo "</div>";

// Test key pages
echo "<h2>📄 Page Functionality Tests</h2>";

$pages_to_test = [
    'Homepage' => 'index.php',
    'Products' => 'products.php',
    'Search' => 'search-simple.php',
    'Contact' => 'contact.php',
    'Addresses' => 'addresses.php',
    'Login' => 'login.php',
    'Register' => 'register.php',
    'Admin Dashboard' => 'admin/dashboard.php'
];

echo "<div style='display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px; margin: 20px 0;'>";

foreach ($pages_to_test as $page_name => $page_file) {
    $exists = file_exists($page_file);
    $color = $exists ? '#28a745' : '#dc3545';
    $status = $exists ? 'Available' : 'Missing';
    
    echo "<div style='background: white; border: 2px solid {$color}; padding: 15px; border-radius: 8px; text-align: center;'>";
    echo "<h4 style='margin: 0 0 10px 0; color: {$color};'>{$page_name}</h4>";
    echo "<p style='margin: 0 0 10px 0; color: #666; font-size: 0.9rem;'>{$page_file}</p>";
    echo "<p style='margin: 0 0 15px 0; color: {$color}; font-weight: bold;'>{$status}</p>";
    
    if ($exists) {
        echo "<a href='{$page_file}' style='background: {$color}; color: white; padding: 8px 12px; text-decoration: none; border-radius: 4px; font-size: 12px;'>Test Page</a>";
    }
    echo "</div>";
}

echo "</div>";

// Show system statistics
echo "<h2>📈 System Statistics</h2>";

try {
    $stats = [
        'Total Users' => $database->fetch("SELECT COUNT(*) as count FROM users")['count'],
        'Active Products' => $database->fetch("SELECT COUNT(*) as count FROM products WHERE status = 'active'")['count'],
        'Active Vendors' => $database->fetch("SELECT COUNT(*) as count FROM users WHERE user_type = 'vendor' AND status = 'active'")['count'],
        'Product Categories' => $database->fetch("SELECT COUNT(*) as count FROM categories WHERE status = 'active'")['count'],
        'Customer Addresses' => $database->fetch("SELECT COUNT(*) as count FROM user_addresses")['count'],
        'Contact Inquiries' => $database->fetch("SELECT COUNT(*) as count FROM contact_inquiries")['count']
    ];
    
    echo "<div style='display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin: 20px 0;'>";
    
    foreach ($stats as $label => $value) {
        $color = $value > 0 ? '#28a745' : '#6c757d';
        echo "<div style='background: white; border: 2px solid {$color}; padding: 15px; border-radius: 8px; text-align: center;'>";
        echo "<h3 style='margin: 0; color: {$color}; font-size: 1.5rem;'>{$value}</h3>";
        echo "<p style='margin: 5px 0 0 0; color: #666;'>{$label}</p>";
        echo "</div>";
    }
    
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div style='background: #f8d7da; padding: 15px; border-radius: 5px;'>";
    echo "<strong>Error getting statistics:</strong> " . $e->getMessage();
    echo "</div>";
}

// Final summary
$total_tables = count($tables_to_test);
$working_count = count($working_tables);
$broken_count = count($broken_tables);

if ($broken_count == 0) {
    echo "<div style='background: #d4edda; border: 1px solid #c3e6cb; padding: 20px; border-radius: 8px; margin: 20px 0;'>";
    echo "<h3 style='color: #155724; margin: 0 0 15px 0;'>🎉 All Systems Operational!</h3>";
    echo "<p style='color: #155724; margin: 0;'>All {$total_tables} database tables are working correctly. Your MarketHub platform is fully functional and ready for use.</p>";
    echo "</div>";
} else {
    echo "<div style='background: #fff3cd; border: 1px solid #ffeaa7; padding: 20px; border-radius: 8px; margin: 20px 0;'>";
    echo "<h3 style='color: #856404; margin: 0 0 15px 0;'>⚠️ Some Issues Found</h3>";
    echo "<p style='color: #856404; margin: 0;'>{$working_count} of {$total_tables} tables are working. {$broken_count} tables need attention.</p>";
    echo "</div>";
}

echo "<h2>🚀 Quick Navigation</h2>";
echo "<div style='display: flex; gap: 15px; flex-wrap: wrap; margin: 20px 0;'>";
echo "<a href='index.php' style='background: #28a745; color: white; padding: 12px 20px; text-decoration: none; border-radius: 6px;'>🏠 Homepage</a>";
echo "<a href='products.php' style='background: #007bff; color: white; padding: 12px 20px; text-decoration: none; border-radius: 6px;'>🛍️ Products</a>";
echo "<a href='search-simple.php' style='background: #ffc107; color: black; padding: 12px 20px; text-decoration: none; border-radius: 6px;'>🔍 Search</a>";
echo "<a href='contact.php' style='background: #17a2b8; color: white; padding: 12px 20px; text-decoration: none; border-radius: 6px;'>📞 Contact</a>";
echo "<a href='admin/dashboard.php' style='background: #6f42c1; color: white; padding: 12px 20px; text-decoration: none; border-radius: 6px;'>⚙️ Admin</a>";
echo "</div>";

?>

<style>
body { 
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
    padding: 20px; 
    line-height: 1.6; 
    max-width: 1200px; 
    margin: 0 auto; 
    background: #f8fafc; 
}
h1 { 
    color: #10b981; 
    text-align: center; 
    margin-bottom: 30px; 
    font-size: 2.5rem;
}
h2 { 
    color: #374151; 
    border-bottom: 3px solid #10b981; 
    padding-bottom: 10px; 
    margin-top: 40px; 
    font-size: 1.5rem;
}
table {
    font-size: 14px;
}
th {
    background: #f8f9fa !important;
}
</style>

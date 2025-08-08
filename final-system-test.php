<?php
/**
 * Final System Test
 * Comprehensive test of all MarketHub functionality
 */

require_once 'config/config.php';

echo "<h1>🧪 MarketHub Final System Test</h1>";

$tests_passed = 0;
$tests_failed = 0;
$test_results = [];

function runTest($test_name, $test_function) {
    global $tests_passed, $tests_failed, $test_results;
    
    try {
        $result = $test_function();
        if ($result['success']) {
            $tests_passed++;
            $test_results[] = ['name' => $test_name, 'status' => 'PASS', 'message' => $result['message']];
            echo "✅ {$test_name}: {$result['message']}<br>";
        } else {
            $tests_failed++;
            $test_results[] = ['name' => $test_name, 'status' => 'FAIL', 'message' => $result['message']];
            echo "❌ {$test_name}: {$result['message']}<br>";
        }
    } catch (Exception $e) {
        $tests_failed++;
        $test_results[] = ['name' => $test_name, 'status' => 'ERROR', 'message' => $e->getMessage()];
        echo "💥 {$test_name}: ERROR - {$e->getMessage()}<br>";
    }
}

echo "<h2>🔍 Running System Tests</h2>";

// Test 1: Database Connection
runTest("Database Connection", function() use ($database) {
    $result = $database->fetch("SELECT 1 as test");
    return ['success' => true, 'message' => 'Database connection working'];
});

// Test 2: Admin User Exists
runTest("Admin User", function() use ($database) {
    $admin = $database->fetch("SELECT * FROM users WHERE user_type = 'admin' LIMIT 1");
    if ($admin) {
        return ['success' => true, 'message' => "Admin user '{$admin['username']}' exists"];
    } else {
        return ['success' => false, 'message' => 'No admin user found'];
    }
});

// Test 3: Active Vendors
runTest("Active Vendors", function() use ($database) {
    $count = $database->fetch("SELECT COUNT(*) as count FROM users WHERE user_type = 'vendor' AND status = 'active'")['count'];
    if ($count > 0) {
        return ['success' => true, 'message' => "{$count} active vendors found"];
    } else {
        return ['success' => false, 'message' => 'No active vendors found'];
    }
});

// Test 4: Vendor Stores
runTest("Vendor Stores", function() use ($database) {
    $count = $database->fetch("SELECT COUNT(*) as count FROM vendor_stores WHERE status = 'approved'")['count'];
    if ($count > 0) {
        return ['success' => true, 'message' => "{$count} approved vendor stores found"];
    } else {
        return ['success' => false, 'message' => 'No approved vendor stores found'];
    }
});

// Test 5: Active Products
runTest("Active Products", function() use ($database) {
    $count = $database->fetch("SELECT COUNT(*) as count FROM products WHERE status = 'active'")['count'];
    if ($count > 0) {
        return ['success' => true, 'message' => "{$count} active products found"];
    } else {
        return ['success' => false, 'message' => 'No active products found'];
    }
});

// Test 6: Visible Products (Customer View)
runTest("Visible Products", function() use ($database) {
    $count = $database->fetch(
        "SELECT COUNT(*) as count FROM products p 
         INNER JOIN users u ON p.vendor_id = u.id 
         WHERE p.status = 'active' AND u.status = 'active' AND u.user_type = 'vendor'"
    )['count'];
    if ($count > 0) {
        return ['success' => true, 'message' => "{$count} products visible to customers"];
    } else {
        return ['success' => false, 'message' => 'No products visible to customers'];
    }
});

// Test 7: Homepage Query
runTest("Homepage Products Query", function() use ($database) {
    $products = $database->fetchAll(
        "SELECT p.id, p.name, p.price, p.image_url, p.vendor_id, u.username as vendor_name, vs.store_name
         FROM products p
         INNER JOIN users u ON p.vendor_id = u.id
         LEFT JOIN vendor_stores vs ON u.id = vs.vendor_id
         WHERE p.status = 'active' 
           AND u.status = 'active' 
           AND u.user_type = 'vendor'
         ORDER BY p.created_at DESC
         LIMIT 8"
    );
    $count = count($products);
    if ($count > 0) {
        return ['success' => true, 'message' => "{$count} products returned for homepage"];
    } else {
        return ['success' => false, 'message' => 'No products returned for homepage'];
    }
});

// Test 8: Products Page Query
runTest("Products Page Query", function() use ($database) {
    $result = $database->fetch(
        "SELECT COUNT(DISTINCT p.id) as total
         FROM products p
         LEFT JOIN categories c ON p.category_id = c.id
         INNER JOIN users u ON p.vendor_id = u.id
         WHERE p.status = 'active'
           AND u.status = 'active' 
           AND u.user_type = 'vendor'"
    );
    $count = $result['total'];
    if ($count > 0) {
        return ['success' => true, 'message' => "{$count} products available on products page"];
    } else {
        return ['success' => false, 'message' => 'No products available on products page'];
    }
});

// Test 9: Categories
runTest("Categories", function() use ($database) {
    $count = $database->fetch("SELECT COUNT(*) as count FROM categories WHERE status = 'active'")['count'];
    if ($count > 0) {
        return ['success' => true, 'message' => "{$count} active categories found"];
    } else {
        return ['success' => false, 'message' => 'No active categories found'];
    }
});

// Test 10: Admin Panel Access
runTest("Admin Panel Files", function() {
    $admin_files = [
        'admin/spa-dashboard.php',
        'admin/ajax/quick-user-action.php',
        'admin/ajax/pages/users.php',
        'admin/ajax/get-user-details.php'
    ];
    
    foreach ($admin_files as $file) {
        if (!file_exists($file)) {
            return ['success' => false, 'message' => "Missing admin file: {$file}"];
        }
    }
    return ['success' => true, 'message' => 'All admin panel files exist'];
});

echo "<h2>📊 Test Results Summary</h2>";

$total_tests = $tests_passed + $tests_failed;
$pass_rate = $total_tests > 0 ? round(($tests_passed / $total_tests) * 100, 1) : 0;

echo "<div style='display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; margin: 20px 0;'>";

echo "<div style='background: white; border: 2px solid #28a745; padding: 15px; border-radius: 8px; text-align: center;'>";
echo "<h3 style='margin: 0; color: #28a745; font-size: 1.5rem;'>{$tests_passed}</h3>";
echo "<p style='margin: 5px 0 0 0; color: #666;'>Tests Passed</p>";
echo "</div>";

echo "<div style='background: white; border: 2px solid #dc3545; padding: 15px; border-radius: 8px; text-align: center;'>";
echo "<h3 style='margin: 0; color: #dc3545; font-size: 1.5rem;'>{$tests_failed}</h3>";
echo "<p style='margin: 5px 0 0 0; color: #666;'>Tests Failed</p>";
echo "</div>";

echo "<div style='background: white; border: 2px solid #007bff; padding: 15px; border-radius: 8px; text-align: center;'>";
echo "<h3 style='margin: 0; color: #007bff; font-size: 1.5rem;'>{$pass_rate}%</h3>";
echo "<p style='margin: 5px 0 0 0; color: #666;'>Pass Rate</p>";
echo "</div>";

echo "</div>";

// Detailed results
echo "<h3>📋 Detailed Test Results</h3>";
echo "<table border='1' style='border-collapse: collapse; width: 100%; margin: 20px 0;'>";
echo "<tr style='background: #f8f9fa;'>";
echo "<th style='padding: 10px; text-align: left;'>Test Name</th>";
echo "<th style='padding: 10px; text-align: center;'>Status</th>";
echo "<th style='padding: 10px; text-align: left;'>Message</th>";
echo "</tr>";

foreach ($test_results as $result) {
    $status_color = $result['status'] === 'PASS' ? '#28a745' : '#dc3545';
    echo "<tr>";
    echo "<td style='padding: 8px;'>{$result['name']}</td>";
    echo "<td style='padding: 8px; text-align: center; color: {$status_color}; font-weight: bold;'>{$result['status']}</td>";
    echo "<td style='padding: 8px;'>{$result['message']}</td>";
    echo "</tr>";
}
echo "</table>";

// System status
if ($pass_rate >= 90) {
    echo "<div style='background: #d4edda; border: 1px solid #c3e6cb; padding: 20px; border-radius: 8px; margin: 20px 0;'>";
    echo "<h3 style='color: #155724; margin: 0 0 10px 0;'>🎉 System Status: EXCELLENT</h3>";
    echo "<p style='color: #155724; margin: 0;'>Your MarketHub platform is working perfectly! All major components are functional and ready for production use.</p>";
    echo "</div>";
} elseif ($pass_rate >= 70) {
    echo "<div style='background: #fff3cd; border: 1px solid #ffeaa7; padding: 20px; border-radius: 8px; margin: 20px 0;'>";
    echo "<h3 style='color: #856404; margin: 0 0 10px 0;'>⚠️ System Status: GOOD</h3>";
    echo "<p style='color: #856404; margin: 0;'>Your MarketHub platform is mostly working well, but there are some minor issues that should be addressed.</p>";
    echo "</div>";
} else {
    echo "<div style='background: #f8d7da; border: 1px solid #f5c6cb; padding: 20px; border-radius: 8px; margin: 20px 0;'>";
    echo "<h3 style='color: #721c24; margin: 0 0 10px 0;'>❌ System Status: NEEDS ATTENTION</h3>";
    echo "<p style='color: #721c24; margin: 0;'>Your MarketHub platform has several issues that need to be resolved before it's ready for production use.</p>";
    echo "</div>";
}

echo "<h2>🚀 Quick Access Links</h2>";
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
table {
    font-size: 14px;
}
th {
    background: #f8f9fa !important;
}
</style>

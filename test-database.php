<?php
/**
 * MarketHub Database Test Page
 * Test if all database fixes are working
 */

require_once 'config/config.php';

$page_title = 'Database Test';

echo "<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>$page_title - MarketHub</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 2rem; }
        .success { color: green; }
        .error { color: red; }
        .test-item { margin: 1rem 0; padding: 1rem; border: 1px solid #ddd; border-radius: 5px; }
    </style>
</head>
<body>";

echo "<h1>MarketHub Database Test</h1>";

$tests = [
    'activity_logs table' => "SELECT 1 FROM activity_logs LIMIT 1",
    'category_images table' => "SELECT 1 FROM category_images LIMIT 1",
    'contact_inquiries table' => "SELECT 1 FROM contact_inquiries LIMIT 1",
    'customer_profiles table' => "SELECT 1 FROM customer_profiles LIMIT 1",
    'payments table' => "SELECT 1 FROM payments LIMIT 1",
    'vendor_applications table' => "SELECT 1 FROM vendor_applications LIMIT 1",
    'products.original_price column' => "SELECT original_price FROM products LIMIT 1",
    'products.discount_percentage column' => "SELECT discount_percentage FROM products LIMIT 1",
    'users.email_verification_token column' => "SELECT email_verification_token FROM users LIMIT 1",
    'vendor_stores.description column' => "SELECT description FROM vendor_stores LIMIT 1",
    'vendor_stores.logo_url column' => "SELECT logo_url FROM vendor_stores LIMIT 1",
    'vendor_stores.rating column' => "SELECT rating FROM vendor_stores LIMIT 1",
    'categories.image_url column' => "SELECT image_url FROM categories LIMIT 1",
    'orders.tracking_number column' => "SELECT tracking_number FROM orders LIMIT 1"
];

$passed = 0;
$failed = 0;

foreach ($tests as $test_name => $query) {
    echo "<div class='test-item'>";
    echo "<strong>Testing: $test_name</strong><br>";
    
    try {
        $result = $database->fetch($query);
        echo "<span class='success'>✓ PASSED</span>";
        $passed++;
    } catch (Exception $e) {
        echo "<span class='error'>✗ FAILED: " . htmlspecialchars($e->getMessage()) . "</span>";
        $failed++;
    }
    
    echo "</div>";
}

echo "<div style='margin-top: 2rem; padding: 1rem; background: #f0f0f0; border-radius: 5px;'>";
echo "<h3>Test Results Summary</h3>";
echo "<p><strong>Passed:</strong> $passed</p>";
echo "<p><strong>Failed:</strong> $failed</p>";
echo "<p><strong>Total:</strong> " . ($passed + $failed) . "</p>";

if ($failed === 0) {
    echo "<p style='color: green; font-weight: bold;'>🎉 All tests passed! Database is ready for MarketHub.</p>";
    echo "<p><a href='index.php'>Go to Homepage</a> | <a href='vendor-comparison.php'>Test Vendor Comparison</a> | <a href='deals.php'>Test Deals Page</a></p>";
} else {
    echo "<p style='color: red; font-weight: bold;'>⚠️ Some tests failed. Please run the database fix.</p>";
    echo "<p><a href='admin/fix-database.php'>Run Database Fix</a></p>";
}

echo "</div>";

// Test vendor comparison query
echo "<div style='margin-top: 2rem; padding: 1rem; background: #f9f9f9; border-radius: 5px;'>";
echo "<h3>Vendor Comparison Test</h3>";

try {
    $vendor_test_sql = "
        SELECT vs.*, u.first_name, u.last_name,
               COUNT(DISTINCT p.id) as total_products
        FROM vendor_stores vs
        JOIN users u ON vs.vendor_id = u.id
        LEFT JOIN products p ON vs.vendor_id = p.vendor_id
        WHERE u.user_type = 'vendor' AND u.status = 'active'
        GROUP BY vs.vendor_id
        LIMIT 3
    ";
    
    $vendors = $database->fetchAll($vendor_test_sql);
    
    echo "<span class='success'>✓ Vendor comparison query works!</span><br>";
    echo "<p>Found " . count($vendors) . " vendors:</p>";
    
    foreach ($vendors as $vendor) {
        echo "<li>" . htmlspecialchars($vendor['store_name']) . " by " . htmlspecialchars($vendor['first_name'] . ' ' . $vendor['last_name']) . " (" . $vendor['total_products'] . " products)</li>";
    }
    
} catch (Exception $e) {
    echo "<span class='error'>✗ Vendor comparison query failed: " . htmlspecialchars($e->getMessage()) . "</span>";
}

echo "</div>";

// Test deals query
echo "<div style='margin-top: 2rem; padding: 1rem; background: #f9f9f9; border-radius: 5px;'>";
echo "<h3>Deals Page Test</h3>";

try {
    $deals_test_sql = "
        SELECT p.*, 
               CASE 
                   WHEN p.original_price IS NOT NULL AND p.original_price > p.price 
                   THEN ROUND(((p.original_price - p.price) / p.original_price) * 100) 
                   ELSE 0 
               END as discount_percentage
        FROM products p
        WHERE p.status = 'active' 
        AND p.stock_quantity > 0
        LIMIT 3
    ";
    
    $deals = $database->fetchAll($deals_test_sql);
    
    echo "<span class='success'>✓ Deals query works!</span><br>";
    echo "<p>Found " . count($deals) . " products for deals:</p>";
    
    foreach ($deals as $deal) {
        echo "<li>" . htmlspecialchars($deal['name']) . " - " . formatCurrency($deal['price']);
        if ($deal['discount_percentage'] > 0) {
            echo " (" . $deal['discount_percentage'] . "% off)";
        }
        echo "</li>";
    }
    
} catch (Exception $e) {
    echo "<span class='error'>✗ Deals query failed: " . htmlspecialchars($e->getMessage()) . "</span>";
}

echo "</div>";

echo "</body></html>";
?>

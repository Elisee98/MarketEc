<?php
/**
 * Simple Test Page - No includes, just basic functionality
 */

// Turn on error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html>";
echo "<html><head><title>Simple Test</title></head><body>";

echo "<h1>🧪 Simple Test Page</h1>";
echo "<p>If you can see this, basic PHP is working.</p>";

// Test database connection directly
try {
    $host = 'localhost';
    $dbname = 'markethub';
    $username = 'root';
    $password = '';
    
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<p>✅ Direct database connection successful</p>";
    
    // Test simple query
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM products WHERE status = 'active'");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo "<p>✅ Found {$result['count']} active products</p>";
    
    // Test specific product
    $stmt = $pdo->prepare("SELECT id, name, price FROM products WHERE status = 'active' LIMIT 3");
    $stmt->execute();
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h3>Sample Products:</h3>";
    echo "<ul>";
    foreach ($products as $product) {
        echo "<li>ID: {$product['id']}, Name: {$product['name']}, Price: RWF " . number_format($product['price'], 2) . "</li>";
    }
    echo "</ul>";
    
} catch (Exception $e) {
    echo "<p>❌ Database error: " . $e->getMessage() . "</p>";
}

// Test file system
echo "<h3>File System Test:</h3>";
$files = ['index.php', 'products.php', 'product.php', 'config/config.php'];
foreach ($files as $file) {
    if (file_exists($file)) {
        echo "<p>✅ {$file} exists</p>";
    } else {
        echo "<p>❌ {$file} missing</p>";
    }
}

// Test session
session_start();
echo "<h3>Session Test:</h3>";
echo "<p>Session ID: " . session_id() . "</p>";
echo "<p>Session status: " . session_status() . "</p>";

// Test links
echo "<h3>Test Links:</h3>";
echo "<p><a href='index.php'>Test Index</a></p>";
echo "<p><a href='products.php'>Test Products</a></p>";
echo "<p><a href='product.php?id=27'>Test Product Detail</a></p>";

echo "<h3>Browser Info:</h3>";
echo "<script>";
echo "document.write('<p>User Agent: ' + navigator.userAgent + '</p>');";
echo "document.write('<p>Current URL: ' + window.location.href + '</p>');";
echo "console.log('Simple test page JavaScript working');";
echo "</script>";

echo "</body></html>";
?>

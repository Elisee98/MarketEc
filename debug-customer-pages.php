<?php
/**
 * Debug Customer Pages
 */

require_once 'config/config.php';

echo "<h1>🔍 Customer Pages Debug</h1>";

// Test database connection
echo "<h2>1. Database Connection</h2>";
try {
    $test = $database->fetch("SELECT 1 as test");
    echo "✅ Database connected successfully<br>";
} catch (Exception $e) {
    echo "❌ Database error: " . $e->getMessage() . "<br>";
}

// Test products query
echo "<h2>2. Products Query</h2>";
try {
    $products = $database->fetchAll("SELECT COUNT(*) as count FROM products WHERE status = 'active'");
    echo "✅ Active products found: " . $products[0]['count'] . "<br>";
    
    $sample_products = $database->fetchAll("SELECT id, name, price, status FROM products WHERE status = 'active' LIMIT 3");
    echo "<h3>Sample Products:</h3>";
    foreach ($sample_products as $product) {
        echo "- ID: {$product['id']}, Name: {$product['name']}, Price: RWF " . number_format($product['price'], 2) . "<br>";
    }
} catch (Exception $e) {
    echo "❌ Products query error: " . $e->getMessage() . "<br>";
}

// Test categories
echo "<h2>3. Categories</h2>";
try {
    $categories = $database->fetchAll("SELECT * FROM categories WHERE status = 'active' LIMIT 5");
    echo "✅ Categories found: " . count($categories) . "<br>";
    foreach ($categories as $category) {
        echo "- {$category['name']}<br>";
    }
} catch (Exception $e) {
    echo "❌ Categories error: " . $e->getMessage() . "<br>";
}

// Test file includes
echo "<h2>4. File Includes</h2>";
$files_to_check = [
    'includes/header.php',
    'includes/footer.php',
    'assets/css/style.css',
    'config/config.php'
];

foreach ($files_to_check as $file) {
    if (file_exists($file)) {
        echo "✅ {$file} exists<br>";
    } else {
        echo "❌ {$file} missing<br>";
    }
}

// Test page links
echo "<h2>5. Page Links Test</h2>";
$pages_to_test = [
    'index.php' => 'Homepage',
    'products.php' => 'Products List',
    'product.php?id=27' => 'Product Detail',
    'categories.php' => 'Categories',
    'cart.php' => 'Shopping Cart'
];

foreach ($pages_to_test as $url => $name) {
    echo "<a href='{$url}' target='_blank' style='display: inline-block; margin: 5px; padding: 10px; background: #10b981; color: white; text-decoration: none; border-radius: 5px;'>{$name}</a>";
}

echo "<h2>6. Server Information</h2>";
echo "PHP Version: " . phpversion() . "<br>";
echo "Server: " . $_SERVER['SERVER_SOFTWARE'] . "<br>";
echo "Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "<br>";
echo "Current Directory: " . __DIR__ . "<br>";

echo "<h2>7. Session Information</h2>";
if (isset($_SESSION['user_id'])) {
    echo "✅ User logged in: ID = " . $_SESSION['user_id'] . ", Type = " . $_SESSION['user_type'] . "<br>";
} else {
    echo "ℹ️ No user logged in (this is normal for customer pages)<br>";
}

echo "<h2>8. Constants Check</h2>";
$constants = ['SITE_URL', 'ASSETS_URL', 'SITE_NAME'];
foreach ($constants as $constant) {
    if (defined($constant)) {
        echo "✅ {$constant} = " . constant($constant) . "<br>";
    } else {
        echo "❌ {$constant} not defined<br>";
    }
}

// Test image paths
echo "<h2>9. Image Paths Test</h2>";
$sample_product = $database->fetch("SELECT image_url FROM products WHERE image_url IS NOT NULL LIMIT 1");
if ($sample_product && $sample_product['image_url']) {
    $image_path = $sample_product['image_url'];
    echo "Sample image path: {$image_path}<br>";
    if (file_exists($image_path)) {
        echo "✅ Image file exists<br>";
        echo "<img src='{$image_path}' style='max-width: 200px; height: auto; border: 1px solid #ddd;'><br>";
    } else {
        echo "❌ Image file missing: {$image_path}<br>";
    }
}

echo "<h2>10. Quick Fixes</h2>";
echo "<a href='vendor/activate-products.php' style='display: inline-block; margin: 5px; padding: 10px; background: #f59e0b; color: white; text-decoration: none; border-radius: 5px;'>Activate All Products</a>";
echo "<a href='vendor/spa-dashboard.php' style='display: inline-block; margin: 5px; padding: 10px; background: #3b82f6; color: white; text-decoration: none; border-radius: 5px;'>Vendor Dashboard</a>";

?>

<style>
body { font-family: Arial, sans-serif; padding: 20px; line-height: 1.6; }
h1 { color: #10b981; }
h2 { color: #374151; border-bottom: 2px solid #e5e7eb; padding-bottom: 5px; margin-top: 30px; }
h3 { color: #6b7280; }
</style>

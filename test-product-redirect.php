<?php
/**
 * Test Product Redirect
 */

echo "<h1>🧪 Product Redirect Test</h1>";

// Test if product.php exists
if (file_exists('product.php')) {
    echo "<p>✅ product.php exists</p>";
    echo "<p>File size: " . filesize('product.php') . " bytes</p>";
    echo "<p>File permissions: " . substr(sprintf('%o', fileperms('product.php')), -4) . "</p>";
} else {
    echo "<p>❌ product.php does not exist</p>";
}

// Test direct links
echo "<h2>Direct Links Test:</h2>";
echo "<p><a href='product.php?id=27' target='_blank'>Direct Link to Product 27</a></p>";
echo "<p><a href='product.php?id=28' target='_blank'>Direct Link to Product 28</a></p>";
echo "<p><a href='product.php?id=29' target='_blank'>Direct Link to Product 29</a></p>";

// Test URL encoding
echo "<h2>URL Encoding Test:</h2>";
$test_url = "product.php?id=27";
echo "<p>Original URL: " . $test_url . "</p>";
echo "<p>URL Encoded: " . urlencode($test_url) . "</p>";
echo "<p>HTML Entities: " . htmlspecialchars($test_url) . "</p>";

// Test current directory
echo "<h2>Directory Info:</h2>";
echo "<p>Current directory: " . __DIR__ . "</p>";
echo "<p>Document root: " . $_SERVER['DOCUMENT_ROOT'] . "</p>";
echo "<p>Script name: " . $_SERVER['SCRIPT_NAME'] . "</p>";
echo "<p>Request URI: " . $_SERVER['REQUEST_URI'] . "</p>";

// Test file listing
echo "<h2>Files in current directory:</h2>";
$files = glob("*.php");
echo "<ul>";
foreach ($files as $file) {
    if (strpos($file, 'product') !== false) {
        echo "<li><strong>" . $file . "</strong> (product-related)</li>";
    } else {
        echo "<li>" . $file . "</li>";
    }
}
echo "</ul>";

// Test with different product IDs
echo "<h2>Test Different Product IDs:</h2>";
$product_ids = [27, 28, 29, 30, 31];
foreach ($product_ids as $id) {
    echo "<p><a href='product.php?id={$id}' target='_blank'>Product {$id}</a></p>";
}

?>

<style>
body { font-family: Arial, sans-serif; padding: 20px; line-height: 1.6; }
h1 { color: #10b981; }
h2 { color: #374151; border-bottom: 1px solid #e5e7eb; padding-bottom: 5px; }
a { color: #10b981; }
</style>

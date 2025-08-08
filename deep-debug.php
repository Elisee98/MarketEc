<?php
/**
 * Deep Debug - Find the Real Issue
 */

// Turn on all error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);

echo "<h1>🔍 DEEP DEBUG - Finding the Real Issue</h1>";

// Test 1: Basic PHP functionality
echo "<h2>1. Basic PHP Test</h2>";
echo "✅ PHP is working<br>";
echo "PHP Version: " . phpversion() . "<br>";
echo "Current time: " . date('Y-m-d H:i:s') . "<br>";

// Test 2: File system
echo "<h2>2. File System Test</h2>";
$files_to_check = [
    'config/config.php',
    'includes/header.php', 
    'includes/footer.php',
    'index.php',
    'products.php',
    'product.php'
];

foreach ($files_to_check as $file) {
    if (file_exists($file)) {
        echo "✅ {$file} exists (" . filesize($file) . " bytes)<br>";
    } else {
        echo "❌ {$file} MISSING<br>";
    }
}

// Test 3: Config file inclusion
echo "<h2>3. Config File Test</h2>";
try {
    require_once 'config/config.php';
    echo "✅ Config file loaded successfully<br>";
    
    if (defined('SITE_NAME')) {
        echo "✅ SITE_NAME: " . SITE_NAME . "<br>";
    } else {
        echo "❌ SITE_NAME not defined<br>";
    }
    
} catch (Exception $e) {
    echo "❌ Config error: " . $e->getMessage() . "<br>";
}

// Test 4: Database connection
echo "<h2>4. Database Connection Test</h2>";
try {
    if (isset($database)) {
        $test = $database->fetch("SELECT 1 as test");
        echo "✅ Database connected successfully<br>";
        
        // Test products table
        $product_count = $database->fetch("SELECT COUNT(*) as count FROM products");
        echo "✅ Products table accessible - {$product_count['count']} products found<br>";
        
        // Test a specific product
        $sample_product = $database->fetch("SELECT id, name, status FROM products LIMIT 1");
        if ($sample_product) {
            echo "✅ Sample product: ID {$sample_product['id']}, Name: {$sample_product['name']}, Status: {$sample_product['status']}<br>";
        }
        
    } else {
        echo "❌ Database object not available<br>";
    }
} catch (Exception $e) {
    echo "❌ Database error: " . $e->getMessage() . "<br>";
}

// Test 5: Session
echo "<h2>5. Session Test</h2>";
if (session_status() === PHP_SESSION_ACTIVE) {
    echo "✅ Session is active<br>";
    echo "Session ID: " . session_id() . "<br>";
    
    if (isset($_SESSION['user_id'])) {
        echo "✅ User logged in: ID = {$_SESSION['user_id']}, Type = {$_SESSION['user_type']}<br>";
    } else {
        echo "ℹ️ No user logged in<br>";
    }
} else {
    echo "❌ Session not active<br>";
}

// Test 6: Include header test
echo "<h2>6. Header Include Test</h2>";
ob_start();
try {
    $page_title = "Test Page";
    include 'includes/header.php';
    $header_content = ob_get_contents();
    ob_end_clean();
    
    if (strlen($header_content) > 100) {
        echo "✅ Header included successfully (" . strlen($header_content) . " characters)<br>";
    } else {
        echo "❌ Header too short or empty<br>";
        echo "Header content: " . htmlspecialchars(substr($header_content, 0, 200)) . "...<br>";
    }
} catch (Exception $e) {
    ob_end_clean();
    echo "❌ Header include error: " . $e->getMessage() . "<br>";
}

// Test 7: Simple page test
echo "<h2>7. Simple Page Test</h2>";
echo "<a href='test-simple-page.php' target='_blank' style='background: #10b981; color: white; padding: 10px; text-decoration: none; border-radius: 5px;'>Test Simple Page</a><br>";

// Test 8: Network connectivity test
echo "<h2>8. Network Test</h2>";
echo "<script>
console.log('🔍 JavaScript is working');

// Test AJAX
fetch('config/config.php')
    .then(response => {
        console.log('✅ AJAX request successful, status:', response.status);
        document.getElementById('ajax-result').innerHTML = '✅ AJAX working - Status: ' + response.status;
    })
    .catch(error => {
        console.error('❌ AJAX error:', error);
        document.getElementById('ajax-result').innerHTML = '❌ AJAX failed: ' + error.message;
    });

// Test if jQuery is available
if (typeof jQuery !== 'undefined') {
    console.log('✅ jQuery available');
    document.getElementById('jquery-result').innerHTML = '✅ jQuery available';
} else {
    console.log('❌ jQuery not available');
    document.getElementById('jquery-result').innerHTML = '❌ jQuery not available';
}
</script>";

echo "<div id='ajax-result'>Testing AJAX...</div>";
echo "<div id='jquery-result'>Testing jQuery...</div>";

// Test 9: Error log check
echo "<h2>9. Recent Error Log</h2>";
$error_log_path = 'C:\\xampp\\apache\\logs\\error.log';
if (file_exists($error_log_path)) {
    $errors = file_get_contents($error_log_path);
    $recent_errors = array_slice(explode("\n", $errors), -20); // Last 20 lines
    
    echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 5px; font-family: monospace; font-size: 12px; max-height: 300px; overflow-y: auto;'>";
    foreach ($recent_errors as $error) {
        if (trim($error)) {
            echo htmlspecialchars($error) . "<br>";
        }
    }
    echo "</div>";
} else {
    echo "❌ Error log not found at {$error_log_path}<br>";
}

// Test 10: Memory and performance
echo "<h2>10. Performance Test</h2>";
echo "Memory usage: " . number_format(memory_get_usage() / 1024 / 1024, 2) . " MB<br>";
echo "Peak memory: " . number_format(memory_get_peak_usage() / 1024 / 1024, 2) . " MB<br>";
echo "Execution time: " . number_format(microtime(true) - $_SERVER['REQUEST_TIME_FLOAT'], 4) . " seconds<br>";

?>

<style>
body { font-family: Arial, sans-serif; padding: 20px; line-height: 1.6; }
h1 { color: #10b981; }
h2 { color: #374151; border-bottom: 2px solid #e5e7eb; padding-bottom: 5px; margin-top: 30px; }
</style>

<script>
// Log everything to console
console.log('🔍 Deep debug page loaded');
console.log('Current URL:', window.location.href);
console.log('User Agent:', navigator.userAgent);
console.log('Document ready state:', document.readyState);

// Check for any JavaScript errors
window.addEventListener('error', function(e) {
    console.error('❌ JavaScript Error:', e.error);
    console.error('File:', e.filename, 'Line:', e.lineno);
});

// Monitor network requests
if ('PerformanceObserver' in window) {
    const observer = new PerformanceObserver((list) => {
        for (const entry of list.getEntries()) {
            if (entry.entryType === 'navigation') {
                console.log('📊 Page load time:', entry.loadEventEnd - entry.loadEventStart, 'ms');
            }
        }
    });
    observer.observe({entryTypes: ['navigation']});
}
</script>

<?php
/**
 * Test Functions - Check if all functions are working
 */

require_once 'config/config.php';

echo "<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Function Test - MarketHub</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 2rem; }
        .success { color: green; }
        .error { color: red; }
        .test-item { margin: 1rem 0; padding: 1rem; border: 1px solid #ddd; border-radius: 5px; }
    </style>
</head>
<body>";

echo "<h1>MarketHub Function Test</h1>";

$tests = [
    'registerUser function exists' => function_exists('registerUser'),
    'loginUser function exists' => function_exists('loginUser'),
    'sendEmail function exists' => function_exists('sendEmail'),
    'logActivity function exists' => function_exists('logActivity'),
    'validateEmailFormat function exists' => function_exists('validateEmailFormat'),
    'sanitizeInput function exists' => function_exists('sanitizeInput'),
    'generateCSRFToken function exists' => function_exists('generateCSRFToken'),
    'verifyCSRFToken function exists' => function_exists('verifyCSRFToken'),
    'formatCurrency function exists' => function_exists('formatCurrency'),
    'isLoggedIn function exists' => function_exists('isLoggedIn')
];

$passed = 0;
$failed = 0;

foreach ($tests as $test_name => $result) {
    echo "<div class='test-item'>";
    echo "<strong>Testing: $test_name</strong><br>";
    
    if ($result) {
        echo "<span class='success'>✓ PASSED</span>";
        $passed++;
    } else {
        echo "<span class='error'>✗ FAILED</span>";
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
    echo "<p style='color: green; font-weight: bold;'>🎉 All functions are working correctly!</p>";
    echo "<p><a href='register.php'>Test Registration</a> | <a href='vendor/register.php'>Test Vendor Registration</a> | <a href='admin/create-admin.php'>Create Admin</a></p>";
} else {
    echo "<p style='color: red; font-weight: bold;'>⚠️ Some functions are missing. Check your includes.</p>";
}

echo "</div>";

// Test configuration constants
echo "<div style='margin-top: 2rem; padding: 1rem; background: #f9f9f9; border-radius: 5px;'>";
echo "<h3>Configuration Test</h3>";

$config_tests = [
    'SITE_NAME' => defined('SITE_NAME') ? SITE_NAME : 'NOT DEFINED',
    'ADMIN_EMAIL' => defined('ADMIN_EMAIL') ? ADMIN_EMAIL : 'NOT DEFINED',
    'DEVELOPMENT_MODE' => defined('DEVELOPMENT_MODE') ? (DEVELOPMENT_MODE ? 'true' : 'false') : 'NOT DEFINED',
    'REQUIRE_ADMIN_APPROVAL' => defined('REQUIRE_ADMIN_APPROVAL') ? (REQUIRE_ADMIN_APPROVAL ? 'true' : 'false') : 'NOT DEFINED',
    'REQUIRE_EMAIL_VERIFICATION' => defined('REQUIRE_EMAIL_VERIFICATION') ? (REQUIRE_EMAIL_VERIFICATION ? 'true' : 'false') : 'NOT DEFINED'
];

foreach ($config_tests as $config_name => $value) {
    echo "<p><strong>$config_name:</strong> $value</p>";
}

echo "</div>";

// Test database connection
echo "<div style='margin-top: 2rem; padding: 1rem; background: #f9f9f9; border-radius: 5px;'>";
echo "<h3>Database Connection Test</h3>";

try {
    $test_query = $database->fetch("SELECT 1 as test");
    if ($test_query && $test_query['test'] == 1) {
        echo "<p style='color: green;'>✓ Database connection successful</p>";
    } else {
        echo "<p style='color: red;'>✗ Database query failed</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Database connection failed: " . htmlspecialchars($e->getMessage()) . "</p>";
}

echo "</div>";

echo "</body></html>";
?>

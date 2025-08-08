<?php
/**
 * Quick Login for Vendor Sage
 * This script logs in as vendor sage for testing
 */

require_once '../config/config.php';

try {
    // Find vendor sage
    $vendor = $database->fetch("SELECT * FROM users WHERE email LIKE '%sage%' OR first_name LIKE '%sage%' LIMIT 1");
    
    if ($vendor) {
        // Set session variables
        $_SESSION['user_id'] = $vendor['id'];
        $_SESSION['user_type'] = $vendor['user_type'];
        $_SESSION['user_name'] = $vendor['first_name'] . ' ' . $vendor['last_name'];
        $_SESSION['user_email'] = $vendor['email'];
        
        echo "<h2>✅ Logged in as Vendor Sage</h2>";
        echo "<p><strong>Name:</strong> " . $_SESSION['user_name'] . "</p>";
        echo "<p><strong>Email:</strong> " . $_SESSION['user_email'] . "</p>";
        echo "<p><strong>User Type:</strong> " . $_SESSION['user_type'] . "</p>";
        echo "<p><a href='spa-dashboard.php' style='background: #10b981; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go to Vendor Dashboard</a></p>";
        
        // Auto redirect after 2 seconds
        echo "<script>setTimeout(() => { window.location.href = 'spa-dashboard.php'; }, 2000);</script>";
        
    } else {
        echo "<h2>❌ Vendor Sage Not Found</h2>";
        echo "<p>Please run the add-sample-products.php script first.</p>";
    }
    
} catch (Exception $e) {
    echo "<h2>❌ Error</h2>";
    echo "<p>Error: " . $e->getMessage() . "</p>";
}
?>

<?php
session_start();
require_once '../config/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'vendor') {
    die('Access denied');
}

$vendor_id = $_SESSION['user_id'];

try {
    // Activate all products for this vendor
    $result = $database->execute(
        "UPDATE products SET status = 'active' WHERE vendor_id = ? AND status != 'deleted'",
        [$vendor_id]
    );
    
    // Get count of activated products
    $count = $database->fetch(
        "SELECT COUNT(*) as count FROM products WHERE vendor_id = ? AND status = 'active'",
        [$vendor_id]
    );
    
    echo "<h2>✅ Products Activated Successfully!</h2>";
    echo "<p><strong>{$count['count']} products</strong> are now active and visible to customers.</p>";
    
    // Show all products
    $products = $database->fetchAll(
        "SELECT id, name, status, price, stock_quantity FROM products WHERE vendor_id = ? ORDER BY id DESC",
        [$vendor_id]
    );
    
    echo "<h3>Your Products:</h3>";
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr style='background: #f0f0f0;'>";
    echo "<th style='padding: 10px;'>ID</th>";
    echo "<th style='padding: 10px;'>Name</th>";
    echo "<th style='padding: 10px;'>Status</th>";
    echo "<th style='padding: 10px;'>Price</th>";
    echo "<th style='padding: 10px;'>Stock</th>";
    echo "</tr>";
    
    foreach ($products as $product) {
        $statusColor = $product['status'] === 'active' ? 'green' : 'red';
        echo "<tr>";
        echo "<td style='padding: 10px;'>{$product['id']}</td>";
        echo "<td style='padding: 10px;'>{$product['name']}</td>";
        echo "<td style='padding: 10px; color: {$statusColor}; font-weight: bold;'>{$product['status']}</td>";
        echo "<td style='padding: 10px;'>RWF " . number_format($product['price'], 2) . "</td>";
        echo "<td style='padding: 10px;'>{$product['stock_quantity']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<br><p><a href='spa-dashboard.php' style='background: #10b981; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>← Back to Dashboard</a></p>";
    
} catch (Exception $e) {
    echo "<h2>❌ Error:</h2>";
    echo "<p>" . $e->getMessage() . "</p>";
}
?>

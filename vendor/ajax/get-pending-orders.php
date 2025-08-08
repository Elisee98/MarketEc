<?php
/**
 * Get Pending Orders Count for Vendor
 */

require_once '../../config/config.php';

header('Content-Type: application/json');

// Check if user is vendor
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'vendor') {
    echo json_encode([
        'success' => false,
        'count' => 0,
        'error' => 'Access denied - Please log in as vendor'
    ]);
    exit;
}

try {
    $vendor_id = $_SESSION['user_id'];
    $count = $database->fetch(
        "SELECT COUNT(DISTINCT oi.order_id) as count 
         FROM order_items oi 
         JOIN orders o ON oi.order_id = o.id 
         WHERE oi.vendor_id = ? AND o.status IN ('confirmed', 'processing')",
        [$vendor_id]
    )['count'];
    
    echo json_encode([
        'success' => true,
        'count' => intval($count)
    ]);

} catch (Exception $e) {
    error_log("Get pending orders error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'error' => 'Failed to get pending orders count'
    ]);
}
?>

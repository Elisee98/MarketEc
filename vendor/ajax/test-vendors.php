<?php
/**
 * Test Vendor Accounts
 */

require_once '../../config/config.php';

header('Content-Type: application/json');

try {
    // Get vendor accounts
    $vendors = $database->fetchAll("SELECT id, username, email, user_type, created_at FROM users WHERE user_type = 'vendor' LIMIT 10");
    
    echo json_encode([
        'success' => true,
        'vendor_count' => count($vendors),
        'vendors' => $vendors,
        'session_info' => [
            'logged_in' => isset($_SESSION['user_id']),
            'user_type' => $_SESSION['user_type'] ?? 'not_set',
            'user_id' => $_SESSION['user_id'] ?? 'not_set'
        ]
    ], JSON_PRETTY_PRINT);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>

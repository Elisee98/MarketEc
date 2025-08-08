<?php
/**
 * Product Actions API for Vendors
 */

require_once '../../config/config.php';

header('Content-Type: application/json');

// Check if user is vendor
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'vendor') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Access denied']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Verify CSRF token
if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Invalid security token']);
    exit;
}

$action = sanitizeInput($_POST['action'] ?? '');
$product_id = intval($_POST['product_id'] ?? 0);
$vendor_id = $_SESSION['user_id'];

if (!$action || !$product_id) {
    echo json_encode(['success' => false, 'message' => 'Missing required parameters']);
    exit;
}

try {
    // Verify product belongs to vendor
    $product = $database->fetch("SELECT * FROM products WHERE id = ? AND vendor_id = ?", [$product_id, $vendor_id]);
    
    if (!$product) {
        echo json_encode(['success' => false, 'message' => 'Product not found or access denied']);
        exit;
    }

    switch ($action) {
        case 'toggle_status':
            $new_status = sanitizeInput($_POST['status'] ?? '');
            
            if (!in_array($new_status, ['active', 'inactive'])) {
                echo json_encode(['success' => false, 'message' => 'Invalid status']);
                exit;
            }

            // Update product status
            $database->execute(
                "UPDATE products SET status = ?, updated_at = NOW() WHERE id = ? AND vendor_id = ?",
                [$new_status, $product_id, $vendor_id]
            );

            // Activity logging removed

            echo json_encode([
                'success' => true,
                'message' => "Product status updated to {$new_status}"
            ]);
            break;

        case 'update_stock':
            $new_stock = intval($_POST['stock'] ?? 0);
            
            if ($new_stock < 0) {
                echo json_encode(['success' => false, 'message' => 'Stock cannot be negative']);
                exit;
            }

            // Update stock quantity
            $database->execute(
                "UPDATE products SET stock_quantity = ?, updated_at = NOW() WHERE id = ? AND vendor_id = ?",
                [$new_stock, $product_id, $vendor_id]
            );

            // Activity logging removed

            echo json_encode([
                'success' => true,
                'message' => 'Stock quantity updated successfully'
            ]);
            break;

        case 'update_price':
            $new_price = floatval($_POST['price'] ?? 0);
            
            if ($new_price <= 0) {
                echo json_encode(['success' => false, 'message' => 'Price must be greater than 0']);
                exit;
            }

            // Update price
            $database->execute(
                "UPDATE products SET price = ?, updated_at = NOW() WHERE id = ? AND vendor_id = ?",
                [$new_price, $product_id, $vendor_id]
            );

            // Activity logging removed

            echo json_encode([
                'success' => true,
                'message' => 'Price updated successfully'
            ]);
            break;

        case 'delete':
            // Soft delete product
            $database->execute(
                "UPDATE products SET status = 'deleted', updated_at = NOW() WHERE id = ? AND vendor_id = ?",
                [$product_id, $vendor_id]
            );

            // Activity logging removed

            echo json_encode([
                'success' => true,
                'message' => 'Product deleted successfully'
            ]);
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
            break;
    }

} catch (Exception $e) {
    error_log("Product action error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred while processing the request'
    ]);
}
?>

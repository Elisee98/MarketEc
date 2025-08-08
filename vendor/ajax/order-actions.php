<?php
/**
 * Order Actions API for Vendors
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

// Verify CSRF token (allow for form data and URL encoded)
$csrf_token = $_POST['csrf_token'] ?? $_REQUEST['csrf_token'] ?? '';
if (!verifyCSRFToken($csrf_token)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Invalid security token']);
    exit;
}

$action = sanitizeInput($_POST['action'] ?? '');
$order_id = intval($_POST['order_id'] ?? 0);
$vendor_id = $_SESSION['user_id'];

if (!$action || !$order_id) {
    echo json_encode(['success' => false, 'message' => 'Missing required parameters']);
    exit;
}

try {
    // Verify vendor has items in this order
    $vendor_order = $database->fetch(
        "SELECT COUNT(*) as count FROM order_items oi 
         JOIN orders o ON oi.order_id = o.id 
         WHERE oi.order_id = ? AND oi.vendor_id = ?",
        [$order_id, $vendor_id]
    );
    
    if (!$vendor_order || $vendor_order['count'] == 0) {
        echo json_encode(['success' => false, 'message' => 'Order not found or access denied']);
        exit;
    }

    // Get order details
    $order = $database->fetch("SELECT * FROM orders WHERE id = ?", [$order_id]);
    
    if (!$order) {
        echo json_encode(['success' => false, 'message' => 'Order not found']);
        exit;
    }

    switch ($action) {
        case 'update_status':
            $new_status = sanitizeInput($_POST['status'] ?? '');
            
            $allowed_statuses = ['confirmed', 'processing', 'shipped', 'delivered', 'cancelled'];
            if (!in_array($new_status, $allowed_statuses)) {
                echo json_encode(['success' => false, 'message' => 'Invalid status']);
                exit;
            }

            // Check if status transition is valid
            $current_status = $order['status'];
            $valid_transitions = [
                'pending' => ['confirmed', 'cancelled'],
                'confirmed' => ['processing', 'cancelled'],
                'processing' => ['shipped', 'cancelled'],
                'shipped' => ['delivered'],
                'delivered' => [],
                'cancelled' => []
            ];

            if (!in_array($new_status, $valid_transitions[$current_status] ?? [])) {
                echo json_encode(['success' => false, 'message' => 'Invalid status transition']);
                exit;
            }

            // Update order status
            $database->execute(
                "UPDATE orders SET status = ?, updated_at = NOW() WHERE id = ?",
                [$new_status, $order_id]
            );

            // Log activity
            logActivity(
                $vendor_id,
                'order_status_updated',
                "Updated order #{$order_id} status to {$new_status}"
            );

            // Send notification to customer (if email function exists)
            if (function_exists('sendEmail')) {
                $customer = $database->fetch("SELECT * FROM users WHERE id = ?", [$order['customer_id']]);
                if ($customer) {
                    $subject = "Order Update - MarketHub";
                    $message = "
                        <h2>Order Status Update</h2>
                        <p>Dear {$customer['first_name']},</p>
                        <p>Your order #{$order_id} status has been updated to: <strong>" . ucfirst($new_status) . "</strong></p>
                        <p>You can track your order status in your account dashboard.</p>
                        <p>Thank you for shopping with MarketHub!</p>
                    ";
                    sendEmail($customer['email'], $subject, $message);
                }
            }

            echo json_encode([
                'success' => true,
                'message' => "Order status updated to {$new_status}"
            ]);
            break;

        case 'add_tracking':
            $tracking_number = sanitizeInput($_POST['tracking_number'] ?? '');
            $carrier = sanitizeInput($_POST['carrier'] ?? '');
            
            if (empty($tracking_number)) {
                echo json_encode(['success' => false, 'message' => 'Tracking number is required']);
                exit;
            }

            // Update order with tracking information
            $database->execute(
                "UPDATE orders SET tracking_number = ?, carrier = ?, updated_at = NOW() WHERE id = ?",
                [$tracking_number, $carrier, $order_id]
            );

            // Log activity
            logActivity(
                $vendor_id,
                'tracking_added',
                "Added tracking number {$tracking_number} to order #{$order_id}"
            );

            echo json_encode([
                'success' => true,
                'message' => 'Tracking information added successfully'
            ]);
            break;

        case 'add_note':
            $note = sanitizeInput($_POST['note'] ?? '');
            
            if (empty($note)) {
                echo json_encode(['success' => false, 'message' => 'Note cannot be empty']);
                exit;
            }

            // Add order note
            $database->execute(
                "INSERT INTO order_notes (order_id, vendor_id, note, created_at) VALUES (?, ?, ?, NOW())",
                [$order_id, $vendor_id, $note]
            );

            // Log activity
            logActivity(
                $vendor_id,
                'order_note_added',
                "Added note to order #{$order_id}"
            );

            echo json_encode([
                'success' => true,
                'message' => 'Note added successfully'
            ]);
            break;

        case 'bulk_ship':
            $order_ids = json_decode($_POST['order_ids'] ?? '[]', true);

            if (empty($order_ids) || !is_array($order_ids)) {
                echo json_encode(['success' => false, 'message' => 'No orders selected']);
                exit;
            }

            $shipped_count = 0;
            $errors = [];

            foreach ($order_ids as $bulk_order_id) {
                $bulk_order_id = intval($bulk_order_id);

                // Verify vendor has items in this order
                $vendor_order = $database->fetch(
                    "SELECT COUNT(*) as count FROM order_items oi
                     JOIN orders o ON oi.order_id = o.id
                     WHERE oi.order_id = ? AND oi.vendor_id = ?",
                    [$bulk_order_id, $vendor_id]
                );

                if (!$vendor_order || $vendor_order['count'] == 0) {
                    $errors[] = "Order #{$bulk_order_id}: Access denied";
                    continue;
                }

                // Get order details
                $bulk_order = $database->fetch("SELECT * FROM orders WHERE id = ?", [$bulk_order_id]);

                if (!$bulk_order) {
                    $errors[] = "Order #{$bulk_order_id}: Not found";
                    continue;
                }

                // Check if order can be shipped
                if (!in_array($bulk_order['status'], ['confirmed', 'processing'])) {
                    $errors[] = "Order #{$bulk_order_id}: Cannot ship from current status";
                    continue;
                }

                // Update order status to shipped
                $database->execute(
                    "UPDATE orders SET status = 'shipped', updated_at = NOW() WHERE id = ?",
                    [$bulk_order_id]
                );

                // Log activity
                logActivity(
                    $vendor_id,
                    'order_bulk_shipped',
                    "Bulk shipped order #{$bulk_order_id}"
                );

                $shipped_count++;
            }

            $message = "Successfully shipped {$shipped_count} orders";
            if (!empty($errors)) {
                $message .= ". Errors: " . implode(', ', $errors);
            }

            echo json_encode([
                'success' => $shipped_count > 0,
                'message' => $message,
                'shipped_count' => $shipped_count,
                'errors' => $errors
            ]);
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
            break;
    }

} catch (Exception $e) {
    error_log("Order action error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred while processing the request'
    ]);
}
?>

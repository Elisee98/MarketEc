<?php
/**
 * Get Order Details API for Vendors
 */

require_once '../../config/config.php';

header('Content-Type: application/json');

// Check if user is vendor
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'vendor') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Access denied']);
    exit;
}

$order_id = intval($_GET['id'] ?? 0);
$vendor_id = $_SESSION['user_id'];

if (!$order_id) {
    echo json_encode(['success' => false, 'message' => 'Order ID is required']);
    exit;
}

try {
    // Get order details with customer info
    $order = $database->fetch(
        "SELECT o.*, u.first_name, u.last_name, u.email, u.phone,
                CONCAT(u.first_name, ' ', u.last_name) as customer_name,
                u.email as customer_email,
                u.phone as customer_phone
         FROM orders o
         JOIN users u ON o.customer_id = u.id
         WHERE o.id = ?",
        [$order_id]
    );
    
    if (!$order) {
        echo json_encode(['success' => false, 'message' => 'Order not found']);
        exit;
    }
    
    // Get vendor's items in this order
    $vendor_items = $database->fetchAll(
        "SELECT oi.*, p.name as product_name
         FROM order_items oi
         JOIN products p ON oi.product_id = p.id
         WHERE oi.order_id = ? AND oi.vendor_id = ?",
        [$order_id, $vendor_id]
    );
    
    if (empty($vendor_items)) {
        echo json_encode(['success' => false, 'message' => 'No items found for this vendor in this order']);
        exit;
    }
    
    // Calculate vendor total
    $vendor_total = 0;
    foreach ($vendor_items as $item) {
        $vendor_total += $item['total_price'];
    }
    
    // Get order notes
    $notes = $database->fetchAll(
        "SELECT on.*, u.first_name, u.last_name
         FROM order_notes on
         LEFT JOIN users u ON on.vendor_id = u.id OR on.admin_id = u.id
         WHERE on.order_id = ?
         ORDER BY on.created_at DESC",
        [$order_id]
    );
    
    // Prepare response
    $response = [
        'success' => true,
        'order' => [
            'id' => $order['id'],
            'order_number' => $order['order_number'],
            'status' => $order['status'],
            'created_at' => $order['created_at'],
            'customer_name' => $order['customer_name'],
            'customer_email' => $order['customer_email'],
            'customer_phone' => $order['customer_phone'],
            'shipping_address' => $order['shipping_address'],
            'billing_address' => $order['billing_address'],
            'payment_status' => $order['payment_status'],
            'payment_method' => $order['payment_method'],
            'tracking_number' => $order['tracking_number'],
            'carrier' => $order['carrier'],
            'special_instructions' => $order['special_instructions'],
            'vendor_total' => number_format($vendor_total, 2),
            'items' => array_map(function($item) {
                return [
                    'product_name' => $item['product_name'],
                    'quantity' => $item['quantity'],
                    'unit_price' => number_format($item['unit_price'], 2),
                    'total_price' => number_format($item['total_price'], 2)
                ];
            }, $vendor_items),
            'notes' => array_map(function($note) {
                return [
                    'note' => $note['note'],
                    'created_at' => $note['created_at'],
                    'author' => $note['first_name'] ? $note['first_name'] . ' ' . $note['last_name'] : 'System'
                ];
            }, $notes)
        ]
    ];
    
    echo json_encode($response);

} catch (Exception $e) {
    error_log("Get order details error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred while loading order details'
    ]);
}
?>

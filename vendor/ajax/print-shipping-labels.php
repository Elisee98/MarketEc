<?php
/**
 * Print Multiple Shipping Labels - MarketHub Vendor
 */

require_once '../../config/config.php';

// Check if user is vendor
if (!isLoggedIn() || $_SESSION['user_type'] !== 'vendor') {
    http_response_code(403);
    exit('Access denied');
}

$order_ids_param = $_GET['ids'] ?? '';
$vendor_id = $_SESSION['user_id'];

if (empty($order_ids_param)) {
    exit('No order IDs provided');
}

$order_ids = array_map('intval', explode(',', $order_ids_param));
$order_ids = array_filter($order_ids); // Remove any invalid IDs

if (empty($order_ids)) {
    exit('Invalid order IDs');
}

try {
    // Get all orders that belong to this vendor
    $placeholders = str_repeat('?,', count($order_ids) - 1) . '?';
    $params = array_merge($order_ids, [$vendor_id]);
    
    $orders = $database->fetchAll("
        SELECT DISTINCT o.*, 
               u.first_name, u.last_name, u.email, u.phone,
               vs.store_name, vs.address as store_address, vs.phone as store_phone
        FROM orders o
        JOIN order_items oi ON o.id = oi.order_id
        JOIN users u ON o.customer_id = u.id
        LEFT JOIN vendor_stores vs ON ? = vs.vendor_id
        WHERE o.id IN ($placeholders) AND oi.vendor_id = ?
        ORDER BY o.id
    ", array_merge([$vendor_id], $order_ids, [$vendor_id]));
    
    if (empty($orders)) {
        exit('No valid orders found');
    }
    
    // Get items for each order
    $all_items = [];
    foreach ($orders as $order) {
        $items = $database->fetchAll("
            SELECT oi.*, p.name as product_name, p.sku
            FROM order_items oi
            JOIN products p ON oi.product_id = p.id
            WHERE oi.order_id = ? AND oi.vendor_id = ?
        ", [$order['id'], $vendor_id]);
        
        $all_items[$order['id']] = $items;
    }
    
} catch (Exception $e) {
    error_log("Print labels error: " . $e->getMessage());
    exit('Error loading order data');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shipping Labels - <?php echo count($orders); ?> Orders</title>
    <style>
        @media print {
            body { margin: 0; }
            .no-print { display: none; }
            .page-break { page-break-before: always; }
        }
        
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background: white;
        }
        
        .shipping-label {
            width: 4in;
            height: 6in;
            border: 2px solid #000;
            padding: 10px;
            margin: 0 auto 20px auto;
            background: white;
            position: relative;
        }
        
        .label-header {
            text-align: center;
            border-bottom: 1px solid #000;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }
        
        .label-section {
            margin-bottom: 15px;
        }
        
        .label-section h3 {
            margin: 0 0 5px 0;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .address-block {
            font-size: 11px;
            line-height: 1.3;
        }
        
        .tracking-section {
            border: 1px solid #000;
            padding: 5px;
            text-align: center;
            margin: 10px 0;
        }
        
        .barcode-placeholder {
            height: 30px;
            background: repeating-linear-gradient(
                90deg,
                #000,
                #000 1px,
                #fff 1px,
                #fff 3px
            );
            margin: 5px 0;
        }
        
        .order-details {
            font-size: 10px;
            border-top: 1px solid #000;
            padding-top: 10px;
            margin-top: 10px;
        }
        
        .print-controls {
            text-align: center;
            margin: 20px 0;
        }
        
        .btn {
            background: #10b981;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            margin: 0 5px;
        }
        
        .btn:hover {
            background: #059669;
        }
        
        .summary {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="print-controls no-print">
        <div class="summary">
            <h3>📦 Bulk Shipping Labels</h3>
            <p>Printing <?php echo count($orders); ?> shipping labels</p>
        </div>
        <button class="btn" onclick="window.print()">🖨️ Print All Labels</button>
        <button class="btn" onclick="window.close()">❌ Close</button>
    </div>
    
    <?php foreach ($orders as $index => $order): ?>
        <?php 
            $shipping_address = json_decode($order['shipping_address'], true);
            $items = $all_items[$order['id']] ?? [];
        ?>
        
        <?php if ($index > 0): ?>
            <div class="page-break"></div>
        <?php endif; ?>
        
        <div class="shipping-label">
            <!-- Header -->
            <div class="label-header">
                <h2 style="margin: 0; font-size: 14px;">SHIPPING LABEL</h2>
                <div style="font-size: 10px;">Order #<?php echo $order['id']; ?></div>
            </div>
            
            <!-- From Address -->
            <div class="label-section">
                <h3>From:</h3>
                <div class="address-block">
                    <strong><?php echo htmlspecialchars($order['store_name'] ?: 'MarketHub Vendor'); ?></strong><br>
                    <?php if ($order['store_address']): ?>
                        <?php echo htmlspecialchars($order['store_address']); ?><br>
                    <?php endif; ?>
                    Musanze District, Northern Province<br>
                    Rwanda<br>
                    <?php if ($order['store_phone']): ?>
                        Tel: <?php echo htmlspecialchars($order['store_phone']); ?>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- To Address -->
            <div class="label-section">
                <h3>To:</h3>
                <div class="address-block">
                    <strong><?php echo htmlspecialchars($order['first_name'] . ' ' . $order['last_name']); ?></strong><br>
                    <?php if ($shipping_address): ?>
                        <?php echo htmlspecialchars($shipping_address['address_line_1'] ?? ''); ?><br>
                        <?php if (!empty($shipping_address['address_line_2'])): ?>
                            <?php echo htmlspecialchars($shipping_address['address_line_2']); ?><br>
                        <?php endif; ?>
                        <?php echo htmlspecialchars($shipping_address['city'] ?? ''); ?><br>
                        <?php echo htmlspecialchars($shipping_address['state'] ?? ''); ?><br>
                        <?php echo htmlspecialchars($shipping_address['postal_code'] ?? ''); ?><br>
                    <?php endif; ?>
                    Tel: <?php echo htmlspecialchars($order['phone']); ?>
                </div>
            </div>
            
            <!-- Tracking Information -->
            <?php if ($order['tracking_number']): ?>
            <div class="tracking-section">
                <div style="font-size: 10px; font-weight: bold;">TRACKING NUMBER</div>
                <div style="font-size: 14px; font-weight: bold; margin: 5px 0;">
                    <?php echo htmlspecialchars($order['tracking_number']); ?>
                </div>
                <div class="barcode-placeholder"></div>
                <?php if ($order['carrier']): ?>
                    <div style="font-size: 10px;">
                        Carrier: <?php echo htmlspecialchars($order['carrier']); ?>
                    </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
            
            <!-- Order Details -->
            <div class="order-details">
                <div style="font-weight: bold; margin-bottom: 5px;">ORDER CONTENTS:</div>
                <?php foreach ($items as $item): ?>
                    <div style="margin-bottom: 2px;">
                        <?php echo $item['quantity']; ?>x <?php echo htmlspecialchars($item['product_name']); ?>
                        <?php if ($item['sku']): ?>
                            (<?php echo htmlspecialchars($item['sku']); ?>)
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
                
                <div style="margin-top: 10px; font-size: 9px;">
                    <strong>Order Date:</strong> <?php echo date('M j, Y', strtotime($order['created_at'])); ?><br>
                    <strong>Payment:</strong> <?php echo ucfirst($order['payment_method']); ?><br>
                    <strong>Status:</strong> <?php echo ucfirst($order['status']); ?>
                </div>
            </div>
            
            <!-- Footer -->
            <div style="position: absolute; bottom: 5px; left: 10px; right: 10px; text-align: center; font-size: 8px; border-top: 1px solid #000; padding-top: 5px;">
                MarketHub - Musanze District Marketplace
            </div>
        </div>
    <?php endforeach; ?>
    
    <script>
        // Auto-print when page loads (optional)
        // window.onload = function() { window.print(); };
        
        // Close window after printing
        window.onafterprint = function() {
            // Uncomment to auto-close after printing
            // window.close();
        };
    </script>
</body>
</html>

<?php
/**
 * Print Shipping Label - MarketHub Vendor
 */

require_once '../../config/config.php';

// Check if user is vendor
if (!isLoggedIn() || $_SESSION['user_type'] !== 'vendor') {
    http_response_code(403);
    exit('Access denied');
}

$order_id = intval($_GET['id'] ?? 0);
$vendor_id = $_SESSION['user_id'];

if (!$order_id) {
    exit('Invalid order ID');
}

try {
    // Verify vendor has items in this order and get order details
    $order_data = $database->fetch("
        SELECT DISTINCT o.*, 
               u.first_name, u.last_name, u.email, u.phone,
               vs.store_name, vs.address as store_address, vs.phone as store_phone
        FROM orders o
        JOIN order_items oi ON o.id = oi.order_id
        JOIN users u ON o.customer_id = u.id
        LEFT JOIN vendor_stores vs ON ? = vs.vendor_id
        WHERE o.id = ? AND oi.vendor_id = ?
    ", [$vendor_id, $order_id, $vendor_id]);
    
    if (!$order_data) {
        exit('Order not found or access denied');
    }
    
    // Get vendor's items in this order
    $order_items = $database->fetchAll("
        SELECT oi.*, p.name as product_name, p.sku
        FROM order_items oi
        JOIN products p ON oi.product_id = p.id
        WHERE oi.order_id = ? AND oi.vendor_id = ?
    ", [$order_id, $vendor_id]);
    
    // Parse shipping address
    $shipping_address = json_decode($order_data['shipping_address'], true);
    
} catch (Exception $e) {
    error_log("Print label error: " . $e->getMessage());
    exit('Error loading order data');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shipping Label - Order #<?php echo $order_id; ?></title>
    <style>
        @media print {
            body { margin: 0; }
            .no-print { display: none; }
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
            margin: 0 auto;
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
    </style>
</head>
<body>
    <div class="print-controls no-print">
        <button class="btn" onclick="window.print()">🖨️ Print Label</button>
        <button class="btn" onclick="window.close()">❌ Close</button>
    </div>
    
    <div class="shipping-label">
        <!-- Header -->
        <div class="label-header">
            <h2 style="margin: 0; font-size: 14px;">SHIPPING LABEL</h2>
            <div style="font-size: 10px;">Order #<?php echo $order_id; ?></div>
        </div>
        
        <!-- From Address -->
        <div class="label-section">
            <h3>From:</h3>
            <div class="address-block">
                <strong><?php echo htmlspecialchars($order_data['store_name'] ?: 'MarketHub Vendor'); ?></strong><br>
                <?php if ($order_data['store_address']): ?>
                    <?php echo htmlspecialchars($order_data['store_address']); ?><br>
                <?php endif; ?>
                Musanze District, Northern Province<br>
                Rwanda<br>
                <?php if ($order_data['store_phone']): ?>
                    Tel: <?php echo htmlspecialchars($order_data['store_phone']); ?>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- To Address -->
        <div class="label-section">
            <h3>To:</h3>
            <div class="address-block">
                <strong><?php echo htmlspecialchars($order_data['first_name'] . ' ' . $order_data['last_name']); ?></strong><br>
                <?php if ($shipping_address): ?>
                    <?php echo htmlspecialchars($shipping_address['address_line_1'] ?? ''); ?><br>
                    <?php if (!empty($shipping_address['address_line_2'])): ?>
                        <?php echo htmlspecialchars($shipping_address['address_line_2']); ?><br>
                    <?php endif; ?>
                    <?php echo htmlspecialchars($shipping_address['city'] ?? ''); ?><br>
                    <?php echo htmlspecialchars($shipping_address['state'] ?? ''); ?><br>
                    <?php echo htmlspecialchars($shipping_address['postal_code'] ?? ''); ?><br>
                <?php endif; ?>
                Tel: <?php echo htmlspecialchars($order_data['phone']); ?>
            </div>
        </div>
        
        <!-- Tracking Information -->
        <?php if ($order_data['tracking_number']): ?>
        <div class="tracking-section">
            <div style="font-size: 10px; font-weight: bold;">TRACKING NUMBER</div>
            <div style="font-size: 14px; font-weight: bold; margin: 5px 0;">
                <?php echo htmlspecialchars($order_data['tracking_number']); ?>
            </div>
            <div class="barcode-placeholder"></div>
            <?php if ($order_data['carrier']): ?>
                <div style="font-size: 10px;">
                    Carrier: <?php echo htmlspecialchars($order_data['carrier']); ?>
                </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>
        
        <!-- Order Details -->
        <div class="order-details">
            <div style="font-weight: bold; margin-bottom: 5px;">ORDER CONTENTS:</div>
            <?php foreach ($order_items as $item): ?>
                <div style="margin-bottom: 2px;">
                    <?php echo $item['quantity']; ?>x <?php echo htmlspecialchars($item['product_name']); ?>
                    <?php if ($item['sku']): ?>
                        (<?php echo htmlspecialchars($item['sku']); ?>)
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
            
            <div style="margin-top: 10px; font-size: 9px;">
                <strong>Order Date:</strong> <?php echo date('M j, Y', strtotime($order_data['created_at'])); ?><br>
                <strong>Payment:</strong> <?php echo ucfirst($order_data['payment_method']); ?><br>
                <strong>Status:</strong> <?php echo ucfirst($order_data['status']); ?>
            </div>
        </div>
        
        <!-- Footer -->
        <div style="position: absolute; bottom: 5px; left: 10px; right: 10px; text-align: center; font-size: 8px; border-top: 1px solid #000; padding-top: 5px;">
            MarketHub - Musanze District Marketplace
        </div>
    </div>
    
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

<?php
session_start();
require_once '../config/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'vendor') {
    header('Location: ../login.php');
    exit;
}

$vendor_id = $_SESSION['user_id'];
$products = $database->fetchAll(
    "SELECT id, name, price, stock_quantity, status FROM products WHERE vendor_id = ? AND status != 'deleted' LIMIT 3",
    [$vendor_id]
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Test Buttons</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .product { 
            border: 1px solid #ddd; 
            padding: 15px; 
            margin: 10px 0; 
            border-radius: 5px; 
        }
        .btn {
            padding: 8px 12px;
            margin: 5px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            color: white;
        }
        .btn-primary { background: #007bff; }
        .btn-info { background: #17a2b8; }
        .btn-warning { background: #ffc107; color: #212529; }
        .btn-danger { background: #dc3545; }
        .btn-success { background: #28a745; }
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px;
            border-radius: 5px;
            color: white;
            z-index: 1000;
        }
        .notification.success { background: #28a745; }
        .notification.error { background: #dc3545; }
        .notification.info { background: #17a2b8; }
    </style>
</head>
<body>
    <h1>🧪 Button Test Page</h1>
    
    <div id="debug-info">
        <h3>Debug Information:</h3>
        <p>User ID: <?php echo $_SESSION['user_id']; ?></p>
        <p>Products found: <?php echo count($products); ?></p>
        <p>CSRF Token: <?php echo generateCSRFToken(); ?></p>
    </div>

    <h2>Test Products:</h2>
    
    <?php foreach ($products as $product): ?>
    <div class="product">
        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
        <p>Price: RWF <?php echo number_format($product['price'], 2); ?></p>
        <p>Stock: <?php echo $product['stock_quantity']; ?></p>
        <p>Status: <strong><?php echo $product['status']; ?></strong></p>
        
        <div class="actions">
            <button class="btn btn-primary" onclick="testEditProduct(<?php echo $product['id']; ?>)">
                Edit
            </button>
            <button class="btn btn-info" onclick="testViewProduct(<?php echo $product['id']; ?>)">
                View
            </button>
            <button class="btn btn-warning" onclick="testQuickEditStock(<?php echo $product['id']; ?>, <?php echo $product['stock_quantity']; ?>)">
                Stock
            </button>
            <button class="btn btn-warning" onclick="testQuickEditPrice(<?php echo $product['id']; ?>, <?php echo $product['price']; ?>)">
                Price
            </button>
            <?php if ($product['status'] === 'active'): ?>
                <button class="btn btn-danger" onclick="testToggleStatus(<?php echo $product['id']; ?>, 'inactive')">
                    Deactivate
                </button>
            <?php else: ?>
                <button class="btn btn-success" onclick="testToggleStatus(<?php echo $product['id']; ?>, 'active')">
                    Activate
                </button>
            <?php endif; ?>
            <button class="btn btn-danger" onclick="testDeleteProduct(<?php echo $product['id']; ?>)">
                Delete
            </button>
        </div>
    </div>
    <?php endforeach; ?>

    <div id="console-output">
        <h3>Console Output:</h3>
        <div id="log"></div>
    </div>

    <script>
        function log(message) {
            console.log(message);
            const logDiv = document.getElementById('log');
            logDiv.innerHTML += '<div>' + new Date().toLocaleTimeString() + ': ' + message + '</div>';
        }

        function showNotification(message, type = 'info') {
            log('Showing notification: ' + message + ' (' + type + ')');
            
            const notification = document.createElement('div');
            notification.className = 'notification ' + type;
            notification.innerHTML = message + ' <button onclick="this.parentElement.remove()" style="background:none;border:none;color:white;margin-left:10px;cursor:pointer;">&times;</button>';
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                if (notification.parentElement) {
                    notification.remove();
                }
            }, 5000);
        }

        function testEditProduct(productId) {
            log('Testing editProduct(' + productId + ')');
            showNotification('Edit product feature coming soon!', 'info');
        }

        function testViewProduct(productId) {
            log('Testing viewProduct(' + productId + ')');
            window.open('../product.php?id=' + productId, '_blank');
        }

        function testQuickEditStock(productId, currentStock) {
            log('Testing quickEditStock(' + productId + ', ' + currentStock + ')');
            
            const newStock = prompt('Update stock quantity:\n\nCurrent: ' + currentStock, currentStock);
            
            if (newStock !== null && newStock !== currentStock) {
                const stockValue = parseInt(newStock);
                
                if (isNaN(stockValue) || stockValue < 0) {
                    showNotification('Please enter a valid stock quantity (0 or greater)', 'error');
                    return;
                }
                
                log('Sending stock update request...');
                
                const formData = new FormData();
                formData.append('action', 'update_stock');
                formData.append('product_id', productId);
                formData.append('stock', stockValue);
                formData.append('csrf_token', '<?php echo generateCSRFToken(); ?>');
                
                fetch('ajax/product-actions.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => {
                    log('Response status: ' + response.status);
                    return response.json();
                })
                .then(data => {
                    log('Response data: ' + JSON.stringify(data));
                    if (data.success) {
                        showNotification('Stock updated successfully!', 'success');
                        setTimeout(() => location.reload(), 2000);
                    } else {
                        showNotification(data.message || 'Error updating stock', 'error');
                    }
                })
                .catch(error => {
                    log('Error: ' + error.message);
                    showNotification('Error updating stock', 'error');
                });
            }
        }

        function testQuickEditPrice(productId, currentPrice) {
            log('Testing quickEditPrice(' + productId + ', ' + currentPrice + ')');
            
            const newPrice = prompt('Update price:\n\nCurrent: RWF ' + currentPrice, currentPrice);
            
            if (newPrice !== null && newPrice !== currentPrice) {
                const priceValue = parseFloat(newPrice);
                
                if (isNaN(priceValue) || priceValue <= 0) {
                    showNotification('Please enter a valid price (greater than 0)', 'error');
                    return;
                }
                
                log('Sending price update request...');
                
                const formData = new FormData();
                formData.append('action', 'update_price');
                formData.append('product_id', productId);
                formData.append('price', priceValue);
                formData.append('csrf_token', '<?php echo generateCSRFToken(); ?>');
                
                fetch('ajax/product-actions.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => {
                    log('Response status: ' + response.status);
                    return response.json();
                })
                .then(data => {
                    log('Response data: ' + JSON.stringify(data));
                    if (data.success) {
                        showNotification('Price updated successfully!', 'success');
                        setTimeout(() => location.reload(), 2000);
                    } else {
                        showNotification(data.message || 'Error updating price', 'error');
                    }
                })
                .catch(error => {
                    log('Error: ' + error.message);
                    showNotification('Error updating price', 'error');
                });
            }
        }

        function testToggleStatus(productId, newStatus) {
            log('Testing toggleStatus(' + productId + ', ' + newStatus + ')');
            
            const action = newStatus === 'active' ? 'activate' : 'deactivate';
            if (confirm('Are you sure you want to ' + action + ' this product?')) {
                log('Sending status toggle request...');
                
                const formData = new FormData();
                formData.append('action', 'toggle_status');
                formData.append('product_id', productId);
                formData.append('status', newStatus);
                formData.append('csrf_token', '<?php echo generateCSRFToken(); ?>');
                
                fetch('ajax/product-actions.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => {
                    log('Response status: ' + response.status);
                    return response.json();
                })
                .then(data => {
                    log('Response data: ' + JSON.stringify(data));
                    if (data.success) {
                        showNotification('Product ' + action + 'd successfully!', 'success');
                        setTimeout(() => location.reload(), 2000);
                    } else {
                        showNotification(data.message || 'Error ' + action + 'ing product', 'error');
                    }
                })
                .catch(error => {
                    log('Error: ' + error.message);
                    showNotification('Error ' + action + 'ing product', 'error');
                });
            }
        }

        function testDeleteProduct(productId) {
            log('Testing deleteProduct(' + productId + ')');
            
            if (confirm('Are you sure you want to delete this product?\n\nThis action cannot be undone.')) {
                log('Sending delete request...');
                
                const formData = new FormData();
                formData.append('action', 'delete');
                formData.append('product_id', productId);
                formData.append('csrf_token', '<?php echo generateCSRFToken(); ?>');
                
                fetch('ajax/product-actions.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => {
                    log('Response status: ' + response.status);
                    return response.json();
                })
                .then(data => {
                    log('Response data: ' + JSON.stringify(data));
                    if (data.success) {
                        showNotification('Product deleted successfully!', 'success');
                        setTimeout(() => location.reload(), 2000);
                    } else {
                        showNotification(data.message || 'Error deleting product', 'error');
                    }
                })
                .catch(error => {
                    log('Error: ' + error.message);
                    showNotification('Error deleting product', 'error');
                });
            }
        }

        log('✅ Test page loaded successfully');
    </script>
</body>
</html>

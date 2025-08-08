<?php
/**
 * Shipping & Fulfillment Page
 */

$vendor_id = $_SESSION['user_id'];

// Get orders that need shipping
$shipping_orders = $database->fetchAll(
    "SELECT DISTINCT o.*, u.first_name, u.last_name, u.email, u.phone,
            SUM(oi.quantity) as total_items,
            SUM(oi.total_price) as vendor_total,
            GROUP_CONCAT(DISTINCT p.name SEPARATOR ', ') as product_names
     FROM orders o
     JOIN order_items oi ON o.id = oi.order_id
     JOIN users u ON o.customer_id = u.id
     JOIN products p ON oi.product_id = p.id
     WHERE oi.vendor_id = ? AND o.status IN ('confirmed', 'processing', 'shipped')
     GROUP BY o.id
     ORDER BY
        CASE o.status
            WHEN 'confirmed' THEN 1
            WHEN 'processing' THEN 2
            WHEN 'shipped' THEN 3
        END,
        o.created_at DESC
     LIMIT 50",
    [$vendor_id]
);

// Get shipping statistics
$shipping_stats = [
    'ready_to_ship' => $database->fetch("SELECT COUNT(DISTINCT oi.order_id) as count FROM order_items oi JOIN orders o ON oi.order_id = o.id WHERE oi.vendor_id = ? AND o.status = 'confirmed'", [$vendor_id])['count'],
    'processing' => $database->fetch("SELECT COUNT(DISTINCT oi.order_id) as count FROM order_items oi JOIN orders o ON oi.order_id = o.id WHERE oi.vendor_id = ? AND o.status = 'processing'", [$vendor_id])['count'],
    'shipped' => $database->fetch("SELECT COUNT(DISTINCT oi.order_id) as count FROM order_items oi JOIN orders o ON oi.order_id = o.id WHERE oi.vendor_id = ? AND o.status = 'shipped'", [$vendor_id])['count'],
    'delivered' => $database->fetch("SELECT COUNT(DISTINCT oi.order_id) as count FROM order_items oi JOIN orders o ON oi.order_id = o.id WHERE oi.vendor_id = ? AND o.status = 'delivered'", [$vendor_id])['count']
];
?>

<style>
    .shipping-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: white;
        padding: 1.5rem;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        text-align: center;
    }

    .stat-number {
        font-size: 2rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0.5rem;
    }

    .stat-label {
        color: #64748b;
        font-weight: 500;
    }

    .shipping-table {
        background: white;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }

    .table-header {
        background: #f8fafc;
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #e2e8f0;
        font-weight: 600;
        color: #1e293b;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
    }

    .table th,
    .table td {
        padding: 1rem;
        text-align: left;
        border-bottom: 1px solid #e2e8f0;
    }

    .table th {
        background: #f8fafc;
        font-weight: 600;
        color: #374151;
    }

    .table tbody tr:hover {
        background: #f8fafc;
    }

    .order-info {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .order-id {
        font-weight: 600;
        color: #1e293b;
    }

    .order-date {
        font-size: 0.875rem;
        color: #64748b;
    }

    .customer-info h5 {
        margin: 0 0 0.25rem 0;
        color: #1e293b;
        font-weight: 600;
    }

    .customer-info small {
        color: #64748b;
    }

    .status-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .status-confirmed {
        background: #dbeafe;
        color: #1e40af;
    }

    .status-processing {
        background: #fef3c7;
        color: #92400e;
    }

    .status-shipped {
        background: #f3e8ff;
        color: #7c2d12;
    }

    .status-delivered {
        background: #d1fae5;
        color: #065f46;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.2s;
        border: none;
        cursor: pointer;
        font-size: 0.875rem;
    }

    .btn-sm {
        padding: 0.375rem 0.75rem;
        font-size: 0.8rem;
    }

    .btn-primary {
        background: #06b6d4;
        color: white;
    }

    .btn-secondary {
        background: #6b7280;
        color: white;
    }

    .btn-warning {
        background: #f59e0b;
        color: white;
    }

    .btn:hover {
        opacity: 0.9;
        transform: translateY(-1px);
    }

    .shipping-actions {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .no-orders {
        text-align: center;
        padding: 3rem;
        color: #94a3b8;
    }

    .tracking-modal {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.5);
        z-index: 10000;
        display: none;
        align-items: center;
        justify-content: center;
    }

    .modal-content {
        background: white;
        border-radius: 12px;
        padding: 2rem;
        max-width: 500px;
        width: 90%;
    }

    .form-group {
        margin-bottom: 1rem;
    }

    .form-label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
        color: #374151;
    }

    .form-control {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 0.875rem;
    }

    @media (max-width: 768px) {
        .shipping-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }

        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .table {
            font-size: 0.875rem;
        }

        .shipping-actions {
            flex-direction: column;
        }
    }
</style>

<div class="shipping-header">
    <h2 style="font-size: 1.875rem; font-weight: 700; color: #1e293b; margin: 0;">
        <i class="fas fa-truck" style="color: #06b6d4; margin-right: 0.5rem;"></i>
        Shipping & Fulfillment
    </h2>
    <button onclick="loadPage('store-settings')" class="btn btn-secondary">
        <i class="fas fa-cog"></i> Shipping Settings
    </button>
</div>

<!-- Shipping Statistics -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-number" style="color: #3b82f6;"><?php echo number_format($shipping_stats['ready_to_ship']); ?></div>
        <div class="stat-label">Ready to Ship</div>
    </div>
    <div class="stat-card">
        <div class="stat-number" style="color: #f59e0b;"><?php echo number_format($shipping_stats['processing']); ?></div>
        <div class="stat-label">Processing</div>
    </div>
    <div class="stat-card">
        <div class="stat-number" style="color: #8b5cf6;"><?php echo number_format($shipping_stats['shipped']); ?></div>
        <div class="stat-label">Shipped</div>
    </div>
    <div class="stat-card">
        <div class="stat-number" style="color: #10b981;"><?php echo number_format($shipping_stats['delivered']); ?></div>
        <div class="stat-label">Delivered</div>
    </div>
</div>

<!-- Shipping Table -->
<div class="shipping-table">
    <div class="table-header">
        <span><i class="fas fa-shipping-fast"></i> Orders for Fulfillment</span>
        <div style="display: flex; gap: 1rem;">
            <button onclick="bulkShip()" class="btn btn-primary btn-sm">
                <i class="fas fa-truck"></i> Bulk Ship
            </button>
            <button onclick="printShippingLabels()" class="btn btn-secondary btn-sm">
                <i class="fas fa-print"></i> Print Labels
            </button>
        </div>
    </div>

    <?php if (empty($shipping_orders)): ?>
        <div class="no-orders">
            <i class="fas fa-truck" style="font-size: 3rem; margin-bottom: 1rem;"></i>
            <h3>No Orders for Shipping</h3>
            <p>All orders are either delivered or there are no orders to ship.</p>
        </div>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>
                        <input type="checkbox" id="selectAll" onchange="toggleSelectAll()">
                    </th>
                    <th>Order</th>
                    <th>Customer</th>
                    <th>Products</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($shipping_orders as $order): ?>
                    <tr>
                        <td>
                            <input type="checkbox" class="order-checkbox" value="<?php echo $order['id']; ?>">
                        </td>
                        <td>
                            <div class="order-info">
                                <div class="order-id">#<?php echo $order['id']; ?></div>
                                <div class="order-date"><?php echo date('M j, Y g:i A', strtotime($order['created_at'])); ?></div>
                            </div>
                        </td>
                        <td>
                            <div class="customer-info">
                                <h5><?php echo htmlspecialchars($order['first_name'] . ' ' . $order['last_name']); ?></h5>
                                <small><?php echo htmlspecialchars($order['email']); ?></small>
                                <?php if ($order['phone']): ?>
                                    <br><small><i class="fas fa-phone"></i> <?php echo htmlspecialchars($order['phone']); ?></small>
                                <?php endif; ?>
                                <?php if (isset($order['shipping_address']) && $order['shipping_address']): ?>
                                    <br><small><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($order['shipping_address']); ?></small>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td>
                            <div style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="<?php echo htmlspecialchars($order['product_names']); ?>">
                                <?php echo htmlspecialchars($order['product_names']); ?>
                            </div>
                        </td>
                        <td>
                            <strong><?php echo number_format($order['total_items']); ?></strong>
                        </td>
                        <td>
                            <strong><?php echo formatCurrency($order['vendor_total']); ?></strong>
                        </td>
                        <td>
                            <span class="status-badge status-<?php echo $order['status']; ?>">
                                <?php echo ucfirst($order['status']); ?>
                            </span>
                        </td>
                        <td>
                            <div class="shipping-actions">
                                <?php if ($order['status'] === 'confirmed'): ?>
                                    <button onclick="updateOrderStatus(<?php echo $order['id']; ?>, 'processing')" class="btn btn-sm btn-warning">
                                        <i class="fas fa-cog"></i> Process
                                    </button>
                                <?php elseif ($order['status'] === 'processing'): ?>
                                    <button onclick="shipOrder(<?php echo $order['id']; ?>)" class="btn btn-sm btn-primary">
                                        <i class="fas fa-truck"></i> Ship
                                    </button>
                                <?php elseif ($order['status'] === 'shipped'): ?>
                                    <?php if ($order['tracking_number']): ?>
                                        <small style="color: #64748b;">
                                            Tracking: <?php echo htmlspecialchars($order['tracking_number']); ?>
                                        </small>
                                    <?php else: ?>
                                        <button onclick="addTracking(<?php echo $order['id']; ?>)" class="btn btn-sm btn-secondary">
                                            <i class="fas fa-barcode"></i> Add Tracking
                                        </button>
                                    <?php endif; ?>
                                <?php endif; ?>

                                <button onclick="printShippingLabel(<?php echo $order['id']; ?>)" class="btn btn-sm btn-secondary">
                                    <i class="fas fa-print"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<!-- Add Tracking Modal -->
<div id="trackingModal" class="tracking-modal">
    <div class="modal-content">
        <h3 style="margin-bottom: 1rem; color: #1e293b;">Add Tracking Information</h3>
        <form id="trackingForm">
            <div class="form-group">
                <label for="tracking_number" class="form-label">Tracking Number</label>
                <input type="text" id="tracking_number" name="tracking_number" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="carrier" class="form-label">Carrier</label>
                <select id="carrier" name="carrier" class="form-control">
                    <option value="">Select Carrier</option>
                    <option value="Rwanda Post">Rwanda Post</option>
                    <option value="DHL">DHL</option>
                    <option value="FedEx">FedEx</option>
                    <option value="UPS">UPS</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div style="display: flex; gap: 1rem; justify-content: flex-end; margin-top: 1.5rem;">
                <button type="button" onclick="closeTrackingModal()" class="btn btn-secondary">Cancel</button>
                <button type="submit" class="btn btn-primary">Add Tracking</button>
            </div>
            <input type="hidden" id="tracking_order_id" name="order_id">
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
        </form>
    </div>
</div>

<script>
let currentTrackingOrderId = null;

// Select all functionality
function toggleSelectAll() {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.order-checkbox');

    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAll.checked;
    });
}

// Update order status
function updateOrderStatus(orderId, newStatus) {
    const statusNames = {
        'processing': 'process',
        'shipped': 'ship'
    };

    const action = statusNames[newStatus] || newStatus;

    if (confirm(`Are you sure you want to ${action} this order?`)) {
        fetch('../vendor/ajax/order-actions.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=update_status&order_id=${orderId}&status=${newStatus}&csrf_token=<?php echo generateCSRFToken(); ?>`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.showNotification(`Order ${action}ed successfully!`, 'success');
                window.loadPage('shipping'); // Reload shipping page
            } else {
                window.showNotification(data.message || `Error ${action}ing order`, 'error');
            }
        })
        .catch(error => {
            console.error('Update order status error:', error);
            window.showNotification(`Error ${action}ing order`, 'error');
        });
    }
}

// Ship order with tracking
function shipOrder(orderId) {
    currentTrackingOrderId = orderId;
    document.getElementById('trackingModal').style.display = 'flex';
    document.getElementById('tracking_number').focus();
}

// Add tracking to existing shipped order
function addTracking(orderId) {
    currentTrackingOrderId = orderId;
    document.getElementById('trackingModal').style.display = 'flex';
    document.getElementById('tracking_number').focus();
}

// Close tracking modal
function closeTrackingModal() {
    document.getElementById('trackingModal').style.display = 'none';
    document.getElementById('trackingForm').reset();
    currentTrackingOrderId = null;
}

// Handle tracking form submission
document.getElementById('trackingForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = new FormData(this);
    formData.set('order_id', currentTrackingOrderId);
    formData.append('action', 'add_tracking');
    formData.append('csrf_token', '<?php echo generateCSRFToken(); ?>');

    fetch('../vendor/ajax/order-actions.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.showNotification('Tracking information added successfully!', 'success');
            closeTrackingModal();
            window.loadPage('shipping'); // Reload to show updated status
        } else {
            window.showNotification(data.message || 'Error adding tracking information', 'error');
        }
    })
    .catch(error => {
        console.error('Add tracking error:', error);
        window.showNotification('Error adding tracking information', 'error');
    });
});

// Bulk ship selected orders
function bulkShip() {
    const selectedOrders = Array.from(document.querySelectorAll('.order-checkbox:checked')).map(cb => cb.value);

    if (selectedOrders.length === 0) {
        window.showNotification('Please select orders to ship', 'error');
        return;
    }

    if (confirm(`Are you sure you want to ship ${selectedOrders.length} selected orders?`)) {
        // Implement bulk shipping
        const formData = new FormData();
        formData.append('action', 'bulk_ship');
        formData.append('order_ids', JSON.stringify(selectedOrders));
        formData.append('csrf_token', '<?php echo generateCSRFToken(); ?>');

        fetch('../vendor/ajax/order-actions.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.showNotification(`${selectedOrders.length} orders shipped successfully!`, 'success');
                window.loadPage('shipping');
            } else {
                window.showNotification(data.message || 'Error shipping orders', 'error');
            }
        })
        .catch(error => {
            console.error('Bulk ship error:', error);
            window.showNotification('Error shipping orders', 'error');
        });
    }
}

// Print shipping labels
function printShippingLabels() {
    const selectedOrders = Array.from(document.querySelectorAll('.order-checkbox:checked')).map(cb => cb.value);

    if (selectedOrders.length === 0) {
        window.showNotification('Please select orders to print labels', 'error');
        return;
    }

    // Open print labels in new window
    const orderIds = selectedOrders.join(',');
    window.open(`../vendor/ajax/print-shipping-labels.php?ids=${orderIds}`, '_blank');
}

// Print single shipping label
function printShippingLabel(orderId) {
    window.open(`../vendor/ajax/print-shipping-label.php?id=${orderId}`, '_blank');
}

// Close modal when clicking outside
document.getElementById('trackingModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeTrackingModal();
    }
});
</script>

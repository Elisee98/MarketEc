<?php
/**
 * Vendor Orders Management Page
 */

$vendor_id = $_SESSION['user_id'];

// Get filter parameters
$status_filter = sanitizeInput($_GET['status'] ?? '');
$date_filter = sanitizeInput($_GET['date'] ?? '');

// Build query conditions
$where_conditions = ['oi.vendor_id = ?'];
$params = [$vendor_id];

if ($status_filter) {
    $where_conditions[] = "o.status = ?";
    $params[] = $status_filter;
}

if ($date_filter) {
    switch($date_filter) {
        case 'today':
            $where_conditions[] = "DATE(o.created_at) = CURDATE()";
            break;
        case 'week':
            $where_conditions[] = "o.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
            break;
        case 'month':
            $where_conditions[] = "o.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
            break;
    }
}

$where_clause = implode(' AND ', $where_conditions);

// Get orders for this vendor
$orders = $database->fetchAll(
    "SELECT DISTINCT o.*, u.first_name, u.last_name, u.email, u.phone,
            SUM(oi.quantity) as total_items,
            SUM(oi.total_price) as vendor_total,
            GROUP_CONCAT(DISTINCT p.name SEPARATOR ', ') as product_names
     FROM orders o
     JOIN order_items oi ON o.id = oi.order_id
     JOIN users u ON o.customer_id = u.id
     JOIN products p ON oi.product_id = p.id
     WHERE $where_clause
     GROUP BY o.id
     ORDER BY o.created_at DESC
     LIMIT 50",
    $params
);

// Get order statistics
$order_stats = [
    'total' => $database->fetch("SELECT COUNT(DISTINCT oi.order_id) as count FROM order_items oi JOIN orders o ON oi.order_id = o.id WHERE oi.vendor_id = ?", [$vendor_id])['count'],
    'pending' => $database->fetch("SELECT COUNT(DISTINCT oi.order_id) as count FROM order_items oi JOIN orders o ON oi.order_id = o.id WHERE oi.vendor_id = ? AND o.status = 'pending'", [$vendor_id])['count'],
    'confirmed' => $database->fetch("SELECT COUNT(DISTINCT oi.order_id) as count FROM order_items oi JOIN orders o ON oi.order_id = o.id WHERE oi.vendor_id = ? AND o.status = 'confirmed'", [$vendor_id])['count'],
    'shipped' => $database->fetch("SELECT COUNT(DISTINCT oi.order_id) as count FROM order_items oi JOIN orders o ON oi.order_id = o.id WHERE oi.vendor_id = ? AND o.status = 'shipped'", [$vendor_id])['count'],
    'delivered' => $database->fetch("SELECT COUNT(DISTINCT oi.order_id) as count FROM order_items oi JOIN orders o ON oi.order_id = o.id WHERE oi.vendor_id = ? AND o.status = 'delivered'", [$vendor_id])['count']
];
?>

<style>
    .orders-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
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

    .filters-bar {
        background: white;
        padding: 1.5rem;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        margin-bottom: 2rem;
    }

    .filter-row {
        display: flex;
        gap: 1rem;
        align-items: end;
        flex-wrap: wrap;
    }

    .filter-group {
        flex: 1;
        min-width: 150px;
    }

    .filter-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
        color: #374151;
    }

    .form-control {
        width: 100%;
        padding: 0.5rem;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 0.875rem;
    }

    .orders-table {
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

    .status-pending {
        background: #fef3c7;
        color: #92400e;
    }

    .status-confirmed {
        background: #dbeafe;
        color: #1e40af;
    }

    .status-processing {
        background: #e0e7ff;
        color: #3730a3;
    }

    .status-shipped {
        background: #f3e8ff;
        color: #7c2d12;
    }

    .status-delivered {
        background: #d1fae5;
        color: #065f46;
    }

    .status-cancelled {
        background: #fee2e2;
        color: #991b1b;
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
        background: #10b981;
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

    .no-orders {
        text-align: center;
        padding: 3rem;
        color: #94a3b8;
    }

    .order-actions {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    @media (max-width: 768px) {
        .orders-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }

        .filter-row {
            flex-direction: column;
        }

        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .table {
            font-size: 0.875rem;
        }

        .order-actions {
            flex-direction: column;
        }
    }
</style>

<div class="orders-header">
    <h2 style="font-size: 1.875rem; font-weight: 700; color: #1e293b; margin: 0;">
        <i class="fas fa-shopping-cart" style="color: #f59e0b; margin-right: 0.5rem;"></i>
        Order Management
    </h2>
</div>

<!-- Order Statistics -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-number"><?php echo number_format($order_stats['total']); ?></div>
        <div class="stat-label">Total Orders</div>
    </div>
    <div class="stat-card">
        <div class="stat-number" style="color: #f59e0b;"><?php echo number_format($order_stats['pending']); ?></div>
        <div class="stat-label">Pending</div>
    </div>
    <div class="stat-card">
        <div class="stat-number" style="color: #3b82f6;"><?php echo number_format($order_stats['confirmed']); ?></div>
        <div class="stat-label">Confirmed</div>
    </div>
    <div class="stat-card">
        <div class="stat-number" style="color: #8b5cf6;"><?php echo number_format($order_stats['shipped']); ?></div>
        <div class="stat-label">Shipped</div>
    </div>
    <div class="stat-card">
        <div class="stat-number" style="color: #10b981;"><?php echo number_format($order_stats['delivered']); ?></div>
        <div class="stat-label">Delivered</div>
    </div>
</div>

<!-- Filters -->
<div class="filters-bar">
    <div class="filter-row">
        <div class="filter-group">
            <label for="status">Order Status</label>
            <select id="status" class="form-control">
                <option value="">All Statuses</option>
                <option value="pending" <?php echo $status_filter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                <option value="confirmed" <?php echo $status_filter === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                <option value="processing" <?php echo $status_filter === 'processing' ? 'selected' : ''; ?>>Processing</option>
                <option value="shipped" <?php echo $status_filter === 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                <option value="delivered" <?php echo $status_filter === 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                <option value="cancelled" <?php echo $status_filter === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
            </select>
        </div>

        <div class="filter-group">
            <label for="date">Date Range</label>
            <select id="date" class="form-control">
                <option value="">All Time</option>
                <option value="today" <?php echo $date_filter === 'today' ? 'selected' : ''; ?>>Today</option>
                <option value="week" <?php echo $date_filter === 'week' ? 'selected' : ''; ?>>Last 7 Days</option>
                <option value="month" <?php echo $date_filter === 'month' ? 'selected' : ''; ?>>Last 30 Days</option>
            </select>
        </div>

        <div class="filter-group">
            <button onclick="filterOrders()" class="btn btn-primary">
                <i class="fas fa-search"></i> Filter
            </button>
            <button onclick="clearFilters()" class="btn btn-secondary">
                <i class="fas fa-times"></i> Clear
            </button>
        </div>
    </div>
</div>

<!-- Orders Table -->
<div class="orders-table">
    <div class="table-header">
        <i class="fas fa-list"></i> Orders List
    </div>

    <?php if (empty($orders)): ?>
        <div class="no-orders">
            <i class="fas fa-shopping-cart" style="font-size: 3rem; margin-bottom: 1rem;"></i>
            <h3>No Orders Found</h3>
            <p>No orders match your current filters or you haven't received any orders yet.</p>
        </div>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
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
                <?php foreach ($orders as $order): ?>
                    <tr>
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
                            <div class="order-actions">
                                <button onclick="viewOrderDetails(<?php echo $order['id']; ?>)" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i>
                                </button>

                                <?php if ($order['status'] === 'pending'): ?>
                                    <button onclick="updateOrderStatus(<?php echo $order['id']; ?>, 'confirmed')" class="btn btn-sm btn-primary">
                                        <i class="fas fa-check"></i> Confirm
                                    </button>
                                <?php elseif ($order['status'] === 'confirmed'): ?>
                                    <button onclick="updateOrderStatus(<?php echo $order['id']; ?>, 'processing')" class="btn btn-sm btn-warning">
                                        <i class="fas fa-cog"></i> Process
                                    </button>
                                <?php elseif ($order['status'] === 'processing'): ?>
                                    <button onclick="updateOrderStatus(<?php echo $order['id']; ?>, 'shipped')" class="btn btn-sm btn-secondary">
                                        <i class="fas fa-truck"></i> Ship
                                    </button>
                                <?php endif; ?>

                                <button onclick="printOrder(<?php echo $order['id']; ?>)" class="btn btn-sm btn-secondary">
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

<script>
function filterOrders() {
    const status = document.getElementById('status').value;
    const date = document.getElementById('date').value;

    let url = 'ajax/load-page.php?page=orders';
    const params = [];

    if (status) params.push(`status=${status}`);
    if (date) params.push(`date=${date}`);

    if (params.length > 0) {
        url += '&' + params.join('&');
    }

    fetch(url)
        .then(response => response.text())
        .then(html => {
            document.getElementById('content-area').innerHTML = html;
        });
}

function clearFilters() {
    document.getElementById('status').value = '';
    document.getElementById('date').value = '';
    filterOrders();
}

function viewOrderDetails(orderId) {
    // Create modal for order details
    fetch(`ajax/get-order-details.php?id=${orderId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showOrderModal(data.order);
            } else {
                showNotification(data.message || 'Error loading order details', 'error');
            }
        })
        .catch(error => {
            showNotification('Error loading order details', 'error');
        });
}

function showOrderModal(order) {
    const modal = document.createElement('div');
    modal.className = 'modal-overlay';
    modal.innerHTML = `
        <div class="modal-content" style="max-width: 800px;">
            <div class="modal-header">
                <h3>Order #${order.order_number}</h3>
                <button onclick="closeModal()" class="btn-close">&times;</button>
            </div>
            <div class="modal-body">
                <div class="order-info-grid">
                    <div class="info-section">
                        <h4>Customer Information</h4>
                        <p><strong>Name:</strong> ${order.customer_name}</p>
                        <p><strong>Email:</strong> ${order.customer_email}</p>
                        <p><strong>Phone:</strong> ${order.customer_phone || 'N/A'}</p>
                    </div>
                    <div class="info-section">
                        <h4>Order Information</h4>
                        <p><strong>Status:</strong> <span class="status-badge status-${order.status}">${order.status}</span></p>
                        <p><strong>Date:</strong> ${new Date(order.created_at).toLocaleDateString()}</p>
                        <p><strong>Total:</strong> ${order.vendor_total} RWF</p>
                    </div>
                </div>

                <h4>Order Items</h4>
                <table class="order-items-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Unit Price</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${order.items.map(item => `
                            <tr>
                                <td>${item.product_name}</td>
                                <td>${item.quantity}</td>
                                <td>${item.unit_price} RWF</td>
                                <td>${item.total_price} RWF</td>
                            </tr>
                        `).join('')}
                    </tbody>
                </table>

                ${order.shipping_address ? `
                    <h4>Shipping Address</h4>
                    <div class="address-info">
                        ${JSON.parse(order.shipping_address).address_line_1}<br>
                        ${JSON.parse(order.shipping_address).city}, ${JSON.parse(order.shipping_address).country}
                    </div>
                ` : ''}
            </div>
            <div class="modal-footer">
                <button onclick="closeModal()" class="btn btn-secondary">Close</button>
                <button onclick="printOrder(${order.id})" class="btn btn-primary">Print</button>
            </div>
        </div>
    `;

    document.body.appendChild(modal);

    // Add modal styles
    if (!document.getElementById('modal-styles')) {
        const styles = document.createElement('style');
        styles.id = 'modal-styles';
        styles.textContent = `
            .modal-overlay {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0,0,0,0.5);
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 10000;
            }
            .modal-content {
                background: white;
                border-radius: 10px;
                max-height: 90vh;
                overflow-y: auto;
                width: 90%;
            }
            .modal-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 20px;
                border-bottom: 1px solid #eee;
            }
            .modal-body {
                padding: 20px;
            }
            .modal-footer {
                padding: 20px;
                border-top: 1px solid #eee;
                display: flex;
                gap: 10px;
                justify-content: flex-end;
            }
            .btn-close {
                background: none;
                border: none;
                font-size: 24px;
                cursor: pointer;
            }
            .order-info-grid {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 20px;
                margin-bottom: 20px;
            }
            .info-section h4 {
                margin-bottom: 10px;
                color: #333;
            }
            .order-items-table {
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 20px;
            }
            .order-items-table th,
            .order-items-table td {
                padding: 10px;
                text-align: left;
                border-bottom: 1px solid #eee;
            }
            .order-items-table th {
                background: #f8f9fa;
                font-weight: 600;
            }
            .address-info {
                background: #f8f9fa;
                padding: 15px;
                border-radius: 5px;
            }
        `;
        document.head.appendChild(styles);
    }
}

function closeModal() {
    const modal = document.querySelector('.modal-overlay');
    if (modal) {
        modal.remove();
    }
}

function updateOrderStatus(orderId, newStatus) {
    const statusNames = {
        'confirmed': 'confirm',
        'processing': 'process',
        'shipped': 'ship'
    };

    const action = statusNames[newStatus] || newStatus;

    if (confirm(`Are you sure you want to ${action} this order?`)) {
        fetch('ajax/order-actions.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=update_status&order_id=${orderId}&status=${newStatus}&csrf_token=<?php echo generateCSRFToken(); ?>`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification(`Order ${action}ed successfully!`, 'success');
                loadPage('orders'); // Reload orders
                updatePendingOrders(); // Update badge
            } else {
                showNotification(data.message || `Error ${action}ing order`, 'error');
            }
        })
        .catch(error => {
            showNotification(`Error ${action}ing order`, 'error');
        });
    }
}

function printOrder(orderId) {
    window.open(`ajax/print-order.php?id=${orderId}`, '_blank');
}
</script>

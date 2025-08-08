<?php
/**
 * Vendor Dashboard Page Content
 */

$vendor_id = $_SESSION['user_id'];

// Get vendor store information
$store = $database->fetch("SELECT * FROM vendor_stores WHERE vendor_id = ?", [$vendor_id]);

if (!$store) {
    echo '<div style="text-align: center; padding: 3rem; color: #ef4444;">
            <i class="fas fa-store" style="font-size: 3rem; margin-bottom: 1rem;"></i>
            <h3>Store Not Found</h3>
            <p>Please complete your store setup first.</p>
            <button onclick="loadPage(\'store-settings\')" class="btn btn-primary" style="margin-top: 1rem;">
                <i class="fas fa-cog"></i> Setup Store
            </button>
          </div>';
    return;
}

// Get dashboard statistics
$stats = [
    'total_products' => $database->fetch("SELECT COUNT(*) as count FROM products WHERE vendor_id = ? AND status = 'active'", [$vendor_id])['count'],
    'pending_products' => $database->fetch("SELECT COUNT(*) as count FROM products WHERE vendor_id = ? AND status = 'pending'", [$vendor_id])['count'],
    'total_orders' => $database->fetch("SELECT COUNT(DISTINCT oi.order_id) as count FROM order_items oi JOIN orders o ON oi.order_id = o.id WHERE oi.vendor_id = ? AND o.payment_status = 'paid'", [$vendor_id])['count'],
    'pending_orders' => $database->fetch("SELECT COUNT(DISTINCT oi.order_id) as count FROM order_items oi JOIN orders o ON oi.order_id = o.id WHERE oi.vendor_id = ? AND o.status IN ('confirmed', 'processing')", [$vendor_id])['count'],
    'total_revenue' => $database->fetch("SELECT COALESCE(SUM(oi.total_price), 0) as total FROM order_items oi JOIN orders o ON oi.order_id = o.id WHERE oi.vendor_id = ? AND o.payment_status = 'paid'", [$vendor_id])['total'] ?? 0,
    'monthly_revenue' => $database->fetch("SELECT COALESCE(SUM(oi.total_price), 0) as total FROM order_items oi JOIN orders o ON oi.order_id = o.id WHERE oi.vendor_id = ? AND o.payment_status = 'paid' AND MONTH(o.created_at) = MONTH(CURRENT_DATE()) AND YEAR(o.created_at) = YEAR(CURRENT_DATE())", [$vendor_id])['total'] ?? 0
];

// Get recent orders
$recent_orders = $database->fetchAll(
    "SELECT DISTINCT o.*, u.first_name, u.last_name,
            SUM(oi.total_price) as vendor_total
     FROM orders o
     JOIN order_items oi ON o.id = oi.order_id
     JOIN users u ON o.customer_id = u.id
     WHERE oi.vendor_id = ?
     GROUP BY o.id
     ORDER BY o.created_at DESC
     LIMIT 5",
    [$vendor_id]
);

// Get low stock products
$low_stock = $database->fetchAll(
    "SELECT * FROM products 
     WHERE vendor_id = ? AND status = 'active' AND stock_quantity <= 5 
     ORDER BY stock_quantity ASC 
     LIMIT 5",
    [$vendor_id]
);
?>

<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        border: 1px solid #e2e8f0;
        transition: all 0.2s;
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .stat-card h3 {
        font-size: 2rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0.5rem;
    }

    .stat-card p {
        color: #64748b;
        font-weight: 500;
        margin-bottom: 0.5rem;
    }

    .stat-card small {
        color: #94a3b8;
        font-size: 0.875rem;
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.25rem;
        margin-bottom: 1rem;
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 1.5rem;
    }

    .widget {
        background: white;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }

    .widget-header {
        padding: 1.25rem 1.5rem;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        font-weight: 600;
        color: #1e293b;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .widget-content {
        padding: 1.5rem;
    }

    .no-data {
        text-align: center;
        color: #94a3b8;
        padding: 2rem;
        font-style: italic;
    }

    .order-item, .product-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1rem;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        margin-bottom: 0.75rem;
    }

    .order-info h5, .product-info h5 {
        margin: 0 0 0.25rem 0;
        color: #1e293b;
    }

    .order-info small, .product-info small {
        color: #64748b;
    }

    .status-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .status-paid {
        background: #d1fae5;
        color: #065f46;
    }

    .status-pending {
        background: #fef3c7;
        color: #92400e;
    }

    .status-processing {
        background: #dbeafe;
        color: #1e40af;
    }

    .stock-low {
        background: #fee2e2;
        color: #991b1b;
    }

    .stock-medium {
        background: #fef3c7;
        color: #92400e;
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

    .btn-primary {
        background: #10b981;
        color: white;
    }

    .btn-secondary {
        background: #6b7280;
        color: white;
    }

    .btn:hover {
        opacity: 0.9;
        transform: translateY(-1px);
    }
</style>

<div style="margin-bottom: 2rem;">
    <h2 style="font-size: 1.875rem; font-weight: 700; color: #1e293b; margin-bottom: 0.5rem;">
        <i class="fas fa-store" style="color: #10b981; margin-right: 0.5rem;"></i>
        Welcome back, <?php echo htmlspecialchars($store['store_name']); ?>!
    </h2>
    <p style="color: #64748b; font-size: 1.125rem;">Here's your store performance overview</p>
</div>

<!-- Statistics Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background: #10b981;">
            <i class="fas fa-box"></i>
        </div>
        <h3><?php echo number_format($stats['total_products']); ?></h3>
        <p>Active Products</p>
        <?php if ($stats['pending_products'] > 0): ?>
            <small><?php echo $stats['pending_products']; ?> pending approval</small>
        <?php endif; ?>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: #3b82f6;">
            <i class="fas fa-shopping-cart"></i>
        </div>
        <h3><?php echo number_format($stats['total_orders']); ?></h3>
        <p>Total Orders</p>
        <?php if ($stats['pending_orders'] > 0): ?>
            <small><?php echo $stats['pending_orders']; ?> pending</small>
        <?php endif; ?>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: #8b5cf6;">
            <i class="fas fa-dollar-sign"></i>
        </div>
        <h3><?php echo formatCurrency($stats['total_revenue']); ?></h3>
        <p>Total Revenue</p>
        <small>All time earnings</small>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: #f59e0b;">
            <i class="fas fa-calendar-alt"></i>
        </div>
        <h3><?php echo formatCurrency($stats['monthly_revenue']); ?></h3>
        <p>This Month</p>
        <small><?php echo date('F Y'); ?> earnings</small>
    </div>
</div>

<!-- Dashboard Widgets -->
<div class="dashboard-grid">
    <!-- Recent Orders -->
    <div class="widget">
        <div class="widget-header">
            <span><i class="fas fa-shopping-cart"></i> Recent Orders</span>
            <a href="#" onclick="loadPage('orders')" style="color: #10b981; text-decoration: none; font-size: 0.875rem;">View All</a>
        </div>
        <div class="widget-content">
            <?php if (empty($recent_orders)): ?>
                <div class="no-data">
                    <i class="fas fa-shopping-cart" style="font-size: 2rem; margin-bottom: 1rem; color: #94a3b8;"></i>
                    <p>No orders yet</p>
                </div>
            <?php else: ?>
                <?php foreach ($recent_orders as $order): ?>
                    <div class="order-item">
                        <div class="order-info">
                            <h5>Order #<?php echo $order['id']; ?></h5>
                            <small>
                                <?php echo htmlspecialchars($order['first_name'] . ' ' . $order['last_name']); ?> - 
                                <?php echo formatCurrency($order['vendor_total']); ?>
                            </small>
                        </div>
                        <div class="order-status">
                            <span class="status-badge status-<?php echo $order['payment_status']; ?>">
                                <?php echo ucfirst($order['payment_status']); ?>
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Low Stock Alert -->
    <div class="widget">
        <div class="widget-header">
            <span><i class="fas fa-exclamation-triangle"></i> Low Stock Alert</span>
            <a href="#" onclick="loadPage('inventory')" style="color: #10b981; text-decoration: none; font-size: 0.875rem;">Manage Inventory</a>
        </div>
        <div class="widget-content">
            <?php if (empty($low_stock)): ?>
                <div class="no-data">
                    <i class="fas fa-check-circle" style="font-size: 2rem; margin-bottom: 1rem; color: #10b981;"></i>
                    <p>All products well stocked</p>
                </div>
            <?php else: ?>
                <?php foreach ($low_stock as $product): ?>
                    <div class="product-item">
                        <div class="product-info">
                            <h5><?php echo htmlspecialchars($product['name']); ?></h5>
                            <small>
                                Stock: <?php echo $product['stock_quantity']; ?> units - 
                                <?php echo formatCurrency($product['price']); ?>
                            </small>
                        </div>
                        <div class="stock-status">
                            <span class="status-badge <?php echo $product['stock_quantity'] <= 2 ? 'stock-low' : 'stock-medium'; ?>">
                                <?php echo $product['stock_quantity'] <= 2 ? 'Critical' : 'Low'; ?>
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div style="background: white; border-radius: 12px; padding: 1.5rem; margin-top: 2rem; border: 1px solid #e2e8f0;">
    <h3 style="margin-bottom: 1rem; color: #1e293b;">Quick Actions</h3>
    <div style="display: flex; flex-wrap: wrap; gap: 1rem;">
        <button onclick="loadPage('add-product')" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New Product
        </button>
        <button onclick="loadPage('orders')" class="btn btn-secondary">
            <i class="fas fa-shopping-cart"></i> View Orders
        </button>
        <button onclick="loadPage('analytics')" class="btn btn-secondary">
            <i class="fas fa-chart-line"></i> View Analytics
        </button>
        <button onclick="loadPage('store-settings')" class="btn btn-secondary">
            <i class="fas fa-cog"></i> Store Settings
        </button>
    </div>
</div>

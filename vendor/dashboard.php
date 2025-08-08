<?php
/**
 * MarketHub Vendor Dashboard - Redirect to SPA
 * Redirects to the new Single Page Application dashboard
 */

require_once '../config/config.php';

// Redirect to new SPA dashboard
redirect('spa-dashboard.php');
?>

$vendor_id = $_SESSION['user_id'];

// Get vendor store information
$store_query = "SELECT * FROM vendor_stores WHERE vendor_id = ?";
$store = $database->fetch($store_query, [$vendor_id]);

if (!$store) {
    redirect('register.php');
}

// Get dashboard statistics
$stats_queries = [
    'total_products' => "SELECT COUNT(*) as count FROM products WHERE vendor_id = ? AND status = 'active'",
    'pending_products' => "SELECT COUNT(*) as count FROM products WHERE vendor_id = ? AND status = 'pending'",
    'total_orders' => "SELECT COUNT(DISTINCT oi.order_id) as count FROM order_items oi JOIN orders o ON oi.order_id = o.id WHERE oi.vendor_id = ? AND o.payment_status = 'paid'",
    'pending_orders' => "SELECT COUNT(DISTINCT oi.order_id) as count FROM order_items oi JOIN orders o ON oi.order_id = o.id WHERE oi.vendor_id = ? AND o.status IN ('confirmed', 'processing')",
    'total_revenue' => "SELECT COALESCE(SUM(oi.total_price), 0) as total FROM order_items oi JOIN orders o ON oi.order_id = o.id WHERE oi.vendor_id = ? AND o.payment_status = 'paid'",
    'monthly_revenue' => "SELECT COALESCE(SUM(oi.total_price), 0) as total FROM order_items oi JOIN orders o ON oi.order_id = o.id WHERE oi.vendor_id = ? AND o.payment_status = 'paid' AND MONTH(o.created_at) = MONTH(CURRENT_DATE()) AND YEAR(o.created_at) = YEAR(CURRENT_DATE())",
    'total_reviews' => "SELECT COUNT(*) as count FROM product_reviews pr JOIN products p ON pr.product_id = p.id WHERE p.vendor_id = ? AND pr.status = 'approved'",
    'avg_rating' => "SELECT AVG(pr.rating) as avg FROM product_reviews pr JOIN products p ON pr.product_id = p.id WHERE p.vendor_id = ? AND pr.status = 'approved'"
];

$stats = [];
foreach ($stats_queries as $key => $query) {
    $result = $database->fetch($query, [$vendor_id]);
    $stats[$key] = $result['count'] ?? $result['total'] ?? $result['avg'] ?? 0;
}

// Get low stock products
$low_stock_sql = "
    SELECT p.id, p.name, p.stock_quantity, p.price, pi.image_url
    FROM products p
    LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
    WHERE p.vendor_id = ? AND p.status = 'active' AND p.stock_quantity <= 5
    ORDER BY p.stock_quantity ASC
    LIMIT 10
";

$low_stock_products = $database->fetchAll($low_stock_sql, [$vendor_id]);

// Get top selling products
$top_products_sql = "
    SELECT p.id, p.name, p.price, p.stock_quantity, pi.image_url,
           COUNT(oi.id) as total_sold,
           SUM(oi.total_price) as total_revenue
    FROM products p
    LEFT JOIN order_items oi ON p.id = oi.product_id
    LEFT JOIN orders o ON oi.order_id = o.id AND o.payment_status = 'paid'
    LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
    WHERE p.vendor_id = ? AND p.status = 'active'
    GROUP BY p.id
    ORDER BY total_sold DESC, total_revenue DESC
    LIMIT 10
";

$top_products = $database->fetchAll($top_products_sql, [$vendor_id]);

// Get sales data for chart (last 30 days)
$sales_chart_sql = "
    SELECT DATE(o.created_at) as date,
           COUNT(DISTINCT o.id) as orders,
           SUM(oi.total_price) as revenue
    FROM orders o
    JOIN order_items oi ON o.id = oi.order_id
    WHERE oi.vendor_id = ?
    AND o.payment_status = 'paid'
    AND o.created_at >= DATE_SUB(CURRENT_DATE(), INTERVAL 30 DAY)
    GROUP BY DATE(o.created_at)
    ORDER BY date ASC
";

$sales_data = $database->fetchAll($sales_chart_sql, [$vendor_id]);

// Get recent orders
$recent_orders_query = "
    SELECT DISTINCT o.id, o.order_number, o.total_amount, o.status, o.created_at,
           u.first_name, u.last_name, u.email,
           COUNT(oi.id) as item_count
    FROM orders o
    JOIN order_items oi ON o.id = oi.order_id
    JOIN users u ON o.customer_id = u.id
    WHERE oi.vendor_id = ?
    GROUP BY o.id
    ORDER BY o.created_at DESC
    LIMIT 10
";

$recent_orders = $database->fetchAll($recent_orders_query, [$vendor_id]);

// Get low stock products
$low_stock_query = "
    SELECT id, name, stock_quantity, min_stock_level 
    FROM products 
    WHERE vendor_id = ? AND status = 'active' 
    AND stock_quantity <= min_stock_level 
    ORDER BY stock_quantity ASC 
    LIMIT 5
";

$low_stock_products = $database->fetchAll($low_stock_query, [$vendor_id]);

// Get recent reviews
$recent_reviews_query = "
    SELECT pr.*, p.name as product_name, u.first_name, u.last_name
    FROM product_reviews pr
    JOIN products p ON pr.product_id = p.id
    JOIN users u ON pr.customer_id = u.id
    WHERE pr.vendor_id = ?
    ORDER BY pr.created_at DESC
    LIMIT 5
";

$recent_reviews = $database->fetchAll($recent_reviews_query, [$vendor_id]);

require_once '../includes/header.php';
?>

<div class="container" style="margin: 2rem auto;">
    <!-- Dashboard Header -->
    <div class="row align-items-center mb-3">
        <div class="col-8">
            <h1>Vendor Dashboard</h1>
            <p class="text-muted">Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</p>
        </div>
        <div class="col-4 text-right">
            <div class="d-flex justify-content-end" style="gap: 1rem;">
                <a href="products/add.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add Product
                </a>
                <a href="store-settings.php" class="btn btn-outline">
                    <i class="fas fa-cog"></i> Store Settings
                </a>
            </div>
        </div>
    </div>

    <!-- Store Status Alert -->
    <?php if ($store['status'] !== 'approved'): ?>
        <div class="alert <?php echo $store['status'] === 'pending' ? 'alert-warning' : 'alert-error'; ?>">
            <strong>Store Status: <?php echo ucfirst($store['status']); ?></strong>
            <?php if ($store['status'] === 'pending'): ?>
                Your store application is currently under review. You can add products, but they won't be visible to customers until your store is approved.
            <?php elseif ($store['status'] === 'rejected'): ?>
                Your store application has been rejected. Please contact support for more information.
            <?php elseif ($store['status'] === 'suspended'): ?>
                Your store has been suspended. Please contact support to resolve this issue.
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- Statistics Cards -->
    <div class="row mb-3">
        <div class="col-3">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-box" style="font-size: 2rem; color: var(--primary-green); margin-bottom: 0.5rem;"></i>
                    <h3 style="color: var(--primary-green); margin-bottom: 0.5rem;"><?php echo $stats['total_products']; ?></h3>
                    <p style="margin-bottom: 0; color: var(--dark-gray);">Total Products</p>
                    <small class="text-muted"><?php echo $stats['active_products']; ?> active</small>
                </div>
            </div>
        </div>
        <div class="col-3">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-shopping-cart" style="font-size: 2rem; color: var(--secondary-green); margin-bottom: 0.5rem;"></i>
                    <h3 style="color: var(--secondary-green); margin-bottom: 0.5rem;"><?php echo $stats['total_orders']; ?></h3>
                    <p style="margin-bottom: 0; color: var(--dark-gray);">Total Orders</p>
                    <small class="text-muted"><?php echo $stats['pending_orders']; ?> pending</small>
                </div>
            </div>
        </div>
        <div class="col-3">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-money-bill-wave" style="font-size: 2rem; color: var(--primary-green); margin-bottom: 0.5rem;"></i>
                    <h3 style="color: var(--primary-green); margin-bottom: 0.5rem;"><?php echo formatCurrency($stats['total_revenue']); ?></h3>
                    <p style="margin-bottom: 0; color: var(--dark-gray);">Total Revenue</p>
                    <small class="text-muted">All time</small>
                </div>
            </div>
        </div>
        <div class="col-3">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-calendar-alt" style="font-size: 2rem; color: var(--secondary-green); margin-bottom: 0.5rem;"></i>
                    <h3 style="color: var(--secondary-green); margin-bottom: 0.5rem;"><?php echo formatCurrency($stats['monthly_revenue']); ?></h3>
                    <p style="margin-bottom: 0; color: var(--dark-gray);">This Month</p>
                    <small class="text-muted"><?php echo date('F Y'); ?></small>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Recent Orders -->
        <div class="col-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 style="margin-bottom: 0;">Recent Orders</h5>
                    <a href="orders.php" class="btn btn-outline btn-sm">View All</a>
                </div>
                <div class="card-body">
                    <?php if (empty($recent_orders)): ?>
                        <div class="text-center" style="padding: 2rem;">
                            <i class="fas fa-shopping-cart" style="font-size: 3rem; color: var(--medium-gray); margin-bottom: 1rem;"></i>
                            <h6>No orders yet</h6>
                            <p class="text-muted">Orders will appear here once customers start purchasing your products.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table style="width: 100%; border-collapse: collapse;">
                                <thead>
                                    <tr style="border-bottom: 2px solid var(--light-gray);">
                                        <th style="padding: 0.75rem; text-align: left;">Order #</th>
                                        <th style="padding: 0.75rem; text-align: left;">Customer</th>
                                        <th style="padding: 0.75rem; text-align: left;">Items</th>
                                        <th style="padding: 0.75rem; text-align: left;">Total</th>
                                        <th style="padding: 0.75rem; text-align: left;">Status</th>
                                        <th style="padding: 0.75rem; text-align: left;">Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_orders as $order): ?>
                                        <tr style="border-bottom: 1px solid var(--light-gray);">
                                            <td style="padding: 0.75rem;">
                                                <a href="orders/view.php?id=<?php echo $order['id']; ?>" style="color: var(--primary-green); font-weight: 600;">
                                                    <?php echo htmlspecialchars($order['order_number']); ?>
                                                </a>
                                            </td>
                                            <td style="padding: 0.75rem;">
                                                <?php echo htmlspecialchars($order['first_name'] . ' ' . $order['last_name']); ?>
                                            </td>
                                            <td style="padding: 0.75rem;"><?php echo $order['item_count']; ?> items</td>
                                            <td style="padding: 0.75rem; font-weight: 600;"><?php echo formatCurrency($order['total_amount']); ?></td>
                                            <td style="padding: 0.75rem;">
                                                <span class="badge" style="background: <?php 
                                                    echo $order['status'] === 'pending' ? '#FFA726' : 
                                                        ($order['status'] === 'confirmed' ? '#66BB6A' : 
                                                        ($order['status'] === 'shipped' ? '#42A5F5' : '#9E9E9E')); 
                                                ?>; color: white; padding: 0.25rem 0.5rem; border-radius: 12px; font-size: 0.8rem;">
                                                    <?php echo ucfirst($order['status']); ?>
                                                </span>
                                            </td>
                                            <td style="padding: 0.75rem; color: var(--dark-gray);">
                                                <?php echo date('M j, Y', strtotime($order['created_at'])); ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-4">
            <!-- Low Stock Alert -->
            <?php if (!empty($low_stock_products)): ?>
                <div class="card mb-3">
                    <div class="card-header">
                        <h6 style="margin-bottom: 0; color: #F57C00;">
                            <i class="fas fa-exclamation-triangle"></i> Low Stock Alert
                        </h6>
                    </div>
                    <div class="card-body">
                        <?php foreach ($low_stock_products as $product): ?>
                            <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.5rem 0; border-bottom: 1px solid var(--light-gray);">
                                <div>
                                    <strong><?php echo htmlspecialchars($product['name']); ?></strong>
                                    <br>
                                    <small class="text-muted">Stock: <?php echo $product['stock_quantity']; ?></small>
                                </div>
                                <a href="products/edit.php?id=<?php echo $product['id']; ?>" class="btn btn-outline btn-sm">Update</a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Recent Reviews -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 style="margin-bottom: 0;">Recent Reviews</h6>
                    <a href="reviews.php" class="btn btn-outline btn-sm">View All</a>
                </div>
                <div class="card-body">
                    <?php if (empty($recent_reviews)): ?>
                        <div class="text-center" style="padding: 1rem;">
                            <i class="fas fa-star" style="font-size: 2rem; color: var(--medium-gray); margin-bottom: 0.5rem;"></i>
                            <p class="text-muted" style="margin-bottom: 0;">No reviews yet</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($recent_reviews as $review): ?>
                            <div style="padding: 0.75rem 0; border-bottom: 1px solid var(--light-gray);">
                                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.5rem;">
                                    <strong style="font-size: 0.9rem;"><?php echo htmlspecialchars($review['first_name'] . ' ' . $review['last_name']); ?></strong>
                                    <div class="stars" style="color: #FFD700;">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <?php echo $i <= $review['rating'] ? '★' : '☆'; ?>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                                <p style="font-size: 0.9rem; margin-bottom: 0.5rem; color: var(--dark-gray);">
                                    <?php echo htmlspecialchars(substr($review['review_text'], 0, 100)); ?>
                                    <?php if (strlen($review['review_text']) > 100): ?>...<?php endif; ?>
                                </p>
                                <small class="text-muted">
                                    <?php echo htmlspecialchars($review['product_name']); ?> • 
                                    <?php echo timeAgo($review['created_at']); ?>
                                </small>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="card mt-3">
        <div class="card-header">
            <h5 style="margin-bottom: 0;">Quick Actions</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-3 text-center">
                    <a href="products/add.php" class="btn btn-outline" style="width: 100%; padding: 1rem;">
                        <i class="fas fa-plus" style="font-size: 1.5rem; margin-bottom: 0.5rem; display: block;"></i>
                        Add Product
                    </a>
                </div>
                <div class="col-3 text-center">
                    <a href="products/" class="btn btn-outline" style="width: 100%; padding: 1rem;">
                        <i class="fas fa-boxes" style="font-size: 1.5rem; margin-bottom: 0.5rem; display: block;"></i>
                        Manage Products
                    </a>
                </div>
                <div class="col-3 text-center">
                    <a href="orders.php" class="btn btn-outline" style="width: 100%; padding: 1rem;">
                        <i class="fas fa-clipboard-list" style="font-size: 1.5rem; margin-bottom: 0.5rem; display: block;"></i>
                        View Orders
                    </a>
                </div>
                <div class="col-3 text-center">
                    <a href="analytics.php" class="btn btn-outline" style="width: 100%; padding: 1rem;">
                        <i class="fas fa-chart-bar" style="font-size: 1.5rem; margin-bottom: 0.5rem; display: block;"></i>
                        Analytics
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    transition: var(--transition);
}

.card:hover {
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.table-responsive {
    overflow-x: auto;
}

.badge {
    font-size: 0.75rem;
    padding: 0.25rem 0.5rem;
    border-radius: 12px;
}

.stars {
    font-size: 0.9rem;
}

@media (max-width: 768px) {
    .col-3, .col-4, .col-8 {
        flex: 0 0 100%;
        margin-bottom: 1rem;
    }
    
    .d-flex {
        flex-direction: column;
        gap: 0.5rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-refresh dashboard every 5 minutes
    setTimeout(function() {
        location.reload();
    }, 300000);
    
    // Add loading states to buttons
    document.querySelectorAll('.btn').forEach(btn => {
        btn.addEventListener('click', function() {
            if (this.href && !this.href.includes('#')) {
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading...';
            }
        });
    });
});
</script>

<?php require_once '../includes/footer.php'; ?>

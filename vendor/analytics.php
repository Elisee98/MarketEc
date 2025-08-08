<?php
/**
 * MarketHub Vendor Analytics
 * Multi-Vendor E-Commerce Platform
 */

require_once '../config/config.php';

$page_title = 'Analytics & Reports';

// Require vendor login
requireRole('vendor');

$vendor_id = $_SESSION['user_id'];

// Get date range from query parameters
$start_date = $_GET['start_date'] ?? date('Y-m-01'); // First day of current month
$end_date = $_GET['end_date'] ?? date('Y-m-d'); // Today

// Sales Analytics
$sales_sql = "
    SELECT 
        DATE(o.created_at) as sale_date,
        COUNT(DISTINCT o.id) as order_count,
        SUM(oi.total_price) as revenue,
        SUM(oi.quantity) as items_sold
    FROM orders o
    JOIN order_items oi ON o.id = oi.order_id
    WHERE oi.vendor_id = ? 
    AND o.payment_status = 'paid'
    AND DATE(o.created_at) BETWEEN ? AND ?
    GROUP BY DATE(o.created_at)
    ORDER BY sale_date DESC
";

$daily_sales = $database->fetchAll($sales_sql, [$vendor_id, $start_date, $end_date]);

// Summary Statistics
$summary_sql = "
    SELECT 
        COUNT(DISTINCT o.id) as total_orders,
        SUM(oi.total_price) as total_revenue,
        SUM(oi.quantity) as total_items_sold,
        AVG(oi.total_price) as avg_order_value
    FROM orders o
    JOIN order_items oi ON o.id = oi.order_id
    WHERE oi.vendor_id = ? 
    AND o.payment_status = 'paid'
    AND DATE(o.created_at) BETWEEN ? AND ?
";

$summary = $database->fetch($summary_sql, [$vendor_id, $start_date, $end_date]);

// Top Selling Products
$top_products_sql = "
    SELECT 
        p.id, p.name, p.price, pi.image_url,
        SUM(oi.quantity) as total_sold,
        SUM(oi.total_price) as total_revenue
    FROM products p
    JOIN order_items oi ON p.id = oi.product_id
    JOIN orders o ON oi.order_id = o.id
    LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
    WHERE p.vendor_id = ? 
    AND o.payment_status = 'paid'
    AND DATE(o.created_at) BETWEEN ? AND ?
    GROUP BY p.id
    ORDER BY total_sold DESC
    LIMIT 10
";

$top_products = $database->fetchAll($top_products_sql, [$vendor_id, $start_date, $end_date]);

// Customer Analytics
$customer_sql = "
    SELECT 
        u.id, u.first_name, u.last_name, u.email,
        COUNT(DISTINCT o.id) as order_count,
        SUM(oi.total_price) as total_spent
    FROM users u
    JOIN orders o ON u.id = o.customer_id
    JOIN order_items oi ON o.id = oi.order_id
    WHERE oi.vendor_id = ? 
    AND o.payment_status = 'paid'
    AND DATE(o.created_at) BETWEEN ? AND ?
    GROUP BY u.id
    ORDER BY total_spent DESC
    LIMIT 10
";

$top_customers = $database->fetchAll($customer_sql, [$vendor_id, $start_date, $end_date]);

require_once '../includes/header.php';
?>

<div class="container" style="margin: 2rem auto;">
    <!-- Header -->
    <div class="row align-items-center mb-3">
        <div class="col-8">
            <h1>Analytics & Reports</h1>
            <p class="text-muted">Track your store performance and sales data</p>
        </div>
        <div class="col-4 text-right">
            <a href="dashboard.php" class="btn btn-outline">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>

    <!-- Date Range Filter -->
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="">
                <div class="row align-items-end">
                    <div class="col-3">
                        <label class="form-label">Start Date</label>
                        <input type="date" name="start_date" class="form-control" 
                               value="<?php echo htmlspecialchars($start_date); ?>">
                    </div>
                    <div class="col-3">
                        <label class="form-label">End Date</label>
                        <input type="date" name="end_date" class="form-control" 
                               value="<?php echo htmlspecialchars($end_date); ?>">
                    </div>
                    <div class="col-2">
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Update</button>
                    </div>
                    <div class="col-4 text-right">
                        <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                            <a href="?start_date=<?php echo date('Y-m-d', strtotime('-7 days')); ?>&end_date=<?php echo date('Y-m-d'); ?>" 
                               class="btn btn-outline btn-sm">Last 7 Days</a>
                            <a href="?start_date=<?php echo date('Y-m-01'); ?>&end_date=<?php echo date('Y-m-d'); ?>" 
                               class="btn btn-outline btn-sm">This Month</a>
                            <a href="?start_date=<?php echo date('Y-01-01'); ?>&end_date=<?php echo date('Y-m-d'); ?>" 
                               class="btn btn-outline btn-sm">This Year</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Statistics -->
    <div class="row mb-3">
        <div class="col-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-shopping-cart" style="font-size: 2rem; color: var(--primary-green); margin-bottom: 0.5rem;"></i>
                    <h3 style="color: var(--primary-green);"><?php echo $summary['total_orders'] ?? 0; ?></h3>
                    <p style="margin-bottom: 0;">Total Orders</p>
                </div>
            </div>
        </div>
        <div class="col-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-money-bill-wave" style="font-size: 2rem; color: var(--secondary-green); margin-bottom: 0.5rem;"></i>
                    <h3 style="color: var(--secondary-green);"><?php echo formatCurrency($summary['total_revenue'] ?? 0); ?></h3>
                    <p style="margin-bottom: 0;">Total Revenue</p>
                </div>
            </div>
        </div>
        <div class="col-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-box" style="font-size: 2rem; color: var(--primary-green); margin-bottom: 0.5rem;"></i>
                    <h3 style="color: var(--primary-green);"><?php echo $summary['total_items_sold'] ?? 0; ?></h3>
                    <p style="margin-bottom: 0;">Items Sold</p>
                </div>
            </div>
        </div>
        <div class="col-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-chart-line" style="font-size: 2rem; color: var(--secondary-green); margin-bottom: 0.5rem;"></i>
                    <h3 style="color: var(--secondary-green);"><?php echo formatCurrency($summary['avg_order_value'] ?? 0); ?></h3>
                    <p style="margin-bottom: 0;">Avg Order Value</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Sales Chart -->
        <div class="col-8">
            <div class="card">
                <div class="card-header">
                    <h5 style="margin-bottom: 0;">Daily Sales</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($daily_sales)): ?>
                        <div class="text-center" style="padding: 2rem;">
                            <i class="fas fa-chart-line" style="font-size: 3rem; color: var(--medium-gray); margin-bottom: 1rem;"></i>
                            <h6>No sales data</h6>
                            <p class="text-muted">Sales data will appear here once you start receiving orders.</p>
                        </div>
                    <?php else: ?>
                        <div style="height: 300px; overflow-x: auto;">
                            <table style="width: 100%; border-collapse: collapse;">
                                <thead>
                                    <tr style="border-bottom: 2px solid var(--light-gray);">
                                        <th style="padding: 0.5rem; text-align: left;">Date</th>
                                        <th style="padding: 0.5rem; text-align: right;">Orders</th>
                                        <th style="padding: 0.5rem; text-align: right;">Items</th>
                                        <th style="padding: 0.5rem; text-align: right;">Revenue</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($daily_sales as $sale): ?>
                                        <tr style="border-bottom: 1px solid var(--light-gray);">
                                            <td style="padding: 0.5rem;"><?php echo date('M j, Y', strtotime($sale['sale_date'])); ?></td>
                                            <td style="padding: 0.5rem; text-align: right;"><?php echo $sale['order_count']; ?></td>
                                            <td style="padding: 0.5rem; text-align: right;"><?php echo $sale['items_sold']; ?></td>
                                            <td style="padding: 0.5rem; text-align: right; font-weight: 600;"><?php echo formatCurrency($sale['revenue']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Top Customers -->
        <div class="col-4">
            <div class="card">
                <div class="card-header">
                    <h6 style="margin-bottom: 0;">Top Customers</h6>
                </div>
                <div class="card-body">
                    <?php if (empty($top_customers)): ?>
                        <div class="text-center" style="padding: 1rem;">
                            <i class="fas fa-users" style="font-size: 2rem; color: var(--medium-gray); margin-bottom: 0.5rem;"></i>
                            <p class="text-muted" style="margin-bottom: 0;">No customer data</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($top_customers as $customer): ?>
                            <div style="display: flex; justify-content-between; align-items: center; padding: 0.5rem 0; border-bottom: 1px solid var(--light-gray);">
                                <div>
                                    <strong style="font-size: 0.9rem;"><?php echo htmlspecialchars($customer['first_name'] . ' ' . $customer['last_name']); ?></strong>
                                    <br>
                                    <small class="text-muted"><?php echo $customer['order_count']; ?> orders</small>
                                </div>
                                <div style="text-align: right;">
                                    <strong style="color: var(--primary-green);"><?php echo formatCurrency($customer['total_spent']); ?></strong>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Products -->
    <div class="card mt-3">
        <div class="card-header">
            <h5 style="margin-bottom: 0;">Top Selling Products</h5>
        </div>
        <div class="card-body">
            <?php if (empty($top_products)): ?>
                <div class="text-center" style="padding: 2rem;">
                    <i class="fas fa-box-open" style="font-size: 3rem; color: var(--medium-gray); margin-bottom: 1rem;"></i>
                    <h6>No product sales data</h6>
                    <p class="text-muted">Product sales data will appear here once customers start purchasing.</p>
                </div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($top_products as $product): ?>
                        <div class="col-6 mb-3">
                            <div style="display: flex; align-items: center; gap: 1rem; padding: 1rem; border: 1px solid var(--light-gray); border-radius: var(--border-radius);">
                                <img src="<?php echo $product['image_url'] ? '../' . $product['image_url'] : '../assets/images/product-placeholder.png'; ?>" 
                                     alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                     style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;">
                                <div style="flex: 1;">
                                    <strong><?php echo htmlspecialchars($product['name']); ?></strong>
                                    <br>
                                    <small class="text-muted">Price: <?php echo formatCurrency($product['price']); ?></small>
                                    <br>
                                    <span style="color: var(--primary-green); font-weight: 600;">
                                        <?php echo $product['total_sold']; ?> sold • <?php echo formatCurrency($product['total_revenue']); ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Export Options -->
    <div class="card mt-3">
        <div class="card-header">
            <h5 style="margin-bottom: 0;">Export Reports</h5>
        </div>
        <div class="card-body">
            <p class="text-muted">Download your analytics data for external analysis</p>
            <div style="display: flex; gap: 1rem;">
                <a href="export.php?type=sales&start_date=<?php echo $start_date; ?>&end_date=<?php echo $end_date; ?>" 
                   class="btn btn-outline">
                    <i class="fas fa-download"></i> Export Sales Data (CSV)
                </a>
                <a href="export.php?type=products&start_date=<?php echo $start_date; ?>&end_date=<?php echo $end_date; ?>" 
                   class="btn btn-outline">
                    <i class="fas fa-download"></i> Export Product Performance (CSV)
                </a>
                <a href="export.php?type=customers&start_date=<?php echo $start_date; ?>&end_date=<?php echo $end_date; ?>" 
                   class="btn btn-outline">
                    <i class="fas fa-download"></i> Export Customer Data (CSV)
                </a>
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

@media (max-width: 768px) {
    .col-3, .col-4, .col-6, .col-8 {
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
    // Auto-update date range when quick filters are clicked
    const quickFilters = document.querySelectorAll('.btn-outline.btn-sm');
    quickFilters.forEach(filter => {
        filter.addEventListener('click', function(e) {
            e.preventDefault();
            window.location.href = this.href;
        });
    });
});
</script>

<?php require_once '../includes/footer.php'; ?>

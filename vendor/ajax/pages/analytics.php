<?php
/**
 * Vendor Analytics Page
 */

$vendor_id = $_SESSION['user_id'];

// Get date range (default to last 30 days)
$end_date = date('Y-m-d');
$start_date = date('Y-m-d', strtotime('-30 days'));

// Get analytics data
$analytics = [
    // Revenue analytics
    'total_revenue' => $database->fetch(
        "SELECT COALESCE(SUM(oi.total_price), 0) as total
         FROM order_items oi
         JOIN orders o ON oi.order_id = o.id
         WHERE oi.vendor_id = ? AND o.payment_status = 'paid'",
        [$vendor_id]
    )['total'],

    'monthly_revenue' => $database->fetch(
        "SELECT COALESCE(SUM(oi.total_price), 0) as total
         FROM order_items oi
         JOIN orders o ON oi.order_id = o.id
         WHERE oi.vendor_id = ? AND o.payment_status = 'paid'
         AND o.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)",
        [$vendor_id]
    )['total'],

    // Order analytics
    'total_orders' => $database->fetch(
        "SELECT COUNT(DISTINCT oi.order_id) as count
         FROM order_items oi
         JOIN orders o ON oi.order_id = o.id
         WHERE oi.vendor_id = ? AND o.payment_status = 'paid'",
        [$vendor_id]
    )['count'],

    'monthly_orders' => $database->fetch(
        "SELECT COUNT(DISTINCT oi.order_id) as count
         FROM order_items oi
         JOIN orders o ON oi.order_id = o.id
         WHERE oi.vendor_id = ? AND o.payment_status = 'paid'
         AND o.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)",
        [$vendor_id]
    )['count'],

    // Product analytics
    'total_products' => $database->fetch(
        "SELECT COUNT(*) as count FROM products WHERE vendor_id = ? AND status = 'active'",
        [$vendor_id]
    )['count'],

    'avg_price' => $database->fetch(
        "SELECT COALESCE(AVG(price), 0) as avg FROM products WHERE vendor_id = ? AND status = 'active'",
        [$vendor_id]
    )['avg']
];

// Get top selling products
$top_products = $database->fetchAll(
    "SELECT p.name, p.price,
            SUM(oi.quantity) as total_sold,
            SUM(oi.total_price) as revenue
     FROM products p
     JOIN order_items oi ON p.id = oi.product_id AND oi.vendor_id = p.vendor_id
     JOIN orders o ON oi.order_id = o.id
     WHERE p.vendor_id = ? AND o.payment_status = 'paid'
     GROUP BY p.id
     ORDER BY total_sold DESC
     LIMIT 5",
    [$vendor_id]
);

// Get recent sales data for chart
$sales_data = $database->fetchAll(
    "SELECT DATE(o.created_at) as date,
            SUM(oi.total_price) as revenue,
            COUNT(DISTINCT oi.order_id) as orders
     FROM order_items oi
     JOIN orders o ON oi.order_id = o.id
     WHERE oi.vendor_id = ? AND o.payment_status = 'paid'
     AND o.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
     GROUP BY DATE(o.created_at)
     ORDER BY date ASC",
    [$vendor_id]
);

// Get competitor analysis (products in same categories)
$competitor_data = $database->fetchAll(
    "SELECT c.name as category_name,
            COUNT(DISTINCT p.vendor_id) as competitor_count,
            AVG(p.price) as avg_price,
            COUNT(p.id) as total_products
     FROM products p
     JOIN categories c ON p.category_id = c.id
     WHERE p.category_id IN (
         SELECT DISTINCT category_id FROM products WHERE vendor_id = ? AND status = 'active'
     ) AND p.status = 'active'
     GROUP BY c.id, c.name
     ORDER BY competitor_count DESC",
    [$vendor_id]
);
?>

<style>
    .analytics-header {
        display: flex;
        justify-content: between;
        align-items: center;
        margin-bottom: 2rem;
    }

    .analytics-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .metric-card {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        border: 1px solid #e2e8f0;
        position: relative;
        overflow: hidden;
    }

    .metric-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #10b981, #059669);
    }

    .metric-value {
        font-size: 2rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0.5rem;
    }

    .metric-label {
        color: #64748b;
        font-weight: 500;
        margin-bottom: 0.5rem;
    }

    .metric-change {
        font-size: 0.875rem;
        font-weight: 500;
    }

    .metric-change.positive {
        color: #10b981;
    }

    .metric-change.negative {
        color: #ef4444;
    }

    .chart-container {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        border: 1px solid #e2e8f0;
        margin-bottom: 2rem;
    }

    .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    .chart-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: #1e293b;
    }

    .chart-placeholder {
        height: 300px;
        background: #f8fafc;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #64748b;
        border: 2px dashed #e2e8f0;
    }

    .insights-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 1.5rem;
    }

    .insight-card {
        background: white;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }

    .insight-header {
        padding: 1.25rem 1.5rem;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        font-weight: 600;
        color: #1e293b;
    }

    .insight-content {
        padding: 1.5rem;
    }

    .product-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        margin-bottom: 0.75rem;
    }

    .product-image {
        width: 50px;
        height: 50px;
        border-radius: 8px;
        background: #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #64748b;
    }

    .product-info {
        flex: 1;
    }

    .product-name {
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 0.25rem;
    }

    .product-stats {
        font-size: 0.875rem;
        color: #64748b;
    }

    .competitor-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        margin-bottom: 0.75rem;
    }

    .competitor-info h5 {
        margin: 0 0 0.25rem 0;
        color: #1e293b;
    }

    .competitor-info small {
        color: #64748b;
    }

    .competitor-stats {
        text-align: right;
    }

    .stat-number {
        font-weight: 600;
        color: #1e293b;
    }

    .stat-label {
        font-size: 0.75rem;
        color: #64748b;
    }

    .no-data {
        text-align: center;
        color: #94a3b8;
        padding: 2rem;
        font-style: italic;
    }

    @media (max-width: 768px) {
        .analytics-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .insights-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="analytics-header">
    <h2 style="font-size: 1.875rem; font-weight: 700; color: #1e293b; margin: 0;">
        <i class="fas fa-chart-line" style="color: #10b981; margin-right: 0.5rem;"></i>
        Sales Analytics
    </h2>
</div>

<!-- Key Metrics -->
<div class="analytics-grid">
    <div class="metric-card">
        <div class="metric-value"><?php echo formatCurrency($analytics['total_revenue']); ?></div>
        <div class="metric-label">Total Revenue</div>
        <div class="metric-change positive">
            <i class="fas fa-arrow-up"></i>
            All time earnings
        </div>
    </div>

    <div class="metric-card">
        <div class="metric-value"><?php echo formatCurrency($analytics['monthly_revenue']); ?></div>
        <div class="metric-label">Last 30 Days Revenue</div>
        <div class="metric-change positive">
            <i class="fas fa-calendar-alt"></i>
            Recent performance
        </div>
    </div>

    <div class="metric-card">
        <div class="metric-value"><?php echo number_format($analytics['total_orders']); ?></div>
        <div class="metric-label">Total Orders</div>
        <div class="metric-change positive">
            <i class="fas fa-shopping-cart"></i>
            Completed orders
        </div>
    </div>

    <div class="metric-card">
        <div class="metric-value"><?php echo number_format($analytics['monthly_orders']); ?></div>
        <div class="metric-label">Recent Orders</div>
        <div class="metric-change positive">
            <i class="fas fa-clock"></i>
            Last 30 days
        </div>
    </div>

    <div class="metric-card">
        <div class="metric-value"><?php echo number_format($analytics['total_products']); ?></div>
        <div class="metric-label">Active Products</div>
        <div class="metric-change positive">
            <i class="fas fa-box"></i>
            Live listings
        </div>
    </div>

    <div class="metric-card">
        <div class="metric-value"><?php echo formatCurrency($analytics['avg_price']); ?></div>
        <div class="metric-label">Average Price</div>
        <div class="metric-change positive">
            <i class="fas fa-tag"></i>
            Product pricing
        </div>
    </div>
</div>

<!-- Sales Chart -->
<div class="chart-container">
    <div class="chart-header">
        <h3 class="chart-title">
            <i class="fas fa-chart-area"></i>
            Sales Trend (Last 30 Days)
        </h3>
    </div>
    <div class="chart-placeholder">
        <div style="text-align: center;">
            <i class="fas fa-chart-line" style="font-size: 3rem; margin-bottom: 1rem;"></i>
            <p>Interactive sales chart will be displayed here</p>
            <small style="color: #94a3b8;">Chart.js integration coming soon</small>
        </div>
    </div>
</div>

<!-- Insights Grid -->
<div class="insights-grid">
    <!-- Top Selling Products -->
    <div class="insight-card">
        <div class="insight-header">
            <i class="fas fa-trophy"></i>
            Top Selling Products
        </div>
        <div class="insight-content">
            <?php if (empty($top_products)): ?>
                <div class="no-data">
                    <i class="fas fa-box" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                    <p>No sales data available yet</p>
                </div>
            <?php else: ?>
                <?php foreach ($top_products as $product): ?>
                    <div class="product-item">
                        <div class="product-image">
                            <i class="fas fa-box"></i>
                        </div>
                        <div class="product-info">
                            <div class="product-name"><?php echo htmlspecialchars($product['name']); ?></div>
                            <div class="product-stats">
                                <?php echo number_format($product['total_sold']); ?> sold •
                                <?php echo formatCurrency($product['revenue']); ?> revenue
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Market Competition -->
    <div class="insight-card">
        <div class="insight-header">
            <i class="fas fa-users"></i>
            Market Competition
        </div>
        <div class="insight-content">
            <?php if (empty($competitor_data)): ?>
                <div class="no-data">
                    <i class="fas fa-chart-bar" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                    <p>No competition data available</p>
                </div>
            <?php else: ?>
                <?php foreach ($competitor_data as $category): ?>
                    <div class="competitor-item">
                        <div class="competitor-info">
                            <h5><?php echo htmlspecialchars($category['category_name']); ?></h5>
                            <small><?php echo $category['total_products']; ?> products in category</small>
                        </div>
                        <div class="competitor-stats">
                            <div class="stat-number"><?php echo $category['competitor_count']; ?></div>
                            <div class="stat-label">Competitors</div>
                            <div class="stat-number"><?php echo formatCurrency($category['avg_price']); ?></div>
                            <div class="stat-label">Avg Price</div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Performance Insights -->
<div class="chart-container">
    <div class="chart-header">
        <h3 class="chart-title">
            <i class="fas fa-lightbulb"></i>
            Performance Insights
        </h3>
    </div>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
        <div style="background: #f0fdf4; padding: 1.5rem; border-radius: 8px; border-left: 4px solid #10b981;">
            <h4 style="color: #065f46; margin-bottom: 0.5rem;">
                <i class="fas fa-arrow-up"></i>
                Revenue Growth
            </h4>
            <p style="color: #064e3b; margin: 0;">
                <?php
                $growth_rate = $analytics['total_revenue'] > 0 ?
                    round(($analytics['monthly_revenue'] / $analytics['total_revenue']) * 100, 1) : 0;
                echo $growth_rate;
                ?>% of total revenue earned in last 30 days
            </p>
        </div>

        <div style="background: #fef3c7; padding: 1.5rem; border-radius: 8px; border-left: 4px solid #f59e0b;">
            <h4 style="color: #92400e; margin-bottom: 0.5rem;">
                <i class="fas fa-chart-pie"></i>
                Order Frequency
            </h4>
            <p style="color: #78350f; margin: 0;">
                <?php
                $avg_order_value = $analytics['total_orders'] > 0 ?
                    $analytics['total_revenue'] / $analytics['total_orders'] : 0;
                echo formatCurrency($avg_order_value);
                ?> average order value
            </p>
        </div>

        <div style="background: #dbeafe; padding: 1.5rem; border-radius: 8px; border-left: 4px solid #3b82f6;">
            <h4 style="color: #1e40af; margin-bottom: 0.5rem;">
                <i class="fas fa-chart-bar"></i>
                Product Portfolio
            </h4>
            <p style="color: #1e3a8a; margin: 0;">
                <?php echo number_format($analytics['total_products']); ?> active products with
                <?php echo formatCurrency($analytics['avg_price']); ?> average price
            </p>
        </div>
    </div>
</div>

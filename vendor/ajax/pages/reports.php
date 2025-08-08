<?php
/**
 * Reports Page
 */

$vendor_id = $_SESSION['user_id'];

// Get date range for reports (default to current month)
$start_date = date('Y-m-01'); // First day of current month
$end_date = date('Y-m-t');    // Last day of current month

// Get report data
$report_data = [
    'sales_summary' => [
        'total_revenue' => $database->fetch(
            "SELECT COALESCE(SUM(oi.total_price), 0) as total
             FROM order_items oi
             JOIN orders o ON oi.order_id = o.id
             WHERE oi.vendor_id = ? AND o.payment_status = 'paid'
             AND DATE(o.created_at) BETWEEN ? AND ?",
            [$vendor_id, $start_date, $end_date]
        )['total'],

        'total_orders' => $database->fetch(
            "SELECT COUNT(DISTINCT oi.order_id) as count
             FROM order_items oi
             JOIN orders o ON oi.order_id = o.id
             WHERE oi.vendor_id = ? AND o.payment_status = 'paid'
             AND DATE(o.created_at) BETWEEN ? AND ?",
            [$vendor_id, $start_date, $end_date]
        )['count'],

        'total_products_sold' => $database->fetch(
            "SELECT COALESCE(SUM(oi.quantity), 0) as total
             FROM order_items oi
             JOIN orders o ON oi.order_id = o.id
             WHERE oi.vendor_id = ? AND o.payment_status = 'paid'
             AND DATE(o.created_at) BETWEEN ? AND ?",
            [$vendor_id, $start_date, $end_date]
        )['total'],

        'average_order_value' => 0
    ]
];

// Calculate average order value
if ($report_data['sales_summary']['total_orders'] > 0) {
    $report_data['sales_summary']['average_order_value'] =
        $report_data['sales_summary']['total_revenue'] / $report_data['sales_summary']['total_orders'];
}

// Get top products for the period
$top_products = $database->fetchAll(
    "SELECT p.name, p.price,
            SUM(oi.quantity) as quantity_sold,
            SUM(oi.total_price) as revenue
     FROM products p
     JOIN order_items oi ON p.id = oi.product_id
     JOIN orders o ON oi.order_id = o.id
     WHERE oi.vendor_id = ? AND o.payment_status = 'paid'
     AND DATE(o.created_at) BETWEEN ? AND ?
     GROUP BY p.id
     ORDER BY revenue DESC
     LIMIT 10",
    [$vendor_id, $start_date, $end_date]
);

// Get daily sales for the period
$daily_sales = $database->fetchAll(
    "SELECT DATE(o.created_at) as sale_date,
            COUNT(DISTINCT oi.order_id) as orders,
            SUM(oi.total_price) as revenue,
            SUM(oi.quantity) as items_sold
     FROM order_items oi
     JOIN orders o ON oi.order_id = o.id
     WHERE oi.vendor_id = ? AND o.payment_status = 'paid'
     AND DATE(o.created_at) BETWEEN ? AND ?
     GROUP BY DATE(o.created_at)
     ORDER BY sale_date ASC",
    [$vendor_id, $start_date, $end_date]
);
?>

<style>
    .reports-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }

    .date-filter {
        display: flex;
        gap: 1rem;
        align-items: center;
        background: white;
        padding: 1rem;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        margin-bottom: 2rem;
    }

    .form-control {
        padding: 0.5rem;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 0.875rem;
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
        background: #7c3aed;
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

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .summary-card {
        background: white;
        padding: 1.5rem;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        text-align: center;
    }

    .summary-number {
        font-size: 2rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0.5rem;
    }

    .summary-label {
        color: #64748b;
        font-weight: 500;
    }

    .reports-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        gap: 1.5rem;
    }

    .report-card {
        background: white;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }

    .report-header {
        background: #f8fafc;
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #e2e8f0;
        font-weight: 600;
        color: #1e293b;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .report-content {
        padding: 1.5rem;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
    }

    .table th,
    .table td {
        padding: 0.75rem;
        text-align: left;
        border-bottom: 1px solid #e2e8f0;
    }

    .table th {
        background: #f8fafc;
        font-weight: 600;
        color: #374151;
        font-size: 0.875rem;
    }

    .table tbody tr:hover {
        background: #f8fafc;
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

    .no-data {
        text-align: center;
        color: #94a3b8;
        padding: 2rem;
        font-style: italic;
    }

    @media (max-width: 768px) {
        .reports-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }

        .date-filter {
            flex-direction: column;
            align-items: stretch;
        }

        .summary-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .reports-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="reports-header">
    <h2 style="font-size: 1.875rem; font-weight: 700; color: #1e293b; margin: 0;">
        <i class="fas fa-file-alt" style="color: #7c3aed; margin-right: 0.5rem;"></i>
        Sales Reports
    </h2>
    <div style="display: flex; gap: 1rem;">
        <button onclick="exportReport('pdf')" class="btn btn-secondary">
            <i class="fas fa-file-pdf"></i> Export PDF
        </button>
        <button onclick="exportReport('excel')" class="btn btn-primary">
            <i class="fas fa-file-excel"></i> Export Excel
        </button>
    </div>
</div>

<!-- Date Filter -->
<div class="date-filter">
    <label style="font-weight: 500; color: #374151;">Report Period:</label>
    <input type="date" id="start_date" class="form-control" value="<?php echo $start_date; ?>">
    <span style="color: #64748b;">to</span>
    <input type="date" id="end_date" class="form-control" value="<?php echo $end_date; ?>">
    <button onclick="updateReport()" class="btn btn-primary">
        <i class="fas fa-sync"></i> Update Report
    </button>
    <button onclick="setQuickDate('today')" class="btn btn-secondary">Today</button>
    <button onclick="setQuickDate('week')" class="btn btn-secondary">This Week</button>
    <button onclick="setQuickDate('month')" class="btn btn-secondary">This Month</button>
</div>

<!-- Sales Summary -->
<div class="summary-grid">
    <div class="summary-card">
        <div class="summary-number" style="color: #10b981;"><?php echo formatCurrency($report_data['sales_summary']['total_revenue']); ?></div>
        <div class="summary-label">Total Revenue</div>
    </div>
    <div class="summary-card">
        <div class="summary-number" style="color: #3b82f6;"><?php echo number_format($report_data['sales_summary']['total_orders']); ?></div>
        <div class="summary-label">Total Orders</div>
    </div>
    <div class="summary-card">
        <div class="summary-number" style="color: #f59e0b;"><?php echo number_format($report_data['sales_summary']['total_products_sold']); ?></div>
        <div class="summary-label">Products Sold</div>
    </div>
    <div class="summary-card">
        <div class="summary-number" style="color: #8b5cf6;"><?php echo formatCurrency($report_data['sales_summary']['average_order_value']); ?></div>
        <div class="summary-label">Avg Order Value</div>
    </div>
</div>

<!-- Reports Grid -->
<div class="reports-grid">
    <!-- Sales Chart -->
    <div class="report-card">
        <div class="report-header">
            <span><i class="fas fa-chart-line"></i> Daily Sales Trend</span>
        </div>
        <div class="report-content">
            <div class="chart-placeholder">
                <div style="text-align: center;">
                    <i class="fas fa-chart-area" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                    <p>Sales trend chart will be displayed here</p>
                    <small style="color: #94a3b8;">Chart.js integration coming soon</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Products -->
    <div class="report-card">
        <div class="report-header">
            <span><i class="fas fa-trophy"></i> Top Selling Products</span>
            <small style="color: #64748b;"><?php echo date('M j', strtotime($start_date)); ?> - <?php echo date('M j, Y', strtotime($end_date)); ?></small>
        </div>
        <div class="report-content">
            <?php if (empty($top_products)): ?>
                <div class="no-data">
                    <i class="fas fa-box" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                    <p>No sales data for this period</p>
                </div>
            <?php else: ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Sold</th>
                            <th>Revenue</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($top_products as $product): ?>
                            <tr>
                                <td>
                                    <div style="font-weight: 600; color: #1e293b;"><?php echo htmlspecialchars($product['name']); ?></div>
                                    <small style="color: #64748b;"><?php echo formatCurrency($product['price']); ?> each</small>
                                </td>
                                <td><strong><?php echo number_format($product['quantity_sold']); ?></strong></td>
                                <td><strong style="color: #10b981;"><?php echo formatCurrency($product['revenue']); ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

    <!-- Daily Sales Table -->
    <div class="report-card" style="grid-column: 1 / -1;">
        <div class="report-header">
            <span><i class="fas fa-calendar-alt"></i> Daily Sales Breakdown</span>
            <small style="color: #64748b;"><?php echo count($daily_sales); ?> days with sales</small>
        </div>
        <div class="report-content">
            <?php if (empty($daily_sales)): ?>
                <div class="no-data">
                    <i class="fas fa-calendar-times" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                    <p>No sales data for this period</p>
                </div>
            <?php else: ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Orders</th>
                            <th>Items Sold</th>
                            <th>Revenue</th>
                            <th>Avg Order Value</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($daily_sales as $day): ?>
                            <tr>
                                <td>
                                    <strong><?php echo date('M j, Y', strtotime($day['sale_date'])); ?></strong>
                                    <br><small style="color: #64748b;"><?php echo date('l', strtotime($day['sale_date'])); ?></small>
                                </td>
                                <td><strong><?php echo number_format($day['orders']); ?></strong></td>
                                <td><?php echo number_format($day['items_sold']); ?></td>
                                <td><strong style="color: #10b981;"><?php echo formatCurrency($day['revenue']); ?></strong></td>
                                <td><?php echo formatCurrency($day['revenue'] / $day['orders']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function updateReport() {
    const startDate = document.getElementById('start_date').value;
    const endDate = document.getElementById('end_date').value;

    if (!startDate || !endDate) {
        showNotification('Please select both start and end dates', 'error');
        return;
    }

    if (new Date(startDate) > new Date(endDate)) {
        showNotification('Start date cannot be after end date', 'error');
        return;
    }

    const url = `ajax/load-page.php?page=reports&start_date=${startDate}&end_date=${endDate}`;

    fetch(url)
        .then(response => response.text())
        .then(html => {
            document.getElementById('content-area').innerHTML = html;
        });
}

function setQuickDate(period) {
    const today = new Date();
    let startDate, endDate;

    switch(period) {
        case 'today':
            startDate = endDate = today.toISOString().split('T')[0];
            break;
        case 'week':
            const weekStart = new Date(today.setDate(today.getDate() - today.getDay()));
            startDate = weekStart.toISOString().split('T')[0];
            endDate = new Date().toISOString().split('T')[0];
            break;
        case 'month':
            startDate = new Date(today.getFullYear(), today.getMonth(), 1).toISOString().split('T')[0];
            endDate = new Date(today.getFullYear(), today.getMonth() + 1, 0).toISOString().split('T')[0];
            break;
    }

    document.getElementById('start_date').value = startDate;
    document.getElementById('end_date').value = endDate;
    updateReport();
}

function exportReport(format) {
    const startDate = document.getElementById('start_date').value;
    const endDate = document.getElementById('end_date').value;

    showNotification(`${format.toUpperCase()} export feature coming soon!`, 'info');
}
</script>

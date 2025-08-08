<?php
/**
 * Vendor Products Management Page
 */

$vendor_id = $_SESSION['user_id'];

// Get filter parameters
$status_filter = sanitizeInput($_GET['status'] ?? '');
$category_filter = sanitizeInput($_GET['category'] ?? '');
$search = sanitizeInput($_GET['search'] ?? '');

// Build query - exclude deleted products
$where_conditions = ['p.vendor_id = ?', "p.status != 'deleted'"];
$params = [$vendor_id];

if ($status_filter) {
    $where_conditions[] = "p.status = ?";
    $params[] = $status_filter;
}

if ($category_filter) {
    $where_conditions[] = "p.category_id = ?";
    $params[] = $category_filter;
}

if ($search) {
    $where_conditions[] = "(p.name LIKE ? OR p.description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$where_clause = implode(' AND ', $where_conditions);

// Get products with images
$products = $database->fetchAll(
    "SELECT p.*, c.name as category_name,
            COALESCE(SUM(oi.quantity), 0) as total_sold,
            COALESCE(SUM(oi.total_price), 0) as total_revenue,
            pi.image_url as primary_image
     FROM products p
     LEFT JOIN categories c ON p.category_id = c.id
     LEFT JOIN order_items oi ON p.id = oi.product_id AND oi.vendor_id = p.vendor_id
     LEFT JOIN orders o ON oi.order_id = o.id AND o.payment_status = 'paid'
     LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
     WHERE $where_clause
     GROUP BY p.id
     ORDER BY p.created_at DESC
     LIMIT 50",
    $params
);

// Get categories for filter
$categories = $database->fetchAll("SELECT * FROM categories WHERE status = 'active' ORDER BY name");

// Get product statistics (excluding deleted products)
$product_stats = [
    'total' => $database->fetch("SELECT COUNT(*) as count FROM products WHERE vendor_id = ? AND status != 'deleted'", [$vendor_id])['count'],
    'active' => $database->fetch("SELECT COUNT(*) as count FROM products WHERE vendor_id = ? AND status = 'active'", [$vendor_id])['count'],
    'pending' => $database->fetch("SELECT COUNT(*) as count FROM products WHERE vendor_id = ? AND status = 'pending'", [$vendor_id])['count'],
    'low_stock' => $database->fetch("SELECT COUNT(*) as count FROM products WHERE vendor_id = ? AND status = 'active' AND stock_quantity <= 5", [$vendor_id])['count']
];
?>

<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }

    .page-title {
        font-size: 1.875rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }

    .stats-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .stat-box {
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

    .filters-toolbar {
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
        min-width: 200px;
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

    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 1.5rem;
    }

    .product-card {
        background: white;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        transition: all 0.2s;
    }

    .product-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .product-image {
        width: 100%;
        height: 200px;
        background: #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #64748b;
        font-size: 3rem;
    }

    .product-content {
        padding: 1.5rem;
    }

    .product-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 0.5rem;
    }

    .product-category {
        color: #64748b;
        font-size: 0.875rem;
        margin-bottom: 1rem;
    }

    .product-stats {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .stat-item {
        text-align: center;
    }

    .stat-value {
        font-size: 1.25rem;
        font-weight: 600;
        color: #1e293b;
    }

    .stat-label-small {
        font-size: 0.75rem;
        color: #64748b;
    }

    .product-actions {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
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
        flex: 1;
        justify-content: center;
    }

    .btn-primary {
        background: #10b981;
        color: white;
    }

    .btn-secondary {
        background: #6b7280;
        color: white;
    }

    .btn-danger {
        background: #ef4444;
        color: white;
    }

    .btn:hover {
        opacity: 0.9;
        transform: translateY(-1px);
    }

    .btn-info {
        background: #3b82f6;
        color: white;
    }

    .btn-warning {
        background: #f59e0b;
        color: white;
    }

    .btn-success {
        background: #10b981;
        color: white;
    }

    .status-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 600;
        margin-bottom: 1rem;
        display: inline-block;
    }

    .status-active {
        background: #d1fae5;
        color: #065f46;
    }

    .status-pending {
        background: #fef3c7;
        color: #92400e;
    }

    .status-inactive {
        background: #fee2e2;
        color: #991b1b;
    }

    .no-products {
        text-align: center;
        padding: 3rem;
        color: #94a3b8;
        grid-column: 1 / -1;
    }

    @media (max-width: 768px) {
        .filter-row {
            flex-direction: column;
        }

        .page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }

        .stats-row {
            grid-template-columns: repeat(2, 1fr);
        }
    }
</style>

<div class="page-header">
    <h2 class="page-title">
        <i class="fas fa-box" style="color: #10b981; margin-right: 0.5rem;"></i>
        My Products
    </h2>
    <button onclick="loadPage('add-product')" class="btn btn-primary">
        <i class="fas fa-plus"></i>
        Add New Product
    </button>
</div>

<!-- Statistics -->
<div class="stats-row">
    <div class="stat-box">
        <div class="stat-number"><?php echo number_format($product_stats['total']); ?></div>
        <div class="stat-label">Total Products</div>
    </div>
    <div class="stat-box">
        <div class="stat-number" style="color: #10b981;"><?php echo number_format($product_stats['active']); ?></div>
        <div class="stat-label">Active Products</div>
    </div>
    <div class="stat-box">
        <div class="stat-number" style="color: #f59e0b;"><?php echo number_format($product_stats['pending']); ?></div>
        <div class="stat-label">Pending Approval</div>
    </div>
    <div class="stat-box">
        <div class="stat-number" style="color: #ef4444;"><?php echo number_format($product_stats['low_stock']); ?></div>
        <div class="stat-label">Low Stock</div>
    </div>
</div>

<!-- Filters -->
<div class="filters-toolbar">
    <div class="filter-row">
        <div class="filter-group">
            <label for="search">Search Products</label>
            <input type="text" id="search" class="form-control" placeholder="Search by name or description..." value="<?php echo htmlspecialchars($search); ?>">
        </div>

        <div class="filter-group">
            <label for="status">Status</label>
            <select id="status" class="form-control">
                <option value="">All Statuses</option>
                <option value="active" <?php echo $status_filter === 'active' ? 'selected' : ''; ?>>Active</option>
                <option value="pending" <?php echo $status_filter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                <option value="inactive" <?php echo $status_filter === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
            </select>
        </div>

        <div class="filter-group">
            <label for="category">Category</label>
            <select id="category" class="form-control">
                <option value="">All Categories</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?php echo $category['id']; ?>" <?php echo $category_filter == $category['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($category['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="filter-group">
            <button onclick="filterProducts()" class="btn btn-primary">
                <i class="fas fa-search"></i> Filter
            </button>
            <button onclick="clearFilters()" class="btn btn-secondary">
                <i class="fas fa-times"></i> Clear
            </button>
        </div>
    </div>
</div>

<!-- Products Grid -->
<div class="products-grid">
    <?php if (empty($products)): ?>
        <div class="no-products">
            <i class="fas fa-box" style="font-size: 3rem; margin-bottom: 1rem;"></i>
            <h3>No Products Found</h3>
            <p>You haven't added any products yet or no products match your filters.</p>
            <button onclick="loadPage('add-product')" class="btn btn-primary" style="margin-top: 1rem;">
                <i class="fas fa-plus"></i> Add Your First Product
            </button>
        </div>
    <?php else: ?>
        <?php foreach ($products as $product): ?>
            <div class="product-card">
                <div class="product-image">
                    <?php if (!empty($product['primary_image'])): ?>
                        <img src="../<?php echo htmlspecialchars($product['primary_image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    <?php elseif (!empty($product['image_url'])): ?>
                        <img src="../<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    <?php else: ?>
                        <i class="fas fa-image"></i>
                    <?php endif; ?>
                </div>

                <div class="product-content">
                    <span class="status-badge status-<?php echo $product['status']; ?>">
                        <?php echo ucfirst($product['status']); ?>
                    </span>

                    <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                    <p class="product-category">
                        <i class="fas fa-tag"></i>
                        <?php echo htmlspecialchars($product['category_name'] ?: 'Uncategorized'); ?>
                    </p>

                    <div class="product-stats">
                        <div class="stat-item">
                            <div class="stat-value"><?php echo formatCurrency($product['price']); ?></div>
                            <div class="stat-label-small">Price</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-value"><?php echo $product['stock_quantity']; ?></div>
                            <div class="stat-label-small">Stock</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-value"><?php echo number_format($product['total_sold']); ?></div>
                            <div class="stat-label-small">Sold</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-value"><?php echo formatCurrency($product['total_revenue']); ?></div>
                            <div class="stat-label-small">Revenue</div>
                        </div>
                    </div>

                    <div class="product-actions">
                        <button onclick="editProduct(<?php echo $product['id']; ?>)" class="btn btn-primary" title="Edit Product">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button onclick="viewProduct(<?php echo $product['id']; ?>)" class="btn btn-secondary" title="View Product">
                            <i class="fas fa-eye"></i> View
                        </button>
                        <button onclick="quickEditStock(<?php echo $product['id']; ?>, <?php echo $product['stock_quantity']; ?>)" class="btn btn-info" title="Update Stock">
                            <i class="fas fa-boxes"></i> Stock
                        </button>
                        <button onclick="quickEditPrice(<?php echo $product['id']; ?>, <?php echo $product['price']; ?>)" class="btn btn-warning" title="Update Price">
                            <i class="fas fa-tag"></i> Price
                        </button>
                        <?php if ($product['status'] === 'active'): ?>
                            <button onclick="toggleProductStatus(<?php echo $product['id']; ?>, 'inactive')" class="btn btn-danger" title="Deactivate Product">
                                <i class="fas fa-pause"></i> Deactivate
                            </button>
                        <?php elseif ($product['status'] === 'inactive'): ?>
                            <button onclick="toggleProductStatus(<?php echo $product['id']; ?>, 'active')" class="btn btn-success" title="Activate Product">
                                <i class="fas fa-play"></i> Activate
                            </button>
                        <?php endif; ?>
                        <button onclick="deleteProduct(<?php echo $product['id']; ?>)" class="btn btn-danger" title="Delete Product">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<script>
function filterProducts() {
    const search = document.getElementById('search').value;
    const status = document.getElementById('status').value;
    const category = document.getElementById('category').value;

    let url = 'ajax/load-page.php?page=products';
    const params = [];

    if (search) params.push(`search=${encodeURIComponent(search)}`);
    if (status) params.push(`status=${status}`);
    if (category) params.push(`category=${category}`);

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
    document.getElementById('search').value = '';
    document.getElementById('status').value = '';
    document.getElementById('category').value = '';
    filterProducts();
}

// Add enter key support for search
document.getElementById('search').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        filterProducts();
    }
});

function editProduct(productId) {
    // For now, redirect to add-product page with edit mode
    // TODO: Implement proper edit page
    showNotification('Full product editing feature coming soon! Use quick edit buttons for now.', 'info');
}

function viewProduct(productId) {
    window.open(`../product.php?id=${productId}`, '_blank');
}

function toggleProductStatus(productId, newStatus) {
    const action = newStatus === 'active' ? 'activate' : 'deactivate';
    if (confirm(`Are you sure you want to ${action} this product?`)) {
        fetch('ajax/product-actions.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=toggle_status&product_id=${productId}&status=${newStatus}&csrf_token=<?php echo generateCSRFToken(); ?>`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification(`Product ${action}d successfully!`, 'success');
                loadPage('products'); // Reload products
            } else {
                showNotification(data.message || `Error ${action}ing product`, 'error');
            }
        })
        .catch(error => {
            showNotification(`Error ${action}ing product`, 'error');
        });
    }
}

function quickEditStock(productId, currentStock) {
    const newStock = prompt(`Update stock quantity for this product:\n\nCurrent stock: ${currentStock}`, currentStock);

    if (newStock !== null && newStock !== currentStock) {
        const stockValue = parseInt(newStock);

        if (isNaN(stockValue) || stockValue < 0) {
            showNotification('Please enter a valid stock quantity (0 or greater)', 'error');
            return;
        }

        fetch('ajax/product-actions.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=update_stock&product_id=${productId}&stock=${stockValue}&csrf_token=<?php echo generateCSRFToken(); ?>`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Stock updated successfully!', 'success');
                loadPage('products'); // Reload products
            } else {
                showNotification(data.message || 'Error updating stock', 'error');
            }
        })
        .catch(error => {
            showNotification('Error updating stock', 'error');
        });
    }
}

function quickEditPrice(productId, currentPrice) {
    const newPrice = prompt(`Update price for this product:\n\nCurrent price: RWF ${currentPrice}`, currentPrice);

    if (newPrice !== null && newPrice !== currentPrice) {
        const priceValue = parseFloat(newPrice);

        if (isNaN(priceValue) || priceValue <= 0) {
            showNotification('Please enter a valid price (greater than 0)', 'error');
            return;
        }

        fetch('ajax/product-actions.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=update_price&product_id=${productId}&price=${priceValue}&csrf_token=<?php echo generateCSRFToken(); ?>`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Price updated successfully!', 'success');
                loadPage('products'); // Reload products
            } else {
                showNotification(data.message || 'Error updating price', 'error');
            }
        })
        .catch(error => {
            showNotification('Error updating price', 'error');
        });
    }
}

function deleteProduct(productId) {
    if (confirm('Are you sure you want to delete this product?\n\nThis action cannot be undone.')) {
        fetch('ajax/product-actions.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=delete&product_id=${productId}&csrf_token=<?php echo generateCSRFToken(); ?>`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Product deleted successfully!', 'success');
                loadPage('products'); // Reload products
            } else {
                showNotification(data.message || 'Error deleting product', 'error');
            }
        })
        .catch(error => {
            showNotification('Error deleting product', 'error');
        });
    }
}
</script>

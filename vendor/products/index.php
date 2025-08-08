<?php
/**
 * MarketHub Vendor Products Management
 * Multi-Vendor E-Commerce Platform
 */

require_once '../../config/config.php';

$page_title = 'Manage Products';

// Require vendor login
requireRole('vendor');

$vendor_id = $_SESSION['user_id'];
$success_message = '';
$error_message = '';

// Handle bulk actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bulk_action'])) {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error_message = 'Invalid security token.';
    } else {
        $action = $_POST['bulk_action'];
        $selected_products = $_POST['selected_products'] ?? [];
        
        if (!empty($selected_products) && in_array($action, ['activate', 'deactivate', 'delete'])) {
            try {
                $placeholders = str_repeat('?,', count($selected_products) - 1) . '?';
                $params = array_merge($selected_products, [$vendor_id]);
                
                switch ($action) {
                    case 'activate':
                        $sql = "UPDATE products SET status = 'active' WHERE id IN ($placeholders) AND vendor_id = ?";
                        $database->execute($sql, $params);
                        $success_message = count($selected_products) . ' products activated successfully.';
                        break;
                        
                    case 'deactivate':
                        $sql = "UPDATE products SET status = 'inactive' WHERE id IN ($placeholders) AND vendor_id = ?";
                        $database->execute($sql, $params);
                        $success_message = count($selected_products) . ' products deactivated successfully.';
                        break;
                        
                    case 'delete':
                        // Delete product images first
                        $image_sql = "SELECT pi.image_url FROM product_images pi 
                                      JOIN products p ON pi.product_id = p.id 
                                      WHERE p.id IN ($placeholders) AND p.vendor_id = ?";
                        $images = $database->fetchAll($image_sql, $params);
                        
                        foreach ($images as $image) {
                            $file_path = '../../' . $image['image_url'];
                            if (file_exists($file_path)) {
                                unlink($file_path);
                            }
                        }
                        
                        // Delete products (cascade will handle related records)
                        $sql = "DELETE FROM products WHERE id IN ($placeholders) AND vendor_id = ?";
                        $database->execute($sql, $params);
                        $success_message = count($selected_products) . ' products deleted successfully.';
                        break;
                }
                
                logActivity($vendor_id, 'bulk_product_action', "Action: $action, Products: " . implode(',', $selected_products));
                
            } catch (Exception $e) {
                $error_message = 'Error performing bulk action: ' . $e->getMessage();
            }
        }
    }
}

// Get filters
$status_filter = $_GET['status'] ?? '';
$search_query = $_GET['search'] ?? '';
$sort_by = $_GET['sort'] ?? 'newest';
$page = max(1, intval($_GET['page'] ?? 1));

// Build WHERE clause
$where_conditions = ["p.vendor_id = ?"];
$params = [$vendor_id];

if ($status_filter) {
    $where_conditions[] = "p.status = ?";
    $params[] = $status_filter;
}

if ($search_query) {
    $where_conditions[] = "(p.name LIKE ? OR p.sku LIKE ? OR p.description LIKE ?)";
    $search_term = "%$search_query%";
    $params[] = $search_term;
    $params[] = $search_term;
    $params[] = $search_term;
}

$where_clause = implode(' AND ', $where_conditions);

// Build ORDER BY clause
$order_by = "p.created_at DESC";
switch ($sort_by) {
    case 'name':
        $order_by = "p.name ASC";
        break;
    case 'price_low':
        $order_by = "p.price ASC";
        break;
    case 'price_high':
        $order_by = "p.price DESC";
        break;
    case 'stock_low':
        $order_by = "p.stock_quantity ASC";
        break;
    case 'stock_high':
        $order_by = "p.stock_quantity DESC";
        break;
}

// Get total count for pagination
$count_sql = "SELECT COUNT(*) as total FROM products p WHERE $where_clause";
$total_products = $database->fetch($count_sql, $params)['total'];
$pagination = getPagination($total_products, PRODUCTS_PER_PAGE, $page);

// Get products
$products_sql = "
    SELECT p.*, pi.image_url, c.name as category_name,
           AVG(pr.rating) as avg_rating, COUNT(pr.id) as review_count
    FROM products p
    LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN product_reviews pr ON p.id = pr.product_id AND pr.status = 'approved'
    WHERE $where_clause
    GROUP BY p.id
    ORDER BY $order_by
    LIMIT {$pagination['records_per_page']} OFFSET {$pagination['offset']}
";

$products = $database->fetchAll($products_sql, $params);

// Get summary statistics
$stats_sql = "
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) as active,
        SUM(CASE WHEN status = 'inactive' THEN 1 ELSE 0 END) as inactive,
        SUM(CASE WHEN stock_quantity <= min_stock_level THEN 1 ELSE 0 END) as low_stock
    FROM products 
    WHERE vendor_id = ?
";

$stats = $database->fetch($stats_sql, [$vendor_id]);

require_once '../../includes/header.php';
?>

<div class="container" style="margin: 2rem auto;">
    <!-- Header -->
    <div class="row align-items-center mb-3">
        <div class="col-8">
            <h1>Manage Products</h1>
            <p class="text-muted">Manage your product inventory and listings</p>
        </div>
        <div class="col-4 text-right">
            <a href="add.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Product
            </a>
        </div>
    </div>

    <!-- Success/Error Messages -->
    <?php if ($success_message): ?>
        <div class="alert alert-success">
            <?php echo htmlspecialchars($success_message); ?>
        </div>
    <?php endif; ?>
    
    <?php if ($error_message): ?>
        <div class="alert alert-error">
            <?php echo htmlspecialchars($error_message); ?>
        </div>
    <?php endif; ?>

    <!-- Statistics Cards -->
    <div class="row mb-3">
        <div class="col-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 style="color: var(--primary-green);"><?php echo $stats['total']; ?></h3>
                    <p style="margin-bottom: 0;">Total Products</p>
                </div>
            </div>
        </div>
        <div class="col-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 style="color: var(--secondary-green);"><?php echo $stats['active']; ?></h3>
                    <p style="margin-bottom: 0;">Active Products</p>
                </div>
            </div>
        </div>
        <div class="col-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 style="color: var(--dark-gray);"><?php echo $stats['inactive']; ?></h3>
                    <p style="margin-bottom: 0;">Inactive Products</p>
                </div>
            </div>
        </div>
        <div class="col-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 style="color: #F57C00;"><?php echo $stats['low_stock']; ?></h3>
                    <p style="margin-bottom: 0;">Low Stock</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters and Search -->
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="">
                <div class="row align-items-end">
                    <div class="col-4">
                        <label class="form-label">Search Products</label>
                        <input type="text" name="search" class="form-control" 
                               placeholder="Search by name, SKU, or description..." 
                               value="<?php echo htmlspecialchars($search_query); ?>">
                    </div>
                    <div class="col-2">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control form-select">
                            <option value="">All Status</option>
                            <option value="active" <?php echo $status_filter === 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo $status_filter === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                            <option value="out_of_stock" <?php echo $status_filter === 'out_of_stock' ? 'selected' : ''; ?>>Out of Stock</option>
                        </select>
                    </div>
                    <div class="col-2">
                        <label class="form-label">Sort By</label>
                        <select name="sort" class="form-control form-select">
                            <option value="newest" <?php echo $sort_by === 'newest' ? 'selected' : ''; ?>>Newest First</option>
                            <option value="name" <?php echo $sort_by === 'name' ? 'selected' : ''; ?>>Name A-Z</option>
                            <option value="price_low" <?php echo $sort_by === 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                            <option value="price_high" <?php echo $sort_by === 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                            <option value="stock_low" <?php echo $sort_by === 'stock_low' ? 'selected' : ''; ?>>Stock: Low to High</option>
                            <option value="stock_high" <?php echo $sort_by === 'stock_high' ? 'selected' : ''; ?>>Stock: High to Low</option>
                        </select>
                    </div>
                    <div class="col-2">
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Filter</button>
                    </div>
                    <div class="col-2">
                        <a href="index.php" class="btn btn-outline" style="width: 100%;">Clear</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Products Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 style="margin-bottom: 0;">Products (<?php echo $total_products; ?> found)</h5>
            
            <!-- Bulk Actions -->
            <form method="POST" style="display: flex; align-items: center; gap: 1rem;">
                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                <select name="bulk_action" class="form-control form-select" style="width: auto;">
                    <option value="">Bulk Actions</option>
                    <option value="activate">Activate Selected</option>
                    <option value="deactivate">Deactivate Selected</option>
                    <option value="delete">Delete Selected</option>
                </select>
                <button type="submit" class="btn btn-outline btn-sm" onclick="return confirmBulkAction()">Apply</button>
            </form>
        </div>
        
        <div class="card-body">
            <?php if (empty($products)): ?>
                <div class="text-center" style="padding: 3rem;">
                    <i class="fas fa-box-open" style="font-size: 4rem; color: var(--medium-gray); margin-bottom: 1rem;"></i>
                    <h4>No products found</h4>
                    <p class="text-muted">Start by adding your first product to your store.</p>
                    <a href="add.php" class="btn btn-primary">Add Your First Product</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="border-bottom: 2px solid var(--light-gray);">
                                <th style="padding: 0.75rem; text-align: left;">
                                    <input type="checkbox" id="select-all" onchange="toggleAllProducts()">
                                </th>
                                <th style="padding: 0.75rem; text-align: left;">Product</th>
                                <th style="padding: 0.75rem; text-align: left;">SKU</th>
                                <th style="padding: 0.75rem; text-align: left;">Category</th>
                                <th style="padding: 0.75rem; text-align: left;">Price</th>
                                <th style="padding: 0.75rem; text-align: left;">Stock</th>
                                <th style="padding: 0.75rem; text-align: left;">Status</th>
                                <th style="padding: 0.75rem; text-align: left;">Rating</th>
                                <th style="padding: 0.75rem; text-align: left;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $product): ?>
                                <tr style="border-bottom: 1px solid var(--light-gray);">
                                    <td style="padding: 0.75rem;">
                                        <input type="checkbox" name="selected_products[]" value="<?php echo $product['id']; ?>" class="product-checkbox">
                                    </td>
                                    <td style="padding: 0.75rem;">
                                        <div style="display: flex; align-items: center; gap: 1rem;">
                                            <img src="<?php echo $product['image_url'] ? '../../' . $product['image_url'] : '../../assets/images/product-placeholder.png'; ?>" 
                                                 alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                                 style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                                            <div>
                                                <strong><?php echo htmlspecialchars($product['name']); ?></strong>
                                                <br>
                                                <small class="text-muted"><?php echo htmlspecialchars(substr($product['short_description'], 0, 50)); ?>...</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="padding: 0.75rem;">
                                        <code><?php echo htmlspecialchars($product['sku']); ?></code>
                                    </td>
                                    <td style="padding: 0.75rem;">
                                        <?php echo htmlspecialchars($product['category_name']); ?>
                                    </td>
                                    <td style="padding: 0.75rem; font-weight: 600;">
                                        <?php echo formatCurrency($product['price']); ?>
                                        <?php if ($product['compare_price'] > $product['price']): ?>
                                            <br><small class="text-muted" style="text-decoration: line-through;"><?php echo formatCurrency($product['compare_price']); ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td style="padding: 0.75rem;">
                                        <span style="color: <?php echo $product['stock_quantity'] <= $product['min_stock_level'] ? '#F57C00' : 'inherit'; ?>">
                                            <?php echo $product['stock_quantity']; ?>
                                        </span>
                                        <?php if ($product['stock_quantity'] <= $product['min_stock_level']): ?>
                                            <br><small style="color: #F57C00;">Low Stock</small>
                                        <?php endif; ?>
                                    </td>
                                    <td style="padding: 0.75rem;">
                                        <span class="badge" style="background: <?php 
                                            echo $product['status'] === 'active' ? '#4CAF50' : 
                                                ($product['status'] === 'inactive' ? '#9E9E9E' : '#F44336'); 
                                        ?>; color: white; padding: 0.25rem 0.5rem; border-radius: 12px; font-size: 0.8rem;">
                                            <?php echo ucfirst($product['status']); ?>
                                        </span>
                                        <?php if ($product['featured']): ?>
                                            <br><small style="color: var(--primary-green);">Featured</small>
                                        <?php endif; ?>
                                    </td>
                                    <td style="padding: 0.75rem;">
                                        <?php if ($product['review_count'] > 0): ?>
                                            <div class="stars" style="color: #FFD700; font-size: 0.9rem;">
                                                <?php 
                                                $rating = round($product['avg_rating']);
                                                for ($i = 1; $i <= 5; $i++) {
                                                    echo $i <= $rating ? '★' : '☆';
                                                }
                                                ?>
                                            </div>
                                            <small class="text-muted">(<?php echo $product['review_count']; ?>)</small>
                                        <?php else: ?>
                                            <small class="text-muted">No reviews</small>
                                        <?php endif; ?>
                                    </td>
                                    <td style="padding: 0.75rem;">
                                        <div style="display: flex; gap: 0.5rem;">
                                            <a href="../../product.php?id=<?php echo $product['id']; ?>" 
                                               class="btn btn-outline btn-sm" title="View Product" target="_blank">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="edit.php?id=<?php echo $product['id']; ?>" 
                                               class="btn btn-outline btn-sm" title="Edit Product">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button onclick="deleteProduct(<?php echo $product['id']; ?>)" 
                                                    class="btn btn-outline btn-sm" title="Delete Product" 
                                                    style="color: #F44336; border-color: #F44336;">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if ($pagination['total_pages'] > 1): ?>
                    <div class="text-center mt-3">
                        <?php
                        $base_url = 'index.php?' . http_build_query(array_merge($_GET, ['page' => '']));
                        echo renderPagination($pagination, rtrim($base_url, '='));
                        ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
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
    .col-2, .col-3, .col-4 {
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
function toggleAllProducts() {
    const selectAll = document.getElementById('select-all');
    const checkboxes = document.querySelectorAll('.product-checkbox');
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAll.checked;
    });
}

function confirmBulkAction() {
    const selected = document.querySelectorAll('.product-checkbox:checked');
    const action = document.querySelector('select[name="bulk_action"]').value;
    
    if (selected.length === 0) {
        alert('Please select at least one product.');
        return false;
    }
    
    if (!action) {
        alert('Please select an action.');
        return false;
    }
    
    const actionText = action === 'delete' ? 'delete' : action;
    return confirm(`Are you sure you want to ${actionText} ${selected.length} selected product(s)?`);
}

function deleteProduct(productId) {
    if (confirm('Are you sure you want to delete this product? This action cannot be undone.')) {
        // Create a form and submit it
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
            <input type="hidden" name="bulk_action" value="delete">
            <input type="hidden" name="selected_products[]" value="${productId}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

<?php require_once '../../includes/footer.php'; ?>

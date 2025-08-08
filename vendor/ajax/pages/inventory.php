<?php
/**
 * Vendor Inventory Management Page
 */

$vendor_id = $_SESSION['user_id'];

// Get inventory data with images
$inventory_items = $database->fetchAll(
    "SELECT p.*, c.name as category_name,
            COALESCE(SUM(oi.quantity), 0) as total_sold,
            CASE
                WHEN p.stock_quantity = 0 THEN 'out_of_stock'
                WHEN p.stock_quantity <= 5 THEN 'low_stock'
                WHEN p.stock_quantity <= 20 THEN 'medium_stock'
                ELSE 'good_stock'
            END as stock_status,
            pi.image_url as primary_image
     FROM products p
     LEFT JOIN categories c ON p.category_id = c.id
     LEFT JOIN order_items oi ON p.id = oi.product_id AND oi.vendor_id = p.vendor_id
     LEFT JOIN orders o ON oi.order_id = o.id AND o.payment_status = 'paid'
     LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
     WHERE p.vendor_id = ? AND p.status != 'deleted'
     GROUP BY p.id
     ORDER BY p.stock_quantity ASC, p.name ASC",
    [$vendor_id]
);

// Get inventory statistics
$inventory_stats = [
    'total_products' => $database->fetch("SELECT COUNT(*) as count FROM products WHERE vendor_id = ? AND status != 'deleted'", [$vendor_id])['count'],
    'out_of_stock' => $database->fetch("SELECT COUNT(*) as count FROM products WHERE vendor_id = ? AND status != 'deleted' AND stock_quantity = 0", [$vendor_id])['count'],
    'low_stock' => $database->fetch("SELECT COUNT(*) as count FROM products WHERE vendor_id = ? AND status != 'deleted' AND stock_quantity > 0 AND stock_quantity <= 5", [$vendor_id])['count'],
    'total_value' => $database->fetch("SELECT COALESCE(SUM(price * stock_quantity), 0) as total FROM products WHERE vendor_id = ? AND status != 'deleted'", [$vendor_id])['total']
];
?>

<style>
    .inventory-header {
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

    .inventory-table {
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

    .product-info {
        display: flex;
        align-items: center;
        gap: 1rem;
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

    .product-details h5 {
        margin: 0 0 0.25rem 0;
        color: #1e293b;
        font-weight: 600;
    }

    .product-details small {
        color: #64748b;
    }

    .stock-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .stock-out_of_stock {
        background: #fee2e2;
        color: #991b1b;
    }

    .stock-low_stock {
        background: #fef3c7;
        color: #92400e;
    }

    .stock-medium_stock {
        background: #dbeafe;
        color: #1e40af;
    }

    .stock-good_stock {
        background: #d1fae5;
        color: #065f46;
    }

    .stock-input {
        width: 80px;
        padding: 0.25rem 0.5rem;
        border: 1px solid #d1d5db;
        border-radius: 4px;
        text-align: center;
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
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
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

    .no-products {
        text-align: center;
        padding: 3rem;
        color: #94a3b8;
    }

    .bulk-actions {
        background: #f8fafc;
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        gap: 1rem;
        align-items: center;
    }

    @media (max-width: 768px) {
        .inventory-header {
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
    }
</style>

<div class="inventory-header">
    <h2 style="font-size: 1.875rem; font-weight: 700; color: #1e293b; margin: 0;">
        <i class="fas fa-warehouse" style="color: #8b5cf6; margin-right: 0.5rem;"></i>
        Inventory Management
    </h2>
    <button onclick="loadPage('add-product')" class="btn btn-primary">
        <i class="fas fa-plus"></i>
        Add Product
    </button>
</div>

<!-- Inventory Statistics -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-number"><?php echo number_format($inventory_stats['total_products']); ?></div>
        <div class="stat-label">Total Products</div>
    </div>
    <div class="stat-card">
        <div class="stat-number" style="color: #ef4444;"><?php echo number_format($inventory_stats['out_of_stock']); ?></div>
        <div class="stat-label">Out of Stock</div>
    </div>
    <div class="stat-card">
        <div class="stat-number" style="color: #f59e0b;"><?php echo number_format($inventory_stats['low_stock']); ?></div>
        <div class="stat-label">Low Stock</div>
    </div>
    <div class="stat-card">
        <div class="stat-number" style="color: #10b981;"><?php echo formatCurrency($inventory_stats['total_value']); ?></div>
        <div class="stat-label">Inventory Value</div>
    </div>
</div>

<!-- Inventory Table -->
<div class="inventory-table">
    <div class="table-header">
        <span><i class="fas fa-boxes"></i> Product Inventory</span>
        <div style="display: flex; gap: 1rem;">
            <button onclick="exportInventory()" class="btn btn-secondary btn-sm">
                <i class="fas fa-download"></i> Export
            </button>
            <button onclick="bulkUpdateStock()" class="btn btn-primary btn-sm">
                <i class="fas fa-edit"></i> Bulk Update
            </button>
        </div>
    </div>

    <?php if (empty($inventory_items)): ?>
        <div class="no-products">
            <i class="fas fa-warehouse" style="font-size: 3rem; margin-bottom: 1rem;"></i>
            <h3>No Products in Inventory</h3>
            <p>Start by adding your first product to manage inventory.</p>
            <button onclick="loadPage('add-product')" class="btn btn-primary" style="margin-top: 1rem;">
                <i class="fas fa-plus"></i> Add Product
            </button>
        </div>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Current Stock</th>
                    <th>Status</th>
                    <th>Total Sold</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($inventory_items as $item): ?>
                    <tr>
                        <td>
                            <div class="product-info">
                                <div class="product-image">
                                    <?php if (!empty($item['primary_image'])): ?>
                                        <img src="<?php echo htmlspecialchars($item['primary_image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                                    <?php elseif (!empty($item['image_url'])): ?>
                                        <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                                    <?php else: ?>
                                        <i class="fas fa-image"></i>
                                    <?php endif; ?>
                                </div>
                                <div class="product-details">
                                    <h5><?php echo htmlspecialchars($item['name']); ?></h5>
                                    <small>SKU: <?php echo htmlspecialchars($item['sku'] ?: 'N/A'); ?></small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span style="color: #64748b;">
                                <?php echo htmlspecialchars($item['category_name'] ?: 'Uncategorized'); ?>
                            </span>
                        </td>
                        <td>
                            <strong><?php echo formatCurrency($item['price']); ?></strong>
                        </td>
                        <td>
                            <input type="number"
                                   class="stock-input"
                                   value="<?php echo $item['stock_quantity']; ?>"
                                   min="0"
                                   onchange="updateStock(<?php echo $item['id']; ?>, this.value)"
                                   id="stock-<?php echo $item['id']; ?>">
                        </td>
                        <td>
                            <span class="stock-badge stock-<?php echo $item['stock_status']; ?>">
                                <?php
                                switch($item['stock_status']) {
                                    case 'out_of_stock': echo 'Out of Stock'; break;
                                    case 'low_stock': echo 'Low Stock'; break;
                                    case 'medium_stock': echo 'Medium Stock'; break;
                                    case 'good_stock': echo 'Good Stock'; break;
                                }
                                ?>
                            </span>
                        </td>
                        <td>
                            <span style="font-weight: 600;"><?php echo number_format($item['total_sold']); ?></span>
                        </td>
                        <td>
                            <div style="display: flex; gap: 0.5rem;">
                                <button onclick="quickRestock(<?php echo $item['id']; ?>)" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus"></i>
                                </button>
                                <button onclick="viewProduct(<?php echo $item['id']; ?>)" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<!-- Quick Restock Modal (Hidden by default) -->
<div id="restockModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 10000; align-items: center; justify-content: center;">
    <div style="background: white; border-radius: 12px; padding: 2rem; max-width: 400px; width: 90%;">
        <h3 style="margin-bottom: 1rem; color: #1e293b;">Quick Restock</h3>
        <div style="margin-bottom: 1rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Add to Stock:</label>
            <input type="number" id="restockAmount" min="1" value="10" style="width: 100%; padding: 0.5rem; border: 1px solid #d1d5db; border-radius: 6px;">
        </div>
        <div style="display: flex; gap: 1rem; justify-content: flex-end;">
            <button onclick="closeRestockModal()" class="btn btn-secondary">Cancel</button>
            <button onclick="confirmRestock()" class="btn btn-primary">Add Stock</button>
        </div>
    </div>
</div>

<script>
let currentRestockProductId = null;

function updateStock(productId, newStock) {
    if (newStock < 0) {
        showNotification('Stock cannot be negative', 'error');
        document.getElementById(`stock-${productId}`).value = 0;
        return;
    }

    fetch('ajax/product-actions.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=update_stock&product_id=${productId}&stock=${newStock}&csrf_token=<?php echo generateCSRFToken(); ?>`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Stock updated successfully!', 'success');
            // Reload inventory to update status badges
            setTimeout(() => loadPage('inventory'), 1000);
        } else {
            showNotification(data.message || 'Error updating stock', 'error');
        }
    })
    .catch(error => {
        showNotification('Error updating stock', 'error');
    });
}

function quickRestock(productId) {
    currentRestockProductId = productId;
    document.getElementById('restockModal').style.display = 'flex';
    document.getElementById('restockAmount').focus();
}

function closeRestockModal() {
    document.getElementById('restockModal').style.display = 'none';
    currentRestockProductId = null;
}

function confirmRestock() {
    const amount = parseInt(document.getElementById('restockAmount').value);
    if (!amount || amount <= 0) {
        showNotification('Please enter a valid amount', 'error');
        return;
    }

    const currentStock = parseInt(document.getElementById(`stock-${currentRestockProductId}`).value);
    const newStock = currentStock + amount;

    updateStock(currentRestockProductId, newStock);
    closeRestockModal();
}

function viewProduct(productId) {
    window.open(`../product.php?id=${productId}`, '_blank');
}

function exportInventory() {
    showNotification('Export feature coming soon!', 'info');
}

function bulkUpdateStock() {
    showNotification('Bulk update feature coming soon!', 'info');
}

// Close modal when clicking outside
document.getElementById('restockModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeRestockModal();
    }
});
</script>

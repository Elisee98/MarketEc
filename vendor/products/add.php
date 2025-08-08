<?php
/**
 * MarketHub Add Product
 * Vendor Product Management
 */

require_once '../../config/config.php';

$page_title = 'Add Product';

// Require vendor login
requireRole('vendor');

$vendor_id = $_SESSION['user_id'];
$error_message = '';
$success_message = '';

// Check if vendor store is approved
$store_query = "SELECT status FROM vendor_stores WHERE vendor_id = ?";
$store = $database->fetch($store_query, [$vendor_id]);

if (!$store || $store['status'] !== 'approved') {
    $warning_message = 'Your store is not yet approved. You can add products, but they will not be visible to customers until your store is approved.';
}

// Get categories
$categories_query = "SELECT * FROM categories WHERE status = 'active' ORDER BY name";
$categories = $database->fetchAll($categories_query);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error_message = 'Invalid security token. Please try again.';
    } else {
        $name = sanitizeInput($_POST['name'] ?? '');
        $description = sanitizeInput($_POST['description'] ?? '');
        $short_description = sanitizeInput($_POST['short_description'] ?? '');
        $category_id = intval($_POST['category_id'] ?? 0);
        $sku = sanitizeInput($_POST['sku'] ?? '');
        $price = floatval($_POST['price'] ?? 0);
        $compare_price = floatval($_POST['compare_price'] ?? 0);
        $cost_price = floatval($_POST['cost_price'] ?? 0);
        $stock_quantity = intval($_POST['stock_quantity'] ?? 0);
        $min_stock_level = intval($_POST['min_stock_level'] ?? 5);
        $weight = floatval($_POST['weight'] ?? 0);
        $dimensions = sanitizeInput($_POST['dimensions'] ?? '');
        $status = sanitizeInput($_POST['status'] ?? 'active');
        $featured = isset($_POST['featured']) ? 1 : 0;
        $meta_title = sanitizeInput($_POST['meta_title'] ?? '');
        $meta_description = sanitizeInput($_POST['meta_description'] ?? '');
        
        try {
            // Validate product data
            $product_data = [
                'name' => $name,
                'description' => $description,
                'price' => $price,
                'category_id' => $category_id,
                'sku' => $sku,
                'stock_quantity' => $stock_quantity
            ];
            
            $validation_errors = validateProductData($product_data);
            
            // Check if SKU already exists
            $sku_check = $database->fetch("SELECT id FROM products WHERE sku = ? AND vendor_id != ?", [$sku, $vendor_id]);
            if ($sku_check) {
                $validation_errors['sku'] = 'SKU already exists';
            }
            
            if (!empty($validation_errors)) {
                $error_message = 'Please fix the following errors: ' . implode(', ', $validation_errors);
            } else {
                // Generate slug
                $slug = generateSlug($name);
                $slug_check = $database->fetch("SELECT id FROM products WHERE slug = ?", [$slug]);
                if ($slug_check) {
                    $slug .= '-' . time();
                }
                
                // Start transaction
                $database->beginTransaction();
                
                try {
                    // Insert product
                    $product_sql = "INSERT INTO products 
                                    (vendor_id, category_id, name, slug, description, short_description, 
                                     sku, price, compare_price, cost_price, stock_quantity, min_stock_level, 
                                     weight, dimensions, status, featured, meta_title, meta_description, created_at) 
                                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
                    
                    $product_params = [
                        $vendor_id, $category_id, $name, $slug, $description, $short_description,
                        $sku, $price, $compare_price, $cost_price, $stock_quantity, $min_stock_level,
                        $weight, $dimensions, $status, $featured, $meta_title, $meta_description
                    ];
                    
                    $product_id = $database->insert($product_sql, $product_params);
                    
                    // Handle image uploads
                    if (isset($_FILES['images']) && !empty($_FILES['images']['name'][0])) {
                        $upload_dir = '../../uploads/products';
                        if (!is_dir($upload_dir)) {
                            mkdir($upload_dir, 0755, true);
                        }
                        
                        $image_count = count($_FILES['images']['name']);
                        for ($i = 0; $i < $image_count; $i++) {
                            if ($_FILES['images']['error'][$i] === UPLOAD_ERR_OK) {
                                $file = [
                                    'name' => $_FILES['images']['name'][$i],
                                    'type' => $_FILES['images']['type'][$i],
                                    'tmp_name' => $_FILES['images']['tmp_name'][$i],
                                    'error' => $_FILES['images']['error'][$i],
                                    'size' => $_FILES['images']['size'][$i]
                                ];
                                
                                $image_errors = validateImage($file);
                                if (empty($image_errors)) {
                                    $filename = uploadFile($file, $upload_dir, ALLOWED_IMAGE_TYPES);
                                    $image_url = 'uploads/products/' . $filename;
                                    
                                    // Insert image record
                                    $image_sql = "INSERT INTO product_images 
                                                  (product_id, image_url, is_primary, sort_order, created_at) 
                                                  VALUES (?, ?, ?, ?, NOW())";
                                    $is_primary = ($i === 0) ? 1 : 0;
                                    $database->execute($image_sql, [$product_id, $image_url, $is_primary, $i]);
                                }
                            }
                        }
                    }
                    
                    // Handle product attributes
                    if (isset($_POST['attributes']) && is_array($_POST['attributes'])) {
                        foreach ($_POST['attributes'] as $attr) {
                            if (!empty($attr['name']) && !empty($attr['value'])) {
                                $attr_sql = "INSERT INTO product_attributes 
                                             (product_id, attribute_name, attribute_value, created_at) 
                                             VALUES (?, ?, ?, NOW())";
                                $database->execute($attr_sql, [$product_id, $attr['name'], $attr['value']]);
                            }
                        }
                    }
                    
                    // Commit transaction
                    $database->commit();
                    
                    // Log activity
                    logActivity($vendor_id, 'product_added', "Product: $name (ID: $product_id)");
                    
                    $success_message = 'Product added successfully!';
                    
                    // Redirect to product list
                    header("Location: index.php?success=1");
                    exit();
                    
                } catch (Exception $e) {
                    $database->rollback();
                    throw $e;
                }
            }
            
        } catch (Exception $e) {
            $error_message = $e->getMessage();
        }
    }
}

require_once '../../includes/header.php';
?>

<div class="container" style="max-width: 900px; margin: 2rem auto; padding: 2rem;">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1>Add New Product</h1>
            <p class="text-muted">Add a new product to your store inventory</p>
        </div>
        <a href="index.php" class="btn btn-outline">
            <i class="fas fa-arrow-left"></i> Back to Products
        </a>
    </div>

    <!-- Store Status Warning -->
    <?php if (isset($warning_message)): ?>
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle"></i> <?php echo $warning_message; ?>
        </div>
    <?php endif; ?>

    <!-- Form -->
    <div class="card">
        <div class="card-body">
            <?php if ($error_message): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success_message): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($success_message); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                
                <!-- Basic Information -->
                <h4 style="color: var(--primary-green); margin-bottom: 1rem; border-bottom: 2px solid var(--light-gray); padding-bottom: 0.5rem;">
                    <i class="fas fa-info-circle"></i> Basic Information
                </h4>
                
                <div class="form-group">
                    <label for="name" class="form-label">Product Name *</label>
                    <input type="text" id="name" name="name" class="form-control" 
                           value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="short_description" class="form-label">Short Description *</label>
                    <textarea id="short_description" name="short_description" class="form-control" 
                              rows="2" maxlength="500" required><?php echo htmlspecialchars($_POST['short_description'] ?? ''); ?></textarea>
                    <small class="text-muted">Brief description for product listings (max 500 characters)</small>
                </div>
                
                <div class="form-group">
                    <label for="description" class="form-label">Full Description *</label>
                    <textarea id="description" name="description" class="form-control" 
                              rows="6" required><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                </div>
                
                <div class="row">
                    <div class="col-6">
                        <div class="form-group">
                            <label for="category_id" class="form-label">Category *</label>
                            <select id="category_id" name="category_id" class="form-control form-select" required>
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category['id']; ?>" 
                                            <?php echo (isset($_POST['category_id']) && $_POST['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($category['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label for="sku" class="form-label">SKU (Stock Keeping Unit) *</label>
                            <input type="text" id="sku" name="sku" class="form-control" 
                                   value="<?php echo htmlspecialchars($_POST['sku'] ?? ''); ?>" required>
                            <small class="text-muted">Unique identifier for this product</small>
                        </div>
                    </div>
                </div>
                
                <!-- Pricing -->
                <h4 style="color: var(--primary-green); margin: 2rem 0 1rem 0; border-bottom: 2px solid var(--light-gray); padding-bottom: 0.5rem;">
                    <i class="fas fa-money-bill-wave"></i> Pricing
                </h4>
                
                <div class="row">
                    <div class="col-4">
                        <div class="form-group">
                            <label for="price" class="form-label">Selling Price (RWF) *</label>
                            <input type="number" id="price" name="price" class="form-control" 
                                   min="0" step="0.01" value="<?php echo htmlspecialchars($_POST['price'] ?? ''); ?>" required>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="form-group">
                            <label for="compare_price" class="form-label">Compare Price (RWF)</label>
                            <input type="number" id="compare_price" name="compare_price" class="form-control" 
                                   min="0" step="0.01" value="<?php echo htmlspecialchars($_POST['compare_price'] ?? ''); ?>">
                            <small class="text-muted">Original price for discount display</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="form-group">
                            <label for="cost_price" class="form-label">Cost Price (RWF)</label>
                            <input type="number" id="cost_price" name="cost_price" class="form-control" 
                                   min="0" step="0.01" value="<?php echo htmlspecialchars($_POST['cost_price'] ?? ''); ?>">
                            <small class="text-muted">Your cost (for profit calculation)</small>
                        </div>
                    </div>
                </div>
                
                <!-- Inventory -->
                <h4 style="color: var(--primary-green); margin: 2rem 0 1rem 0; border-bottom: 2px solid var(--light-gray); padding-bottom: 0.5rem;">
                    <i class="fas fa-boxes"></i> Inventory
                </h4>
                
                <div class="row">
                    <div class="col-6">
                        <div class="form-group">
                            <label for="stock_quantity" class="form-label">Stock Quantity *</label>
                            <input type="number" id="stock_quantity" name="stock_quantity" class="form-control" 
                                   min="0" value="<?php echo htmlspecialchars($_POST['stock_quantity'] ?? '0'); ?>" required>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label for="min_stock_level" class="form-label">Minimum Stock Level</label>
                            <input type="number" id="min_stock_level" name="min_stock_level" class="form-control" 
                                   min="0" value="<?php echo htmlspecialchars($_POST['min_stock_level'] ?? '5'); ?>">
                            <small class="text-muted">Alert when stock falls below this level</small>
                        </div>
                    </div>
                </div>
                
                <!-- Shipping -->
                <h4 style="color: var(--primary-green); margin: 2rem 0 1rem 0; border-bottom: 2px solid var(--light-gray); padding-bottom: 0.5rem;">
                    <i class="fas fa-shipping-fast"></i> Shipping Information
                </h4>
                
                <div class="row">
                    <div class="col-6">
                        <div class="form-group">
                            <label for="weight" class="form-label">Weight (kg)</label>
                            <input type="number" id="weight" name="weight" class="form-control" 
                                   min="0" step="0.01" value="<?php echo htmlspecialchars($_POST['weight'] ?? ''); ?>">
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label for="dimensions" class="form-label">Dimensions (L x W x H cm)</label>
                            <input type="text" id="dimensions" name="dimensions" class="form-control" 
                                   placeholder="e.g., 20 x 15 x 10" value="<?php echo htmlspecialchars($_POST['dimensions'] ?? ''); ?>">
                        </div>
                    </div>
                </div>
                
                <!-- Product Images -->
                <h4 style="color: var(--primary-green); margin: 2rem 0 1rem 0; border-bottom: 2px solid var(--light-gray); padding-bottom: 0.5rem;">
                    <i class="fas fa-images"></i> Product Images
                </h4>
                
                <div class="form-group">
                    <label for="images" class="form-label">Product Images</label>
                    <input type="file" id="images" name="images[]" class="form-control" 
                           multiple accept="image/*">
                    <small class="text-muted">Upload multiple images. First image will be the main product image.</small>
                </div>
                
                <!-- Product Attributes -->
                <h4 style="color: var(--primary-green); margin: 2rem 0 1rem 0; border-bottom: 2px solid var(--light-gray); padding-bottom: 0.5rem;">
                    <i class="fas fa-tags"></i> Product Attributes
                </h4>
                
                <div id="attributes-container">
                    <div class="row attribute-row">
                        <div class="col-5">
                            <input type="text" name="attributes[0][name]" class="form-control" placeholder="Attribute name (e.g., Color, Size)">
                        </div>
                        <div class="col-5">
                            <input type="text" name="attributes[0][value]" class="form-control" placeholder="Attribute value (e.g., Red, Large)">
                        </div>
                        <div class="col-2">
                            <button type="button" class="btn btn-outline" onclick="addAttribute()">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- SEO & Settings -->
                <h4 style="color: var(--primary-green); margin: 2rem 0 1rem 0; border-bottom: 2px solid var(--light-gray); padding-bottom: 0.5rem;">
                    <i class="fas fa-cog"></i> Settings & SEO
                </h4>
                
                <div class="row">
                    <div class="col-6">
                        <div class="form-group">
                            <label for="status" class="form-label">Product Status</label>
                            <select id="status" name="status" class="form-control form-select">
                                <option value="active" selected>Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label style="display: flex; align-items: center; cursor: pointer; margin-top: 2rem;">
                                <input type="checkbox" name="featured" style="margin-right: 0.5rem;">
                                Featured Product
                            </label>
                            <small class="text-muted">Featured products appear prominently on the homepage</small>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="meta_title" class="form-label">SEO Title</label>
                    <input type="text" id="meta_title" name="meta_title" class="form-control" 
                           maxlength="200" value="<?php echo htmlspecialchars($_POST['meta_title'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="meta_description" class="form-label">SEO Description</label>
                    <textarea id="meta_description" name="meta_description" class="form-control" 
                              rows="3" maxlength="300"><?php echo htmlspecialchars($_POST['meta_description'] ?? ''); ?></textarea>
                </div>
                
                <!-- Submit Buttons -->
                <div style="margin-top: 2rem; padding-top: 2rem; border-top: 2px solid var(--light-gray);">
                    <div class="d-flex justify-content-between">
                        <a href="index.php" class="btn btn-outline">Cancel</a>
                        <div style="display: flex; gap: 1rem;">
                            <button type="submit" name="save_draft" class="btn btn-outline">Save as Draft</button>
                            <button type="submit" class="btn btn-primary">Add Product</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.attribute-row {
    margin-bottom: 1rem;
}

.form-control:focus {
    border-color: var(--primary-green);
    box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.1);
}

@media (max-width: 768px) {
    .col-4, .col-5, .col-6 {
        flex: 0 0 100%;
        margin-bottom: 1rem;
    }
    
    .d-flex {
        flex-direction: column;
        gap: 1rem;
    }
}
</style>

<script>
let attributeCount = 1;

function addAttribute() {
    const container = document.getElementById('attributes-container');
    const newRow = document.createElement('div');
    newRow.className = 'row attribute-row';
    newRow.innerHTML = `
        <div class="col-5">
            <input type="text" name="attributes[${attributeCount}][name]" class="form-control" placeholder="Attribute name">
        </div>
        <div class="col-5">
            <input type="text" name="attributes[${attributeCount}][value]" class="form-control" placeholder="Attribute value">
        </div>
        <div class="col-2">
            <button type="button" class="btn btn-outline" onclick="removeAttribute(this)">
                <i class="fas fa-minus"></i>
            </button>
        </div>
    `;
    container.appendChild(newRow);
    attributeCount++;
}

function removeAttribute(button) {
    button.closest('.attribute-row').remove();
}

// Auto-generate SKU from product name
document.getElementById('name').addEventListener('input', function() {
    const name = this.value;
    const sku = name.toUpperCase().replace(/[^A-Z0-9]/g, '').substring(0, 10) + '-' + Date.now().toString().slice(-4);
    document.getElementById('sku').value = sku;
});

// Form validation
document.querySelector('form').addEventListener('submit', function(e) {
    const price = parseFloat(document.getElementById('price').value);
    const comparePrice = parseFloat(document.getElementById('compare_price').value);
    
    if (comparePrice && comparePrice <= price) {
        alert('Compare price should be higher than selling price');
        e.preventDefault();
        return false;
    }
});
</script>

<?php require_once '../../includes/footer.php'; ?>

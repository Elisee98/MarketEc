<?php
/**
 * Simple Add Product Page
 */

$vendor_id = $_SESSION['user_id'];

// Get categories for dropdown
$categories = $database->fetchAll("SELECT * FROM categories WHERE status = 'active' ORDER BY name");
?>

<style>
    .add-product-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 20px;
    }

    .page-header {
        background: white;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .form-container {
        background: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #374151;
    }

    .form-label.required::after {
        content: ' *';
        color: #ef4444;
    }

    .form-control {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.2s;
    }

    .form-control:focus {
        outline: none;
        border-color: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .form-group.full-width {
        grid-column: 1 / -1;
    }

    .image-upload {
        border: 2px dashed #cbd5e1;
        border-radius: 8px;
        padding: 40px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s;
        background: #f8fafc;
    }

    .image-upload:hover {
        border-color: #10b981;
        background: #f0fdf4;
    }

    .preview {
        display: flex;
        gap: 10px;
        margin: 15px 0;
        flex-wrap: wrap;
    }

    .preview img {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 8px;
        border: 2px solid #e2e8f0;
    }

    .btn {
        padding: 12px 24px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 500;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-primary {
        background: #10b981;
        color: white;
    }

    .btn-primary:hover {
        background: #059669;
    }

    .btn-secondary {
        background: #6b7280;
        color: white;
    }

    .btn-secondary:hover {
        background: #4b5563;
    }

    .form-help {
        font-size: 12px;
        color: #64748b;
        margin-top: 5px;
    }

    .message {
        padding: 15px;
        border-radius: 8px;
        margin: 15px 0;
    }

    .message.success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .message.error {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }

    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="add-product-container">
    <div class="page-header">
        <h1><i class="fas fa-plus"></i> Add New Product</h1>
        <p>Create a new product listing for your store</p>
    </div>

    <div class="form-container">
        <form id="addProductForm" enctype="multipart/form-data">
            <div class="form-grid">
                <div class="form-group full-width">
                    <label class="form-label required">Product Name</label>
                    <input type="text" name="name" class="form-control" required>
                    <div class="form-help">Enter a clear, descriptive product name</div>
                </div>

                <div class="form-group">
                    <label class="form-label required">Category</label>
                    <select name="category_id" class="form-control" required>
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category['id']; ?>">
                                <?php echo htmlspecialchars($category['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Brand</label>
                    <input type="text" name="brand" class="form-control">
                    <div class="form-help">e.g., Apple, Samsung, Nike</div>
                </div>

                <div class="form-group">
                    <label class="form-label required">Price (RWF)</label>
                    <input type="number" name="price" class="form-control" step="0.01" min="0" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Compare Price (RWF)</label>
                    <input type="number" name="compare_price" class="form-control" step="0.01" min="0">
                    <div class="form-help">Original price to show discounts</div>
                </div>

                <div class="form-group">
                    <label class="form-label required">Stock Quantity</label>
                    <input type="number" name="stock_quantity" class="form-control" min="0" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Weight (kg)</label>
                    <input type="number" name="weight" class="form-control" step="0.01" min="0">
                </div>

                <div class="form-group">
                    <label class="form-label">SKU</label>
                    <input type="text" name="sku" class="form-control" placeholder="Auto-generated if empty">
                    <div class="form-help">Unique product identifier</div>
                </div>

                <div class="form-group full-width">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4"></textarea>
                    <div class="form-help">Describe your product features and benefits</div>
                </div>

                <div class="form-group full-width">
                    <label class="form-label">Tags</label>
                    <input type="text" name="tags" class="form-control" placeholder="smartphone, electronics, apple">
                    <div class="form-help">Comma-separated keywords for search</div>
                </div>

                <div class="form-group full-width">
                    <label class="form-label">Product Images</label>
                    <div class="image-upload" onclick="document.getElementById('images').click()">
                        <i class="fas fa-cloud-upload-alt" style="font-size: 2rem; color: #10b981; margin-bottom: 10px;"></i>
                        <p>Click to upload images</p>
                        <div class="form-help">JPG, PNG, GIF, WebP • Max 5MB each</div>
                    </div>
                    <input type="file" id="images" name="images[]" multiple accept="image/*" style="display: none;">
                    <div id="preview" class="preview"></div>
                </div>
            </div>

            <div id="message"></div>

            <div style="display: flex; gap: 15px; justify-content: flex-end; margin-top: 30px;">
                <button type="button" class="btn btn-secondary" onclick="goBackToProducts()">
                    <i class="fas fa-times"></i> Cancel
                </button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add Product
                </button>
            </div>

            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
        </form>
    </div>
</div>

<script>
// Auto-generate SKU when name changes
setTimeout(() => {
    const nameField = document.querySelector('input[name="name"]');
    const skuField = document.querySelector('input[name="sku"]');

    if (nameField && skuField) {
        nameField.addEventListener('input', function() {
            if (!skuField.value && this.value) {
                const sku = this.value.toUpperCase()
                    .replace(/[^A-Z0-9]/g, '')
                    .substring(0, 8) + '-' + Date.now().toString().slice(-4);
                skuField.value = sku;
            }
        });
    }
}, 100);

// Form submission and image handling is now managed by the SPA system
console.log('✅ Add product page loaded - form will be initialized by SPA');
</script>

<?php
/**
 * Add Product Page Content
 */

$vendor_id = $_SESSION['user_id'];

// Get categories for dropdown
$categories = $database->fetchAll("SELECT * FROM categories WHERE status = 'active' ORDER BY name");

// Get vendor store info
$store = $database->fetch("SELECT * FROM vendor_stores WHERE vendor_id = ?", [$vendor_id]);
?>

<style>
    .add-product-container {
        max-width: 1000px;
        margin: 0 auto;
        padding: 0 1rem;
    }

    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 2rem;
        padding: 1.5rem 0;
        border-bottom: 2px solid #e2e8f0;
    }

    .header-left {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .back-btn {
        background: #6b7280;
        color: white;
        border: none;
        padding: 0.75rem 1.25rem;
        border-radius: 8px;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.2s;
    }

    .back-btn:hover {
        background: #4b5563;
        transform: translateY(-1px);
    }

    .page-title {
        font-size: 2rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }

    .page-subtitle {
        color: #64748b;
        margin: 0.25rem 0 0 0;
        font-size: 0.875rem;
    }

    .form-progress {
        display: flex;
        align-items: center;
        gap: 1rem;
        background: #f8fafc;
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 2rem;
    }

    .progress-step {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 6px;
        font-size: 0.875rem;
        font-weight: 500;
    }

    .progress-step.active {
        background: #10b981;
        color: white;
    }

    .progress-step.completed {
        background: #059669;
        color: white;
    }

    .progress-step.pending {
        background: #e2e8f0;
        color: #64748b;
    }

    .product-form {
        background: white;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .step-progress {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }

    .step-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.5rem;
        position: relative;
    }

    .step-number {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #e2e8f0;
        color: #64748b;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        transition: all 0.3s;
    }

    .step-item.active .step-number {
        background: #10b981;
        color: white;
    }

    .step-item.completed .step-number {
        background: #059669;
        color: white;
    }

    .step-label {
        font-size: 0.875rem;
        font-weight: 500;
        color: #64748b;
        transition: all 0.3s;
    }

    .step-item.active .step-label {
        color: #10b981;
    }

    .step-item.completed .step-label {
        color: #059669;
    }

    .step-connector {
        width: 80px;
        height: 2px;
        background: #e2e8f0;
        margin: 0 1rem;
    }

    .step-connector.completed {
        background: #10b981;
    }

    .form-step {
        display: none;
        padding: 2rem;
        animation: fadeIn 0.3s ease-in-out;
    }

    .form-step.active {
        display: block;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .form-section {
        margin-bottom: 2rem;
    }

    .section-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .section-title i {
        color: #10b981;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.5rem;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group.full-width {
        grid-column: 1 / -1;
    }

    .form-label {
        display: block;
        margin-bottom: 0.75rem;
        font-weight: 600;
        color: #374151;
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.025em;
    }

    .form-label.required::after {
        content: ' *';
        color: #ef4444;
        font-weight: 700;
    }

    .form-control {
        width: 100%;
        padding: 0.875rem 1rem;
        border: 2px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.875rem;
        transition: all 0.2s;
        background: #fafbfc;
    }

    .form-control:focus {
        outline: none;
        border-color: #10b981;
        box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
        background: white;
    }

    .form-control:hover:not(:focus) {
        border-color: #cbd5e1;
    }

    .form-help {
        font-size: 0.75rem;
        color: #64748b;
        margin-top: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }

    .form-help i {
        color: #94a3b8;
    }

    .form-control.error {
        border-color: #ef4444;
    }

    .error-message {
        color: #ef4444;
        font-size: 0.75rem;
        margin-top: 0.25rem;
    }

    .image-upload {
        border: 3px dashed #cbd5e1;
        border-radius: 12px;
        padding: 3rem 2rem;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        position: relative;
        overflow: hidden;
    }

    .image-upload::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg, transparent 30%, rgba(16, 185, 129, 0.05) 50%, transparent 70%);
        opacity: 0;
        transition: opacity 0.3s;
    }

    .image-upload:hover {
        border-color: #10b981;
        background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(16, 185, 129, 0.15);
    }

    .image-upload:hover::before {
        opacity: 1;
    }

    .image-upload.dragover {
        border-color: #10b981;
        background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%);
        transform: scale(1.02);
    }

    .upload-icon {
        font-size: 3rem;
        color: #10b981;
        margin-bottom: 1rem;
        display: block;
    }

    .upload-text {
        font-size: 1.125rem;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 0.5rem;
    }

    .upload-subtext {
        color: #64748b;
        font-size: 0.875rem;
        margin-bottom: 1rem;
    }

    .upload-specs {
        background: rgba(16, 185, 129, 0.1);
        color: #059669;
        padding: 0.75rem 1rem;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 500;
        display: inline-block;
    }

    .image-preview {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
        gap: 1.5rem;
        margin-top: 2rem;
        padding: 1.5rem;
        background: #f8fafc;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
    }

    .preview-item {
        position: relative;
        border-radius: 12px;
        overflow: hidden;
        border: 2px solid #e2e8f0;
        background: white;
        transition: all 0.2s;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .preview-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        border-color: #10b981;
    }

    .preview-image {
        width: 100%;
        height: 140px;
        object-fit: cover;
    }

    .preview-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(transparent, rgba(0, 0, 0, 0.7));
        color: white;
        padding: 0.75rem 0.5rem 0.5rem;
        font-size: 0.75rem;
        font-weight: 500;
    }

    .remove-image {
        position: absolute;
        top: 0.5rem;
        right: 0.5rem;
        background: #ef4444;
        color: white;
        border: none;
        border-radius: 50%;
        width: 28px;
        height: 28px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.875rem;
        transition: all 0.2s;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }

    .remove-image:hover {
        background: #dc2626;
        transform: scale(1.1);
    }

    .primary-badge {
        position: absolute;
        top: 0.5rem;
        left: 0.5rem;
        background: #10b981;
        color: white;
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        font-size: 0.625rem;
        font-weight: 600;
        text-transform: uppercase;
    }

    .form-actions {
        display: flex;
        gap: 1rem;
        justify-content: flex-end;
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 1px solid #e2e8f0;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.5rem;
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

    .btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        transform: none;
    }

    .step-navigation {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.5rem 2rem;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
    }

    .btn-step {
        padding: 0.75rem 1.5rem;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 500;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-next {
        background: #10b981;
        color: white;
    }

    .btn-next:hover {
        background: #059669;
        transform: translateY(-1px);
    }

    .btn-prev {
        background: #6b7280;
        color: white;
    }

    .btn-prev:hover {
        background: #4b5563;
    }

    .btn-submit {
        background: #3b82f6;
        color: white;
    }

    .btn-submit:hover {
        background: #2563eb;
    }

    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-actions {
            flex-direction: column;
        }

        .step-progress {
            padding: 1rem;
        }

        .step-connector {
            width: 40px;
        }

        .step-label {
            font-size: 0.75rem;
        }
    }
</style>

<div class="add-product-container">
    <div class="page-header">
        <div class="header-left">
            <button onclick="goBackToProducts()" class="back-btn">
                <i class="fas fa-arrow-left"></i>
                Back to Products
            </button>
            <div>
                <h1 class="page-title">
                    <i class="fas fa-plus" style="color: #10b981; margin-right: 0.5rem;"></i>
                    Add New Product
                </h1>
                <p class="page-subtitle">Create a new product listing for your store</p>
            </div>
        </div>
    </div>

    <!-- Form Progress -->
    <div class="form-progress">
        <div class="progress-step active" id="step-basic">
            <i class="fas fa-info-circle"></i>
            <span>Basic Info</span>
        </div>
        <div class="progress-step pending" id="step-pricing">
            <i class="fas fa-dollar-sign"></i>
            <span>Pricing</span>
        </div>
        <div class="progress-step pending" id="step-images">
            <i class="fas fa-images"></i>
            <span>Images</span>
        </div>
        <div class="progress-step pending" id="step-details">
            <i class="fas fa-cog"></i>
            <span>Details</span>
        </div>
    </div>

    <form id="addProductForm" class="product-form" enctype="multipart/form-data">
        <!-- Progress Indicator -->
        <div class="step-progress">
            <div class="step-item active" data-step="1">
                <div class="step-number">1</div>
                <div class="step-label">Basic Info</div>
            </div>
            <div class="step-connector"></div>
            <div class="step-item" data-step="2">
                <div class="step-number">2</div>
                <div class="step-label">Pricing</div>
            </div>
            <div class="step-connector"></div>
            <div class="step-item" data-step="3">
                <div class="step-number">3</div>
                <div class="step-label">Images</div>
            </div>
            <div class="step-connector"></div>
            <div class="step-item" data-step="4">
                <div class="step-number">4</div>
                <div class="step-label">Review</div>
            </div>
        </div>

        <!-- Step 1: Basic Information -->
        <div id="step-1" class="form-step active">
            <h3 class="section-title">
                <i class="fas fa-info-circle"></i>
                Basic Information
            </h3>

            <div class="form-grid">
                <div class="form-group full-width">
                    <label for="name" class="form-label required">Product Name</label>
                    <input type="text" id="name" name="name" class="form-control" placeholder="Enter product name" required>
                    <div class="form-help">
                        <i class="fas fa-info-circle"></i>
                        Use a clear, searchable name that customers will recognize
                    </div>
                    <div class="error-message" id="name-error"></div>
                </div>

                <div class="form-group">
                    <label for="category" class="form-label required">Category</label>
                    <select id="category" name="category_id" class="form-control" required>
                        <option value="">Select a category</option>
                        <?php if (empty($categories)): ?>
                            <option value="">No categories available</option>
                        <?php else: ?>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>">
                                    <?php echo htmlspecialchars($category['name']); ?>
                                    <?php if (!empty($category['description'])): ?>
                                        - <?php echo htmlspecialchars(substr($category['description'], 0, 40)); ?>...
                                    <?php endif; ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <div class="form-help">
                        <i class="fas fa-tag"></i>
                        Choose the most appropriate category for your product
                    </div>
                    <div class="error-message" id="category-error"></div>
                </div>

                <div class="form-group">
                    <label for="brand" class="form-label">Brand</label>
                    <input type="text" id="brand" name="brand" class="form-control" placeholder="e.g., Apple, Samsung, Nike">
                    <div class="form-help">
                        <i class="fas fa-copyright"></i>
                        Enter the manufacturer or brand name
                    </div>
                    <div class="error-message" id="brand-error"></div>
                </div>

                <div class="form-group full-width">
                    <label for="description" class="form-label required">Description</label>
                    <textarea id="description" name="description" class="form-control" rows="5" placeholder="Describe your product in detail..." required></textarea>
                    <div class="form-help">
                        <i class="fas fa-align-left"></i>
                        Write a compelling description that highlights key features and benefits
                    </div>
                    <div class="error-message" id="description-error"></div>
                </div>
            </div>

            <!-- Step Navigation -->
            <div class="step-navigation">
                <div></div> <!-- Empty div for spacing -->
                <button type="button" class="btn-step btn-next" id="step1-next">
                    Next: Pricing & Inventory
                    <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </div>

        <!-- Step 2: Pricing & Inventory -->
        <div id="step-2" class="form-step">
            <h3 class="section-title">
                <i class="fas fa-dollar-sign"></i>
                Pricing & Inventory
            </h3>

            <div class="form-grid">
                <div class="form-group">
                    <label for="price" class="form-label required">Regular Price (RWF)</label>
                    <input type="number" id="price" name="price" class="form-control" step="0.01" min="0" placeholder="0.00">
                    <div class="form-help">
                        <i class="fas fa-money-bill-wave"></i>
                        Set your product's selling price in Rwandan Francs
                    </div>
                    <div class="error-message" id="price-error"></div>
                </div>

                <div class="form-group">
                    <label for="compare_price" class="form-label">Compare Price (RWF)</label>
                    <input type="number" id="compare_price" name="compare_price" class="form-control" step="0.01" min="0" placeholder="0.00">
                    <div class="form-help">
                        <i class="fas fa-percentage"></i>
                        Original price to show discounts (optional)
                    </div>
                </div>

                <div class="form-group">
                    <label for="stock_quantity" class="form-label required">Stock Quantity</label>
                    <input type="number" id="stock_quantity" name="stock_quantity" class="form-control" min="0" placeholder="0">
                    <div class="form-help">
                        <i class="fas fa-boxes"></i>
                        Number of items available for sale
                    </div>
                    <div class="error-message" id="stock-error"></div>
                </div>

                <div class="form-group">
                    <label for="sku" class="form-label">SKU (Stock Keeping Unit)</label>
                    <input type="text" id="sku" name="sku" class="form-control" placeholder="Auto-generated if left empty">
                    <div class="form-help">
                        <i class="fas fa-barcode"></i>
                        Unique identifier for inventory tracking
                    </div>
                </div>

                <div class="form-group">
                    <label for="weight" class="form-label">Weight (kg)</label>
                    <input type="number" id="weight" name="weight" class="form-control" step="0.01" min="0" placeholder="0.00">
                    <div class="form-help">
                        <i class="fas fa-weight"></i>
                        Product weight for shipping calculations
                    </div>
                </div>

                <div class="form-group">
                    <label for="dimensions" class="form-label">Dimensions</label>
                    <input type="text" id="dimensions" name="dimensions" class="form-control" placeholder="L x W x H (cm)">
                    <div class="form-help">
                        <i class="fas fa-ruler-combined"></i>
                        Product dimensions for shipping
                    </div>
                </div>
            </div>

            <!-- Step Navigation -->
            <div class="step-navigation">
                <button type="button" class="btn-step btn-prev" id="step2-prev">
                    <i class="fas fa-arrow-left"></i>
                    Previous
                </button>
                <button type="button" class="btn-step btn-next" id="step2-next">
                    Next: Product Images
                    <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </div>

        <!-- Step 3: Product Images -->
        <div id="step-3" class="form-step">
            <h3 class="section-title">
                <i class="fas fa-images"></i>
                Product Images
            </h3>

            <div class="image-upload" id="imageUpload">
                <i class="fas fa-cloud-upload-alt upload-icon"></i>
                <div class="upload-text">Upload Product Images</div>
                <div class="upload-subtext">Drag and drop images here or click to browse</div>
                <div class="upload-specs">
                    <i class="fas fa-info-circle"></i>
                    JPG, PNG, GIF, WebP • Max 5MB each • Up to 5 images
                </div>
                <input type="file" id="images" name="images[]" multiple accept="image/*" style="display: none;">
            </div>

            <div class="image-preview" id="imagePreview"></div>

            <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 1rem; margin-top: 1rem;">
                <div style="display: flex; align-items: center; gap: 0.5rem; color: #059669; font-weight: 500; margin-bottom: 0.5rem;">
                    <i class="fas fa-lightbulb"></i>
                    Image Tips
                </div>
                <ul style="margin: 0; padding-left: 1.5rem; color: #065f46; font-size: 0.875rem;">
                    <li>First image will be used as the main product image</li>
                    <li>Use high-quality images with good lighting</li>
                    <li>Show different angles and details of your product</li>
                    <li>Avoid watermarks or text overlays</li>
                </ul>
            </div>

            <div class="error-message" id="images-error"></div>

            <!-- Step Navigation -->
            <div class="step-navigation">
                <button type="button" class="btn-step btn-prev" id="step3-prev">
                    <i class="fas fa-arrow-left"></i>
                    Previous
                </button>
                <button type="button" class="btn-step btn-next" id="step3-next">
                    Next: Review & Submit
                    <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </div>

        <!-- Step 4: Review & Submit -->
        <div id="step-4" class="form-step">
            <h3 class="section-title">
                <i class="fas fa-check-circle"></i>
                Review & Submit
            </h3>

            <div class="form-group">
                <label for="tags" class="form-label">Search Tags</label>
                <input type="text" id="tags" name="tags" class="form-control"
                       placeholder="smartphone, electronics, apple, mobile, 5g">
                <div class="form-help">
                    <i class="fas fa-tags"></i>
                    Comma-separated keywords to help customers find your product
                </div>
            </div>

            <!-- Product Summary -->
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 1.5rem; margin: 1.5rem 0;">
                <h4 style="margin-bottom: 1rem; color: #1e293b;">
                    <i class="fas fa-eye"></i>
                    Product Summary
                </h4>
                <div id="productSummary">
                    <p style="color: #64748b; font-style: italic;">Complete the previous steps to see your product summary here.</p>
                </div>
            </div>

            <div style="background: #fef3c7; border: 1px solid #fbbf24; border-radius: 8px; padding: 1rem; margin-top: 1.5rem;">
                <div style="display: flex; align-items: center; gap: 0.5rem; color: #92400e; font-weight: 500; margin-bottom: 0.5rem;">
                    <i class="fas fa-exclamation-triangle"></i>
                    Before You Submit
                </div>
                <ul style="margin: 0; padding-left: 1.5rem; color: #78350f; font-size: 0.875rem;">
                    <li>Review all product information for accuracy</li>
                    <li>Ensure images are high quality and properly represent the product</li>
                    <li>Double-check pricing and inventory quantities</li>
                    <li>Your product will be reviewed by admin before going live</li>
                </ul>
            </div>

            <!-- Final Step Navigation -->
            <div class="step-navigation">
                <button type="button" class="btn-step btn-prev" id="step4-prev">
                    <i class="fas fa-arrow-left"></i>
                    Previous
                </button>
                <button type="submit" class="btn-step btn-submit" id="submitBtn">
                    <i class="fas fa-plus"></i>
                    Create Product
                </button>
            </div>
        </div>

        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
    </form>
</div>

<script>
// Debug: Check if categories are loaded
console.log('Categories loaded:', <?php echo count($categories); ?>);

// Back button functionality
function goBackToProducts() {
    if (typeof loadPage === 'function') {
        loadPage('products');
    } else {
        // Fallback to page reload or redirect
        window.location.href = 'spa-dashboard.php?page=products';
    }
}

// Step-based form navigation
let currentStep = 1;
const totalSteps = 4;

function nextStep() {
    console.log('Moving to next step from:', currentStep);

    // Validate current step before proceeding
    if (!validateCurrentStep()) {
        return;
    }

    if (currentStep < totalSteps) {
        currentStep++;
        showStep(currentStep);
        updateStepProgress();
        updateProductSummary();
    }
}

function prevStep() {
    console.log('Moving to previous step from:', currentStep);

    if (currentStep > 1) {
        currentStep--;
        showStep(currentStep);
        updateStepProgress();
    }
}

function showStep(stepNumber) {
    // Hide all steps
    document.querySelectorAll('.form-step').forEach(step => {
        step.classList.remove('active');
    });

    // Show current step
    const targetStep = document.getElementById(`step-${stepNumber}`);
    if (targetStep) {
        targetStep.classList.add('active');
        console.log(`✅ Showing step ${stepNumber}`);
    } else {
        console.error(`❌ Step ${stepNumber} not found`);
    }
}

function updateStepProgress() {
    document.querySelectorAll('.step-item').forEach((item, index) => {
        const stepNum = index + 1;
        item.classList.remove('active', 'completed');

        if (stepNum < currentStep) {
            item.classList.add('completed');
        } else if (stepNum === currentStep) {
            item.classList.add('active');
        }
    });

    // Update connectors
    document.querySelectorAll('.step-connector').forEach((connector, index) => {
        if (index + 1 < currentStep) {
            connector.classList.add('completed');
        } else {
            connector.classList.remove('completed');
        }
    });
}

function validateCurrentStep() {
    const stepElement = document.getElementById(`step-${currentStep}`);
    if (!stepElement) return true;

    const requiredFields = stepElement.querySelectorAll('input[required], select[required], textarea[required]');
    let isValid = true;

    requiredFields.forEach(field => {
        // Clear previous errors
        const errorElement = document.getElementById(field.name + '-error');
        if (errorElement) {
            errorElement.textContent = '';
        }
        field.classList.remove('error');

        // Validate field
        if (!field.value.trim()) {
            isValid = false;
            field.classList.add('error');
            if (errorElement) {
                errorElement.textContent = 'This field is required';
            }

            // Show notification for first error
            if (isValid === false) {
                showNotification(`Please fill in the required field: ${field.previousElementSibling?.textContent || field.name}`, 'error');
            }
        }
    });

    // Additional validation for specific steps
    if (currentStep === 2) {
        const price = document.getElementById('price');
        const stock = document.getElementById('stock_quantity');

        if (price && parseFloat(price.value) <= 0) {
            isValid = false;
            price.classList.add('error');
            showNotification('Price must be greater than 0', 'error');
        }

        if (stock && parseInt(stock.value) < 0) {
            isValid = false;
            stock.classList.add('error');
            showNotification('Stock quantity cannot be negative', 'error');
        }
    }

    return isValid;
}

function updateProductSummary() {
    if (currentStep !== 4) return;

    const summary = document.getElementById('productSummary');
    if (!summary) return;

    const name = document.getElementById('name')?.value || 'Not specified';
    const category = document.getElementById('category')?.selectedOptions[0]?.text || 'Not specified';
    const brand = document.getElementById('brand')?.value || 'Not specified';
    const price = document.getElementById('price')?.value || '0';
    const stock = document.getElementById('stock_quantity')?.value || '0';
    const imageCount = selectedImages?.length || 0;

    summary.innerHTML = `
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
            <div>
                <strong>Product Name:</strong><br>
                <span style="color: #64748b;">${name}</span>
            </div>
            <div>
                <strong>Category:</strong><br>
                <span style="color: #64748b;">${category}</span>
            </div>
            <div>
                <strong>Brand:</strong><br>
                <span style="color: #64748b;">${brand}</span>
            </div>
            <div>
                <strong>Price:</strong><br>
                <span style="color: #10b981; font-weight: 600;">${price} RWF</span>
            </div>
            <div>
                <strong>Stock:</strong><br>
                <span style="color: #64748b;">${stock} units</span>
            </div>
            <div>
                <strong>Images:</strong><br>
                <span style="color: ${imageCount > 0 ? '#10b981' : '#ef4444'};">${imageCount} uploaded</span>
            </div>
        </div>
    `;
}

function updateProgressSteps(activeTab) {
    const steps = {
        'basic-info': 'step-basic',
        'pricing': 'step-pricing',
        'images': 'step-images',
        'details': 'step-details'
    };

    const stepOrder = ['step-basic', 'step-pricing', 'step-images', 'step-details'];
    const activeStepIndex = stepOrder.indexOf(steps[activeTab]);

    stepOrder.forEach((stepId, index) => {
        const stepElement = document.getElementById(stepId);
        if (index < activeStepIndex) {
            stepElement.className = 'progress-step completed';
        } else if (index === activeStepIndex) {
            stepElement.className = 'progress-step active';
        } else {
            stepElement.className = 'progress-step pending';
        }
    });
}

// Initialize step form
function initStepForm() {
    console.log('🚀 Initializing step-based form');

    // Show first step
    showStep(1);
    updateStepProgress();

    // Attach event listeners to step navigation buttons
    attachStepNavigationListeners();

    // Auto-generate SKU when name or brand changes
    const nameField = document.getElementById('name');
    const brandField = document.getElementById('brand');
    const skuField = document.getElementById('sku');

    if (nameField && skuField) {
        nameField.addEventListener('input', function() {
            if (!skuField.value) {
                generateSKU();
            }
        });
    }

    if (brandField && skuField) {
        brandField.addEventListener('input', function() {
            if (!skuField.value) {
                generateSKU();
            }
        });
    }

    console.log('✅ Step form initialized');
}

function attachStepNavigationListeners() {
    console.log('🔗 Attaching step navigation listeners');

    // Step 1 navigation
    const step1Next = document.getElementById('step1-next');
    if (step1Next) {
        step1Next.addEventListener('click', function() {
            console.log('Step 1 Next clicked');
            nextStep();
        });
    }

    // Step 2 navigation
    const step2Prev = document.getElementById('step2-prev');
    const step2Next = document.getElementById('step2-next');

    if (step2Prev) {
        step2Prev.addEventListener('click', function() {
            console.log('Step 2 Previous clicked');
            prevStep();
        });
    }

    if (step2Next) {
        step2Next.addEventListener('click', function() {
            console.log('Step 2 Next clicked');
            nextStep();
        });
    }

    // Step 3 navigation
    const step3Prev = document.getElementById('step3-prev');
    const step3Next = document.getElementById('step3-next');

    if (step3Prev) {
        step3Prev.addEventListener('click', function() {
            console.log('Step 3 Previous clicked');
            prevStep();
        });
    }

    if (step3Next) {
        step3Next.addEventListener('click', function() {
            console.log('Step 3 Next clicked');
            nextStep();
        });
    }

    // Step 4 navigation
    const step4Prev = document.getElementById('step4-prev');

    if (step4Prev) {
        step4Prev.addEventListener('click', function() {
            console.log('Step 4 Previous clicked');
            prevStep();
        });
    }

    console.log('✅ Step navigation listeners attached');
}

// Auto-generate SKU based on product name
function generateSKU() {
    const name = document.getElementById('name')?.value || '';
    const brand = document.getElementById('brand')?.value || '';

    if (name) {
        let sku = '';
        if (brand) {
            sku += brand.substring(0, 3).toUpperCase() + '-';
        }
        sku += name.substring(0, 10).toUpperCase().replace(/[^A-Z0-9]/g, '');
        sku += '-' + Math.random().toString(36).substring(2, 5).toUpperCase();

        const skuField = document.getElementById('sku');
        if (skuField) {
            skuField.value = sku;
        }
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    initStepForm();
});

// Simple notification function if global one doesn't exist
function showSimpleNotification(message, type) {
    // Create notification element
    const notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        border-radius: 5px;
        color: white;
        font-weight: bold;
        z-index: 10000;
        max-width: 300px;
        word-wrap: break-word;
    `;

    if (type === 'success') {
        notification.style.backgroundColor = '#10b981';
    } else {
        notification.style.backgroundColor = '#ef4444';
    }

    notification.textContent = message;
    document.body.appendChild(notification);

    // Remove after 5 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.parentNode.removeChild(notification);
        }
    }, 5000);
}

// Image upload handling
let selectedImages = [];

// Wait for DOM to be ready
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, setting up image upload handlers');

    const imageUpload = document.getElementById('imageUpload');
    const imagesInput = document.getElementById('images');

    if (imageUpload) {
        imageUpload.addEventListener('click', function(e) {
            e.preventDefault();
            console.log('Image upload area clicked');
            if (imagesInput) {
                imagesInput.click();
            } else {
                console.error('File input not found');
            }
        });

        // Drag and drop functionality
        imageUpload.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.classList.add('dragover');
        });

        imageUpload.addEventListener('dragleave', function(e) {
            e.preventDefault();
            this.classList.remove('dragover');
        });

        imageUpload.addEventListener('drop', function(e) {
            e.preventDefault();
            this.classList.remove('dragover');
            handleImageSelection(e.dataTransfer.files);
        });
    } else {
        console.error('Image upload area not found');
    }

    if (imagesInput) {
        imagesInput.addEventListener('change', function(e) {
            console.log('Files selected:', e.target.files.length);
            if (e.target.files.length > 0) {
                handleImageSelection(e.target.files);
            }
        });
    } else {
        console.error('Images input not found');
    }
});

// Drag and drop functionality is now handled in DOMContentLoaded above

function handleImageSelection(files) {
    console.log('Handling image selection:', files.length, 'files');

    if (selectedImages.length >= 5) {
        if (typeof showNotification === 'function') {
            showNotification('Maximum 5 images allowed', 'error');
        } else {
            showSimpleNotification('Maximum 5 images allowed', 'error');
        }
        return;
    }

    for (let file of files) {
        if (selectedImages.length >= 5) {
            if (typeof showNotification === 'function') {
                showNotification('Maximum 5 images allowed', 'error');
            } else {
                showSimpleNotification('Maximum 5 images allowed', 'error');
            }
            break;
        }

        console.log('Processing file:', file.name, file.type, file.size);

        if (file.type.startsWith('image/')) {
            if (file.size > 5 * 1024 * 1024) { // 5MB limit
                if (typeof showNotification === 'function') {
                    showNotification(`Image ${file.name} is too large (max 5MB)`, 'error');
                } else {
                    showSimpleNotification(`Image ${file.name} is too large (max 5MB)`, 'error');
                }
                continue;
            }

            selectedImages.push(file);
            displayImagePreview(file);
            console.log('Image added:', file.name);
        } else {
            if (typeof showNotification === 'function') {
                showNotification(`${file.name} is not a valid image file`, 'error');
            } else {
                showSimpleNotification(`${file.name} is not a valid image file`, 'error');
            }
        }
    }

    console.log('Total selected images:', selectedImages.length);
}

function displayImagePreview(file) {
    const reader = new FileReader();
    reader.onload = function(e) {
        const preview = document.getElementById('imagePreview');
        const previewItem = document.createElement('div');
        previewItem.className = 'preview-item';
        const isPrimary = selectedImages.length === 1; // First image is primary

        previewItem.innerHTML = `
            <img src="${e.target.result}" alt="Preview" class="preview-image">
            ${isPrimary ? '<div class="primary-badge">Primary</div>' : ''}
            <div class="preview-overlay">
                ${file.name}
                <br><small>${(file.size / 1024 / 1024).toFixed(2)} MB</small>
            </div>
            <button type="button" class="remove-image" onclick="removeImage(this, '${file.name}')">
                <i class="fas fa-times"></i>
            </button>
        `;
        preview.appendChild(previewItem);
    };
    reader.readAsDataURL(file);
}

function removeImage(button, fileName) {
    // Remove from selectedImages array
    selectedImages = selectedImages.filter(file => file.name !== fileName);

    // Remove preview element
    button.parentElement.remove();
}

// Form validation
function validateForm() {
    let isValid = true;

    // Clear previous errors
    document.querySelectorAll('.error-message').forEach(el => el.textContent = '');
    document.querySelectorAll('.form-control').forEach(el => el.classList.remove('error'));

    // Validate required fields
    const requiredFields = [
        { id: 'name', message: 'Product name is required' },
        { id: 'category', message: 'Please select a category' },
        { id: 'description', message: 'Product description is required' },
        { id: 'price', message: 'Price is required' },
        { id: 'stock_quantity', message: 'Stock quantity is required' }
    ];

    requiredFields.forEach(field => {
        const element = document.getElementById(field.id);
        if (!element.value.trim()) {
            showFieldError(field.id, field.message);
            isValid = false;
        }
    });

    // Validate price
    const price = parseFloat(document.getElementById('price').value);
    if (price <= 0) {
        showFieldError('price', 'Price must be greater than 0');
        isValid = false;
    }

    // Validate stock
    const stock = parseInt(document.getElementById('stock_quantity').value);
    if (stock < 0) {
        showFieldError('stock_quantity', 'Stock quantity cannot be negative');
        isValid = false;
    }

    return isValid;
}

function showFieldError(fieldId, message) {
    const field = document.getElementById(fieldId);
    const errorElement = document.getElementById(fieldId.replace('_', '-') + '-error');

    field.classList.add('error');
    if (errorElement) {
        errorElement.textContent = message;
    }
}

// Form submission - also wrapped in DOMContentLoaded
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('addProductForm');
    if (!form) {
        console.error('Add product form not found');
        return;
    }

    form.addEventListener('submit', function(e) {
    e.preventDefault();

    if (!validateForm()) {
        return;
    }

    const submitBtn = document.getElementById('submitBtn');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding Product...';

    // Create FormData manually to ensure proper handling
    const formData = new FormData();

    // Add form fields manually
    const formElements = this.elements;
    for (let i = 0; i < formElements.length; i++) {
        const element = formElements[i];
        if (element.name && element.type !== 'file' && element.type !== 'submit') {
            formData.append(element.name, element.value);
        }
    }

    // Add selected images to form data
    console.log('Adding images to form data:', selectedImages.length);
    selectedImages.forEach((file, index) => {
        formData.append('images[]', file);
        console.log('Added image:', file.name, 'Size:', file.size, 'Type:', file.type);
    });

    // Debug form data
    console.log('Form data entries:');
    for (let pair of formData.entries()) {
        if (pair[1] instanceof File) {
            console.log(pair[0], 'FILE:', pair[1].name, pair[1].size, 'bytes');
        } else {
            console.log(pair[0], pair[1]);
        }
    }

    fetch('ajax/add-product.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        console.log('Response status:', response.status);
        return response.text().then(text => {
            console.log('Response text:', text);
            try {
                return JSON.parse(text);
            } catch (e) {
                console.error('JSON parse error:', e);
                throw new Error('Invalid JSON response: ' + text);
            }
        });
    })
    .then(data => {
        console.log('Parsed response:', data);

        if (data.success) {
            // Show success notification
            if (typeof showNotification === 'function') {
                showNotification('Product added successfully!', 'success');
            } else {
                showSimpleNotification('Product added successfully!', 'success');
            }

            // Reset form
            document.getElementById('addProductForm').reset();
            selectedImages = [];
            document.getElementById('imagePreview').innerHTML = '';

            // Redirect after delay
            setTimeout(() => {
                if (typeof loadPage === 'function') {
                    loadPage('products');
                } else {
                    window.location.href = 'spa-dashboard.php?page=products';
                }
            }, 1500);
        } else {
            // Show error notification
            if (typeof showNotification === 'function') {
                showNotification(data.message || 'Error adding product', 'error');
            } else {
                showSimpleNotification(data.message || 'Error adding product', 'error');
            }
        }
    })
    .catch(error => {
        console.error('Fetch error:', error);

        // Show error notification
        if (typeof showNotification === 'function') {
            showNotification('Network error: ' + error.message, 'error');
        } else {
            showSimpleNotification('Network error: ' + error.message, 'error');
        }
    })
    .finally(() => {
        // Re-enable submit button
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-plus"></i> Add Product';
    });

    // Auto-generate SKU based on product name
    const nameInput = document.getElementById('name');
    const skuInput = document.getElementById('sku');

    if (nameInput && skuInput) {
        nameInput.addEventListener('input', function() {
            const name = this.value.trim();
            if (name && !skuInput.value) {
                const sku = name.toUpperCase()
                    .replace(/[^A-Z0-9]/g, '')
                    .substring(0, 8) + '-' + Date.now().toString().slice(-4);
                skuInput.value = sku;
            }
        });
    }
});
</script>

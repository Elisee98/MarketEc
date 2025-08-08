<?php
session_start();
require_once '../config/config.php';

// Check if user is logged in and is a vendor
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'vendor') {
    header('Location: ../login.php');
    exit;
}

$vendor_id = $_SESSION['user_id'];

// Get categories for dropdown
$categories = $database->fetchAll("SELECT * FROM categories WHERE status = 'active' ORDER BY name");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product - Simple Version</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8fafc;
            color: #1e293b;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .form-container {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .form-tabs {
            display: flex;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        .form-tab {
            flex: 1;
            padding: 15px 20px;
            background: none;
            border: none;
            cursor: pointer;
            font-weight: 500;
            color: #64748b;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 8px;
            justify-content: center;
        }

        .form-tab.active {
            background: white;
            color: #10b981;
            border-bottom: 3px solid #10b981;
        }

        .form-tab:hover:not(.active) {
            background: #f1f5f9;
            color: #475569;
        }

        .tab-content {
            display: none;
            padding: 30px;
        }

        .tab-content.active {
            display: block;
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

        .image-upload {
            border: 3px dashed #cbd5e1;
            border-radius: 12px;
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

        .debug-info {
            background: #fef3c7;
            border: 1px solid #fbbf24;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
            font-family: monospace;
            font-size: 12px;
        }

        .form-actions {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
            padding: 20px 30px;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-plus"></i> Add New Product - Simple Version</h1>
            <p>Simplified form for testing button functionality</p>
        </div>

        <div class="debug-info">
            <strong>Debug Info:</strong><br>
            User ID: <?php echo $_SESSION['user_id']; ?><br>
            User Type: <?php echo $_SESSION['user_type']; ?><br>
            Categories: <?php echo count($categories); ?><br>
            Current Time: <?php echo date('Y-m-d H:i:s'); ?>
        </div>

        <form id="addProductForm" class="form-container" enctype="multipart/form-data">
            <!-- Form Tabs -->
            <div class="form-tabs">
                <button type="button" class="form-tab active" data-tab="basic">
                    <i class="fas fa-info-circle"></i>
                    Basic Info
                </button>
                <button type="button" class="form-tab" data-tab="pricing">
                    <i class="fas fa-dollar-sign"></i>
                    Pricing
                </button>
                <button type="button" class="form-tab" data-tab="images">
                    <i class="fas fa-images"></i>
                    Images
                </button>
            </div>

            <!-- Basic Info Tab -->
            <div id="basic" class="tab-content active">
                <h3>Basic Information</h3>
                <div class="form-group">
                    <label class="form-label">Product Name *</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Category *</label>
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
                    <label class="form-label">Description *</label>
                    <textarea name="description" class="form-control" rows="4" required></textarea>
                </div>
            </div>

            <!-- Pricing Tab -->
            <div id="pricing" class="tab-content">
                <h3>Pricing & Inventory</h3>
                <div class="form-group">
                    <label class="form-label">Price (RWF) *</label>
                    <input type="number" name="price" class="form-control" step="0.01" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Stock Quantity *</label>
                    <input type="number" name="stock_quantity" class="form-control" required>
                </div>
            </div>

            <!-- Images Tab -->
            <div id="images" class="tab-content">
                <h3>Product Images</h3>
                <div class="image-upload" id="imageUpload">
                    <i class="fas fa-cloud-upload-alt" style="font-size: 3rem; color: #10b981; margin-bottom: 15px;"></i>
                    <div style="font-size: 18px; font-weight: 600; margin-bottom: 10px;">Upload Images</div>
                    <div style="color: #64748b;">Click here or drag and drop images</div>
                </div>
                <input type="file" id="images" name="images[]" multiple accept="image/*" style="display: none;">
                <div id="imagePreview" style="margin-top: 20px;"></div>
            </div>

            <!-- Form Actions -->
            <div class="form-actions">
                <button type="button" class="btn btn-secondary" onclick="goBack()">
                    <i class="fas fa-arrow-left"></i>
                    Cancel
                </button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-plus"></i>
                    Add Product
                </button>
            </div>
        </form>
    </div>

    <script>
        console.log('🚀 Simple Add Product Form Loaded');
        
        // Tab switching functionality
        function switchTab(tabName) {
            console.log('📋 Switching to tab:', tabName);
            
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });
            
            // Remove active class from all tab buttons
            document.querySelectorAll('.form-tab').forEach(button => {
                button.classList.remove('active');
            });
            
            // Show selected tab content
            const targetTab = document.getElementById(tabName);
            if (targetTab) {
                targetTab.classList.add('active');
                console.log('✅ Tab switched successfully');
            } else {
                console.error('❌ Tab not found:', tabName);
            }
            
            // Add active class to clicked button
            const clickedButton = document.querySelector(`[data-tab="${tabName}"]`);
            if (clickedButton) {
                clickedButton.classList.add('active');
            }
        }

        // Back button
        function goBack() {
            console.log('🔙 Back button clicked');
            if (confirm('Are you sure you want to go back? Any unsaved changes will be lost.')) {
                window.history.back();
            }
        }

        // DOM Ready
        document.addEventListener('DOMContentLoaded', function() {
            console.log('📄 DOM Content Loaded');
            
            // Tab button event listeners
            document.querySelectorAll('.form-tab').forEach(button => {
                button.addEventListener('click', function() {
                    const tabName = this.getAttribute('data-tab');
                    switchTab(tabName);
                });
            });
            
            // Image upload functionality
            const imageUpload = document.getElementById('imageUpload');
            const imagesInput = document.getElementById('images');
            
            if (imageUpload && imagesInput) {
                imageUpload.addEventListener('click', function() {
                    console.log('🖼️ Image upload clicked');
                    imagesInput.click();
                });
                
                imagesInput.addEventListener('change', function(e) {
                    console.log('📁 Files selected:', e.target.files.length);
                    handleImageSelection(e.target.files);
                });
                
                console.log('✅ Image upload handlers attached');
            }
            
            // Form submission
            const form = document.getElementById('addProductForm');
            if (form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    console.log('📝 Form submitted');
                    alert('Form submission detected! (This is just a test)');
                });
                console.log('✅ Form submission handler attached');
            }
            
            console.log('🎉 All event handlers attached successfully');
        });

        // Image handling
        function handleImageSelection(files) {
            const preview = document.getElementById('imagePreview');
            preview.innerHTML = '';
            
            Array.from(files).forEach((file, index) => {
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.style.width = '100px';
                        img.style.height = '100px';
                        img.style.objectFit = 'cover';
                        img.style.margin = '5px';
                        img.style.border = '2px solid #e2e8f0';
                        img.style.borderRadius = '8px';
                        preview.appendChild(img);
                    };
                    reader.readAsDataURL(file);
                }
            });
        }

        // Error handling
        window.addEventListener('error', function(e) {
            console.error('❌ JavaScript Error:', e.message, 'at', e.filename + ':' + e.lineno);
        });

        console.log('✅ Script initialization complete');
    </script>
</body>
</html>

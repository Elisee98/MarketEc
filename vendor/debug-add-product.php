<?php
require_once '../config/config.php';

// Check if user is logged in as vendor
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'vendor') {
    echo "Please log in as a vendor first.";
    exit;
}

$vendor_id = $_SESSION['user_id'];

// Get categories
$categories = $database->fetchAll("SELECT * FROM categories WHERE status = 'active' ORDER BY name");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Debug Add Product</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        .image-upload { border: 2px dashed #ddd; padding: 20px; text-align: center; cursor: pointer; margin: 10px 0; }
        .image-upload:hover { border-color: #007cba; background: #f0f8ff; }
        .preview-item { display: inline-block; margin: 10px; position: relative; }
        .preview-image { width: 100px; height: 100px; object-fit: cover; border-radius: 4px; }
        .remove-image { position: absolute; top: -5px; right: -5px; background: red; color: white; border: none; border-radius: 50%; width: 20px; height: 20px; cursor: pointer; }
        button { background: #007cba; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #005a87; }
        .result { margin-top: 20px; padding: 10px; border-radius: 4px; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .debug { background: #e2e3e5; color: #383d41; border: 1px solid #d6d8db; margin-top: 10px; padding: 10px; font-family: monospace; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Debug Add Product Form</h2>
        <p><strong>Vendor ID:</strong> <?php echo $vendor_id; ?></p>
        <p><strong>Categories Available:</strong> <?php echo count($categories); ?></p>
        
        <form id="debugForm" enctype="multipart/form-data">
            <div class="form-group">
                <label for="name">Product Name *</label>
                <input type="text" id="name" name="name" value="Test Product" required>
            </div>
            
            <div class="form-group">
                <label for="category_id">Category *</label>
                <select id="category_id" name="category_id" required>
                    <option value="">Select Category</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo $category['id']; ?>">
                            <?php echo htmlspecialchars($category['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="description">Description *</label>
                <textarea id="description" name="description" rows="3" required>Test product description</textarea>
            </div>
            
            <div class="form-group">
                <label for="price">Price *</label>
                <input type="number" id="price" name="price" step="0.01" min="0" value="100" required>
            </div>
            
            <div class="form-group">
                <label for="stock_quantity">Stock Quantity *</label>
                <input type="number" id="stock_quantity" name="stock_quantity" min="0" value="10" required>
            </div>
            
            <div class="form-group">
                <label for="brand">Brand</label>
                <input type="text" id="brand" name="brand" value="Test Brand">
            </div>
            
            <div class="form-group">
                <label>Product Images</label>
                <div class="image-upload" onclick="document.getElementById('images').click()">
                    <p>Click to upload images</p>
                    <small>Max 5 images, 5MB each</small>
                </div>
                <input type="file" id="images" name="images[]" multiple accept="image/*" style="display: none;">
                <div id="imagePreview"></div>
            </div>
            
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
            
            <button type="submit">Add Product</button>
        </form>
        
        <div id="result" style="display: none;"></div>
        <div id="debug" class="debug" style="display: none;"></div>
    </div>

    <script>
        let selectedImages = [];
        
        // Image upload handling
        document.getElementById('images').addEventListener('change', function(e) {
            console.log('Files selected:', e.target.files.length);
            handleImageSelection(e.target.files);
        });
        
        function handleImageSelection(files) {
            const preview = document.getElementById('imagePreview');
            
            for (let file of files) {
                if (file.type.startsWith('image/')) {
                    if (file.size > 5 * 1024 * 1024) {
                        alert('Image size should be less than 5MB: ' + file.name);
                        continue;
                    }
                    
                    selectedImages.push(file);
                    
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const previewItem = document.createElement('div');
                        previewItem.className = 'preview-item';
                        previewItem.innerHTML = `
                            <img src="${e.target.result}" class="preview-image">
                            <button type="button" class="remove-image" onclick="removeImage(this, '${file.name}')">×</button>
                        `;
                        preview.appendChild(previewItem);
                    };
                    reader.readAsDataURL(file);
                }
            }
            
            console.log('Total selected images:', selectedImages.length);
        }
        
        function removeImage(button, fileName) {
            selectedImages = selectedImages.filter(file => file.name !== fileName);
            button.parentElement.remove();
            console.log('Removed image:', fileName, 'Remaining:', selectedImages.length);
        }
        
        // Form submission
        document.getElementById('debugForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            // Clear file input and add selected images manually
            document.getElementById('images').value = '';
            
            // Add selected images
            selectedImages.forEach((file, index) => {
                formData.append('images[]', file);
                console.log('Adding image:', file.name, file.size, 'bytes');
            });
            
            // Debug what we're sending
            console.log('Form submission:');
            const debugInfo = [];
            for (let pair of formData.entries()) {
                if (pair[1] instanceof File) {
                    console.log(pair[0], 'FILE:', pair[1].name, pair[1].size, 'bytes');
                    debugInfo.push(`${pair[0]}: FILE ${pair[1].name} (${pair[1].size} bytes)`);
                } else {
                    console.log(pair[0], pair[1]);
                    debugInfo.push(`${pair[0]}: ${pair[1]}`);
                }
            }
            
            document.getElementById('debug').innerHTML = debugInfo.join('<br>');
            document.getElementById('debug').style.display = 'block';
            
            fetch('ajax/add-product.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                const result = document.getElementById('result');
                result.style.display = 'block';
                
                if (data.success) {
                    result.className = 'result success';
                    result.innerHTML = `✅ Success: ${data.message}<br>Product ID: ${data.product_id}`;
                } else {
                    result.className = 'result error';
                    result.innerHTML = `❌ Error: ${data.message}`;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                const result = document.getElementById('result');
                result.style.display = 'block';
                result.className = 'result error';
                result.innerHTML = `❌ Network Error: ${error.message}`;
            });
        });
    </script>
</body>
</html>

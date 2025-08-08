<!DOCTYPE html>
<html>
<head>
    <title>Test Add Product</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        .image-upload { border: 2px dashed #ddd; padding: 20px; text-align: center; cursor: pointer; }
        .image-upload:hover { border-color: #007cba; background: #f0f8ff; }
        .preview-item { display: inline-block; margin: 10px; position: relative; }
        .preview-image { width: 100px; height: 100px; object-fit: cover; border-radius: 4px; }
        .remove-image { position: absolute; top: -5px; right: -5px; background: red; color: white; border: none; border-radius: 50%; width: 20px; height: 20px; cursor: pointer; }
        button { background: #007cba; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #005a87; }
    </style>
</head>
<body>
    <h2>Test Add Product Form</h2>
    
    <form id="testForm" enctype="multipart/form-data">
        <div class="form-group">
            <label for="name">Product Name:</label>
            <input type="text" id="name" name="name" required>
        </div>
        
        <div class="form-group">
            <label for="category_id">Category:</label>
            <select id="category_id" name="category_id" required>
                <option value="">Select Category</option>
                <?php
                require_once '../config/config.php';
                try {
                    $categories = $database->fetchAll("SELECT * FROM categories WHERE status = 'active' ORDER BY name");
                    foreach ($categories as $category) {
                        echo "<option value='{$category['id']}'>" . htmlspecialchars($category['name']) . "</option>";
                    }
                } catch (Exception $e) {
                    echo "<option value=''>Error loading categories: " . $e->getMessage() . "</option>";
                }
                ?>
            </select>
        </div>
        
        <div class="form-group">
            <label for="description">Description:</label>
            <textarea id="description" name="description" rows="4" required></textarea>
        </div>
        
        <div class="form-group">
            <label for="price">Price:</label>
            <input type="number" id="price" name="price" step="0.01" min="0" required>
        </div>
        
        <div class="form-group">
            <label for="stock_quantity">Stock Quantity:</label>
            <input type="number" id="stock_quantity" name="stock_quantity" min="0" required>
        </div>
        
        <div class="form-group">
            <label>Product Images:</label>
            <div class="image-upload" onclick="document.getElementById('images').click()">
                <p>Click to upload images</p>
                <small>Max 5 images, 5MB each</small>
            </div>
            <input type="file" id="images" name="images[]" multiple accept="image/*" style="display: none;">
            <div id="imagePreview"></div>
        </div>
        
        <button type="submit">Add Product</button>
    </form>
    
    <div id="result" style="margin-top: 20px; padding: 10px; border-radius: 4px; display: none;"></div>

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
        }
        
        function removeImage(button, fileName) {
            selectedImages = selectedImages.filter(file => file.name !== fileName);
            button.parentElement.remove();
        }
        
        // Form submission
        document.getElementById('testForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            // Add selected images
            selectedImages.forEach((file, index) => {
                formData.append(`images[]`, file);
            });
            
            // Show what we're sending
            console.log('Submitting form with:');
            for (let pair of formData.entries()) {
                console.log(pair[0], pair[1]);
            }
            
            fetch('ajax/add-product.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                const result = document.getElementById('result');
                result.style.display = 'block';
                
                if (data.success) {
                    result.style.background = '#d4edda';
                    result.style.color = '#155724';
                    result.innerHTML = 'Success: ' + data.message;
                } else {
                    result.style.background = '#f8d7da';
                    result.style.color = '#721c24';
                    result.innerHTML = 'Error: ' + data.message;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                const result = document.getElementById('result');
                result.style.display = 'block';
                result.style.background = '#f8d7da';
                result.style.color = '#721c24';
                result.innerHTML = 'Network Error: ' + error.message;
            });
        });
    </script>
</body>
</html>

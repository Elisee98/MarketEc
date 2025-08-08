<?php
session_start();
require_once '../config/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'vendor') {
    header('Location: ../login.php');
    exit;
}

$vendor_id = $_SESSION['user_id'];
$categories = $database->fetchAll("SELECT * FROM categories WHERE status = 'active' ORDER BY name");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .btn { padding: 12px 24px; border: none; border-radius: 5px; cursor: pointer; margin: 5px; }
        .btn-primary { background: #007bff; color: white; }
        .btn-secondary { background: #6c757d; color: white; }
        .image-upload { border: 2px dashed #ddd; padding: 40px; text-align: center; margin: 20px 0; cursor: pointer; }
        .image-upload:hover { border-color: #007bff; }
        .preview { display: flex; gap: 10px; margin: 10px 0; }
        .preview img { width: 100px; height: 100px; object-fit: cover; border-radius: 5px; }
        .error { color: red; font-size: 14px; }
        .success { color: green; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <h2><i class="fas fa-plus"></i> Add New Product</h2>
        
        <form id="productForm" enctype="multipart/form-data">
            <div class="form-group">
                <label>Product Name *</label>
                <input type="text" name="name" required>
            </div>
            
            <div class="form-group">
                <label>Category *</label>
                <select name="category_id" required>
                    <option value="">Select Category</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>Brand</label>
                <input type="text" name="brand">
            </div>
            
            <div class="form-group">
                <label>Description *</label>
                <textarea name="description" rows="4" required></textarea>
            </div>
            
            <div class="form-group">
                <label>Price (RWF) *</label>
                <input type="number" name="price" step="0.01" required>
            </div>
            
            <div class="form-group">
                <label>Stock Quantity *</label>
                <input type="number" name="stock_quantity" required>
            </div>
            
            <div class="form-group">
                <label>Weight (kg)</label>
                <input type="number" name="weight" step="0.01">
            </div>
            
            <div class="form-group">
                <label>Product Images</label>
                <div class="image-upload" onclick="document.getElementById('images').click()">
                    <i class="fas fa-cloud-upload-alt" style="font-size: 2rem; color: #007bff;"></i>
                    <p>Click to upload images</p>
                </div>
                <input type="file" id="images" name="images[]" multiple accept="image/*" style="display: none;">
                <div id="preview" class="preview"></div>
            </div>
            
            <div id="message"></div>
            
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Product
            </button>
            <button type="button" class="btn btn-secondary" onclick="window.history.back()">
                <i class="fas fa-times"></i> Cancel
            </button>
        </form>
    </div>

    <script>
        // Image preview
        document.getElementById('images').addEventListener('change', function(e) {
            const preview = document.getElementById('preview');
            preview.innerHTML = '';
            
            Array.from(e.target.files).forEach(file => {
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        preview.appendChild(img);
                    };
                    reader.readAsDataURL(file);
                }
            });
        });

        // Form submission
        document.getElementById('productForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const messageDiv = document.getElementById('message');
            
            messageDiv.innerHTML = '<p style="color: blue;">Adding product...</p>';
            
            fetch('ajax/add-product.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    messageDiv.innerHTML = '<p class="success">Product added successfully!</p>';
                    setTimeout(() => {
                        window.location.href = 'spa-dashboard.php?page=products';
                    }, 2000);
                } else {
                    messageDiv.innerHTML = '<p class="error">Error: ' + data.message + '</p>';
                }
            })
            .catch(error => {
                messageDiv.innerHTML = '<p class="error">Error: ' + error.message + '</p>';
            });
        });
    </script>
</body>
</html>

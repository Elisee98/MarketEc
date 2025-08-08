<?php
session_start();
require_once '../config/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'vendor') {
    header('Location: ../login.php');
    exit;
}

$vendor_id = $_SESSION['user_id'];
$categories = $database->fetchAll("SELECT * FROM categories WHERE status = 'active' ORDER BY name");

if ($_POST) {
    // Debug what we received
    echo "<h3>Form Submitted!</h3>";
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";
    
    // Try to add the product
    try {
        $name = $_POST['name'] ?? '';
        $category_id = $_POST['category_id'] ?? '';
        $price = $_POST['price'] ?? 0;
        $stock = $_POST['stock_quantity'] ?? 0;
        $description = $_POST['description'] ?? '';
        $brand = $_POST['brand'] ?? '';
        
        if (empty($name) || empty($category_id) || empty($price)) {
            throw new Exception("Required fields missing");
        }
        
        // Generate SKU if not provided
        $sku = $_POST['sku'] ?? '';
        if (empty($sku)) {
            $sku = strtoupper(substr($name, 0, 3)) . '-' . time();
        }

        // Generate slug from product name
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
        $slug = trim($slug, '-');

        // Make sure slug is unique
        $base_slug = $slug;
        $counter = 1;
        while (true) {
            $existing = $database->fetch("SELECT id FROM products WHERE slug = ?", [$slug]);
            if (!$existing) {
                break;
            }
            $slug = $base_slug . '-' . $counter;
            $counter++;
        }

        $sql = "INSERT INTO products (vendor_id, category_id, name, slug, sku, description, brand, price, stock_quantity, status, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW())";
        
        $product_id = $database->execute($sql, [
            $vendor_id,
            $category_id,
            $name,
            $sku,
            $description,
            $brand,
            $price,
            $stock
        ]);
        
        echo "<div style='color: green; padding: 20px; background: #d4edda; border-radius: 5px; margin: 20px 0;'>";
        echo "<h3>✅ Product Added Successfully!</h3>";
        echo "<p>Product ID: $product_id</p>";
        echo "<p><a href='spa-dashboard.php?page=products'>Go to Products</a></p>";
        echo "</div>";
        
    } catch (Exception $e) {
        echo "<div style='color: red; padding: 20px; background: #f8d7da; border-radius: 5px; margin: 20px 0;'>";
        echo "<h3>❌ Error: " . $e->getMessage() . "</h3>";
        echo "</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product - Simple</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .required { color: red; }
    </style>
</head>
<body>
    <h1>Add New Product</h1>
    
    <form method="POST">
        <div class="form-group">
            <label>Product Name <span class="required">*</span></label>
            <input type="text" name="name" required>
        </div>
        
        <div class="form-group">
            <label>Category <span class="required">*</span></label>
            <select name="category_id" required>
                <option value="">Select Category</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label>Brand</label>
            <input type="text" name="brand">
        </div>
        
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="4"></textarea>
        </div>
        
        <div class="form-group">
            <label>Price (RWF) <span class="required">*</span></label>
            <input type="number" name="price" step="0.01" required>
        </div>
        
        <div class="form-group">
            <label>Stock Quantity <span class="required">*</span></label>
            <input type="number" name="stock_quantity" required>
        </div>
        
        <div class="form-group">
            <label>SKU (leave empty to auto-generate)</label>
            <input type="text" name="sku">
        </div>
        
        <button type="submit">Add Product</button>
        <a href="spa-dashboard.php" style="margin-left: 10px;">Cancel</a>
    </form>
    
    <hr style="margin: 30px 0;">
    
    <h3>Debug Info:</h3>
    <p>User ID: <?php echo $_SESSION['user_id']; ?></p>
    <p>User Type: <?php echo $_SESSION['user_type']; ?></p>
    <p>Categories Found: <?php echo count($categories); ?></p>
</body>
</html>

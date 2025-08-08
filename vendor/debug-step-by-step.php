<?php
session_start();
require_once '../config/config.php';

echo "<h1>🔍 Step-by-Step Debug</h1>";

// Step 1: Check session
echo "<h2>Step 1: Session Check</h2>";
if (isset($_SESSION['user_id'])) {
    echo "✅ User logged in: ID = " . $_SESSION['user_id'] . "<br>";
    echo "✅ User type: " . $_SESSION['user_type'] . "<br>";
} else {
    echo "❌ User not logged in<br>";
    exit;
}

// Step 2: Check database connection
echo "<h2>Step 2: Database Connection</h2>";
try {
    $test = $database->fetch("SELECT 1 as test");
    echo "✅ Database connected<br>";
} catch (Exception $e) {
    echo "❌ Database error: " . $e->getMessage() . "<br>";
    exit;
}

// Step 3: Check categories
echo "<h2>Step 3: Categories</h2>";
try {
    $categories = $database->fetchAll("SELECT * FROM categories WHERE status = 'active' ORDER BY name");
    echo "✅ Found " . count($categories) . " categories<br>";
    foreach ($categories as $cat) {
        echo "- " . $cat['name'] . " (ID: " . $cat['id'] . ")<br>";
    }
} catch (Exception $e) {
    echo "❌ Categories error: " . $e->getMessage() . "<br>";
}

// Step 4: Check CSRF token
echo "<h2>Step 4: CSRF Token</h2>";
try {
    $token = generateCSRFToken();
    echo "✅ CSRF token generated: " . substr($token, 0, 20) . "...<br>";
    
    $valid = verifyCSRFToken($token);
    echo "✅ CSRF token validation: " . ($valid ? "VALID" : "INVALID") . "<br>";
} catch (Exception $e) {
    echo "❌ CSRF error: " . $e->getMessage() . "<br>";
}

// Step 5: Test form submission
if ($_POST) {
    echo "<h2>Step 5: Form Submission Test</h2>";
    echo "<h3>POST Data:</h3>";
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";
    
    echo "<h3>FILES Data:</h3>";
    echo "<pre>";
    print_r($_FILES);
    echo "</pre>";
    
    // Test product insertion
    try {
        $name = $_POST['name'] ?? '';
        $category_id = $_POST['category_id'] ?? '';
        $price = $_POST['price'] ?? 0;
        
        if (empty($name)) {
            throw new Exception("Product name is required");
        }
        if (empty($category_id)) {
            throw new Exception("Category is required");
        }
        if (empty($price) || $price <= 0) {
            throw new Exception("Valid price is required");
        }
        
        // Generate slug
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
        $slug = trim($slug, '-');
        
        // Check if slug exists
        $existing = $database->fetch("SELECT id FROM products WHERE slug = ?", [$slug]);
        if ($existing) {
            $slug = $slug . '-' . time();
        }
        
        // Generate SKU
        $sku = strtoupper(substr($name, 0, 3)) . '-' . time();
        
        // Insert product
        $sql = "INSERT INTO products (vendor_id, name, slug, sku, category_id, price, stock_quantity, status, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', NOW())";
        
        $product_id = $database->execute($sql, [
            $_SESSION['user_id'],
            $name,
            $slug,
            $sku,
            $category_id,
            $price,
            $_POST['stock_quantity'] ?? 0
        ]);
        
        echo "<div style='background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
        echo "✅ <strong>SUCCESS!</strong> Product created with ID: $product_id<br>";
        echo "Name: $name<br>";
        echo "Slug: $slug<br>";
        echo "SKU: $sku<br>";
        echo "</div>";
        
    } catch (Exception $e) {
        echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
        echo "❌ <strong>ERROR:</strong> " . $e->getMessage();
        echo "</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Debug Form</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
        h2 { color: #333; border-bottom: 2px solid #007bff; padding-bottom: 5px; }
    </style>
</head>
<body>
    <h2>Step 6: Test Form</h2>
    
    <form method="POST">
        <div class="form-group">
            <label>Product Name *</label>
            <input type="text" name="name" value="Test Product <?php echo time(); ?>" required>
        </div>
        
        <div class="form-group">
            <label>Category *</label>
            <select name="category_id" required>
                <option value="">Select Category</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label>Price *</label>
            <input type="number" name="price" value="100" step="0.01" required>
        </div>
        
        <div class="form-group">
            <label>Stock Quantity *</label>
            <input type="number" name="stock_quantity" value="10" required>
        </div>
        
        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
        
        <button type="submit">Test Add Product</button>
    </form>
    
    <hr style="margin: 30px 0;">
    
    <h2>Next Steps:</h2>
    <ol>
        <li>Fill out the form above and click "Test Add Product"</li>
        <li>Check if the product gets created successfully</li>
        <li>If it works here, then the issue is in the AJAX/SPA integration</li>
        <li>If it doesn't work here, then the issue is in the database/backend</li>
    </ol>
    
    <p><a href="spa-dashboard.php">← Back to Dashboard</a></p>
</body>
</html>

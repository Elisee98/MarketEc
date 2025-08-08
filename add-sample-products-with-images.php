<?php
/**
 * MarketHub - Add Sample Products with Proper Images
 * This script adds sample products and assigns real images to them
 */

require_once 'config/config.php';

echo "<h1>🛍️ Add Sample Products with Images</h1>";
echo "<style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    .success { color: #10b981; background: #f0fdf4; padding: 10px; border-radius: 5px; margin: 10px 0; }
    .error { color: #ef4444; background: #fef2f2; padding: 10px; border-radius: 5px; margin: 10px 0; }
    .info { color: #3b82f6; background: #eff6ff; padding: 10px; border-radius: 5px; margin: 10px 0; }
    .section { margin: 20px 0; padding: 15px; border: 1px solid #e5e7eb; border-radius: 8px; }
</style>";

// Ensure we have vendors and categories
echo "<div class='section'>";
echo "<h2>🔍 Checking Prerequisites</h2>";

// Check for vendors
$vendors = $database->fetchAll("SELECT id, username FROM users WHERE user_type = 'vendor' AND status = 'active'");
if (empty($vendors)) {
    echo "<div class='error'>❌ No active vendors found. Creating sample vendor...</div>";
    
    // Create a sample vendor
    $vendor_data = [
        'username' => 'samplevendor',
        'email' => 'vendor@markethub.com',
        'password_hash' => password_hash('password123', PASSWORD_DEFAULT),
        'first_name' => 'Sample',
        'last_name' => 'Vendor',
        'user_type' => 'vendor',
        'status' => 'active'
    ];
    
    $database->execute(
        "INSERT INTO users (username, email, password_hash, first_name, last_name, user_type, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())",
        array_values($vendor_data)
    );
    
    $vendor_id = $database->lastInsertId();
    
    // Create vendor store
    $database->execute(
        "INSERT INTO vendor_stores (vendor_id, store_name, store_description, status, created_at) VALUES (?, ?, ?, 'approved', NOW())",
        [$vendor_id, 'Sample Electronics Store', 'Your trusted electronics retailer in Musanze District']
    );
    
    echo "<div class='success'>✅ Created sample vendor with ID: $vendor_id</div>";
    $vendors = [['id' => $vendor_id, 'username' => 'samplevendor']];
} else {
    echo "<div class='success'>✅ Found " . count($vendors) . " active vendors</div>";
}

// Check for categories
$categories = $database->fetchAll("SELECT id, name FROM categories WHERE status = 'active'");
if (empty($categories)) {
    echo "<div class='error'>❌ No active categories found. Creating sample categories...</div>";
    
    $sample_categories = [
        ['name' => 'Electronics', 'slug' => 'electronics'],
        ['name' => 'Fashion', 'slug' => 'fashion'],
        ['name' => 'Sports', 'slug' => 'sports']
    ];
    
    foreach ($sample_categories as $cat) {
        $database->execute(
            "INSERT INTO categories (name, slug, status, created_at) VALUES (?, ?, 'active', NOW())",
            [$cat['name'], $cat['slug']]
        );
    }
    
    $categories = $database->fetchAll("SELECT id, name FROM categories WHERE status = 'active'");
    echo "<div class='success'>✅ Created " . count($categories) . " sample categories</div>";
} else {
    echo "<div class='success'>✅ Found " . count($categories) . " active categories</div>";
}
echo "</div>";

// Sample products data
$sample_products = [
    [
        'name' => 'iPhone 15 Pro Max',
        'description' => 'Latest iPhone with A17 Pro chip, titanium design, and advanced camera system.',
        'price' => 1199.00,
        'stock_quantity' => 25,
        'brand' => 'Apple',
        'category' => 'Electronics',
        'images' => ['iPhone 15 Pro Max.jpg', 'iphone 1.jpg', 'iphone 2.jpg']
    ],
    [
        'name' => 'Google Pixel 8 Pro',
        'description' => 'Google\'s flagship smartphone with advanced AI features and exceptional camera.',
        'price' => 899.00,
        'stock_quantity' => 30,
        'brand' => 'Google',
        'category' => 'Electronics',
        'images' => ['Google Pixel 8 Pro.jpg', 'pixel1.jpg', 'pixel2.jpg']
    ],
    [
        'name' => 'MacBook Pro 16-inch M3 Max',
        'description' => 'Professional laptop with M3 Max chip for demanding creative workflows.',
        'price' => 2499.00,
        'stock_quantity' => 15,
        'brand' => 'Apple',
        'category' => 'Electronics',
        'images' => ['MacBook Pro 16-inch M3 Max.jpg', 'lap1.jpg', 'lap2.jpg']
    ],
    [
        'name' => 'Dell XPS 13 Plus',
        'description' => 'Ultra-portable laptop with stunning InfinityEdge display.',
        'price' => 1299.00,
        'stock_quantity' => 20,
        'brand' => 'Dell',
        'category' => 'Electronics',
        'images' => ['Dell XPS 13 Plus.jpg', 'lap3.jpg', 'lap4.jpg']
    ],
    [
        'name' => 'Nike Air Max 270',
        'description' => 'Comfortable running shoes with Max Air cushioning.',
        'price' => 150.00,
        'stock_quantity' => 50,
        'brand' => 'Nike',
        'category' => 'Sports',
        'images' => ['Nike Air Max 270.jpg', 'shoe1.jpg', 'shoe2.jpg']
    ],
    [
        'name' => 'Adidas Ultraboost 22',
        'description' => 'Premium running shoes with responsive Boost midsole.',
        'price' => 180.00,
        'stock_quantity' => 40,
        'brand' => 'Adidas',
        'category' => 'Sports',
        'images' => ['Adidas Ultraboost 22.jpg', 'shoe3.jpg', 'shoe4.jpg']
    ]
];

echo "<div class='section'>";
echo "<h2>➕ Adding Sample Products</h2>";

$uploads_dir = 'uploads/products/';
if (!is_dir($uploads_dir)) {
    mkdir($uploads_dir, 0755, true);
}

$added_count = 0;
$vendor_id = $vendors[0]['id']; // Use first vendor

foreach ($sample_products as $product_data) {
    // Find category ID
    $category_id = null;
    foreach ($categories as $cat) {
        if ($cat['name'] === $product_data['category']) {
            $category_id = $cat['id'];
            break;
        }
    }
    
    if (!$category_id) {
        $category_id = $categories[0]['id']; // Use first category as fallback
    }
    
    // Generate SKU
    $sku = strtoupper(substr($product_data['brand'], 0, 3)) . '-' . time() . '-' . rand(100, 999);
    
    // Insert product
    $database->execute(
        "INSERT INTO products (vendor_id, category_id, name, description, sku, price, stock_quantity, brand, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'active', NOW())",
        [$vendor_id, $category_id, $product_data['name'], $product_data['description'], $sku, $product_data['price'], $product_data['stock_quantity'], $product_data['brand']]
    );
    
    $product_id = $database->lastInsertId();
    
    // Copy and assign images
    $primary_image_set = false;
    foreach ($product_data['images'] as $index => $image_name) {
        $source_path = 'assets/images/' . $image_name;
        
        if (file_exists($source_path)) {
            $new_filename = 'product_' . $product_id . '_' . time() . '_' . $index . '_' . $image_name;
            $destination = $uploads_dir . $new_filename;
            
            if (copy($source_path, $destination)) {
                $image_url = 'uploads/products/' . $new_filename;
                $is_primary = ($index === 0) ? 1 : 0;
                
                // Insert into product_images
                $database->execute(
                    "INSERT INTO product_images (product_id, image_url, is_primary, sort_order, created_at) VALUES (?, ?, ?, ?, NOW())",
                    [$product_id, $image_url, $is_primary, $index]
                );
                
                // Set as main product image if primary
                if ($is_primary) {
                    $database->execute(
                        "UPDATE products SET image_url = ? WHERE id = ?",
                        [$image_url, $product_id]
                    );
                    $primary_image_set = true;
                }
            }
        }
    }
    
    if ($primary_image_set) {
        echo "<div class='success'>✅ Added product: " . htmlspecialchars($product_data['name']) . " with images</div>";
        $added_count++;
    } else {
        echo "<div class='error'>❌ Added product: " . htmlspecialchars($product_data['name']) . " but no images copied</div>";
    }
}

echo "<div class='info'>📊 Successfully added $added_count products with images</div>";
echo "</div>";

// Display results
echo "<div class='section'>";
echo "<h2>🖼️ Product Gallery</h2>";

$all_products = $database->fetchAll("
    SELECT p.id, p.name, p.price, p.image_url, p.brand
    FROM products p 
    WHERE p.status = 'active'
    ORDER BY p.created_at DESC
    LIMIT 10
");

echo "<div style='display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px;'>";
foreach ($all_products as $product) {
    echo "<div style='border: 1px solid #e5e7eb; padding: 15px; border-radius: 8px; text-align: center;'>";
    
    if ($product['image_url'] && file_exists($product['image_url'])) {
        echo "<img src='" . htmlspecialchars($product['image_url']) . "' style='width: 100%; height: 200px; object-fit: cover; border-radius: 5px; margin-bottom: 10px;'>";
    } else {
        echo "<div style='width: 100%; height: 200px; background: #f3f4f6; display: flex; align-items: center; justify-content: center; color: #9ca3af; border-radius: 5px; margin-bottom: 10px;'>";
        echo "<i class='fas fa-image' style='font-size: 3rem;'></i>";
        echo "</div>";
    }
    
    echo "<h4 style='margin: 10px 0 5px 0; font-size: 16px;'>" . htmlspecialchars($product['name']) . "</h4>";
    echo "<p style='color: #10b981; font-weight: bold; font-size: 18px; margin: 5px 0;'>" . formatCurrency($product['price']) . "</p>";
    echo "<p style='color: #6b7280; font-size: 14px; margin: 0;'>by " . htmlspecialchars($product['brand']) . "</p>";
    echo "</div>";
}
echo "</div>";
echo "</div>";

echo "<div style='margin-top: 30px; text-align: center;'>";
echo "<a href='index.php' style='background: #10b981; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; margin: 0 10px;'>🏠 Go to Homepage</a>";
echo "<a href='products.php' style='background: #3b82f6; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; margin: 0 10px;'>🛍️ View Products</a>";
echo "</div>";
?>

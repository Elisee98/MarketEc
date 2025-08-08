<?php
/**
 * MarketHub - Copy Sample Images to Products
 * This script copies actual images from assets to products directory
 */

require_once 'config/config.php';

echo "<h1>🖼️ Copy Sample Images to Products</h1>";
echo "<style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    .success { color: #10b981; background: #f0fdf4; padding: 10px; border-radius: 5px; margin: 10px 0; }
    .error { color: #ef4444; background: #fef2f2; padding: 10px; border-radius: 5px; margin: 10px 0; }
    .info { color: #3b82f6; background: #eff6ff; padding: 10px; border-radius: 5px; margin: 10px 0; }
    .section { margin: 20px 0; padding: 15px; border: 1px solid #e5e7eb; border-radius: 8px; }
</style>";

// Step 1: Check available images in assets
echo "<div class='section'>";
echo "<h2>📁 Available Sample Images</h2>";

$assets_images = glob('assets/images/*.{jpg,jpeg,png,gif}', GLOB_BRACE);
echo "<h3>Images found in assets/images/:</h3>";

if (empty($assets_images)) {
    echo "<div class='error'>❌ No images found in assets/images/</div>";
} else {
    echo "<div style='display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 10px;'>";
    foreach ($assets_images as $image) {
        $filename = basename($image);
        echo "<div style='border: 1px solid #e5e7eb; padding: 5px; border-radius: 5px; text-align: center;'>";
        echo "<img src='$image' style='width: 100%; height: 100px; object-fit: cover; border-radius: 3px; margin-bottom: 5px;'>";
        echo "<small>$filename</small>";
        echo "</div>";
    }
    echo "</div>";
}
echo "</div>";

// Step 2: Get products that need images
echo "<div class='section'>";
echo "<h2>🛍️ Products Needing Images</h2>";

$products = $database->fetchAll("
    SELECT id, name, image_url, brand 
    FROM products 
    WHERE status = 'active'
    ORDER BY id
");

echo "<h3>Products in database:</h3>";
foreach ($products as $product) {
    echo "<div style='margin: 10px 0; padding: 10px; background: #f9fafb; border-radius: 5px;'>";
    echo "<strong>ID:</strong> {$product['id']} | ";
    echo "<strong>Name:</strong> " . htmlspecialchars($product['name']) . " | ";
    echo "<strong>Brand:</strong> " . htmlspecialchars($product['brand'] ?: 'N/A') . "<br>";
    echo "<strong>Current Image:</strong> " . ($product['image_url'] ?: 'None');
    echo "</div>";
}
echo "</div>";

// Step 3: Copy and assign images
echo "<div class='section'>";
echo "<h2>🔄 Copying and Assigning Images</h2>";

if (!empty($assets_images) && !empty($products)) {
    $uploads_dir = 'uploads/products/';
    
    // Ensure uploads directory exists
    if (!is_dir($uploads_dir)) {
        mkdir($uploads_dir, 0755, true);
    }
    
    $copied_count = 0;
    $assigned_count = 0;
    
    // Create mapping of products to images based on keywords
    $image_mappings = [
        'macbook' => ['MacBook Pro 16-inch M3 Max.jpg', 'lap1.jpg', 'lap2.jpg', 'lap3.jpg', 'lap4.jpg'],
        'iphone' => ['iPhone 15 Pro Max.jpg', 'iphone 1.jpg', 'iphone 2.jpg', 'ihone 3.jpg', 'iphone 4.jpg'],
        'pixel' => ['Google Pixel 8 Pro.jpg', 'pixel1.jpg', 'pixel2.jpg', 'pixel3.jpg', 'pixel4.jpg', 'pixel5.jpg', 'pixel6.jpg'],
        'dell' => ['Dell XPS 13 Plus.jpg'],
        'nike' => ['Nike Air Max 270.jpg', 'shoe1.jpg', 'shoe2.jpg', 'shoe3.jpg', 'shoe4.jpg', 'shoe5.jpg'],
        'adidas' => ['Adidas Ultraboost 22.jpg', 'shoe6.jpg', 'shoe7.jpg', 'shoe8.jpg', 'shoe9.jpg'],
        'jean' => ['jean1.jpg', 'jean2.jpg', 'jean3.jpg', 'jean4.jpg', 'jean5.jpg', 'jean6.jpg']
    ];
    
    foreach ($products as $product) {
        $product_name_lower = strtolower($product['name']);
        $brand_lower = strtolower($product['brand'] ?: '');
        
        // Find matching images
        $matching_images = [];
        foreach ($image_mappings as $keyword => $images) {
            if (strpos($product_name_lower, $keyword) !== false || strpos($brand_lower, $keyword) !== false) {
                foreach ($images as $img) {
                    $source_path = 'assets/images/' . $img;
                    if (file_exists($source_path)) {
                        $matching_images[] = $source_path;
                    }
                }
                break; // Use first matching category
            }
        }
        
        // If no specific match, use any available image
        if (empty($matching_images) && !empty($assets_images)) {
            $matching_images[] = $assets_images[array_rand($assets_images)];
        }
        
        if (!empty($matching_images)) {
            // Copy primary image
            $primary_image = $matching_images[0];
            $source_filename = basename($primary_image);
            $new_filename = 'product_' . $product['id'] . '_' . time() . '_' . $source_filename;
            $destination = $uploads_dir . $new_filename;
            
            if (copy($primary_image, $destination)) {
                echo "<div class='success'>✅ Copied: $source_filename → $new_filename</div>";
                $copied_count++;
                
                // Update product main image
                $image_url = 'uploads/products/' . $new_filename;
                $database->execute("UPDATE products SET image_url = ? WHERE id = ?", [$image_url, $product['id']]);
                
                // Clear existing product images
                $database->execute("DELETE FROM product_images WHERE product_id = ?", [$product['id']]);
                
                // Add primary image to product_images table
                $database->execute(
                    "INSERT INTO product_images (product_id, image_url, is_primary, sort_order, created_at) VALUES (?, ?, 1, 0, NOW())",
                    [$product['id'], $image_url]
                );
                
                echo "<div class='success'>✅ Assigned primary image to: " . htmlspecialchars($product['name']) . "</div>";
                $assigned_count++;
                
                // Add additional images if available
                for ($i = 1; $i < min(3, count($matching_images)); $i++) {
                    $additional_image = $matching_images[$i];
                    $add_filename = basename($additional_image);
                    $add_new_filename = 'product_' . $product['id'] . '_' . time() . '_' . $i . '_' . $add_filename;
                    $add_destination = $uploads_dir . $add_new_filename;
                    
                    if (copy($additional_image, $add_destination)) {
                        $add_image_url = 'uploads/products/' . $add_new_filename;
                        $database->execute(
                            "INSERT INTO product_images (product_id, image_url, is_primary, sort_order, created_at) VALUES (?, ?, 0, ?, NOW())",
                            [$product['id'], $add_image_url, $i]
                        );
                        echo "<div class='info'>➕ Added additional image $i for: " . htmlspecialchars($product['name']) . "</div>";
                    }
                }
            } else {
                echo "<div class='error'>❌ Failed to copy: $source_filename</div>";
            }
        } else {
            echo "<div class='error'>❌ No suitable image found for: " . htmlspecialchars($product['name']) . "</div>";
        }
    }
    
    echo "<div class='info'>📊 Summary: Copied $copied_count images, assigned to $assigned_count products</div>";
} else {
    echo "<div class='error'>❌ No images or products available for processing</div>";
}
echo "</div>";

// Step 4: Verify results
echo "<div class='section'>";
echo "<h2>✅ Verification</h2>";

$updated_products = $database->fetchAll("
    SELECT p.id, p.name, p.image_url, COUNT(pi.id) as image_count
    FROM products p 
    LEFT JOIN product_images pi ON p.id = pi.product_id 
    GROUP BY p.id
    ORDER BY p.id
");

echo "<h3>Updated Products:</h3>";
echo "<div style='display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px;'>";
foreach ($updated_products as $product) {
    echo "<div style='border: 1px solid #e5e7eb; padding: 10px; border-radius: 8px;'>";
    if ($product['image_url'] && file_exists($product['image_url'])) {
        echo "<img src='" . htmlspecialchars($product['image_url']) . "' style='width: 100%; height: 150px; object-fit: cover; border-radius: 5px; margin-bottom: 10px;'>";
        echo "<div class='success'>✅ Image working</div>";
    } else {
        echo "<div style='width: 100%; height: 150px; background: #f3f4f6; display: flex; align-items: center; justify-content: center; color: #9ca3af; border-radius: 5px; margin-bottom: 10px;'>";
        echo "<i class='fas fa-image' style='font-size: 2rem;'></i>";
        echo "</div>";
        echo "<div class='error'>❌ No image</div>";
    }
    echo "<strong>" . htmlspecialchars($product['name']) . "</strong><br>";
    echo "<small>Images: " . $product['image_count'] . "</small>";
    echo "</div>";
}
echo "</div>";
echo "</div>";

echo "<div style='margin-top: 30px; text-align: center;'>";
echo "<a href='index.php' style='background: #10b981; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; margin: 0 10px;'>🏠 Go to Homepage</a>";
echo "<a href='products.php' style='background: #3b82f6; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; margin: 0 10px;'>🛍️ View Products</a>";
echo "</div>";
?>

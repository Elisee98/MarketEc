<?php
/**
 * MarketHub - Fix Image Display Issues
 * This script addresses image display problems in the platform
 */

require_once 'config/config.php';

echo "<h1>🔧 MarketHub Image Display Fix</h1>";
echo "<style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    .success { color: #10b981; background: #f0fdf4; padding: 10px; border-radius: 5px; margin: 10px 0; }
    .error { color: #ef4444; background: #fef2f2; padding: 10px; border-radius: 5px; margin: 10px 0; }
    .info { color: #3b82f6; background: #eff6ff; padding: 10px; border-radius: 5px; margin: 10px 0; }
    .section { margin: 20px 0; padding: 15px; border: 1px solid #e5e7eb; border-radius: 8px; }
</style>";

// Step 1: Check current image status
echo "<div class='section'>";
echo "<h2>📊 Current Image Status</h2>";

// Check products with image URLs
$products_with_images = $database->fetchAll("
    SELECT p.id, p.name, p.image_url, 
           COUNT(pi.id) as image_count
    FROM products p 
    LEFT JOIN product_images pi ON p.id = pi.product_id 
    GROUP BY p.id
");

echo "<h3>Products and their images:</h3>";
foreach ($products_with_images as $product) {
    echo "<div style='margin: 10px 0; padding: 10px; background: #f9fafb; border-radius: 5px;'>";
    echo "<strong>Product:</strong> " . htmlspecialchars($product['name']) . "<br>";
    echo "<strong>Main Image URL:</strong> " . ($product['image_url'] ?: 'None') . "<br>";
    echo "<strong>Additional Images:</strong> " . $product['image_count'] . "<br>";
    
    // Check if main image file exists
    if ($product['image_url']) {
        $image_path = $product['image_url'];
        if (file_exists($image_path)) {
            echo "<span class='success'>✅ Main image file exists</span>";
        } else {
            echo "<span class='error'>❌ Main image file missing: $image_path</span>";
        }
    }
    echo "</div>";
}
echo "</div>";

// Step 2: Check uploads directory structure
echo "<div class='section'>";
echo "<h2>📁 Directory Structure Check</h2>";

$uploads_dir = 'uploads/products/';
if (!is_dir($uploads_dir)) {
    echo "<div class='error'>❌ Products upload directory doesn't exist: $uploads_dir</div>";
    if (mkdir($uploads_dir, 0755, true)) {
        echo "<div class='success'>✅ Created products upload directory</div>";
    } else {
        echo "<div class='error'>❌ Failed to create products upload directory</div>";
    }
} else {
    echo "<div class='success'>✅ Products upload directory exists</div>";
}

// List actual files in uploads/products
$actual_files = glob($uploads_dir . '*');
echo "<h3>Files in uploads/products/:</h3>";
if (empty($actual_files)) {
    echo "<div class='info'>No files found in uploads/products/</div>";
} else {
    foreach ($actual_files as $file) {
        $filename = basename($file);
        $is_image = in_array(strtolower(pathinfo($filename, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
        $icon = $is_image ? '🖼️' : '📄';
        echo "<div>$icon $filename " . ($is_image ? '(Image)' : '(Not an image)') . "</div>";
    }
}
echo "</div>";

// Step 3: Fix missing images with placeholders
echo "<div class='section'>";
echo "<h2>🔧 Creating Placeholder Images</h2>";

function createPlaceholderImage($filename, $product_name) {
    $filepath = 'uploads/products/' . $filename;
    
    // Create a simple placeholder image
    $width = 400;
    $height = 300;
    $image = imagecreate($width, $height);
    
    // Colors
    $bg_color = imagecolorallocate($image, 245, 245, 245); // Light gray
    $text_color = imagecolorallocate($image, 107, 114, 128); // Dark gray
    $border_color = imagecolorallocate($image, 229, 231, 235); // Border gray
    
    // Fill background
    imagefill($image, 0, 0, $bg_color);
    
    // Add border
    imagerectangle($image, 0, 0, $width-1, $height-1, $border_color);
    
    // Add text
    $font_size = 3;
    $text = "Product Image";
    $text_width = imagefontwidth($font_size) * strlen($text);
    $text_height = imagefontheight($font_size);
    $x = ($width - $text_width) / 2;
    $y = ($height - $text_height) / 2 - 20;
    
    imagestring($image, $font_size, $x, $y, $text, $text_color);
    
    // Add product name (truncated)
    $product_text = substr($product_name, 0, 30);
    $product_width = imagefontwidth(2) * strlen($product_text);
    $px = ($width - $product_width) / 2;
    $py = $y + 30;
    
    imagestring($image, 2, $px, $py, $product_text, $text_color);
    
    // Save as JPEG
    $success = imagejpeg($image, $filepath, 80);
    imagedestroy($image);
    
    return $success;
}

// Create placeholder images for products with missing images
$fixed_count = 0;
foreach ($products_with_images as $product) {
    if ($product['image_url'] && !file_exists($product['image_url'])) {
        $filename = basename($product['image_url']);
        
        // Ensure it has a proper image extension
        $path_info = pathinfo($filename);
        if (!in_array(strtolower($path_info['extension'] ?? ''), ['jpg', 'jpeg', 'png', 'gif'])) {
            $filename = $path_info['filename'] . '.jpg';
            
            // Update database with corrected filename
            $new_image_url = 'uploads/products/' . $filename;
            $database->execute("UPDATE products SET image_url = ? WHERE id = ?", [$new_image_url, $product['id']]);
        }
        
        if (createPlaceholderImage($filename, $product['name'])) {
            echo "<div class='success'>✅ Created placeholder for: " . htmlspecialchars($product['name']) . "</div>";
            $fixed_count++;
        } else {
            echo "<div class='error'>❌ Failed to create placeholder for: " . htmlspecialchars($product['name']) . "</div>";
        }
    }
}

echo "<div class='info'>📊 Created $fixed_count placeholder images</div>";
echo "</div>";

// Step 4: Update image URLs to use proper paths
echo "<div class='section'>";
echo "<h2>🔗 Fixing Image URL Paths</h2>";

// Check if any image URLs need the SITE_URL prefix
$products_to_fix = $database->fetchAll("
    SELECT id, name, image_url
    FROM products
    WHERE image_url IS NOT NULL
    AND image_url != ''
    AND image_url NOT LIKE 'http%'
");

$url_fixes = 0;
foreach ($products_to_fix as $product) {
    $current_url = $product['image_url'];

    // Ensure the path starts with uploads/ (not with leading slash)
    if (strpos($current_url, 'uploads/') !== 0) {
        $new_url = 'uploads/products/' . basename($current_url);
        $database->execute("UPDATE products SET image_url = ? WHERE id = ?", [$new_url, $product['id']]);
        echo "<div class='success'>✅ Fixed URL for: " . htmlspecialchars($product['name']) . "</div>";
        $url_fixes++;
    }
}

echo "<div class='info'>📊 Fixed $url_fixes image URL paths</div>";
echo "</div>";

// Step 5: Test image display
echo "<div class='section'>";
echo "<h2>🖼️ Image Display Test</h2>";

$test_products = $database->fetchAll("
    SELECT id, name, image_url
    FROM products
    WHERE image_url IS NOT NULL
    LIMIT 5
");

echo "<div style='display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;'>";
foreach ($test_products as $product) {
    echo "<div style='border: 1px solid #e5e7eb; padding: 10px; border-radius: 8px; text-align: center;'>";
    echo "<img src='" . htmlspecialchars($product['image_url']) . "' alt='" . htmlspecialchars($product['name']) . "' style='width: 100%; height: 150px; object-fit: cover; border-radius: 5px; margin-bottom: 10px;' onerror=\"this.style.display='none'; this.nextElementSibling.style.display='block';\">";
    echo "<div style='display: none; width: 100%; height: 150px; background: #f3f4f6; display: flex; align-items: center; justify-content: center; color: #9ca3af; border-radius: 5px; margin-bottom: 10px;'><i class='fas fa-image' style='font-size: 2rem;'></i></div>";
    echo "<small>" . htmlspecialchars($product['name']) . "</small>";
    echo "</div>";
}
echo "</div>";
echo "</div>";

echo "<div class='section'>";
echo "<h2>✅ Fix Complete</h2>";
echo "<p>The image display issues have been addressed. Here's what was done:</p>";
echo "<ul>";
echo "<li>✅ Checked directory structure</li>";
echo "<li>✅ Created placeholder images for missing files</li>";
echo "<li>✅ Fixed image URL paths</li>";
echo "<li>✅ Corrected file extensions</li>";
echo "</ul>";
echo "<p><strong>Next steps:</strong></p>";
echo "<ul>";
echo "<li>Replace placeholder images with actual product photos</li>";
echo "<li>Test image upload functionality</li>";
echo "<li>Verify images display correctly on all pages</li>";
echo "</ul>";
echo "</div>";

echo "<div style='margin-top: 30px; text-align: center;'>";
echo "<a href='index.php' style='background: #10b981; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; margin: 0 10px;'>🏠 Go to Homepage</a>";
echo "<a href='products.php' style='background: #3b82f6; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; margin: 0 10px;'>🛍️ View Products</a>";
echo "</div>";
?>

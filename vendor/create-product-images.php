<?php
/**
 * Create Product Images for Sample Products
 * This script updates product image URLs with placeholder paths
 */

require_once '../config/config.php';

echo "<h2>Setting Up Product Images</h2>";

// Create uploads directory if it doesn't exist
$upload_dir = '../uploads/products/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0755, true);
    echo "✅ Created uploads directory<br>";
}

// Function to create a simple HTML-based placeholder (no image generation needed)
function createSimplePlaceholder($filename, $brand = 'Product') {
    global $upload_dir;

    // Create a simple text file as placeholder (you can replace with actual images later)
    $placeholder_content = "Placeholder for $filename - $brand product image";
    $placeholder_file = $upload_dir . str_replace('.jpg', '.txt', $filename);
    file_put_contents($placeholder_file, $placeholder_content);

    return true;
}

// Product image mappings (you can replace these with actual product images)
$product_images = [
    // Laptops
    'MacBook Pro 16-inch M3 Max' => [
        'macbook_pro_16_m3_max_1.jpg',
        'macbook_pro_16_m3_max_2.jpg',
        'macbook_pro_16_m3_max_3.jpg'
    ],
    'Dell XPS 13 Plus' => [
        'dell_xps_13_plus_1.jpg',
        'dell_xps_13_plus_2.jpg',
        'dell_xps_13_plus_3.jpg'
    ],
    'HP Spectre x360 14' => [
        'hp_spectre_x360_14_1.jpg',
        'hp_spectre_x360_14_2.jpg',
        'hp_spectre_x360_14_3.jpg'
    ],
    'Lenovo ThinkPad X1 Carbon Gen 11' => [
        'lenovo_thinkpad_x1_carbon_1.jpg',
        'lenovo_thinkpad_x1_carbon_2.jpg',
        'lenovo_thinkpad_x1_carbon_3.jpg'
    ],
    'ASUS ROG Zephyrus G16' => [
        'asus_rog_zephyrus_g16_1.jpg',
        'asus_rog_zephyrus_g16_2.jpg',
        'asus_rog_zephyrus_g16_3.jpg'
    ],
    
    // iPhones
    'iPhone 15 Pro Max' => [
        'iphone_15_pro_max_1.jpg',
        'iphone_15_pro_max_2.jpg',
        'iphone_15_pro_max_3.jpg'
    ],
    'iPhone 15 Pro' => [
        'iphone_15_pro_1.jpg',
        'iphone_15_pro_2.jpg',
        'iphone_15_pro_3.jpg'
    ],
    'iPhone 15' => [
        'iphone_15_1.jpg',
        'iphone_15_2.jpg',
        'iphone_15_3.jpg'
    ],
    'iPhone 14' => [
        'iphone_14_1.jpg',
        'iphone_14_2.jpg',
        'iphone_14_3.jpg'
    ],
    'iPhone SE (3rd generation)' => [
        'iphone_se_3rd_1.jpg',
        'iphone_se_3rd_2.jpg',
        'iphone_se_3rd_3.jpg'
    ],
    
    // Other Electronics
    'iPad Pro 12.9-inch M2' => [
        'ipad_pro_129_m2_1.jpg',
        'ipad_pro_129_m2_2.jpg',
        'ipad_pro_129_m2_3.jpg'
    ],
    'Samsung Galaxy S24 Ultra' => [
        'samsung_galaxy_s24_ultra_1.jpg',
        'samsung_galaxy_s24_ultra_2.jpg',
        'samsung_galaxy_s24_ultra_3.jpg'
    ]
];

// Function to get brand from filename
function getBrandFromFilename($filename) {
    if (strpos($filename, 'macbook') !== false || strpos($filename, 'iphone') !== false || strpos($filename, 'ipad') !== false) {
        return 'Apple';
    } elseif (strpos($filename, 'dell') !== false) {
        return 'Dell';
    } elseif (strpos($filename, 'hp') !== false) {
        return 'HP';
    } elseif (strpos($filename, 'lenovo') !== false) {
        return 'Lenovo';
    } elseif (strpos($filename, 'asus') !== false) {
        return 'ASUS';
    } elseif (strpos($filename, 'samsung') !== false) {
        return 'Samsung';
    } else {
        return 'Generic';
    }
}

try {
    // Get all products for vendor sage
    $vendor = $database->fetch("SELECT id FROM users WHERE email LIKE '%sage%' OR first_name LIKE '%sage%' LIMIT 1");
    
    if (!$vendor) {
        echo "❌ Vendor 'sage' not found<br>";
        exit;
    }
    
    $vendor_id = $vendor['id'];
    $products = $database->fetchAll("SELECT * FROM products WHERE vendor_id = ?", [$vendor_id]);
    
    echo "<h3>Creating Images for " . count($products) . " Products</h3>";
    
    foreach ($products as $product) {
        $product_name = $product['name'];
        echo "<h4>Processing: $product_name</h4>";
        
        // Clear existing images
        $database->execute("DELETE FROM product_images WHERE product_id = ?", [$product['id']]);
        
        if (isset($product_images[$product_name])) {
            $images = $product_images[$product_name];

            foreach ($images as $index => $image_filename) {
                // Use placeholder URL (you can replace with actual images later)
                $image_url = 'uploads/products/' . $image_filename;
                $brand = getBrandFromFilename($image_filename);

                // Create simple placeholder file
                createSimplePlaceholder($image_filename, $brand);

                // Insert into product_images table
                $is_primary = ($index === 0) ? 1 : 0;
                $database->execute(
                    "INSERT INTO product_images (product_id, image_url, is_primary, created_at) VALUES (?, ?, ?, NOW())",
                    [$product['id'], $image_url, $is_primary]
                );

                // Update main product image_url if primary
                if ($is_primary) {
                    $database->execute(
                        "UPDATE products SET image_url = ? WHERE id = ?",
                        [$image_url, $product['id']]
                    );
                }

                echo "✅ Set image URL: $image_filename" . ($is_primary ? " (Primary)" : "") . "<br>";
            }
        } else {
            // Create a single default image
            $default_filename = 'product_' . $product['id'] . '_default.jpg';
            $image_url = 'uploads/products/' . $default_filename;

            // Create simple placeholder
            createSimplePlaceholder($default_filename, 'Generic');

            $database->execute(
                "INSERT INTO product_images (product_id, image_url, is_primary, created_at) VALUES (?, ?, 1, NOW())",
                [$product['id'], $image_url]
            );

            $database->execute(
                "UPDATE products SET image_url = ? WHERE id = ?",
                [$image_url, $product['id']]
            );

            echo "✅ Set default image URL: $default_filename<br>";
        }
    }
    
    echo "<h3>✅ All Product Images Created Successfully!</h3>";
    echo "<p><strong>Total Products:</strong> " . count($products) . "</p>";
    echo "<p><strong>Images Directory:</strong> uploads/products/</p>";
    echo "<p><a href='spa-dashboard.php?page=products' target='_blank'>View Products in Dashboard</a></p>";
    
} catch (Exception $e) {
    echo "<h3>❌ Error</h3>";
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>

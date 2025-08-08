<?php
/**
 * Add Sample Products for Vendor Sage
 * This script adds laptops, iPhones, and other products with complete details
 */

require_once '../config/config.php';

echo "<h2>Adding Sample Products for Vendor Sage</h2>";

try {
    // Find vendor "sage"
    $vendor = $database->fetch("SELECT * FROM users WHERE email LIKE '%sage%' OR first_name LIKE '%sage%' OR last_name LIKE '%sage%' LIMIT 1");
    
    if (!$vendor) {
        // Create vendor sage if doesn't exist
        $password = password_hash('sage123', PASSWORD_DEFAULT);
        $vendor_id = $database->execute(
            "INSERT INTO users (first_name, last_name, email, password, user_type, status, created_at) VALUES (?, ?, ?, ?, 'vendor', 'active', NOW())",
            ['Sage', 'Vendor', 'sage@markethub.com', $password]
        );
        echo "✅ Created vendor 'Sage' with ID: $vendor_id<br>";
    } else {
        $vendor_id = $vendor['id'];
        echo "✅ Found vendor 'Sage' with ID: $vendor_id<br>";
    }

    // Get category IDs
    $electronics_cat = $database->fetch("SELECT id FROM categories WHERE name = 'Electronics'");
    $electronics_id = $electronics_cat ? $electronics_cat['id'] : 1;

    // Sample products data
    $products = [
        // Laptops
        [
            'name' => 'MacBook Pro 16-inch M3 Max',
            'description' => 'The most powerful MacBook Pro ever with M3 Max chip, 16-inch Liquid Retina XDR display, up to 128GB unified memory, and up to 8TB SSD storage. Perfect for professional video editing, 3D rendering, and software development.',
            'category_id' => $electronics_id,
            'brand' => 'Apple',
            'price' => 2499.00,
            'compare_price' => 2799.00,
            'stock_quantity' => 15,
            'sku' => 'MBP-16-M3MAX-001',
            'weight' => 2.16,
            'dimensions' => '35.57 x 24.81 x 1.68 cm',
            'tags' => 'laptop, macbook, apple, professional, m3 max, 16 inch',
            'status' => 'active'
        ],
        [
            'name' => 'Dell XPS 13 Plus',
            'description' => 'Ultra-premium 13-inch laptop with 12th Gen Intel Core processors, stunning InfinityEdge display, and premium materials. Features a capacitive touch function row and invisible haptic touchpad.',
            'category_id' => $electronics_id,
            'brand' => 'Dell',
            'price' => 1299.00,
            'compare_price' => 1499.00,
            'stock_quantity' => 25,
            'sku' => 'DELL-XPS13-PLUS-001',
            'weight' => 1.26,
            'dimensions' => '29.5 x 19.9 x 1.55 cm',
            'tags' => 'laptop, dell, xps, ultrabook, intel, premium',
            'status' => 'active'
        ],
        [
            'name' => 'HP Spectre x360 14',
            'description' => '2-in-1 convertible laptop with 13.5-inch 3K2K OLED touch display, Intel Evo platform, and gem-cut design. Perfect for creative professionals and business users.',
            'category_id' => $electronics_id,
            'brand' => 'HP',
            'price' => 1199.00,
            'compare_price' => 1399.00,
            'stock_quantity' => 20,
            'sku' => 'HP-SPECTRE-X360-14-001',
            'weight' => 1.34,
            'dimensions' => '29.8 x 21.8 x 1.69 cm',
            'tags' => 'laptop, hp, spectre, 2-in-1, convertible, oled, touchscreen',
            'status' => 'active'
        ],
        [
            'name' => 'Lenovo ThinkPad X1 Carbon Gen 11',
            'description' => 'Business ultrabook with 14-inch display, 13th Gen Intel Core processors, and legendary ThinkPad durability. Features rapid charging and all-day battery life.',
            'category_id' => $electronics_id,
            'brand' => 'Lenovo',
            'price' => 1599.00,
            'compare_price' => 1799.00,
            'stock_quantity' => 18,
            'sku' => 'LENOVO-X1-CARBON-G11-001',
            'weight' => 1.12,
            'dimensions' => '31.5 x 22.1 x 1.49 cm',
            'tags' => 'laptop, lenovo, thinkpad, business, ultrabook, carbon fiber',
            'status' => 'active'
        ],
        [
            'name' => 'ASUS ROG Zephyrus G16',
            'description' => 'Gaming laptop with AMD Ryzen 9 processor, NVIDIA RTX 4080, 16-inch QHD+ 240Hz display. Ultra-slim design meets powerful gaming performance.',
            'category_id' => $electronics_id,
            'brand' => 'ASUS',
            'price' => 2299.00,
            'compare_price' => 2599.00,
            'stock_quantity' => 12,
            'sku' => 'ASUS-ROG-G16-001',
            'weight' => 1.95,
            'dimensions' => '35.4 x 24.6 x 1.99 cm',
            'tags' => 'laptop, asus, rog, gaming, ryzen, rtx, 240hz',
            'status' => 'active'
        ],

        // iPhones
        [
            'name' => 'iPhone 15 Pro Max',
            'description' => 'The ultimate iPhone with titanium design, A17 Pro chip, Pro camera system with 5x Telephoto, and Action Button. Available in Natural Titanium, Blue Titanium, White Titanium, and Black Titanium.',
            'category_id' => $electronics_id,
            'brand' => 'Apple',
            'price' => 1199.00,
            'compare_price' => 1299.00,
            'stock_quantity' => 30,
            'sku' => 'IPHONE-15-PRO-MAX-001',
            'weight' => 0.221,
            'dimensions' => '15.99 x 7.69 x 0.83 cm',
            'tags' => 'iphone, apple, smartphone, pro max, titanium, a17 pro',
            'status' => 'active'
        ],
        [
            'name' => 'iPhone 15 Pro',
            'description' => 'Pro iPhone with titanium design, A17 Pro chip, Pro camera system with 3x Telephoto, and customizable Action Button. Perfect balance of performance and portability.',
            'category_id' => $electronics_id,
            'brand' => 'Apple',
            'price' => 999.00,
            'compare_price' => 1099.00,
            'stock_quantity' => 35,
            'sku' => 'IPHONE-15-PRO-001',
            'weight' => 0.187,
            'dimensions' => '14.67 x 7.09 x 0.83 cm',
            'tags' => 'iphone, apple, smartphone, pro, titanium, a17 pro',
            'status' => 'active'
        ],
        [
            'name' => 'iPhone 15',
            'description' => 'The new iPhone with Dynamic Island, 48MP Main camera, A16 Bionic chip, and USB-C. Available in Pink, Yellow, Green, Blue, and Black.',
            'category_id' => $electronics_id,
            'brand' => 'Apple',
            'price' => 799.00,
            'compare_price' => 899.00,
            'stock_quantity' => 40,
            'sku' => 'IPHONE-15-001',
            'weight' => 0.171,
            'dimensions' => '14.76 x 7.15 x 0.78 cm',
            'tags' => 'iphone, apple, smartphone, dynamic island, usb-c',
            'status' => 'active'
        ],
        [
            'name' => 'iPhone 14',
            'description' => 'Previous generation iPhone with A15 Bionic chip, advanced dual-camera system, and all-day battery life. Great value for money.',
            'category_id' => $electronics_id,
            'brand' => 'Apple',
            'price' => 699.00,
            'compare_price' => 799.00,
            'stock_quantity' => 25,
            'sku' => 'IPHONE-14-001',
            'weight' => 0.172,
            'dimensions' => '14.67 x 7.15 x 0.78 cm',
            'tags' => 'iphone, apple, smartphone, a15 bionic, dual camera',
            'status' => 'active'
        ],
        [
            'name' => 'iPhone SE (3rd generation)',
            'description' => 'Most affordable iPhone with A15 Bionic chip, 4.7-inch Retina HD display, Touch ID, and classic home button design. Perfect for users who prefer compact phones.',
            'category_id' => $electronics_id,
            'brand' => 'Apple',
            'price' => 429.00,
            'compare_price' => 499.00,
            'stock_quantity' => 20,
            'sku' => 'IPHONE-SE-3RD-001',
            'weight' => 0.144,
            'dimensions' => '13.84 x 6.73 x 0.73 cm',
            'tags' => 'iphone, apple, smartphone, se, compact, touch id, affordable',
            'status' => 'active'
        ],

        // Additional Electronics
        [
            'name' => 'iPad Pro 12.9-inch M2',
            'description' => 'Most advanced iPad with M2 chip, 12.9-inch Liquid Retina XDR display, and support for Apple Pencil (2nd generation). Perfect for creative professionals.',
            'category_id' => $electronics_id,
            'brand' => 'Apple',
            'price' => 1099.00,
            'compare_price' => 1199.00,
            'stock_quantity' => 22,
            'sku' => 'IPAD-PRO-129-M2-001',
            'weight' => 0.682,
            'dimensions' => '28.06 x 21.49 x 0.61 cm',
            'tags' => 'ipad, apple, tablet, pro, m2 chip, liquid retina',
            'status' => 'active'
        ],
        [
            'name' => 'Samsung Galaxy S24 Ultra',
            'description' => 'Premium Android smartphone with S Pen, 200MP camera, Snapdragon 8 Gen 3, and 6.8-inch Dynamic AMOLED 2X display. Built with titanium frame.',
            'category_id' => $electronics_id,
            'brand' => 'Samsung',
            'price' => 1299.00,
            'compare_price' => 1399.00,
            'stock_quantity' => 28,
            'sku' => 'SAMSUNG-S24-ULTRA-001',
            'weight' => 0.232,
            'dimensions' => '16.26 x 7.9 x 0.86 cm',
            'tags' => 'samsung, galaxy, android, smartphone, s pen, ultra, titanium',
            'status' => 'active'
        ]
    ];

    echo "<h3>Adding Products...</h3>";

    foreach ($products as $index => $product) {
        try {
            // Insert product
            $product_id = $database->execute(
                "INSERT INTO products (vendor_id, name, description, category_id, brand, price, compare_price, stock_quantity, sku, weight, dimensions, tags, status, created_at) 
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())",
                [
                    $vendor_id,
                    $product['name'],
                    $product['description'],
                    $product['category_id'],
                    $product['brand'],
                    $product['price'],
                    $product['compare_price'],
                    $product['stock_quantity'],
                    $product['sku'],
                    $product['weight'],
                    $product['dimensions'],
                    $product['tags'],
                    $product['status']
                ]
            );

            echo "✅ Added product: <strong>{$product['name']}</strong> (ID: $product_id)<br>";

            // Create a placeholder image entry (you can replace with actual images later)
            $placeholder_image = "uploads/products/placeholder_" . strtolower(str_replace(' ', '_', $product['brand'])) . ".jpg";
            
            $database->execute(
                "INSERT INTO product_images (product_id, image_url, is_primary, created_at) VALUES (?, ?, 1, NOW())",
                [$product_id, $placeholder_image]
            );

            // Update main product image_url
            $database->execute(
                "UPDATE products SET image_url = ? WHERE id = ?",
                [$placeholder_image, $product_id]
            );

        } catch (Exception $e) {
            echo "❌ Error adding {$product['name']}: " . $e->getMessage() . "<br>";
        }
    }

    // Create vendor store if it doesn't exist
    $existing_store = $database->fetch("SELECT id FROM vendor_stores WHERE vendor_id = ?", [$vendor_id]);
    
    if (!$existing_store) {
        $database->execute(
            "INSERT INTO vendor_stores (vendor_id, store_name, store_description, business_type, shipping_fee, free_shipping_threshold, status, created_at) 
             VALUES (?, ?, ?, ?, ?, ?, 'active', NOW())",
            [
                $vendor_id,
                "Sage Electronics Store",
                "Premium electronics retailer specializing in laptops, smartphones, tablets, and cutting-edge technology. We offer the latest products from top brands like Apple, Samsung, Dell, HP, and more.",
                "company",
                1500, // 1500 RWF shipping
                50000  // Free shipping over 50,000 RWF
            ]
        );
        echo "✅ Created vendor store for Sage<br>";
    }

    echo "<h3>✅ Sample Products Added Successfully!</h3>";
    echo "<p><strong>Total Products Added:</strong> " . count($products) . "</p>";
    echo "<p><strong>Vendor:</strong> Sage (ID: $vendor_id)</p>";
    echo "<p><strong>Categories:</strong> Electronics</p>";
    echo "<p><a href='spa-dashboard.php' target='_blank'>View Vendor Dashboard</a></p>";
    echo "<p><a href='../index.php' target='_blank'>View Customer Store</a></p>";

} catch (Exception $e) {
    echo "<h3>❌ Error</h3>";
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>

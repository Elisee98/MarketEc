<?php
/**
 * Add Product API for Vendors
 */

require_once '../../config/config.php';

header('Content-Type: application/json');

// Check if user is vendor
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'vendor') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Access denied']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Verify CSRF token
if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Invalid security token']);
    exit;
}

$vendor_id = $_SESSION['user_id'];

// Debug: Log all received data
error_log("=== ADD PRODUCT DEBUG ===");
error_log("POST data: " . print_r($_POST, true));
error_log("FILES data: " . print_r($_FILES, true));
error_log("Vendor ID: " . $vendor_id);

try {
    // Validate required fields
    $required_fields = ['name', 'category_id', 'description', 'price', 'stock_quantity'];
    foreach ($required_fields as $field) {
        if (empty($_POST[$field])) {
            echo json_encode(['success' => false, 'message' => "Field '$field' is required"]);
            exit;
        }
    }

    // Sanitize and validate input
    $name = sanitizeInput($_POST['name']);
    $category_id = intval($_POST['category_id']);
    $description = sanitizeInput($_POST['description']);
    $brand = sanitizeInput($_POST['brand'] ?? '');
    $price = floatval($_POST['price']);
    $compare_price = !empty($_POST['compare_price']) ? floatval($_POST['compare_price']) : null;
    $stock_quantity = intval($_POST['stock_quantity']);
    $sku = sanitizeInput($_POST['sku'] ?? '');
    $weight = !empty($_POST['weight']) ? floatval($_POST['weight']) : null;
    $dimensions = sanitizeInput($_POST['dimensions'] ?? '');
    $tags = sanitizeInput($_POST['tags'] ?? '');

    // Debug: Log received data
    $image_count = 0;
    if (isset($_FILES['images']) && is_array($_FILES['images']['name'])) {
        $image_count = count(array_filter($_FILES['images']['name']));
    }
    error_log("Add product request - Name: $name, Category: $category_id, Images: $image_count");

    // Validate data
    if ($price <= 0) {
        echo json_encode(['success' => false, 'message' => 'Price must be greater than 0']);
        exit;
    }

    if ($stock_quantity < 0) {
        echo json_encode(['success' => false, 'message' => 'Stock quantity cannot be negative']);
        exit;
    }

    // Check if category exists
    $category = $database->fetch("SELECT id FROM categories WHERE id = ? AND status = 'active'", [$category_id]);
    if (!$category) {
        echo json_encode(['success' => false, 'message' => 'Invalid category selected']);
        exit;
    }

    // Check if SKU is unique (if provided)
    if (!empty($sku)) {
        $existing_sku = $database->fetch("SELECT id FROM products WHERE sku = ? AND vendor_id != ?", [$sku, $vendor_id]);
        if ($existing_sku) {
            echo json_encode(['success' => false, 'message' => 'SKU already exists']);
            exit;
        }
    }

    // Debug: Check what files we received
    error_log("=== IMAGE UPLOAD DEBUG ===");
    error_log("FILES array: " . print_r($_FILES, true));
    if (isset($_FILES['images'])) {
        error_log("Images field exists");
        if (is_array($_FILES['images']['name'])) {
            error_log("Images is array with " . count($_FILES['images']['name']) . " items");
            error_log("First filename: " . ($_FILES['images']['name'][0] ?? 'EMPTY'));
        } else {
            error_log("Images name is not array: " . $_FILES['images']['name']);
        }
    } else {
        error_log("No images field in FILES");
    }

    // Handle image uploads
    $image_urls = [];
    if (isset($_FILES['images']) && is_array($_FILES['images']['name']) && !empty($_FILES['images']['name'][0])) {
        error_log("Starting image upload process...");
        $upload_dir = '../../uploads/products/';

        // Create upload directory if it doesn't exist
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        foreach ($_FILES['images']['name'] as $key => $filename) {
            if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
                $file_tmp = $_FILES['images']['tmp_name'][$key];
                $file_size = $_FILES['images']['size'][$key];
                $file_type = $_FILES['images']['type'][$key];

                // Validate file type
                $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                if (!in_array($file_type, $allowed_types)) {
                    continue;
                }

                // Validate file size (5MB max)
                if ($file_size > 5 * 1024 * 1024) {
                    continue;
                }

                // Generate unique filename with vendor prefix
                $file_extension = pathinfo($filename, PATHINFO_EXTENSION);
                $new_filename = 'vendor_' . $vendor_id . '_' . uniqid() . '_' . time() . '.' . $file_extension;
                $upload_path = $upload_dir . $new_filename;

                if (move_uploaded_file($file_tmp, $upload_path)) {
                    $image_urls[] = 'uploads/products/' . $new_filename;
                }
            }
        }
    }

    // Generate SKU if not provided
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

    // Insert product into database
    $sql = "INSERT INTO products (
        vendor_id, name, slug, description, category_id, brand, price, compare_price,
        stock_quantity, sku, weight, dimensions, tags, image_url, status, created_at
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW())";

    $params = [
        $vendor_id,
        $name,
        $slug,
        $description,
        $category_id,
        $brand,
        $price,
        $compare_price,
        $stock_quantity,
        $sku,
        $weight,
        $dimensions,
        $tags,
        !empty($image_urls) ? $image_urls[0] : null // Use first image as main image
    ];

    $product_id = $database->execute($sql, $params, true); // true to get insert ID

    // Insert all images into product_images table
    if (!empty($image_urls)) {
        foreach ($image_urls as $index => $image_url) {
            $is_primary = ($index === 0) ? 1 : 0;
            $database->execute(
                "INSERT INTO product_images (product_id, image_url, is_primary, created_at) VALUES (?, ?, ?, NOW())",
                [$product_id, $image_url, $is_primary]
            );
        }
    }

    // Activity logging removed - function doesn't exist

    echo json_encode([
        'success' => true,
        'message' => 'Product added successfully and is pending approval',
        'product_id' => $product_id
    ]);

} catch (Exception $e) {
    error_log("Add product error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred while adding the product'
    ]);
}
?>

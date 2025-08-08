<?php
session_start();
require_once '../config/config.php';

// Log all requests to this file
$log = "=== " . date('Y-m-d H:i:s') . " ===\n";
$log .= "Method: " . $_SERVER['REQUEST_METHOD'] . "\n";
$log .= "POST Data: " . print_r($_POST, true) . "\n";
$log .= "FILES Data: " . print_r($_FILES, true) . "\n";
$log .= "Session: " . print_r($_SESSION, true) . "\n";
$log .= "Headers: " . print_r(getallheaders(), true) . "\n";
$log .= "\n";

file_put_contents('ajax-debug.log', $log, FILE_APPEND);

// Return JSON response
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Check session
        if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'vendor') {
            throw new Exception('Not logged in as vendor');
        }
        
        // Check CSRF token
        if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
            throw new Exception('Invalid CSRF token');
        }
        
        // Validate required fields
        $name = trim($_POST['name'] ?? '');
        $category_id = $_POST['category_id'] ?? '';
        $price = $_POST['price'] ?? '';
        $stock_quantity = $_POST['stock_quantity'] ?? '';
        
        if (empty($name)) {
            throw new Exception('Product name is required');
        }
        if (empty($category_id)) {
            throw new Exception('Category is required');
        }
        if (empty($price) || $price <= 0) {
            throw new Exception('Valid price is required');
        }
        if (empty($stock_quantity) || $stock_quantity < 0) {
            throw new Exception('Valid stock quantity is required');
        }
        
        // Generate slug
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
        $slug = trim($slug, '-');
        
        // Make slug unique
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
        
        // Generate SKU
        $sku = $_POST['sku'] ?? '';
        if (empty($sku)) {
            $sku = strtoupper(substr($name, 0, 3)) . '-' . time();
        }
        
        // Insert product
        $sql = "INSERT INTO products (
            vendor_id, name, slug, sku, category_id, brand, description, 
            price, compare_price, stock_quantity, weight, dimensions, tags, 
            status, created_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW())";
        
        $params = [
            $_SESSION['user_id'],
            $name,
            $slug,
            $sku,
            $category_id,
            $_POST['brand'] ?? '',
            $_POST['description'] ?? '',
            $price,
            $_POST['compare_price'] ?? null,
            $stock_quantity,
            $_POST['weight'] ?? null,
            $_POST['dimensions'] ?? '',
            $_POST['tags'] ?? ''
        ];
        
        $product_id = $database->execute($sql, $params);
        
        // Handle image uploads if any
        if (!empty($_FILES['images']['name'][0])) {
            // Image upload logic here
        }
        
        echo json_encode([
            'success' => true,
            'message' => 'Product added successfully',
            'product_id' => $product_id,
            'debug' => [
                'name' => $name,
                'slug' => $slug,
                'sku' => $sku,
                'price' => $price,
                'stock' => $stock_quantity
            ]
        ]);
        
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => $e->getMessage(),
            'debug' => [
                'post_data' => $_POST,
                'session_user' => $_SESSION['user_id'] ?? 'not set',
                'csrf_token_received' => isset($_POST['csrf_token']),
                'csrf_token_valid' => isset($_POST['csrf_token']) ? verifyCSRFToken($_POST['csrf_token']) : false
            ]
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
}
?>

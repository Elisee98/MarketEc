<?php
/**
 * Product Image Management API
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

$action = sanitizeInput($_POST['action'] ?? '');
$vendor_id = $_SESSION['user_id'];

if (!$action) {
    echo json_encode(['success' => false, 'message' => 'Missing action parameter']);
    exit;
}

try {
    switch ($action) {
        case 'upload':
            $product_id = intval($_POST['product_id'] ?? 0);
            
            // Verify product belongs to vendor
            $product = $database->fetch("SELECT id FROM products WHERE id = ? AND vendor_id = ?", [$product_id, $vendor_id]);
            if (!$product) {
                echo json_encode(['success' => false, 'message' => 'Product not found or access denied']);
                exit;
            }
            
            if (empty($_FILES['images']['name'][0])) {
                echo json_encode(['success' => false, 'message' => 'No files uploaded']);
                exit;
            }
            
            $upload_dir = '../../uploads/products/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $uploaded_images = [];
            $errors = [];
            
            foreach ($_FILES['images']['name'] as $key => $filename) {
                if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
                    $file_tmp = $_FILES['images']['tmp_name'][$key];
                    $file_size = $_FILES['images']['size'][$key];
                    $file_type = $_FILES['images']['type'][$key];
                    
                    // Validate file type
                    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                    if (!in_array($file_type, $allowed_types)) {
                        $errors[] = "Invalid file type for $filename";
                        continue;
                    }
                    
                    // Validate file size (5MB max)
                    if ($file_size > 5 * 1024 * 1024) {
                        $errors[] = "File too large: $filename";
                        continue;
                    }
                    
                    // Generate unique filename
                    $file_extension = pathinfo($filename, PATHINFO_EXTENSION);
                    $new_filename = 'product_' . $product_id . '_' . uniqid() . '_' . time() . '.' . $file_extension;
                    $upload_path = $upload_dir . $new_filename;
                    
                    if (move_uploaded_file($file_tmp, $upload_path)) {
                        $image_url = 'uploads/products/' . $new_filename;
                        
                        // Check if this is the first image (make it primary)
                        $existing_images = $database->fetch("SELECT COUNT(*) as count FROM product_images WHERE product_id = ?", [$product_id])['count'];
                        $is_primary = ($existing_images == 0) ? 1 : 0;
                        
                        // Insert into database
                        $database->execute(
                            "INSERT INTO product_images (product_id, image_url, is_primary, created_at) VALUES (?, ?, ?, NOW())",
                            [$product_id, $image_url, $is_primary]
                        );
                        
                        // Update main product image_url if this is primary
                        if ($is_primary) {
                            $database->execute(
                                "UPDATE products SET image_url = ? WHERE id = ?",
                                [$image_url, $product_id]
                            );
                        }
                        
                        $uploaded_images[] = [
                            'filename' => $new_filename,
                            'url' => $image_url,
                            'is_primary' => $is_primary
                        ];
                    } else {
                        $errors[] = "Failed to upload $filename";
                    }
                }
            }
            
            echo json_encode([
                'success' => true,
                'message' => count($uploaded_images) . ' images uploaded successfully',
                'uploaded' => $uploaded_images,
                'errors' => $errors
            ]);
            break;
            
        case 'set_primary':
            $image_id = intval($_POST['image_id'] ?? 0);
            
            // Get image and verify ownership
            $image = $database->fetch(
                "SELECT pi.*, p.vendor_id FROM product_images pi 
                 JOIN products p ON pi.product_id = p.id 
                 WHERE pi.id = ? AND p.vendor_id = ?",
                [$image_id, $vendor_id]
            );
            
            if (!$image) {
                echo json_encode(['success' => false, 'message' => 'Image not found or access denied']);
                exit;
            }
            
            // Remove primary status from all images of this product
            $database->execute(
                "UPDATE product_images SET is_primary = 0 WHERE product_id = ?",
                [$image['product_id']]
            );
            
            // Set this image as primary
            $database->execute(
                "UPDATE product_images SET is_primary = 1 WHERE id = ?",
                [$image_id]
            );
            
            // Update main product image_url
            $database->execute(
                "UPDATE products SET image_url = ? WHERE id = ?",
                [$image['image_url'], $image['product_id']]
            );
            
            echo json_encode(['success' => true, 'message' => 'Primary image updated successfully']);
            break;
            
        case 'delete':
            $image_id = intval($_POST['image_id'] ?? 0);
            
            // Get image and verify ownership
            $image = $database->fetch(
                "SELECT pi.*, p.vendor_id FROM product_images pi 
                 JOIN products p ON pi.product_id = p.id 
                 WHERE pi.id = ? AND p.vendor_id = ?",
                [$image_id, $vendor_id]
            );
            
            if (!$image) {
                echo json_encode(['success' => false, 'message' => 'Image not found or access denied']);
                exit;
            }
            
            // Delete file from filesystem
            $file_path = '../../' . $image['image_url'];
            if (file_exists($file_path)) {
                unlink($file_path);
            }
            
            // Delete from database
            $database->execute("DELETE FROM product_images WHERE id = ?", [$image_id]);
            
            // If this was the primary image, set another image as primary
            if ($image['is_primary']) {
                $new_primary = $database->fetch(
                    "SELECT * FROM product_images WHERE product_id = ? ORDER BY created_at ASC LIMIT 1",
                    [$image['product_id']]
                );
                
                if ($new_primary) {
                    $database->execute(
                        "UPDATE product_images SET is_primary = 1 WHERE id = ?",
                        [$new_primary['id']]
                    );
                    $database->execute(
                        "UPDATE products SET image_url = ? WHERE id = ?",
                        [$new_primary['image_url'], $image['product_id']]
                    );
                } else {
                    // No images left, clear main product image
                    $database->execute(
                        "UPDATE products SET image_url = NULL WHERE id = ?",
                        [$image['product_id']]
                    );
                }
            }
            
            echo json_encode(['success' => true, 'message' => 'Image deleted successfully']);
            break;
            
        case 'get_images':
            $product_id = intval($_POST['product_id'] ?? 0);
            
            // Verify product belongs to vendor
            $product = $database->fetch("SELECT id FROM products WHERE id = ? AND vendor_id = ?", [$product_id, $vendor_id]);
            if (!$product) {
                echo json_encode(['success' => false, 'message' => 'Product not found or access denied']);
                exit;
            }
            
            $images = $database->fetchAll(
                "SELECT * FROM product_images WHERE product_id = ? ORDER BY is_primary DESC, created_at ASC",
                [$product_id]
            );
            
            echo json_encode(['success' => true, 'images' => $images]);
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
            break;
    }
    
    // Log activity
    logActivity(
        $vendor_id,
        'product_image_' . $action,
        "Product image action: $action"
    );
    
} catch (Exception $e) {
    error_log("Product image error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred while processing the request'
    ]);
}
?>

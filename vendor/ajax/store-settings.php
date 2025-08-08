<?php
/**
 * Store Settings API for Vendors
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
        case 'store_info':
            $store_name = sanitizeInput($_POST['store_name'] ?? '');
            $store_description = sanitizeInput($_POST['store_description'] ?? '');
            $phone = sanitizeInput($_POST['phone'] ?? '');
            $store_email = sanitizeInput($_POST['store_email'] ?? '');
            $address = sanitizeInput($_POST['address'] ?? '');

            if (empty($store_name)) {
                echo json_encode(['success' => false, 'message' => 'Store name is required']);
                exit;
            }

            // Handle logo upload
            $logo_url = null;
            if (!empty($_FILES['logo']['name'])) {
                $upload_dir = '../../uploads/stores/';
                
                // Create upload directory if it doesn't exist
                if (!file_exists($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }

                $file_tmp = $_FILES['logo']['tmp_name'];
                $file_size = $_FILES['logo']['size'];
                $file_type = $_FILES['logo']['type'];

                // Validate file type
                $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
                if (in_array($file_type, $allowed_types) && $file_size <= 2 * 1024 * 1024) { // 2MB max
                    $file_extension = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
                    $new_filename = 'store_' . $vendor_id . '_' . time() . '.' . $file_extension;
                    $upload_path = $upload_dir . $new_filename;

                    if (move_uploaded_file($file_tmp, $upload_path)) {
                        $logo_url = 'uploads/stores/' . $new_filename;
                    }
                }
            }

            // Update or insert store information
            $existing_store = $database->fetch("SELECT id FROM vendor_stores WHERE vendor_id = ?", [$vendor_id]);
            
            if ($existing_store) {
                $sql = "UPDATE vendor_stores SET 
                        store_name = ?, store_description = ?, phone = ?, store_email = ?, address = ?";
                $params = [$store_name, $store_description, $phone, $store_email, $address];
                
                if ($logo_url) {
                    $sql .= ", logo_url = ?";
                    $params[] = $logo_url;
                }
                
                $sql .= ", updated_at = NOW() WHERE vendor_id = ?";
                $params[] = $vendor_id;
                
                $database->execute($sql, $params);
            } else {
                $sql = "INSERT INTO vendor_stores (vendor_id, store_name, store_description, phone, store_email, address";
                $params = [$vendor_id, $store_name, $store_description, $phone, $store_email, $address];
                
                if ($logo_url) {
                    $sql .= ", logo_url";
                    $params[] = $logo_url;
                }
                
                $sql .= ", created_at) VALUES (" . str_repeat('?,', count($params) - 1) . "?, NOW())";
                $database->execute($sql, $params);
            }

            echo json_encode(['success' => true, 'message' => 'Store information saved successfully']);
            break;

        case 'business_info':
            $business_name = sanitizeInput($_POST['business_name'] ?? '');
            $business_type = sanitizeInput($_POST['business_type'] ?? '');
            $tax_id = sanitizeInput($_POST['tax_id'] ?? '');
            $business_license = sanitizeInput($_POST['business_license'] ?? '');
            $business_description = sanitizeInput($_POST['business_description'] ?? '');

            $database->execute(
                "UPDATE vendor_stores SET 
                 business_name = ?, business_type = ?, tax_id = ?, business_license = ?, 
                 business_description = ?, updated_at = NOW() 
                 WHERE vendor_id = ?",
                [$business_name, $business_type, $tax_id, $business_license, $business_description, $vendor_id]
            );

            echo json_encode(['success' => true, 'message' => 'Business information saved successfully']);
            break;

        case 'shipping':
            $shipping_fee = floatval($_POST['shipping_fee'] ?? 0);
            $free_shipping_threshold = floatval($_POST['free_shipping_threshold'] ?? 0);
            $processing_time = sanitizeInput($_POST['processing_time'] ?? '1');
            $delivery_time = sanitizeInput($_POST['delivery_time'] ?? '1-2');
            $shipping_policy = sanitizeInput($_POST['shipping_policy'] ?? '');

            $database->execute(
                "UPDATE vendor_stores SET 
                 shipping_fee = ?, free_shipping_threshold = ?, processing_time = ?, 
                 delivery_time = ?, shipping_policy = ?, updated_at = NOW() 
                 WHERE vendor_id = ?",
                [$shipping_fee, $free_shipping_threshold, $processing_time, $delivery_time, $shipping_policy, $vendor_id]
            );

            echo json_encode(['success' => true, 'message' => 'Shipping settings saved successfully']);
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
            break;
    }

    // Log activity
    logActivity(
        $vendor_id,
        'store_settings_updated',
        "Updated store settings: $action"
    );

} catch (Exception $e) {
    error_log("Store settings error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred while saving settings'
    ]);
}
?>

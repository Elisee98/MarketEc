<?php
/**
 * Profile Management API for Vendors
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
        case 'personal_info':
            $first_name = sanitizeInput($_POST['first_name'] ?? '');
            $last_name = sanitizeInput($_POST['last_name'] ?? '');
            $email = sanitizeInput($_POST['email'] ?? '');
            $phone = sanitizeInput($_POST['phone'] ?? '');
            $date_of_birth = sanitizeInput($_POST['date_of_birth'] ?? '');
            $gender = sanitizeInput($_POST['gender'] ?? '');
            $address = sanitizeInput($_POST['address'] ?? '');

            // Validate required fields
            if (empty($first_name) || empty($last_name) || empty($email)) {
                echo json_encode(['success' => false, 'message' => 'First name, last name, and email are required']);
                exit;
            }

            // Validate email format
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                echo json_encode(['success' => false, 'message' => 'Invalid email format']);
                exit;
            }

            // Check if email is already taken by another user
            $existing_user = $database->fetch("SELECT id FROM users WHERE email = ? AND id != ?", [$email, $vendor_id]);
            if ($existing_user) {
                echo json_encode(['success' => false, 'message' => 'Email is already taken by another user']);
                exit;
            }

            // Update user information
            $database->execute(
                "UPDATE users SET 
                 first_name = ?, last_name = ?, email = ?, phone = ?, 
                 date_of_birth = ?, gender = ?, address = ?, updated_at = NOW() 
                 WHERE id = ?",
                [$first_name, $last_name, $email, $phone, $date_of_birth ?: null, $gender ?: null, $address, $vendor_id]
            );

            // Update session data
            $_SESSION['user_name'] = $first_name . ' ' . $last_name;

            echo json_encode(['success' => true, 'message' => 'Personal information updated successfully']);
            break;

        case 'security':
            $current_password = $_POST['current_password'] ?? '';
            $new_password = $_POST['new_password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';

            // Validate required fields
            if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
                echo json_encode(['success' => false, 'message' => 'All password fields are required']);
                exit;
            }

            // Validate new password
            if (strlen($new_password) < 8) {
                echo json_encode(['success' => false, 'message' => 'New password must be at least 8 characters long']);
                exit;
            }

            if ($new_password !== $confirm_password) {
                echo json_encode(['success' => false, 'message' => 'New passwords do not match']);
                exit;
            }

            // Get current user data
            $user = $database->fetch("SELECT password FROM users WHERE id = ?", [$vendor_id]);
            
            // Verify current password
            if (!password_verify($current_password, $user['password'])) {
                echo json_encode(['success' => false, 'message' => 'Current password is incorrect']);
                exit;
            }

            // Hash new password
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            // Update password
            $database->execute(
                "UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?",
                [$hashed_password, $vendor_id]
            );

            echo json_encode(['success' => true, 'message' => 'Password updated successfully']);
            break;

        case 'preferences':
            $language = sanitizeInput($_POST['language'] ?? 'en');
            $timezone = sanitizeInput($_POST['timezone'] ?? 'Africa/Kigali');
            $currency = sanitizeInput($_POST['currency'] ?? 'RWF');
            $date_format = sanitizeInput($_POST['date_format'] ?? 'Y-m-d');

            // Update user preferences
            $database->execute(
                "UPDATE users SET 
                 language = ?, timezone = ?, currency = ?, date_format = ?, updated_at = NOW() 
                 WHERE id = ?",
                [$language, $timezone, $currency, $date_format, $vendor_id]
            );

            echo json_encode(['success' => true, 'message' => 'Preferences updated successfully']);
            break;

        case 'avatar':
            if (empty($_FILES['avatar']['name'])) {
                echo json_encode(['success' => false, 'message' => 'No file uploaded']);
                exit;
            }

            $upload_dir = '../../uploads/avatars/';
            
            // Create upload directory if it doesn't exist
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }

            $file_tmp = $_FILES['avatar']['tmp_name'];
            $file_size = $_FILES['avatar']['size'];
            $file_type = $_FILES['avatar']['type'];

            // Validate file type
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
            if (!in_array($file_type, $allowed_types)) {
                echo json_encode(['success' => false, 'message' => 'Invalid file type. Only JPG, PNG, and GIF are allowed']);
                exit;
            }

            // Validate file size (2MB max)
            if ($file_size > 2 * 1024 * 1024) {
                echo json_encode(['success' => false, 'message' => 'File size too large. Maximum 2MB allowed']);
                exit;
            }

            // Generate unique filename
            $file_extension = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
            $new_filename = 'avatar_' . $vendor_id . '_' . time() . '.' . $file_extension;
            $upload_path = $upload_dir . $new_filename;

            if (move_uploaded_file($file_tmp, $upload_path)) {
                $avatar_url = 'uploads/avatars/' . $new_filename;
                
                // Update user avatar
                $database->execute(
                    "UPDATE users SET avatar = ?, updated_at = NOW() WHERE id = ?",
                    [$avatar_url, $vendor_id]
                );

                echo json_encode([
                    'success' => true, 
                    'message' => 'Avatar updated successfully',
                    'avatar_url' => $avatar_url
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to upload file']);
            }
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
            break;
    }

    // Log activity
    logActivity(
        $vendor_id,
        'profile_updated',
        "Updated profile: $action"
    );

} catch (Exception $e) {
    error_log("Profile update error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred while updating profile'
    ]);
}
?>

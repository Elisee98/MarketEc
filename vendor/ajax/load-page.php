<?php
/**
 * AJAX Page Loader for Vendor Panel
 * Loads page content dynamically without full page refresh
 */

require_once '../../config/config.php';

// Check if user is vendor
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'vendor') {
    http_response_code(403);
    echo '<div style="text-align: center; padding: 3rem; color: #ef4444;">
            <i class="fas fa-lock" style="font-size: 3rem; margin-bottom: 1rem;"></i>
            <h3>Access Denied</h3>
            <p>You do not have permission to access this page.</p>
          </div>';
    exit;
}

$page = sanitizeInput($_GET['page'] ?? 'dashboard');

// Define allowed pages
$allowed_pages = [
    'dashboard',
    'products', 
    'add-product',
    'inventory',
    'orders',
    'shipping',
    'analytics',
    'reports',
    'store-settings',
    'profile'
];

if (!in_array($page, $allowed_pages)) {
    http_response_code(404);
    echo '<div style="text-align: center; padding: 3rem; color: #ef4444;">
            <i class="fas fa-exclamation-triangle" style="font-size: 3rem; margin-bottom: 1rem;"></i>
            <h3>Page Not Found</h3>
            <p>The requested page could not be found.</p>
          </div>';
    exit;
}

// Load page content based on requested page
switch($page) {
    case 'dashboard':
        include 'pages/dashboard.php';
        break;
        
    case 'products':
        include 'pages/products.php';
        break;
        
    case 'add-product':
        include 'pages/add-product-new.php';
        break;
        
    case 'inventory':
        include 'pages/inventory.php';
        break;
        
    case 'orders':
        include 'pages/orders.php';
        break;
        
    case 'shipping':
        include 'pages/shipping.php';
        break;
        
    case 'analytics':
        include 'pages/analytics.php';
        break;
        
    case 'reports':
        include 'pages/reports.php';
        break;
        
    case 'store-settings':
        include 'pages/store-settings.php';
        break;
        
    case 'profile':
        include 'pages/profile.php';
        break;
        
    default:
        echo '<div style="text-align: center; padding: 3rem; color: #ef4444;">
                <i class="fas fa-exclamation-triangle" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                <h3>Page Not Available</h3>
                <p>This page is currently under development.</p>
              </div>';
        break;
}
?>

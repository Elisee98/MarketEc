<?php
/**
 * MarketHub Main Configuration
 * Multi-Vendor E-Commerce Platform
 */

// Start session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Error reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Site configuration
define('SITE_NAME', 'MarketHub');
define('SITE_TAGLINE', 'Your Multi-Vendor Marketplace');
define('SITE_URL', 'http://localhost/ange Final/');
define('ADMIN_EMAIL', 'admin@markethub.com');
define('DEVELOPMENT_MODE', true); // Set to false in production

// Application settings
define('REQUIRE_EMAIL_VERIFICATION', false); // Admin approval instead of email verification
define('REQUIRE_ADMIN_APPROVAL', true); // All new accounts need admin approval

// Directory paths
define('ROOT_PATH', dirname(dirname(__FILE__)));
define('INCLUDES_PATH', ROOT_PATH . '/includes/');
define('UPLOADS_PATH', ROOT_PATH . '/uploads/');
define('ASSETS_PATH', ROOT_PATH . '/assets/');

// URL paths
define('ASSETS_URL', SITE_URL . 'assets/');
define('UPLOADS_URL', SITE_URL . 'uploads/');

// Security settings
define('HASH_ALGORITHM', 'sha256');
define('ENCRYPTION_KEY', 'your-secret-encryption-key-here');
define('SESSION_TIMEOUT', 3600); // 1 hour

// Pagination settings
define('PRODUCTS_PER_PAGE', 12);
define('ORDERS_PER_PAGE', 10);
define('REVIEWS_PER_PAGE', 5);

// File upload settings
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_IMAGE_TYPES', ['jpg', 'jpeg', 'png', 'gif', 'webp']);
define('ALLOWED_DOCUMENT_TYPES', ['pdf', 'doc', 'docx']);

// Email settings (configure for your SMTP)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'your-email@gmail.com');
define('SMTP_PASSWORD', 'your-app-password');
define('SMTP_ENCRYPTION', 'tls');

// Payment settings
define('CURRENCY', 'RWF');
define('CURRENCY_SYMBOL', 'RWF');
define('DEFAULT_COMMISSION_RATE', 10.00);

// Platform colors
define('PRIMARY_COLOR', '#2E7D32');
define('SECONDARY_COLOR', '#4CAF50');
define('ACCENT_COLOR', '#FFFFFF');
define('TEXT_COLOR', '#212121');
define('LIGHT_GRAY', '#F5F5F5');

// User roles
define('ROLE_CUSTOMER', 'customer');
define('ROLE_VENDOR', 'vendor');
define('ROLE_ADMIN', 'admin');

// Order statuses
define('ORDER_PENDING', 'pending');
define('ORDER_CONFIRMED', 'confirmed');
define('ORDER_PROCESSING', 'processing');
define('ORDER_SHIPPED', 'shipped');
define('ORDER_DELIVERED', 'delivered');
define('ORDER_CANCELLED', 'cancelled');
define('ORDER_REFUNDED', 'refunded');

// Product statuses
define('PRODUCT_ACTIVE', 'active');
define('PRODUCT_INACTIVE', 'inactive');
define('PRODUCT_OUT_OF_STOCK', 'out_of_stock');

// Vendor store statuses
define('STORE_PENDING', 'pending');
define('STORE_APPROVED', 'approved');
define('STORE_REJECTED', 'rejected');
define('STORE_SUSPENDED', 'suspended');

// Include required files
require_once INCLUDES_PATH . 'functions.php';
require_once INCLUDES_PATH . 'auth.php';
require_once INCLUDES_PATH . 'validation.php';

// Include database connection
require_once 'database.php';

// Timezone setting
date_default_timezone_set('Africa/Kigali');

/**
 * Autoload classes
 */
spl_autoload_register(function ($class_name) {
    $class_file = INCLUDES_PATH . 'classes/' . $class_name . '.php';
    if (file_exists($class_file)) {
        require_once $class_file;
    }
});

/**
 * Global helper functions
 */

/**
 * Redirect to a URL
 */
function redirect($url) {
    header("Location: " . $url);
    exit();
}

/**
 * Get current URL
 */
function getCurrentUrl() {
    return (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . 
           "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
}

/**
 * Generate CSRF token
 */
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 */
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Format currency
 */
function formatCurrency($amount) {
    return CURRENCY_SYMBOL . ' ' . number_format($amount, 0);
}

/**
 * Generate unique slug
 */
function generateSlug($string) {
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $string)));
    return $slug;
}

/**
 * Time ago function
 */
function timeAgo($datetime) {
    $time = time() - strtotime($datetime);
    
    if ($time < 60) return 'just now';
    if ($time < 3600) return floor($time/60) . ' minutes ago';
    if ($time < 86400) return floor($time/3600) . ' hours ago';
    if ($time < 2592000) return floor($time/86400) . ' days ago';
    if ($time < 31536000) return floor($time/2592000) . ' months ago';
    
    return floor($time/31536000) . ' years ago';
}
?>

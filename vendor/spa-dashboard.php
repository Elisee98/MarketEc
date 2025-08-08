<?php
/**
 * MarketHub Vendor SPA Dashboard
 * Single Page Application with AJAX Navigation
 */

require_once '../config/config.php';

$page_title = 'Vendor Dashboard';

// Check if user is vendor
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'vendor') {
    redirect('../login.php?error=access_denied');
}

require_once 'includes/vendor_header_new.php';
?>

<!-- Initial loading content -->
<div class="loading-spinner" style="text-align: center; padding: 3rem;">
    <i class="fas fa-spinner fa-spin" style="font-size: 2rem; color: #10b981;"></i>
    <p style="margin-top: 1rem; color: #6b7280;">Loading dashboard...</p>
</div>

<style>
.loading-spinner {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 400px;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.fa-spin {
    animation: spin 1s linear infinite;
}
</style>

<?php
require_once 'includes/vendor_footer_new.php';
?>

<?php
/**
 * Admin Login Test
 * Quick login for testing admin functionality
 */

require_once 'config/config.php';

echo "<h1>🔐 Admin Login Test</h1>";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitizeInput($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    try {
        // Get admin user
        $admin = $database->fetch(
            "SELECT * FROM users WHERE (username = ? OR email = ?) AND user_type = 'admin' AND status = 'active'",
            [$username, $username]
        );
        
        if ($admin && password_verify($password, $admin['password_hash'])) {
            // Set session variables
            $_SESSION['user_id'] = $admin['id'];
            $_SESSION['username'] = $admin['username'];
            $_SESSION['user_type'] = $admin['user_type'];
            $_SESSION['first_name'] = $admin['first_name'];
            $_SESSION['last_name'] = $admin['last_name'];
            $_SESSION['email'] = $admin['email'];
            
            echo "<div style='background: #d4edda; border: 1px solid #c3e6cb; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
            echo "<h3 style='color: #155724; margin: 0 0 10px 0;'>✅ Login Successful!</h3>";
            echo "<p style='color: #155724; margin: 0 0 15px 0;'>Welcome, {$admin['first_name']} {$admin['last_name']}!</p>";
            echo "<a href='admin/spa-dashboard.php' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>🚀 Go to Admin Dashboard</a>";
            echo "</div>";
            
            echo "<h2>📊 Session Information</h2>";
            echo "<div style='background: white; border: 1px solid #ddd; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
            echo "<p><strong>User ID:</strong> {$_SESSION['user_id']}</p>";
            echo "<p><strong>Username:</strong> {$_SESSION['username']}</p>";
            echo "<p><strong>User Type:</strong> {$_SESSION['user_type']}</p>";
            echo "<p><strong>Email:</strong> {$_SESSION['email']}</p>";
            echo "</div>";
            
        } else {
            echo "<div style='background: #f8d7da; border: 1px solid #f5c6cb; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
            echo "<h3 style='color: #721c24; margin: 0 0 10px 0;'>❌ Login Failed</h3>";
            echo "<p style='color: #721c24; margin: 0;'>Invalid username/email or password, or user is not an admin.</p>";
            echo "</div>";
        }
        
    } catch (Exception $e) {
        echo "<div style='background: #f8d7da; border: 1px solid #f5c6cb; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
        echo "<h3 style='color: #721c24; margin: 0 0 10px 0;'>❌ Error</h3>";
        echo "<p style='color: #721c24; margin: 0;'>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
        echo "</div>";
    }
}

// Check if already logged in
if (isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'admin') {
    echo "<div style='background: #d1ecf1; border: 1px solid #bee5eb; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
    echo "<h3 style='color: #0c5460; margin: 0 0 10px 0;'>ℹ️ Already Logged In</h3>";
    echo "<p style='color: #0c5460; margin: 0 0 15px 0;'>You are already logged in as: {$_SESSION['first_name']} {$_SESSION['last_name']} ({$_SESSION['user_type']})</p>";
    echo "<a href='admin/spa-dashboard.php' style='background: #17a2b8; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-right: 10px;'>🚀 Go to Admin Dashboard</a>";
    echo "<a href='logout.php' style='background: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>🚪 Logout</a>";
    echo "</div>";
}

// Get admin user for display
$admin_user = $database->fetch("SELECT * FROM users WHERE user_type = 'admin' LIMIT 1");

?>

<div style="max-width: 500px; margin: 0 auto;">
    <form method="POST" style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <h2 style="text-align: center; color: #333; margin-bottom: 30px;">Admin Login</h2>
        
        <div style="margin-bottom: 20px;">
            <label for="username" style="display: block; margin-bottom: 5px; color: #333; font-weight: bold;">Username or Email:</label>
            <input type="text" id="username" name="username" required 
                   style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 16px;"
                   placeholder="Enter username or email">
        </div>
        
        <div style="margin-bottom: 30px;">
            <label for="password" style="display: block; margin-bottom: 5px; color: #333; font-weight: bold;">Password:</label>
            <input type="password" id="password" name="password" required 
                   style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 16px;"
                   placeholder="Enter password">
        </div>
        
        <button type="submit" 
                style="width: 100%; padding: 12px; background: #007bff; color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer;">
            🔐 Login as Admin
        </button>
    </form>
</div>

<?php if ($admin_user): ?>
<div style="background: #e7f3ff; border: 1px solid #b3d9ff; padding: 20px; border-radius: 8px; margin: 30px 0;">
    <h3 style="color: #0066cc; margin: 0 0 15px 0;">💡 Default Admin Credentials</h3>
    <p style="color: #0066cc; margin: 0 0 10px 0;"><strong>Username:</strong> <?php echo htmlspecialchars($admin_user['username']); ?></p>
    <p style="color: #0066cc; margin: 0 0 10px 0;"><strong>Email:</strong> <?php echo htmlspecialchars($admin_user['email']); ?></p>
    <p style="color: #0066cc; margin: 0;"><strong>Default Password:</strong> admin123 (if not changed)</p>
</div>
<?php endif; ?>

<div style="background: #f8f9fa; border: 1px solid #dee2e6; padding: 20px; border-radius: 8px; margin: 30px 0;">
    <h3 style="color: #495057; margin: 0 0 15px 0;">🎯 What You Can Test After Login:</h3>
    <ul style="color: #495057; margin: 0;">
        <li><strong>User Management:</strong> Approve, reject, activate, deactivate users</li>
        <li><strong>View User Details:</strong> See comprehensive user information</li>
        <li><strong>Filter Users:</strong> By status (pending, active, inactive) and type</li>
        <li><strong>Real-time Updates:</strong> See changes immediately after actions</li>
        <li><strong>Vendor Management:</strong> Manage vendor stores and applications</li>
        <li><strong>Product Oversight:</strong> Monitor all products and categories</li>
    </ul>
</div>

<style>
body { 
    font-family: Arial, sans-serif; 
    padding: 20px; 
    line-height: 1.6; 
    max-width: 800px; 
    margin: 0 auto; 
    background: #f8f9fa;
}
h1 { 
    color: #007bff; 
    text-align: center; 
    margin-bottom: 30px; 
}
input:focus {
    outline: none;
    border-color: #007bff;
    box-shadow: 0 0 5px rgba(0, 123, 255, 0.3);
}
button:hover {
    background: #0056b3 !important;
}
</style>

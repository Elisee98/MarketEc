<?php
session_start();
require_once '../config/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'vendor') {
    header('Location: ../login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Debug Navigation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .nav-item { 
            display: block; 
            padding: 10px; 
            margin: 5px 0; 
            background: #f0f0f0; 
            text-decoration: none; 
            color: #333;
            border-radius: 5px;
        }
        .nav-item:hover { background: #e0e0e0; }
        .nav-item.active { background: #10b981; color: white; }
        #content { 
            margin-top: 20px; 
            padding: 20px; 
            border: 1px solid #ddd; 
            border-radius: 5px; 
        }
        .debug-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <h1>🔍 Navigation Debug Test</h1>
    
    <div class="debug-info">
        <h3>Debug Information:</h3>
        <p><strong>User ID:</strong> <?php echo $_SESSION['user_id']; ?></p>
        <p><strong>User Type:</strong> <?php echo $_SESSION['user_type']; ?></p>
        <p><strong>Current Time:</strong> <?php echo date('Y-m-d H:i:s'); ?></p>
    </div>

    <h2>Navigation Test</h2>
    <div id="navigation">
        <a href="#" class="nav-item active" data-page="dashboard">
            <i class="fas fa-home"></i> Dashboard
        </a>
        <a href="#" class="nav-item" data-page="products">
            <i class="fas fa-box"></i> Products
        </a>
        <a href="#" class="nav-item" data-page="add-product">
            <i class="fas fa-plus"></i> Add Product
        </a>
        <a href="#" class="nav-item" data-page="orders">
            <i class="fas fa-shopping-cart"></i> Orders
        </a>
        <a href="#" class="nav-item" data-page="analytics">
            <i class="fas fa-chart-line"></i> Analytics
        </a>
    </div>

    <div id="content">
        <p>Click a navigation item above to test...</p>
    </div>

    <div class="debug-info">
        <h3>Console Output:</h3>
        <div id="console-output"></div>
    </div>

    <script>
        console.log('🔍 Debug script starting...');
        
        function log(message) {
            console.log(message);
            const output = document.getElementById('console-output');
            output.innerHTML += '<div>' + new Date().toLocaleTimeString() + ': ' + message + '</div>';
        }

        function loadPage(page) {
            log('📄 Loading page: ' + page);
            
            const content = document.getElementById('content');
            content.innerHTML = '<p>Loading ' + page + '...</p>';
            
            fetch('ajax/load-page.php?page=' + page)
                .then(response => {
                    log('📡 Response status: ' + response.status);
                    return response.text();
                })
                .then(html => {
                    log('✅ Content loaded successfully');
                    content.innerHTML = html;
                    
                    // Update active navigation
                    document.querySelectorAll('.nav-item').forEach(item => {
                        item.classList.remove('active');
                    });
                    document.querySelector(`[data-page="${page}"]`).classList.add('active');
                })
                .catch(error => {
                    log('❌ Error: ' + error.message);
                    content.innerHTML = '<p style="color: red;">Error loading page: ' + error.message + '</p>';
                });
        }

        // Test if DOM is ready
        if (document.readyState === 'loading') {
            log('⏳ DOM is still loading...');
            document.addEventListener('DOMContentLoaded', function() {
                log('✅ DOM loaded, setting up navigation...');
                setupNavigation();
            });
        } else {
            log('✅ DOM already loaded, setting up navigation...');
            setupNavigation();
        }

        function setupNavigation() {
            const navItems = document.querySelectorAll('.nav-item[data-page]');
            log('🔗 Found ' + navItems.length + ' navigation items');
            
            navItems.forEach((item, index) => {
                const page = item.getAttribute('data-page');
                log('🔗 Setting up nav item ' + (index + 1) + ': ' + page);
                
                item.addEventListener('click', function(e) {
                    e.preventDefault();
                    log('🖱️ Clicked: ' + page);
                    loadPage(page);
                });
            });
            
            log('🎉 Navigation setup complete!');
            
            // Load initial page
            loadPage('dashboard');
        }
    </script>
</body>
</html>

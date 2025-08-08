<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Vendor Panel'; ?> - MarketHub Vendor</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="assets/css/vendor.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="vendor-layout">
    <!-- Vertical Sidebar -->
    <div class="sidebar" id="sidebar">
        <!-- Sidebar Header -->
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <i class="fas fa-store"></i>
                <span class="logo-text">MarketHub</span>
            </div>
            <button class="sidebar-toggle" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
        </div>

        <!-- Sidebar Navigation -->
        <nav class="sidebar-nav">
            <!-- Dashboard -->
            <a href="dashboard.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>

            <!-- Products -->
            <div class="nav-group">
                <div class="nav-group-title">Products</div>
                <a href="products.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'products.php' ? 'active' : ''; ?>">
                    <i class="fas fa-box"></i>
                    <span>My Products</span>
                </a>
                <a href="product-add.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'product-add.php' ? 'active' : ''; ?>">
                    <i class="fas fa-plus"></i>
                    <span>Add Product</span>
                </a>
                <a href="inventory.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'inventory.php' ? 'active' : ''; ?>">
                    <i class="fas fa-warehouse"></i>
                    <span>Inventory</span>
                </a>
            </div>

            <!-- Orders -->
            <div class="nav-group">
                <div class="nav-group-title">Orders</div>
                <a href="orders.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active' : ''; ?>">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Orders</span>
                </a>
                <a href="shipping.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'shipping.php' ? 'active' : ''; ?>">
                    <i class="fas fa-truck"></i>
                    <span>Shipping</span>
                </a>
            </div>

            <!-- Analytics -->
            <div class="nav-group">
                <div class="nav-group-title">Analytics</div>
                <a href="analytics.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'analytics.php' ? 'active' : ''; ?>">
                    <i class="fas fa-chart-bar"></i>
                    <span>Sales Analytics</span>
                </a>
                <a href="reports.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'reports.php' ? 'active' : ''; ?>">
                    <i class="fas fa-file-alt"></i>
                    <span>Reports</span>
                </a>
            </div>

            <!-- Store -->
            <div class="nav-group">
                <div class="nav-group-title">Store</div>
                <a href="store-settings.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'store-settings.php' ? 'active' : ''; ?>">
                    <i class="fas fa-cog"></i>
                    <span>Store Settings</span>
                </a>
                <a href="profile.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : ''; ?>">
                    <i class="fas fa-user"></i>
                    <span>My Profile</span>
                </a>
            </div>

            <!-- Customer View -->
            <div class="nav-group customer-section">
                <div class="nav-group-title">Customer View</div>
                <a href="../index.php" class="nav-item customer-link" target="_blank">
                    <i class="fas fa-external-link-alt"></i>
                    <span>View as Customer</span>
                </a>
            </div>
        </nav>

        <!-- User Menu -->
        <div class="sidebar-user">
            <div class="user-info">
                <div class="user-avatar">
                    <i class="fas fa-user-tie"></i>
                </div>
                <div class="user-details">
                    <div class="user-name">
                        <?php 
                        if (isset($_SESSION['first_name'])) {
                            echo htmlspecialchars($_SESSION['first_name'] . ' ' . $_SESSION['last_name']);
                        } else {
                            echo 'Vendor';
                        }
                        ?>
                    </div>
                    <div class="user-role">Vendor</div>
                </div>
            </div>
            <div class="user-actions">
                <a href="../logout.php" class="logout-btn" title="Logout">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="top-bar">
            <button class="mobile-sidebar-toggle" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
            <div class="page-title">
                <h1><?php echo $page_title ?? 'Vendor Panel'; ?></h1>
            </div>
            <div class="top-bar-actions">
                <a href="../index.php" class="btn-customer-view" target="_blank">
                    <i class="fas fa-shopping-bag"></i>
                    <span>Customer View</span>
                </a>
            </div>
        </div>

        <!-- Page Content -->
        <div class="page-content">

<?php
/**
 * Products Debug - Step by step diagnosis
 */

// Turn on error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>🔍 Products.php Debug</h1>";

// Step 1: Basic PHP
echo "<h2>Step 1: Basic PHP ✅</h2>";
echo "Current time: " . date('Y-m-d H:i:s') . "<br>";

// Step 2: Config loading
echo "<h2>Step 2: Config Loading</h2>";
try {
    require_once 'config/config.php';
    echo "✅ Config loaded successfully<br>";
} catch (Exception $e) {
    echo "❌ Config error: " . $e->getMessage() . "<br>";
    exit;
}

// Step 3: Database connection
echo "<h2>Step 3: Database Connection</h2>";
try {
    $test = $database->fetch("SELECT 1 as test");
    echo "✅ Database connected<br>";
} catch (Exception $e) {
    echo "❌ Database error: " . $e->getMessage() . "<br>";
    exit;
}

// Step 4: Basic products query
echo "<h2>Step 4: Basic Products Query</h2>";
try {
    $simple_products = $database->fetchAll("SELECT id, name, price FROM products WHERE status = 'active' LIMIT 3");
    echo "✅ Found " . count($simple_products) . " products<br>";
    foreach ($simple_products as $product) {
        echo "&nbsp;&nbsp;- {$product['name']} (RWF " . number_format($product['price'], 2) . ")<br>";
    }
} catch (Exception $e) {
    echo "❌ Simple query error: " . $e->getMessage() . "<br>";
}

// Step 5: Categories query
echo "<h2>Step 5: Categories Query</h2>";
try {
    $categories = $database->fetchAll("SELECT id, name FROM categories WHERE status = 'active' LIMIT 5");
    echo "✅ Found " . count($categories) . " categories<br>";
    foreach ($categories as $category) {
        echo "&nbsp;&nbsp;- {$category['name']}<br>";
    }
} catch (Exception $e) {
    echo "❌ Categories query error: " . $e->getMessage() . "<br>";
}

// Step 6: Complex products query (like in products.php)
echo "<h2>Step 6: Complex Products Query</h2>";
try {
    $where_clause = "p.status = 'active'";
    $order_by = "p.created_at DESC";
    
    $complex_query = "
        SELECT p.id, p.name, p.price, p.image_url, p.stock_quantity, p.compare_price, p.vendor_id,
               u.username as vendor_name, vs.store_name, c.name as category_name
        FROM products p
        LEFT JOIN users u ON p.vendor_id = u.id
        LEFT JOIN vendor_stores vs ON u.id = vs.vendor_id
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE $where_clause
        ORDER BY $order_by
        LIMIT 3
    ";
    
    echo "Query: <pre>" . htmlspecialchars($complex_query) . "</pre>";
    
    $complex_products = $database->fetchAll($complex_query);
    echo "✅ Complex query returned " . count($complex_products) . " products<br>";
    
    foreach ($complex_products as $product) {
        echo "&nbsp;&nbsp;- {$product['name']} by " . ($product['store_name'] ?: $product['vendor_name']) . "<br>";
    }
    
} catch (Exception $e) {
    echo "❌ Complex query error: " . $e->getMessage() . "<br>";
}

// Step 7: Pagination calculation
echo "<h2>Step 7: Pagination Test</h2>";
try {
    $page = 1;
    $records_per_page = 12;
    $offset = ($page - 1) * $records_per_page;
    
    echo "✅ Pagination calculated: Page {$page}, {$records_per_page} per page, offset {$offset}<br>";
} catch (Exception $e) {
    echo "❌ Pagination error: " . $e->getMessage() . "<br>";
}

// Step 8: Header include test
echo "<h2>Step 8: Header Include Test</h2>";
try {
    ob_start();
    $page_title = "Products Debug";
    include 'includes/header.php';
    $header_output = ob_get_contents();
    ob_end_clean();
    
    if (strlen($header_output) > 100) {
        echo "✅ Header included successfully (" . strlen($header_output) . " characters)<br>";
    } else {
        echo "❌ Header output too short<br>";
    }
} catch (Exception $e) {
    echo "❌ Header include error: " . $e->getMessage() . "<br>";
}

// Step 9: Test actual products.php logic
echo "<h2>Step 9: Products.php Logic Test</h2>";
try {
    // Simulate the exact logic from products.php
    $category_slug = $_GET['category'] ?? '';
    $search_query = $_GET['q'] ?? '';
    $sort_by = $_GET['sort'] ?? 'newest';
    $vendor_id = $_GET['vendor'] ?? '';
    
    echo "✅ Parameters initialized:<br>";
    echo "&nbsp;&nbsp;- category_slug: '" . htmlspecialchars($category_slug) . "'<br>";
    echo "&nbsp;&nbsp;- search_query: '" . htmlspecialchars($search_query) . "'<br>";
    echo "&nbsp;&nbsp;- sort_by: '" . htmlspecialchars($sort_by) . "'<br>";
    echo "&nbsp;&nbsp;- vendor_id: '" . htmlspecialchars($vendor_id) . "'<br>";
    
    // Build where clause
    $where_conditions = ["p.status = 'active'"];
    $params = [];
    
    if ($category_slug) {
        $where_conditions[] = "c.slug = ?";
        $params[] = $category_slug;
    }
    
    if ($search_query) {
        $where_conditions[] = "(p.name LIKE ? OR p.description LIKE ?)";
        $params[] = "%{$search_query}%";
        $params[] = "%{$search_query}%";
    }
    
    if ($vendor_id) {
        $where_conditions[] = "p.vendor_id = ?";
        $params[] = $vendor_id;
    }
    
    $where_clause = implode(' AND ', $where_conditions);
    echo "✅ Where clause built: " . htmlspecialchars($where_clause) . "<br>";
    
} catch (Exception $e) {
    echo "❌ Logic error: " . $e->getMessage() . "<br>";
}

echo "<h2>✅ Debug Complete</h2>";
echo "<p><a href='products.php' style='background: #10b981; color: white; padding: 10px; text-decoration: none; border-radius: 5px;'>Test Real Products.php</a></p>";

?>

<style>
body { font-family: Arial, sans-serif; padding: 20px; line-height: 1.6; max-width: 1000px; margin: 0 auto; }
h1 { color: #10b981; }
h2 { color: #374151; border-bottom: 1px solid #e5e7eb; padding-bottom: 5px; margin-top: 30px; }
pre { background: #f8f9fa; padding: 10px; border-radius: 5px; overflow-x: auto; }
</style>

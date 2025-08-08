<?php
/**
 * Test Search Functionality
 * Comprehensive test of all search features
 */

require_once 'config/config.php';

echo "<h1>🔍 Testing Search Functionality</h1>";

// Test search terms
$test_searches = [
    'iphone' => 'iPhone products',
    'macbook' => 'MacBook laptops',
    'jean' => 'Fashion jeans',
    'nike' => 'Nike footwear',
    'pixel' => 'Google Pixel phones',
    'adidas' => 'Adidas shoes',
    'laptop' => 'All laptops',
    'shoes' => 'All footwear',
    'premium' => 'Premium products',
    'gaming' => 'Gaming products'
];

echo "<h2>🧪 Search Query Tests</h2>";

echo "<table border='1' style='border-collapse: collapse; width: 100%; margin: 20px 0;'>";
echo "<tr style='background: #f8f9fa;'>";
echo "<th style='padding: 10px;'>Search Term</th>";
echo "<th style='padding: 10px;'>Description</th>";
echo "<th style='padding: 10px;'>Results Found</th>";
echo "<th style='padding: 10px;'>Test Links</th>";
echo "</tr>";

foreach ($test_searches as $term => $description) {
    try {
        // Test search query
        $search_term = "%$term%";
        $results = $database->fetchAll(
            "SELECT p.id, p.name, p.brand, c.name as category_name
             FROM products p
             LEFT JOIN categories c ON p.category_id = c.id
             INNER JOIN users u ON p.vendor_id = u.id
             WHERE (p.name LIKE ? OR p.description LIKE ? OR p.sku LIKE ? OR p.brand LIKE ?)
               AND p.status = 'active' AND u.status = 'active' AND u.user_type = 'vendor'
             ORDER BY p.name
             LIMIT 10",
            [$search_term, $search_term, $search_term, $search_term]
        );
        
        $count = count($results);
        $color = $count > 0 ? '#28a745' : '#dc3545';
        
        echo "<tr>";
        echo "<td style='padding: 8px; font-weight: bold;'>{$term}</td>";
        echo "<td style='padding: 8px;'>{$description}</td>";
        echo "<td style='padding: 8px; color: {$color}; font-weight: bold;'>{$count} products</td>";
        echo "<td style='padding: 8px;'>";
        echo "<a href='search.php?q={$term}' style='color: #007bff; margin-right: 10px;'>Search Page</a>";
        echo "<a href='products.php?q={$term}' style='color: #28a745;'>Products Page</a>";
        echo "</td>";
        echo "</tr>";
        
        // Show sample results
        if ($count > 0) {
            echo "<tr>";
            echo "<td colspan='4' style='padding: 8px; background: #f8f9fa; font-size: 0.9rem;'>";
            echo "<strong>Sample results:</strong> ";
            $sample_names = array_slice(array_column($results, 'name'), 0, 3);
            echo implode(', ', $sample_names);
            if ($count > 3) {
                echo " and " . ($count - 3) . " more...";
            }
            echo "</td>";
            echo "</tr>";
        }
        
    } catch (Exception $e) {
        echo "<tr>";
        echo "<td style='padding: 8px; font-weight: bold;'>{$term}</td>";
        echo "<td style='padding: 8px;'>{$description}</td>";
        echo "<td style='padding: 8px; color: #dc3545;'>Error</td>";
        echo "<td style='padding: 8px; color: #dc3545;'>{$e->getMessage()}</td>";
        echo "</tr>";
    }
}

echo "</table>";

// Test search functionality components
echo "<h2>🔧 Search Components Test</h2>";

$components = [
    'Search Page (search.php)' => 'search.php',
    'Products Page Search' => 'products.php',
    'Header Search Form' => 'includes/header.php'
];

echo "<div style='display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin: 20px 0;'>";

foreach ($components as $name => $file) {
    $exists = file_exists($file);
    $color = $exists ? '#28a745' : '#dc3545';
    $status = $exists ? 'Available' : 'Missing';
    
    echo "<div style='background: white; border: 2px solid {$color}; padding: 20px; border-radius: 10px;'>";
    echo "<h4 style='margin: 0 0 10px 0; color: {$color};'>{$name}</h4>";
    echo "<p style='margin: 0 0 10px 0; color: #666;'>File: {$file}</p>";
    echo "<p style='margin: 0 0 15px 0; color: {$color}; font-weight: bold;'>Status: {$status}</p>";
    
    if ($exists) {
        if ($file === 'search.php') {
            echo "<a href='search.php?q=test' style='background: {$color}; color: white; padding: 8px 12px; text-decoration: none; border-radius: 4px; margin-right: 5px;'>Test Search</a>";
        } elseif ($file === 'products.php') {
            echo "<a href='products.php?q=test' style='background: {$color}; color: white; padding: 8px 12px; text-decoration: none; border-radius: 4px; margin-right: 5px;'>Test Products</a>";
        }
    }
    echo "</div>";
}

echo "</div>";

// Search by category test
echo "<h2>📂 Category-Based Search Test</h2>";

$categories = $database->fetchAll("SELECT id, name, slug FROM categories WHERE status = 'active'");

echo "<div style='display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px; margin: 20px 0;'>";

foreach ($categories as $category) {
    $product_count = $database->fetch(
        "SELECT COUNT(*) as count FROM products p 
         INNER JOIN users u ON p.vendor_id = u.id 
         WHERE p.category_id = ? AND p.status = 'active' AND u.status = 'active' AND u.user_type = 'vendor'",
        [$category['id']]
    )['count'];
    
    $color = $product_count > 0 ? '#007bff' : '#6c757d';
    
    echo "<div style='background: white; border: 2px solid {$color}; padding: 15px; border-radius: 8px; text-align: center;'>";
    echo "<h4 style='margin: 0 0 10px 0; color: {$color};'>{$category['name']}</h4>";
    echo "<p style='margin: 0 0 15px 0; color: #666;'>{$product_count} products</p>";
    echo "<a href='products.php?category={$category['slug']}' style='background: {$color}; color: white; padding: 8px 12px; text-decoration: none; border-radius: 4px; font-size: 12px;'>Browse Category</a>";
    echo "</div>";
}

echo "</div>";

// Advanced search features test
echo "<h2>⚙️ Advanced Search Features</h2>";

$advanced_features = [
    'Price Range Search' => 'products.php?min_price=100000&max_price=500000',
    'Brand Search' => 'search.php?q=apple',
    'Category + Search' => 'products.php?category=smartphones&q=iphone',
    'In Stock Only' => 'products.php?in_stock=1',
    'Sort by Price' => 'products.php?sort=price_asc'
];

echo "<div style='display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px; margin: 20px 0;'>";

foreach ($advanced_features as $feature => $url) {
    echo "<div style='background: white; border: 1px solid #e5e7eb; padding: 15px; border-radius: 8px; text-align: center;'>";
    echo "<h4 style='margin: 0 0 10px 0; color: #374151;'>{$feature}</h4>";
    echo "<a href='{$url}' style='background: #10b981; color: white; padding: 8px 12px; text-decoration: none; border-radius: 4px; font-size: 12px;'>Test Feature</a>";
    echo "</div>";
}

echo "</div>";

// Search performance test
echo "<h2>⚡ Search Performance Test</h2>";

$performance_tests = [
    'Empty Search' => '',
    'Single Character' => 'a',
    'Common Term' => 'phone',
    'Specific Brand' => 'apple',
    'Long Query' => 'premium designer luxury fashion'
];

echo "<table border='1' style='border-collapse: collapse; width: 100%; margin: 20px 0;'>";
echo "<tr style='background: #f8f9fa;'>";
echo "<th style='padding: 10px;'>Test Type</th>";
echo "<th style='padding: 10px;'>Query</th>";
echo "<th style='padding: 10px;'>Results</th>";
echo "<th style='padding: 10px;'>Performance</th>";
echo "</tr>";

foreach ($performance_tests as $test_name => $query) {
    $start_time = microtime(true);
    
    try {
        if ($query) {
            $search_term = "%$query%";
            $results = $database->fetchAll(
                "SELECT COUNT(*) as count FROM products p 
                 INNER JOIN users u ON p.vendor_id = u.id 
                 WHERE (p.name LIKE ? OR p.description LIKE ? OR p.brand LIKE ?)
                   AND p.status = 'active' AND u.status = 'active' AND u.user_type = 'vendor'",
                [$search_term, $search_term, $search_term]
            );
            $count = $results[0]['count'];
        } else {
            $count = $database->fetch("SELECT COUNT(*) as count FROM products WHERE status = 'active'")['count'];
        }
        
        $end_time = microtime(true);
        $execution_time = round(($end_time - $start_time) * 1000, 2);
        
        $performance_color = $execution_time < 100 ? '#28a745' : ($execution_time < 500 ? '#ffc107' : '#dc3545');
        
        echo "<tr>";
        echo "<td style='padding: 8px; font-weight: bold;'>{$test_name}</td>";
        echo "<td style='padding: 8px;'>" . ($query ?: '<em>empty</em>') . "</td>";
        echo "<td style='padding: 8px;'>{$count} results</td>";
        echo "<td style='padding: 8px; color: {$performance_color}; font-weight: bold;'>{$execution_time}ms</td>";
        echo "</tr>";
        
    } catch (Exception $e) {
        echo "<tr>";
        echo "<td style='padding: 8px; font-weight: bold;'>{$test_name}</td>";
        echo "<td style='padding: 8px;'>" . ($query ?: '<em>empty</em>') . "</td>";
        echo "<td style='padding: 8px; color: #dc3545;'>Error</td>";
        echo "<td style='padding: 8px; color: #dc3545;'>{$e->getMessage()}</td>";
        echo "</tr>";
    }
}

echo "</table>";

echo "<h2>🎯 Quick Search Tests</h2>";
echo "<div style='display: flex; gap: 15px; flex-wrap: wrap; margin: 20px 0;'>";
echo "<a href='search.php?q=iphone' style='background: #007bff; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;'>🔍 Search iPhone</a>";
echo "<a href='search.php?q=macbook' style='background: #28a745; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;'>💻 Search MacBook</a>";
echo "<a href='search.php?q=nike' style='background: #ffc107; color: black; padding: 10px 15px; text-decoration: none; border-radius: 5px;'>👟 Search Nike</a>";
echo "<a href='products.php?q=jean' style='background: #e91e63; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;'>👕 Search Jeans</a>";
echo "<a href='products.php' style='background: #6f42c1; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;'>🛍️ All Products</a>";
echo "</div>";

?>

<style>
body { 
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
    padding: 20px; 
    line-height: 1.6; 
    max-width: 1200px; 
    margin: 0 auto; 
    background: #f8fafc; 
}
h1 { 
    color: #10b981; 
    text-align: center; 
    margin-bottom: 30px; 
    font-size: 2.5rem;
}
h2 { 
    color: #374151; 
    border-bottom: 3px solid #10b981; 
    padding-bottom: 10px; 
    margin-top: 40px; 
    font-size: 1.5rem;
}
table {
    font-size: 14px;
}
th {
    background: #f8f9fa !important;
}
</style>

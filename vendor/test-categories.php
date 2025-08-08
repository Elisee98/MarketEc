<?php
require_once '../config/config.php';

// Test if categories table exists and has data
try {
    $categories = $database->fetchAll("SELECT * FROM categories WHERE status = 'active' ORDER BY name");
    echo "<h3>Categories found: " . count($categories) . "</h3>";
    
    if (empty($categories)) {
        echo "<p>No categories found. Let's create some sample categories:</p>";
        
        $sample_categories = [
            ['Electronics', 'Electronic devices and gadgets'],
            ['Clothing', 'Fashion and apparel'],
            ['Home & Garden', 'Home improvement and garden supplies'],
            ['Books', 'Books and educational materials'],
            ['Sports', 'Sports and fitness equipment'],
            ['Food & Beverages', 'Food items and drinks'],
            ['Health & Beauty', 'Health and beauty products'],
            ['Automotive', 'Car parts and accessories']
        ];
        
        foreach ($sample_categories as $cat) {
            $database->execute(
                "INSERT INTO categories (name, description, status, created_at) VALUES (?, ?, 'active', NOW())",
                [$cat[0], $cat[1]]
            );
            echo "<p>Created category: " . $cat[0] . "</p>";
        }
        
        echo "<p><strong>Categories created successfully!</strong></p>";
    } else {
        echo "<ul>";
        foreach ($categories as $category) {
            echo "<li>" . htmlspecialchars($category['name']) . " - " . htmlspecialchars($category['description']) . "</li>";
        }
        echo "</ul>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
    echo "<p>The categories table might not exist. Let's create it:</p>";
    
    try {
        $database->execute("
            CREATE TABLE IF NOT EXISTS categories (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(255) NOT NULL,
                description TEXT,
                status ENUM('active', 'inactive') DEFAULT 'active',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )
        ");
        echo "<p style='color: green;'>Categories table created successfully!</p>";
        echo "<p><a href='test-categories.php'>Refresh to add sample categories</a></p>";
    } catch (Exception $e2) {
        echo "<p style='color: red;'>Error creating table: " . $e2->getMessage() . "</p>";
    }
}
?>

<?php
// repair_database.php - Fixes all database issues
require_once 'includes/config.php';

echo "<h2>Repairing Database Structure</h2>";
echo "<pre>";

// 1. Create missing tables
$tables = [
    "CREATE TABLE IF NOT EXISTS categories (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(50),
        description TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    
    "CREATE TABLE IF NOT EXISTS sellers (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT UNIQUE,
        shop_name VARCHAR(100),
        description TEXT,
        rating DECIMAL(3,2) DEFAULT 5.0,
        total_sales INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    
    "CREATE TABLE IF NOT EXISTS cart (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT,
        product_id INT,
        quantity INT DEFAULT 1,
        size VARCHAR(10),
        color VARCHAR(30),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    
    "CREATE TABLE IF NOT EXISTS messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        sender_id INT,
        receiver_id INT,
        product_id INT,
        message TEXT,
        is_read BOOLEAN DEFAULT FALSE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )"
];

foreach ($tables as $sql) {
    if ($conn->query($sql) === TRUE) {
        echo "✓ Table created/checked\n";
    } else {
        echo "✗ Error: " . $conn->error . "\n";
    }
}

// 2. Insert default seller
$admin_check = $conn->query("SELECT id FROM sellers WHERE user_id = 1");
if ($admin_check->num_rows == 0) {
    $conn->query("INSERT INTO sellers (user_id, shop_name, description) VALUES (1, 'Nifty Thrift', 'Official store')");
    echo "✓ Default seller added\n";
}

// 3. Insert default categories
$categories = ['T-Shirts', 'Jeans', 'Jackets', 'Dresses', 'Sweaters', 'Accessories'];
foreach ($categories as $cat) {
    $check = $conn->query("SELECT id FROM categories WHERE name = '$cat'");
    if ($check->num_rows == 0) {
        $conn->query("INSERT INTO categories (name, description) VALUES ('$cat', '$cat collection')");
    }
}
echo "✓ Categories added\n";

// 4. Update products to have consistent data
$conn->query("UPDATE products SET seller_id = 1 WHERE seller_id IS NULL OR seller_id = 0");
echo "✓ Products updated with seller_id\n";

echo "\n✅ Database repair completed!\n";
echo "\n<a href='index.php'>Go to Home Page</a>\n";
echo "</pre>";
?>
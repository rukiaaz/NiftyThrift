<?php
// index.php - COMPLETELY FIXED VERSION
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Get user data
$user = getUserData();
$cart_count = getCartCount();

// Get products
$new_products = [];
$featured_products = [];

// FIXED: New arrivals query - matches actual database structure
$sql_new = "SELECT *, category as category_name, 'Nifty Thrift' as shop_name 
            FROM products 
            WHERE is_new = 1 AND stock > 0 
            ORDER BY created_at DESC LIMIT 8";
$result_new = $conn->query($sql_new);

if ($result_new && $result_new->num_rows > 0) {
    while($row = $result_new->fetch_assoc()) {
        // Add default values for missing fields
        $row['seller_id'] = 1;
        $row['seller_name'] = 'Admin';
        $new_products[] = $row;
    }
} else {
    // If no products or error, show empty state
    // Optional: echo "No new products found. Error: " . $conn->error;
}

// FIXED: Featured products query
$sql_featured = "SELECT *, category as category_name, 'Nifty Thrift' as shop_name 
                 FROM products 
                 WHERE is_featured = 1 AND stock > 0 
                 ORDER BY created_at DESC LIMIT 4";
$result_featured = $conn->query($sql_featured);

if ($result_featured && $result_featured->num_rows > 0) {
    while($row = $result_featured->fetch_assoc()) {
        $row['seller_id'] = 1;
        $row['seller_name'] = 'Admin';
        $featured_products[] = $row;
    }
}

// FIXED: Get categories from products table or create defaults
$categories = [];

// Try to get unique categories from products table
$sql_categories = "SELECT DISTINCT category as name FROM products WHERE category IS NOT NULL AND category != '' LIMIT 6";
$result_categories = $conn->query($sql_categories);

if ($result_categories && $result_categories->num_rows > 0) {
    while($row = $result_categories->fetch_assoc()) {
        $categories[] = [
            'id' => urlencode($row['name']),
            'name' => $row['name'],
            'description' => 'Browse ' . $row['name'] . ' collection'
        ];
    }
}

// If no categories found in products table, check categories table
if (empty($categories)) {
    $sql_cat_table = "SELECT * FROM categories ORDER BY name LIMIT 6";
    $result_cat_table = $conn->query($sql_cat_table);
    
    if ($result_cat_table && $result_cat_table->num_rows > 0) {
        while($row = $result_cat_table->fetch_assoc()) {
            $categories[] = $row;
        }
    } else {
        // Create default categories if none exist
        $categories = [
            ['id' => 't-shirts', 'name' => 'T-Shirts', 'description' => 'Various styles of t-shirts'],
            ['id' => 'jeans', 'name' => 'Jeans', 'description' => 'Denim jeans in different fits'],
            ['id' => 'jackets', 'name' => 'Jackets', 'description' => 'Jackets and outerwear'],
            ['id' => 'dresses', 'name' => 'Dresses', 'description' => 'Casual and formal dresses'],
            ['id' => 'sweaters', 'name' => 'Sweaters', 'description' => 'Knitwear and sweaters'],
            ['id' => 'accessories', 'name' => 'Accessories', 'description' => 'Hats, bags and jewelry']
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nifty Thrift - Sustainable Clothing</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #3a7d7c;
            --primary-dark: #2d6665;
            --secondary: #ff914d;
            --accent: #8a4fff;
            --light: #f8f5f2;
            --dark: #1a202c;
            --gray: #718096;
            --success: #48bb78;
            --danger: #f56565;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: var(--light);
            color: var(--dark);
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* Top Bar */
        .top-bar {
            background: var(--dark);
            color: white;
            padding: 8px 0;
            font-size: 0.9rem;
        }
        
        .top-bar .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .top-bar a {
            color: #ddd;
            text-decoration: none;
            margin-left: 20px;
            transition: color 0.3s;
        }
        
        .top-bar a:hover {
            color: var(--secondary);
        }
        
        .message-badge {
            background: var(--secondary);
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            margin-left: 5px;
        }
        
        /* Header */
        .main-header {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
        }
        
        .logo {
            display: flex;
            align-items: center;
            text-decoration: none;
        }
        
        .logo i {
            color: var(--primary);
            font-size: 2.5rem;
            margin-right: 10px;
        }
        
        .logo-text {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--dark);
        }
        
        .logo-text span {
            color: var(--primary);
        }
        
        .search-bar {
            display: flex;
            width: 400px;
        }
        
        .search-bar input {
            flex: 1;
            padding: 12px 15px;
            border: 2px solid var(--primary);
            border-radius: 4px 0 0 4px;
            font-size: 1rem;
        }
        
        .search-bar button {
            background: var(--primary);
            color: white;
            border: none;
            padding: 0 20px;
            border-radius: 0 4px 4px 0;
            cursor: pointer;
        }
        
        .user-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .action-link {
            color: var(--dark);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 5px;
            font-weight: 500;
        }
        
        .cart-count {
            background: var(--secondary);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            margin-left: 5px;
        }
        
        /* Navigation */
        .main-nav {
            border-top: 1px solid #eee;
            padding: 10px 0;
        }
        
        .nav-links {
            display: flex;
            list-style: none;
            gap: 25px;
        }
        
        .nav-links a {
            text-decoration: none;
            color: var(--dark);
            font-weight: 600;
            padding: 5px 0;
            position: relative;
        }
        
        .nav-links a:hover {
            color: var(--primary);
        }
        
        /* Hero */
        .hero {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), 
                        url('https://images.unsplash.com/photo-1523381210434-271e8be1f52b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1770&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
            text-align: center;
            margin-bottom: 60px;
        }
        
        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
        }
        
        .hero p {
            font-size: 1.2rem;
            max-width: 600px;
            margin: 0 auto 30px;
            opacity: 0.9;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 24px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: var(--primary);
            color: white;
        }
        
        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }
        
        /* Products */
        .section {
            padding: 80px 0;
        }
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }
        
        .section-title h2 {
            font-size: 2.5rem;
            color: var(--dark);
            margin-bottom: 10px;
        }
        
        .section-title p {
            color: var(--gray);
        }
        
        .view-all {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }
        
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
        }
        
        .product-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
        }
        
        .product-image {
            height: 250px;
            overflow: hidden;
            position: relative;
        }
        
        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .product-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: var(--secondary);
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .product-badge.new {
            background: var(--success);
        }
        
        .product-info {
            padding: 20px;
        }
        
        .product-meta {
            display: flex;
            justify-content: space-between;
            font-size: 0.85rem;
            color: var(--gray);
            margin-bottom: 10px;
        }
        
        .product-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .product-price {
            color: var(--primary);
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 15px;
        }
        
        .product-actions {
            display: flex;
            gap: 10px;
        }
        
        .btn-view {
            flex: 1;
            background: var(--primary);
            color: white;
            border: none;
            padding: 10px;
            border-radius: 5px;
            cursor: pointer;
        }
        
        .btn-cart {
            width: 40px;
            background: var(--accent);
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        
        /* Footer */
        footer {
            background: var(--dark);
            color: white;
            padding: 60px 0 30px;
            margin-top: 60px;
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }
        
        .footer h3 {
            font-size: 1.2rem;
            margin-bottom: 20px;
        }
        
        .footer a {
            color: #ddd;
            text-decoration: none;
        }
        
        .footer a:hover {
            color: var(--secondary);
        }
        
        .copyright {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255,255,255,0.1);
            color: #aaa;
        }
        
        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .modal-content {
            background: white;
            border-radius: 15px;
            width: 100%;
            max-width: 900px;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
        }
        
        .close-modal {
            position: absolute;
            top: 15px;
            right: 15px;
            background: var(--danger);
            color: white;
            border: none;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            cursor: pointer;
            z-index: 10;
        }
        
        /* Quick View Modal */
        .quick-view {
            display: flex;
            flex-direction: column;
        }
        
        @media (min-width: 768px) {
            .quick-view {
                flex-direction: row;
            }
        }
        
        .quick-view-image {
            flex: 1;
            min-height: 400px;
        }
        
        .quick-view-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 15px 0 0 15px;
        }
        
        .quick-view-info {
            flex: 1;
            padding: 30px;
        }
        
        .product-size {
            display: flex;
            gap: 10px;
            margin: 15px 0;
        }
        
        .size-btn {
            width: 40px;
            height: 40px;
            border: 2px solid #ddd;
            background: white;
            border-radius: 5px;
            cursor: pointer;
        }
        
        .size-btn.active {
            border-color: var(--primary);
            background: var(--primary);
            color: white;
        }
        
        .product-color {
            display: flex;
            gap: 10px;
            margin: 15px 0;
        }
        
        .color-btn {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            border: 2px solid #ddd;
            cursor: pointer;
        }
        
        .color-btn.active {
            border-color: var(--primary);
            transform: scale(1.1);
        }
        
        .quantity-selector {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 20px 0;
        }
        
        .quantity-btn {
            width: 30px;
            height: 30px;
            border: 2px solid #ddd;
            background: white;
            border-radius: 5px;
            cursor: pointer;
        }
        
        .quantity-input {
            width: 60px;
            text-align: center;
            padding: 5px;
            border: 2px solid #ddd;
            border-radius: 5px;
        }
        
        .btn-block {
            width: 100%;
            padding: 15px;
            margin: 10px 0;
            font-size: 1rem;
        }
        
        .btn-message {
            background: var(--accent);
            color: white;
        }
        
        .btn-buy {
            background: var(--success);
            color: white;
        }
        
        /* Message Modal */
        .message-modal textarea {
            width: 100%;
            height: 150px;
            padding: 15px;
            border: 2px solid #ddd;
            border-radius: 5px;
            margin: 15px 0;
            resize: vertical;
        }
        
        /* Categories */
        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        
        .category-card {
            background: white;
            padding: 30px 20px;
            border-radius: 10px;
            text-align: center;
            text-decoration: none;
            color: var(--dark);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }
        
        .category-card:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-5px);
        }
        
        .category-card i {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container">
            <span><i class="fas fa-phone"></i> (123) 456-7890 | <i class="fas fa-envelope"></i> hello@niftythrift.com</span>
            <div>
                <?php if ($user): ?>
                    <a href="messages.php">
                        <i class="fas fa-envelope"></i> Messages
                        <?php if ($unread = getUnreadMessageCount($user['id'])): ?>
                            <span class="message-badge"><?php echo $unread; ?></span>
                        <?php endif; ?>
                    </a>
                    <?php if (isAdmin()): ?>
                        <a href="admin/dashboard.php"><i class="fas fa-user-shield"></i> Admin</a>
                    <?php endif; ?>
                    <a href="account.php"><i class="fas fa-user"></i> <?php echo $user['full_name'] ?? 'Account'; ?></a>
                    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                <?php else: ?>
                    <a href="login.php"><i class="fas fa-user"></i> Login</a>
                    <a href="register.php"><i class="fas fa-user-plus"></i> Register</a>
                    <a href="admin/login.php"><i class="fas fa-lock"></i> Admin</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Header -->
    <header class="main-header">
        <div class="container">
            <div class="header-content">
                <a href="index.php" class="logo">
                    <i class="fas fa-recycle"></i>
                    <div class="logo-text">Nifty<span>Thrift</span></div>
                </a>
                
                <form action="shop.php" method="GET" class="search-bar">
                    <input type="text" name="search" placeholder="Search for clothing...">
                    <button type="submit"><i class="fas fa-search"></i></button>
                </form>
                
                <div class="user-actions">
                    <a href="wishlist.php" class="action-link">
                        <i class="fas fa-heart"></i> Wishlist
                    </a>
                    <a href="cart.php" class="action-link">
                        <i class="fas fa-shopping-cart"></i> Cart
                        <span class="cart-count"><?php echo $cart_count; ?></span>
                    </a>
                </div>
            </div>
            
            <nav class="main-nav">
                <div class="container">
                    <ul class="nav-links">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="shop.php">All Clothing</a></li>
                        <li><a href="shop.php?category=men">Men</a></li>
                        <li><a href="shop.php?category=women">Women</a></li>
                        <li><a href="shop.php?filter=new">New Arrivals</a></li>
                        <li><a href="shop.php?filter=sale">On Sale</a></li>
                        <li><a href="#sellers">Sellers</a></li>
                    </ul>
                </div>
            </nav>
        </div>
    </header>
    
    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1>Rediscover Style. Reduce Waste.</h1>
            <p>Find unique, pre-loved clothing that tells a story. Sustainable fashion that doesn't compromise on style.</p>
            <a href="shop.php" class="btn btn-primary">Shop Sustainable Fashion</a>
        </div>
    </section>
    
    <!-- New Arrivals -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <div class="section-title">
                    <h2>New Arrivals</h2>
                    <p>Freshly thrifted items just added</p>
                </div>
                <a href="shop.php?filter=new" class="view-all">View All →</a>
            </div>
            
            <?php if (empty($new_products)): ?>
                <div style="text-align: center; padding: 50px; background: white; border-radius: 10px;">
                    <i class="fas fa-tshirt" style="font-size: 3rem; color: #ddd; margin-bottom: 20px;"></i>
                    <h3>No New Arrivals</h3>
                    <p>Check back soon for new items!</p>
                </div>
            <?php else: ?>
                <div class="products-grid">
                    <?php foreach($new_products as $product): ?>
                    <div class="product-card" data-id="<?php echo $product['id']; ?>">
                        <div class="product-image">
                            <img src="<?php echo getProductImage($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <?php if($product['is_new']): ?>
                            <div class="product-badge new">New</div>
                            <?php endif; ?>
                        </div>
                        <div class="product-info">
                            <div class="product-meta">
                                <span><?php echo htmlspecialchars($product['category_name']); ?></span>
                                <span><i class="fas fa-store"></i> Nifty Thrift</span>
                            </div>
                            <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                            <div class="product-price">
                                <?php echo formatPrice($product['price']); ?>
                                <?php if(isset($product['old_price']) && $product['old_price'] > 0): ?>
                                <span style="color: var(--gray); text-decoration: line-through; font-size: 0.9rem;">
                                    <?php echo formatPrice($product['old_price']); ?>
                                </span>
                                <?php endif; ?>
                            </div>
                            <div class="product-actions">
                                <button class="btn-view quick-view-btn" data-id="<?php echo $product['id']; ?>">Quick View</button>
                                <button class="btn-cart add-to-cart" data-id="<?php echo $product['id']; ?>">
                                    <i class="fas fa-shopping-cart"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
    
    <!-- Categories -->
    <section class="section" style="background: #f0f7f7;">
        <div class="container">
            <div class="section-title">
                <h2>Shop By Category</h2>
                <p>Browse our sustainable clothing categories</p>
            </div>
            
            <div class="categories-grid">
                <?php foreach($categories as $category): ?>
                <a href="shop.php?category=<?php echo urlencode($category['name']); ?>" class="category-card">
                    <i class="fas fa-tshirt"></i>
                    <h3><?php echo htmlspecialchars($category['name']); ?></h3>
                    <p><?php echo htmlspecialchars($category['description']); ?></p>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    
    <!-- Featured Products -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <div class="section-title">
                    <h2>Featured Items</h2>
                    <p>Our hand-picked favorites</p>
                </div>
                <a href="shop.php?filter=featured" class="view-all">View All →</a>
            </div>
            
            <?php if (empty($featured_products)): ?>
                <div style="text-align: center; padding: 50px; background: white; border-radius: 10px;">
                    <i class="fas fa-star" style="font-size: 3rem; color: #ddd; margin-bottom: 20px;"></i>
                    <h3>No Featured Items</h3>
                    <p>Check back soon for featured products!</p>
                </div>
            <?php else: ?>
                <div class="products-grid">
                    <?php foreach($featured_products as $product): ?>
                    <div class="product-card" data-id="<?php echo $product['id']; ?>">
                        <div class="product-image">
                            <img src="<?php echo getProductImage($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <div class="product-badge">Featured</div>
                        </div>
                        <div class="product-info">
                            <div class="product-meta">
                                <span><?php echo htmlspecialchars($product['category_name']); ?></span>
                                <span><i class="fas fa-store"></i> Nifty Thrift</span>
                            </div>
                            <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                            <div class="product-price">
                                <?php echo formatPrice($product['price']); ?>
                                <?php if(isset($product['old_price']) && $product['old_price'] > 0): ?>
                                <span style="color: var(--gray); text-decoration: line-through; font-size: 0.9rem;">
                                    <?php echo formatPrice($product['old_price']); ?>
                                </span>
                                <?php endif; ?>
                            </div>
                            <div class="product-actions">
                                <button class="btn-view quick-view-btn" data-id="<?php echo $product['id']; ?>">Quick View</button>
                                <button class="btn-cart add-to-cart" data-id="<?php echo $product['id']; ?>">
                                    <i class="fas fa-shopping-cart"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
    
    <!-- About Section -->
    <section class="section" id="about" style="background: white;">
        <div class="container">
            <div class="section-title">
                <h2>About Nifty Thrift</h2>
                <p>Our mission for sustainable fashion</p>
            </div>
            
            <div style="max-width: 800px; margin: 0 auto; text-align: center;">
                <p style="font-size: 1.1rem; margin-bottom: 30px;">
                    At Nifty Thrift, we believe in giving clothing a second life. Every item in our store is carefully 
                    selected, cleaned, and prepared for its new home. By choosing pre-loved clothing, you're not just 
                    finding unique style - you're reducing waste and supporting sustainable fashion.
                </p>
                
                <div style="display: flex; justify-content: center; gap: 40px; flex-wrap: wrap; margin-top: 40px;">
                    <div style="text-align: center;">
                        <i class="fas fa-recycle" style="font-size: 2.5rem; color: var(--primary); margin-bottom: 15px;"></i>
                        <h3>Reduce Waste</h3>
                        <p>Save clothes from landfills</p>
                    </div>
                    
                    <div style="text-align: center;">
                        <i class="fas fa-leaf" style="font-size: 2.5rem; color: var(--primary); margin-bottom: 15px;"></i>
                        <h3>Sustainable</h3>
                        <p>Eco-friendly fashion</p>
                    </div>
                    
                    <div style="text-align: center;">
                        <i class="fas fa-tags" style="font-size: 2.5rem; color: var(--primary); margin-bottom: 15px;"></i>
                        <h3>Affordable</h3>
                        <p>Great style, better prices</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div>
                    <h3>Nifty Thrift</h3>
                    <p>Sustainable fashion for everyone. Find unique pieces while helping the planet.</p>
                </div>
                
                <div>
                    <h3>Quick Links</h3>
                    <p><a href="shop.php">Shop All</a></p>
                    <p><a href="shop.php?filter=new">New Arrivals</a></p>
                    <p><a href="#about">About Us</a></p>
                    <p><a href="#contact">Contact</a></p>
                </div>
                
                <div>
                    <h3>Customer Service</h3>
                    <p><a href="#faq">FAQs</a></p>
                    <p><a href="#shipping">Shipping Info</a></p>
                    <p><a href="#returns">Returns</a></p>
                    <p><a href="#privacy">Privacy Policy</a></p>
                </div>
                
                <div>
                    <h3>Connect With Us</h3>
                    <p>
                        <a href="#"><i class="fab fa-facebook"></i> Facebook</a><br>
                        <a href="#"><i class="fab fa-instagram"></i> Instagram</a><br>
                        <a href="#"><i class="fab fa-twitter"></i> Twitter</a><br>
                        <a href="#"><i class="fab fa-pinterest"></i> Pinterest</a>
                    </p>
                </div>
            </div>
            
            <div class="copyright">
                &copy; 2024 Nifty Thrift. All rights reserved. | 
                <a href="#privacy">Privacy Policy</a> | 
                <a href="#terms">Terms of Service</a>
            </div>
        </div>
    </footer>
    
    <!-- Quick View Modal -->
    <div id="quickViewModal" class="modal">
        <div class="modal-content">
            <button class="close-modal" onclick="closeModal()">×</button>
            <div class="quick-view" id="quickViewContent">
                <!-- Content loaded via JavaScript -->
            </div>
        </div>
    </div>
    
    <!-- Message Modal -->
    <div id="messageModal" class="modal">
        <div class="modal-content" style="max-width: 500px; padding: 30px;">
            <button class="close-modal" onclick="closeMessageModal()">×</button>
            <h2 style="margin-bottom: 20px;">Message Seller</h2>
            <form id="messageForm">
                <input type="hidden" id="messageProductId">
                <input type="hidden" id="messageSellerId">
                <textarea id="messageText" placeholder="Type your message here..." required></textarea>
                <button type="submit" class="btn btn-primary btn-block">Send Message</button>
            </form>
        </div>
    </div>
    
    <script>
        // Quick View Functionality
        document.querySelectorAll('.quick-view-btn').forEach(button => {
            button.addEventListener('click', function() {
                const productId = this.dataset.id;
                showQuickView(productId);
            });
        });
        
        // Add to Cart
        document.querySelectorAll('.add-to-cart').forEach(button => {
            button.addEventListener('click', function() {
                const productId = this.dataset.id;
                addToCart(productId);
            });
        });
        
        function showQuickView(productId) {
            fetch(`ajax/get_product.php?id=${productId}`)
                .then(response => response.json())
                .then(product => {
                    if (product.error) {
                        alert('Error loading product details');
                        return;
                    }
                    
                    const modalContent = `
                        <div class="quick-view-image">
                            <img src="${product.image}" alt="${product.name}">
                        </div>
                        <div class="quick-view-info">
                            <h2>${product.name}</h2>
                            <p style="color: var(--gray); margin: 10px 0;">${product.category_name || product.category}</p>
                            <div style="display: flex; align-items: center; gap: 10px; margin: 15px 0;">
                                <span style="font-size: 1.8rem; font-weight: 700; color: var(--primary);">
                                    $${parseFloat(product.price).toFixed(2)}
                                </span>
                                ${product.old_price > 0 ? `
                                <span style="color: var(--gray); text-decoration: line-through;">
                                    $${parseFloat(product.old_price).toFixed(2)}
                                </span>
                                ` : ''}
                            </div>
                            
                            <div style="margin: 20px 0;">
                                <h3>Size</h3>
                                <div class="product-size">
                                    ${['XS', 'S', 'M', 'L', 'XL'].map(size => `
                                        <button class="size-btn ${size === (product.size || 'M') ? 'active' : ''}" 
                                                data-size="${size}">${size}</button>
                                    `).join('')}
                                </div>
                            </div>
                            
                            <div style="margin: 20px 0;">
                                <h3>Color</h3>
                                <div class="product-color">
                                    ${(product.color ? product.color.split(',') : ['Black']).map(color => color.trim()).map(color => `
                                        <button class="color-btn active" 
                                                style="background: ${getColorHex(color)};"
                                                data-color="${color}"
                                                title="${color}"></button>
                                    `).join('')}
                                </div>
                            </div>
                            
                            <div style="margin: 20px 0;">
                                <h3>Quantity</h3>
                                <div class="quantity-selector">
                                    <button class="quantity-btn" onclick="updateQuantity(-1)">-</button>
                                    <input type="number" class="quantity-input" value="1" min="1" max="${product.stock || 10}" id="quantity">
                                    <button class="quantity-btn" onclick="updateQuantity(1)">+</button>
                                    <span style="margin-left: 10px; color: var(--gray);">
                                        ${product.stock || 10} available
                                    </span>
                                </div>
                            </div>
                            
                            <div style="margin: 20px 0;">
                                <h3>Seller: ${product.shop_name || 'Nifty Thrift'}</h3>
                                <p>${product.seller_name || 'Admin'}</p>
                            </div>
                            
                            <button class="btn btn-primary btn-block btn-buy" onclick="addToCart(${product.id})">
                                <i class="fas fa-shopping-cart"></i> Add to Cart
                            </button>
                            
                            <button class="btn btn-primary btn-block btn-message" onclick="openMessageModal(${product.id}, ${product.seller_id || 1})">
                                <i class="fas fa-envelope"></i> Message Seller
                            </button>
                            
                            <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #eee;">
                                <h3>Description</h3>
                                <p>${product.description || 'No description available.'}</p>
                            </div>
                            
                            <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #eee;">
                                <h3>Product Details</h3>
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                                    <div><strong>Brand:</strong> ${product.brand || 'Not specified'}</div>
                                    <div><strong>Condition:</strong> ${product.condition || 'Good'}</div>
                                    <div><strong>Gender:</strong> ${product.gender || 'Unisex'}</div>
                                    <div><strong>Stock:</strong> ${product.stock || 10} available</div>
                                </div>
                            </div>
                        </div>
                    `;
                    
                    document.getElementById('quickViewContent').innerHTML = modalContent;
                    document.getElementById('quickViewModal').style.display = 'flex';
                    
                    // Add event listeners for size and color buttons
                    document.querySelectorAll('.size-btn').forEach(btn => {
                        btn.addEventListener('click', function() {
                            document.querySelectorAll('.size-btn').forEach(b => b.classList.remove('active'));
                            this.classList.add('active');
                        });
                    });
                    
                    document.querySelectorAll('.color-btn').forEach(btn => {
                        btn.addEventListener('click', function() {
                            document.querySelectorAll('.color-btn').forEach(b => b.classList.remove('active'));
                            this.classList.add('active');
                        });
                    });
                })
                .catch(error => {
                    console.error('Error loading product:', error);
                    alert('Error loading product details');
                });
        }
        
        function getColorHex(colorName) {
            const colors = {
                'black': '#000000',
                'white': '#ffffff',
                'red': '#ff0000',
                'blue': '#0000ff',
                'green': '#00ff00',
                'yellow': '#ffff00',
                'purple': '#800080',
                'pink': '#ffc0cb',
                'orange': '#ffa500',
                'brown': '#a52a2a',
                'gray': '#808080',
                'navy': '#000080',
                'cream': '#fffdd0',
                'multi': 'linear-gradient(45deg, red, orange, yellow, green, blue, indigo, violet)'
            };
            return colors[colorName.toLowerCase()] || '#cccccc';
        }
        
        function updateQuantity(change) {
            const input = document.getElementById('quantity');
            let value = parseInt(input.value) + change;
            const max = parseInt(input.max);
            const min = parseInt(input.min);
            
            if (value > max) value = max;
            if (value < min) value = min;
            
            input.value = value;
        }
        
        function addToCart(productId) {
            const quantity = document.getElementById('quantity')?.value || 1;
            const size = document.querySelector('.size-btn.active')?.dataset.size || 'M';
            const color = document.querySelector('.color-btn.active')?.dataset.color || 'Black';
            
            fetch('ajax/add_to_cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: quantity,
                    size: size,
                    color: color
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Item added to cart!');
                    updateCartCount(data.cart_count);
                    closeModal();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error adding item to cart');
            });
        }
        
        function openMessageModal(productId, sellerId) {
            document.getElementById('messageProductId').value = productId;
            document.getElementById('messageSellerId').value = sellerId;
            document.getElementById('messageModal').style.display = 'flex';
            closeModal();
        }
        
        function closeModal() {
            document.getElementById('quickViewModal').style.display = 'none';
        }
        
        function closeMessageModal() {
            document.getElementById('messageModal').style.display = 'none';
        }
        
        function updateCartCount(count) {
            const cartCount = document.querySelector('.cart-count');
            if (cartCount) {
                cartCount.textContent = count;
            }
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                closeModal();
                closeMessageModal();
            }
        }
        
        // Message form submission
        document.getElementById('messageForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData();
            formData.append('product_id', document.getElementById('messageProductId').value);
            formData.append('seller_id', document.getElementById('messageSellerId').value);
            formData.append('message', document.getElementById('messageText').value);
            
            fetch('ajax/send_message.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Message sent successfully!');
                    closeMessageModal();
                    document.getElementById('messageText').value = '';
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error sending message');
            });
        });
    </script>
</body>
</html>
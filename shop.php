<?php
// shop.php - COMPLETE FIXED VERSION
require_once 'includes/config.php';
require_once 'includes/functions.php'; // Use the same functions as index.php

// Get user data using functions.php
$user = getUserData();
$cart_count = getCartCount();

// Get filters
$category = $_GET['category'] ?? '';
$search = $_GET['search'] ?? '';
$filter = $_GET['filter'] ?? '';
$sort = $_GET['sort'] ?? 'newest';
$page = max(1, intval($_GET['page'] ?? 1));
$limit = 12;
$offset = ($page - 1) * $limit;

// Build WHERE clause
$where = ["stock > 0"];
$params = [];

if (!empty($category)) {
    $where[] = "category = ?";
    $params[] = $category;
}

if (!empty($search)) {
    $where[] = "(name LIKE ? OR description LIKE ? OR brand LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($filter == 'new') {
    $where[] = "is_new = 1";
} elseif ($filter == 'sale') {
    $where[] = "old_price > 0 AND old_price > price";
} elseif ($filter == 'featured') {
    $where[] = "is_featured = 1";
}

$where_sql = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

// Build ORDER BY
$order_by = [
    'newest' => 'created_at DESC',
    'price_low' => 'price ASC',
    'price_high' => 'price DESC',
    'name' => 'name ASC'
][$sort] ?? 'created_at DESC';

// Get products count
$total_products = 0;
$products = [];

if ($conn) {
    $count_sql = "SELECT COUNT(*) as total FROM products $where_sql";
    
    if (!empty($params)) {
        $stmt = $conn->prepare($count_sql);
        $types = str_repeat('s', count($params));
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        $total_products = $result->fetch_assoc()['total'] ?? 0;
    } else {
        $result = $conn->query($count_sql);
        if ($result) {
            $total_products = $result->fetch_assoc()['total'] ?? 0;
        }
    }
    
    $total_pages = ceil($total_products / $limit);
    
    // Get products
    $sql = "SELECT *, category as category_name, 'Nifty Thrift' as shop_name 
            FROM products 
            $where_sql 
            ORDER BY $order_by 
            LIMIT ? OFFSET ?";
            
    if (!empty($params)) {
        $params[] = $limit;
        $params[] = $offset;
        $types = str_repeat('s', count($params) - 2) . 'ii';
        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ii', $limit, $offset);
        $stmt->execute();
        $result = $stmt->get_result();
    }
    
    while($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

// Get unique categories for sidebar
$categories = [];
if ($conn) {
    $cat_result = $conn->query("SELECT DISTINCT category FROM products WHERE category IS NOT NULL AND category != '' ORDER BY category");
    if ($cat_result) {
        while($cat = $cat_result->fetch_assoc()) {
            $categories[] = $cat['category'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop All Clothing - Nifty Thrift</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* COMPLETE CSS FOR SHOP PAGE */
        :root {
            --primary: #3a7d7c;
            --primary-dark: #2d6665;
            --primary-light: #e8f4f4;
            --secondary: #ff914d;
            --secondary-dark: #e6783a;
            --accent: #8a4fff;
            --light: #f8f5f2;
            --dark: #1a202c;
            --gray: #718096;
            --gray-light: #edf2f7;
            --gray-lighter: #f7fafc;
            --success: #48bb78;
            --danger: #f56565;
            --warning: #ed8936;
            --white: #ffffff;
            --shadow: 0 2px 10px rgba(0,0,0,0.1);
            --shadow-lg: 0 5px 15px rgba(0,0,0,0.1);
            --radius: 10px;
            --radius-sm: 5px;
            --transition: all 0.3s ease;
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
            min-height: 100vh;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* Top Bar */
        .top-bar {
            background: var(--dark);
            color: var(--white);
            padding: 8px 0;
            font-size: 0.85rem;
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
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 5px;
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
            background: var(--white);
            box-shadow: var(--shadow);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            gap: 20px;
        }
        
        .logo {
            display: flex;
            align-items: center;
            text-decoration: none;
            gap: 10px;
        }
        
        .logo i {
            color: var(--primary);
            font-size: 2.5rem;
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
            flex: 1;
            max-width: 400px;
            margin: 0 20px;
        }
        
        .search-bar input {
            flex: 1;
            padding: 12px 15px;
            border: 2px solid var(--primary);
            border-radius: var(--radius-sm) 0 0 var(--radius-sm);
            font-size: 1rem;
            font-family: inherit;
        }
        
        .search-bar button {
            background: var(--primary);
            color: var(--white);
            border: none;
            padding: 0 20px;
            border-radius: 0 var(--radius-sm) var(--radius-sm) 0;
            cursor: pointer;
        }
        
        .user-actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .action-link {
            color: var(--dark);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 5px;
            font-weight: 500;
            padding: 8px 12px;
            border-radius: var(--radius-sm);
        }
        
        .action-link:hover {
            color: var(--primary);
            background: var(--primary-light);
        }
        
        .cart-count {
            background: var(--secondary);
            color: var(--white);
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
            background: var(--white);
            border-top: 1px solid var(--gray-light);
            padding: 10px 0;
        }
        
        .nav-links {
            display: flex;
            list-style: none;
            gap: 25px;
            flex-wrap: wrap;
        }
        
        .nav-links a {
            text-decoration: none;
            color: var(--dark);
            font-weight: 600;
            padding: 5px 0;
        }
        
        .nav-links a:hover,
        .nav-links a.active {
            color: var(--primary);
        }
        
        /* Main Content */
        .main-content {
            padding: 40px 0;
            min-height: 60vh;
        }
        
        .shop-container {
            display: grid;
            grid-template-columns: 250px 1fr;
            gap: 30px;
        }
        
        .sidebar {
            background: var(--white);
            padding: 25px;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            height: fit-content;
            position: sticky;
            top: 100px;
        }
        
        .sidebar h3 {
            color: var(--dark);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--primary-light);
        }
        
        .category-list {
            list-style: none;
            margin-bottom: 30px;
        }
        
        .category-list li {
            margin-bottom: 10px;
        }
        
        .category-list a {
            color: var(--gray);
            text-decoration: none;
            display: block;
            padding: 8px 12px;
            border-radius: var(--radius-sm);
        }
        
        .category-list a:hover,
        .category-list a.active {
            color: var(--primary);
            background: var(--primary-light);
        }
        
        .shop-header {
            background: var(--white);
            padding: 20px;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .sort-select {
            padding: 10px 15px;
            border: 2px solid var(--gray-light);
            border-radius: var(--radius-sm);
            font-family: inherit;
            min-width: 200px;
        }
        
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 25px;
        }
        
        .product-card {
            background: var(--white);
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }
        
        .product-image {
            height: 200px;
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
            color: var(--white);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .product-badge.new {
            background: var(--success);
        }
        
        .product-badge.sale {
            background: var(--danger);
        }
        
        .product-info {
            padding: 15px;
        }
        
        .product-meta {
            display: flex;
            justify-content: space-between;
            font-size: 0.85rem;
            color: var(--gray);
            margin-bottom: 10px;
        }
        
        .product-title {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .product-price {
            color: var(--primary);
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 15px;
        }
        
        .old-price {
            color: var(--gray);
            text-decoration: line-through;
            font-size: 0.9rem;
            margin-left: 5px;
        }
        
        .product-actions {
            display: flex;
            gap: 10px;
        }
        
        .btn-view {
            flex: 1;
            background: var(--primary);
            color: var(--white);
            border: none;
            padding: 10px;
            border-radius: var(--radius-sm);
            cursor: pointer;
            font-weight: 600;
        }
        
        .btn-cart {
            width: 40px;
            background: var(--accent);
            color: var(--white);
            border: none;
            border-radius: var(--radius-sm);
            cursor: pointer;
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin: 40px 0;
        }
        
        .page-link {
            padding: 8px 15px;
            background: var(--white);
            border: 2px solid var(--gray-light);
            border-radius: var(--radius-sm);
            color: var(--dark);
            text-decoration: none;
        }
        
        .page-link:hover,
        .page-link.active {
            background: var(--primary);
            color: var(--white);
        }
        
        .empty-state {
            text-align: center;
            padding: 50px;
            background: var(--white);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
        }
        
        .empty-state i {
            font-size: 3rem;
            color: #ddd;
            margin-bottom: 20px;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: var(--primary);
            color: var(--white);
            border: none;
            border-radius: var(--radius-sm);
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
        }
        
        /* Footer */
        footer {
            background: var(--dark);
            color: var(--white);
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
            margin-bottom: 20px;
        }
        
        .footer a {
            color: #ddd;
            text-decoration: none;
            display: block;
            margin-bottom: 8px;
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
        
        @media (max-width: 992px) {
            .shop-container {
                grid-template-columns: 1fr;
            }
            
            .sidebar {
                position: static;
                margin-bottom: 30px;
            }
        }
        
        @media (max-width: 768px) {
            .header-content {
                flex-wrap: wrap;
            }
            
            .search-bar {
                order: 3;
                max-width: 100%;
                margin: 15px 0 0;
            }
            
            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
                gap: 15px;
            }
        }
    </style>
</head>
<body>
    <!-- Top Bar - Match index.php -->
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
    
    <!-- Header - Match index.php -->
    <header class="main-header">
        <div class="container">
            <div class="header-content">
                <a href="index.php" class="logo">
                    <i class="fas fa-recycle"></i>
                    <div class="logo-text">Nifty<span>Thrift</span></div>
                </a>
                
                <form action="shop.php" method="GET" class="search-bar">
                    <input type="text" name="search" placeholder="Search for clothing..." value="<?php echo htmlspecialchars($search); ?>">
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
                        <li><a href="shop.php" class="active">All Clothing</a></li>
                        <li><a href="shop.php?category=Men">Men</a></li>
                        <li><a href="shop.php?category=Women">Women</a></li>
                        <li><a href="shop.php?filter=new">New Arrivals</a></li>
                        <li><a href="shop.php?filter=sale">On Sale</a></li>
                        <li><a href="#sellers">Sellers</a></li>
                    </ul>
                </div>
            </nav>
        </div>
    </header>
    
    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <div class="shop-container">
                <!-- Sidebar -->
                <aside class="sidebar">
                    <h3>Categories</h3>
                    <ul class="category-list">
                        <li><a href="shop.php" class="<?php echo empty($category) ? 'active' : ''; ?>">All Categories</a></li>
                        <?php foreach($categories as $cat): ?>
                        <li><a href="shop.php?category=<?php echo urlencode($cat); ?>" 
                               class="<?php echo $category == $cat ? 'active' : ''; ?>">
                            <?php echo htmlspecialchars($cat); ?>
                        </a></li>
                        <?php endforeach; ?>
                    </ul>
                    
                    <h3>Filters</h3>
                    <ul class="category-list">
                        <li><a href="shop.php?filter=new" class="<?php echo $filter == 'new' ? 'active' : ''; ?>">New Arrivals</a></li>
                        <li><a href="shop.php?filter=sale" class="<?php echo $filter == 'sale' ? 'active' : ''; ?>">On Sale</a></li>
                        <li><a href="shop.php?filter=featured" class="<?php echo $filter == 'featured' ? 'active' : ''; ?>">Featured</a></li>
                    </ul>
                </aside>
                
                <!-- Main Content -->
                <div class="shop-main">
                    <div class="shop-header">
                        <div>
                            <h2>
                                <?php 
                                if (!empty($category)) {
                                    echo htmlspecialchars($category);
                                } elseif (!empty($search)) {
                                    echo "Search: " . htmlspecialchars($search);
                                } elseif (!empty($filter)) {
                                    echo ucfirst($filter) . " Items";
                                } else {
                                    echo "All Clothing";
                                }
                                ?>
                            </h2>
                            <p><?php echo $total_products; ?> items found</p>
                        </div>
                        
                        <div>
                            <select class="sort-select" onchange="window.location.href='?<?php 
                                $params = $_GET;
                                unset($params['sort']);
                                echo http_build_query($params);
                            ?>&sort=' + this.value">
                                <option value="newest" <?php echo $sort == 'newest' ? 'selected' : ''; ?>>Newest First</option>
                                <option value="price_low" <?php echo $sort == 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                                <option value="price_high" <?php echo $sort == 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                                <option value="name" <?php echo $sort == 'name' ? 'selected' : ''; ?>>Name A-Z</option>
                            </select>
                        </div>
                    </div>
                    
                    <?php if (empty($products)): ?>
                        <div class="empty-state">
                            <i class="fas fa-search"></i>
                            <h3>No Products Found</h3>
                            <p>Try a different category or search term.</p>
                            <a href="shop.php" class="btn">Browse All Items</a>
                        </div>
                    <?php else: ?>
                        <div class="products-grid">
                            <?php foreach($products as $product): ?>
                            <div class="product-card">
                                <div class="product-image">
                                    <img src="<?php echo getProductImage($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                    <?php if($product['is_new']): ?>
                                    <div class="product-badge new">New</div>
                                    <?php endif; ?>
                                    <?php if($product['old_price'] > 0): ?>
                                    <div class="product-badge sale">Sale</div>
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
                                        <?php if($product['old_price'] > 0): ?>
                                        <span class="old-price"><?php echo formatPrice($product['old_price']); ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="product-actions">
                                        <a href="product.php?id=<?php echo $product['id']; ?>" class="btn-view">View Details</a>
                                        <button class="btn-cart add-to-cart-btn" data-id="<?php echo $product['id']; ?>">
                                            <i class="fas fa-shopping-cart"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <!-- Pagination -->
                        <?php if ($total_pages > 1): ?>
                        <div class="pagination">
                            <?php if ($page > 1): ?>
                            <a href="?<?php 
                                $params = $_GET;
                                $params['page'] = $page - 1;
                                echo http_build_query($params);
                            ?>" class="page-link">
                                <i class="fas fa-chevron-left"></i> Previous
                            </a>
                            <?php endif; ?>
                            
                            <?php 
                            $start = max(1, $page - 2);
                            $end = min($total_pages, $page + 2);
                            
                            for($i = $start; $i <= $end; $i++):
                            ?>
                            <a href="?<?php 
                                $params = $_GET;
                                $params['page'] = $i;
                                echo http_build_query($params);
                            ?>" class="page-link <?php echo $i == $page ? 'active' : ''; ?>">
                                <?php echo $i; ?>
                            </a>
                            <?php endfor; ?>
                            
                            <?php if ($page < $total_pages): ?>
                            <a href="?<?php 
                                $params = $_GET;
                                $params['page'] = $page + 1;
                                echo http_build_query($params);
                            ?>" class="page-link">
                                Next <i class="fas fa-chevron-right"></i>
                            </a>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
    
    <!-- Footer - Match index.php -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div>
                    <h3>Nifty Thrift</h3>
                    <p>Sustainable fashion for everyone. Find unique pieces while helping the planet.</p>
                </div>
                
                <div>
                    <h3>Quick Links</h3>
                    <a href="shop.php">Shop All</a>
                    <a href="shop.php?filter=new">New Arrivals</a>
                    <a href="#about">About Us</a>
                    <a href="#contact">Contact</a>
                </div>
                
                <div>
                    <h3>Customer Service</h3>
                    <a href="#faq">FAQs</a>
                    <a href="#shipping">Shipping Info</a>
                    <a href="#returns">Returns</a>
                    <a href="#privacy">Privacy Policy</a>
                </div>
                
                <div>
                    <h3>Connect With Us</h3>
                    <a href="#"><i class="fab fa-facebook"></i> Facebook</a>
                    <a href="#"><i class="fab fa-instagram"></i> Instagram</a>
                    <a href="#"><i class="fab fa-twitter"></i> Twitter</a>
                    <a href="#"><i class="fab fa-pinterest"></i> Pinterest</a>
                </div>
            </div>
            
            <div class="copyright">
                &copy; 2024 Nifty Thrift. All rights reserved. | 
                <a href="#privacy">Privacy Policy</a> | 
                <a href="#terms">Terms of Service</a>
            </div>
        </div>
    </footer>
    
    <script>
    // Add to cart functionality
    document.addEventListener('DOMContentLoaded', function() {
        const addToCartButtons = document.querySelectorAll('.add-to-cart-btn');
        
        addToCartButtons.forEach(button => {
            button.addEventListener('click', function() {
                const productId = this.dataset.id;
                addToCart(productId);
            });
        });
        
        function addToCart(productId) {
            fetch('ajax/add_to_cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: 1
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Item added to cart!');
                    // Update cart count
                    const cartCount = document.querySelector('.cart-count');
                    if (cartCount) {
                        cartCount.textContent = data.cart_count;
                    }
                } else {
                    alert(data.message);
                    if (data.redirect) {
                        window.location.href = data.redirect;
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error adding item to cart');
            });
        }
    });
    </script>
</body>
</html>
<?php
// wishlist.php - COMPLETE STANDALONE
session_start();

// Simple database
$conn = new mysqli('localhost', 'root', '', 'thrift_shop');

// Get user
$user = null;
$cart_count = 0;

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $result = $conn->query("SELECT * FROM users WHERE id = $user_id");
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
    }
    
    // Cart count
    $result = $conn->query("SELECT SUM(quantity) as total FROM cart WHERE user_id = $user_id");
    if ($result) {
        $row = $result->fetch_assoc();
        $cart_count = $row['total'] ?? 0;
    }
}

// Redirect if not logged in
if (!$user) {
    header('Location: login.php');
    exit;
}

// Create wishlist table if not exists
$conn->query("CREATE TABLE IF NOT EXISTS wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Get wishlist items
$wishlist_items = [];

$sql = "SELECT w.*, p.name, p.price, p.image, p.category, p.stock 
        FROM wishlist w 
        JOIN products p ON w.product_id = p.id 
        WHERE w.user_id = " . $user['id'] . " 
        ORDER BY w.created_at DESC";
        
$result = $conn->query($sql);

if ($result) {
    while($row = $result->fetch_assoc()) {
        $wishlist_items[] = $row;
    }
}

// Helper function
function formatPrice($price) {
    return '$' . number_format($price, 2);
}

function getImage($image) {
    if (!empty($image)) {
        return 'assets/uploads/' . $image;
    }
    return 'https://images.unsplash.com/photo-1523381210434-271e8be1f52b?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Wishlist - Nifty Thrift</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* COMPLETE CSS FOR WISHLIST PAGE */
        :root {
            --primary: #3a7d7c;
            --primary-dark: #2d6665;
            --secondary: #ff914d;
            --light: #f8f5f2;
            --dark: #1a202c;
            --gray: #718096;
            --white: #ffffff;
            --danger: #f56565;
            --shadow: 0 2px 10px rgba(0,0,0,0.1);
            --radius: 10px;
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
        
        /* Top Bar - Same as cart.php */
        .top-bar {
            background: var(--dark);
            color: var(--white);
            padding: 10px 0;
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
        }
        
        .top-bar a:hover {
            color: var(--secondary);
        }
        
        /* Header - Same as cart.php */
        .main-header {
            background: var(--white);
            box-shadow: var(--shadow);
            padding: 15px 0;
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            display: flex;
            align-items: center;
            text-decoration: none;
            gap: 10px;
        }
        
        .logo i {
            color: var(--primary);
            font-size: 2rem;
        }
        
        .logo-text {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--dark);
        }
        
        .logo-text span {
            color: var(--primary);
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
        
        /* Navigation - Same as cart.php */
        .main-nav {
            background: var(--white);
            border-top: 1px solid #eee;
            padding: 15px 0;
            margin-top: 15px;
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
        }
        
        .nav-links a:hover {
            color: var(--primary);
        }
        
        /* Wishlist Content */
        .wishlist-container {
            padding: 40px 0;
            min-height: 500px;
        }
        
        .page-title {
            margin-bottom: 30px;
        }
        
        .page-title h1 {
            font-size: 2rem;
            color: var(--dark);
        }
        
        /* Products Grid */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }
        
        .product-card {
            background: var(--white);
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: transform 0.3s;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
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
        
        .wishlist-remove {
            position: absolute;
            top: 15px;
            right: 15px;
            background: var(--white);
            color: var(--danger);
            border: none;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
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
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
        }
        
        .btn-cart {
            width: 40px;
            background: var(--secondary);
            color: var(--white);
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        
        /* Buttons */
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: var(--primary);
            color: var(--white);
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
        }
        
        .btn:hover {
            background: var(--primary-dark);
        }
        
        .btn-secondary {
            background: #6c757d;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: var(--white);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
        }
        
        .empty-state i {
            font-size: 4rem;
            color: #ddd;
            margin-bottom: 20px;
        }
        
        .empty-state h3 {
            margin-bottom: 15px;
        }
        
        /* Footer - Same as cart.php */
        footer {
            background: var(--dark);
            color: var(--white);
            padding: 50px 0 30px;
            margin-top: 60px;
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .footer h3 {
            margin-bottom: 20px;
        }
        
        .footer a {
            color: #ddd;
            text-decoration: none;
            display: block;
            margin-bottom: 10px;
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
        
        @media (max-width: 768px) {
            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            }
            
            .footer-content {
                grid-template-columns: 1fr;
            }
            
            .nav-links {
                flex-wrap: wrap;
                gap: 15px;
            }
            
            .header-content {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container">
            <span><i class="fas fa-phone"></i> (123) 456-7890</span>
            <div>
                <?php if ($user): ?>
                    <a href="account.php"><i class="fas fa-user"></i> <?php echo htmlspecialchars($user['full_name'] ?? 'Account'); ?></a>
                    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                <?php else: ?>
                    <a href="login.php"><i class="fas fa-user"></i> Login</a>
                    <a href="register.php"><i class="fas fa-user-plus"></i> Register</a>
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
                
                <div class="user-actions">
                    <a href="shop.php" class="action-link">
                        <i class="fas fa-store"></i> Shop
                    </a>
                    <a href="cart.php" class="action-link">
                        <i class="fas fa-shopping-cart"></i> Cart
                        <?php if ($cart_count > 0): ?>
                            <span class="cart-count"><?php echo $cart_count; ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="wishlist.php" class="action-link">
                        <i class="fas fa-heart"></i> Wishlist
                    </a>
                </div>
            </div>
            
            <nav class="main-nav">
                <div class="container">
                    <ul class="nav-links">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="shop.php">All Clothing</a></li>
                        <li><a href="shop.php?category=Men">Men</a></li>
                        <li><a href="shop.php?category=Women">Women</a></li>
                        <li><a href="shop.php?filter=new">New Arrivals</a></li>
                    </ul>
                </div>
            </nav>
        </div>
    </header>
    
    <!-- Wishlist Content -->
    <div class="wishlist-container">
        <div class="container">
            <div class="page-title">
                <h1>My Wishlist</h1>
                <p>Save your favorite items for later</p>
            </div>
            
            <?php if (empty($wishlist_items)): ?>
                <div class="empty-state">
                    <i class="fas fa-heart"></i>
                    <h3>Your wishlist is empty</h3>
                    <p>Add items you love to your wishlist to save them for later.</p>
                    <a href="shop.php" class="btn">Start Shopping</a>
                </div>
            <?php else: ?>
                <div class="products-grid">
                    <?php foreach($wishlist_items as $product): ?>
                    <div class="product-card">
                        <div class="product-image">
                            <img src="<?php echo getImage($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <button class="wishlist-remove" onclick="removeFromWishlist(<?php echo $product['id']; ?>)">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <div class="product-info">
                            <div class="product-meta">
                                <span><?php echo htmlspecialchars($product['category']); ?></span>
                                <span>Stock: <?php echo $product['stock']; ?></span>
                            </div>
                            <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                            <div class="product-price">
                                <?php echo formatPrice($product['price']); ?>
                            </div>
                            <div class="product-actions">
                                <a href="product.php?id=<?php echo $product['product_id']; ?>" class="btn-view">View Details</a>
                                <button class="btn-cart" onclick="addToCart(<?php echo $product['product_id']; ?>)">
                                    <i class="fas fa-shopping-cart"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <div style="text-align: center; margin-top: 30px;">
                    <button class="btn btn-secondary" onclick="clearWishlist()">
                        <i class="fas fa-trash"></i> Clear Wishlist
                    </button>
                    <a href="shop.php" class="btn" style="margin-left: 15px;">
                        <i class="fas fa-shopping-bag"></i> Continue Shopping
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div>
                    <h3>Nifty Thrift</h3>
                    <p>Sustainable fashion for everyone.</p>
                </div>
                
                <div>
                    <h3>Quick Links</h3>
                    <a href="shop.php">Shop All</a>
                    <a href="shop.php?filter=new">New Arrivals</a>
                    <a href="#about">About Us</a>
                </div>
                
                <div>
                    <h3>Customer Service</h3>
                    <a href="#faq">FAQs</a>
                    <a href="#shipping">Shipping Info</a>
                    <a href="#returns">Returns</a>
                </div>
                
                <div>
                    <h3>Connect</h3>
                    <a href="#"><i class="fab fa-facebook"></i> Facebook</a>
                    <a href="#"><i class="fab fa-instagram"></i> Instagram</a>
                    <a href="#"><i class="fab fa-twitter"></i> Twitter</a>
                </div>
            </div>
            
            <div class="copyright">
                &copy; 2024 Nifty Thrift. All rights reserved.
            </div>
        </div>
    </footer>
    
    <script>
    function removeFromWishlist(itemId) {
        if (confirm('Remove from wishlist?')) {
            fetch('ajax/remove_from_wishlist.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    wishlist_id: itemId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            });
        }
    }
    
    function clearWishlist() {
        if (confirm('Clear all items from wishlist?')) {
            fetch('ajax/clear_wishlist.php', {
                method: 'POST'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            });
        }
    }
    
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
            } else {
                alert('Error: ' + data.message);
            }
        });
    }
    </script>
</body>
</html>
<?php
// cart.php - COMPLETE STANDALONE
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

// Get cart items
$cart_items = [];
$total_price = 0;

$sql = "SELECT c.*, p.name, p.price, p.image, p.stock 
        FROM cart c 
        JOIN products p ON c.product_id = p.id 
        WHERE c.user_id = " . $user['id'];
        
$result = $conn->query($sql);

if ($result) {
    while($row = $result->fetch_assoc()) {
        $row['subtotal'] = $row['price'] * $row['quantity'];
        $total_price += $row['subtotal'];
        $cart_items[] = $row;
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
    <title>Shopping Cart - Nifty Thrift</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* COMPLETE CSS FOR CART PAGE */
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
        
        /* Top Bar */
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
        
        /* Header */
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
        
        /* Navigation */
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
        
        /* Main Content */
        .cart-container {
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
        
        /* Cart Table */
        .cart-table {
            width: 100%;
            background: var(--white);
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            margin-bottom: 30px;
            border-collapse: collapse;
        }
        
        .cart-table th,
        .cart-table td {
            padding: 20px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        .cart-table th {
            background: #f8f9fa;
            font-weight: 600;
            color: var(--dark);
        }
        
        .product-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .product-image {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            overflow: hidden;
            flex-shrink: 0;
        }
        
        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .quantity-input {
            width: 70px;
            padding: 8px;
            border: 2px solid #ddd;
            border-radius: 5px;
            text-align: center;
        }
        
        .remove-btn {
            background: var(--danger);
            color: var(--white);
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9rem;
        }
        
        /* Cart Summary */
        .cart-summary {
            background: var(--white);
            padding: 25px;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            max-width: 400px;
            margin-left: auto;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .total-row {
            border-bottom: none;
            padding-top: 15px;
            border-top: 2px solid #eee;
            font-size: 1.2rem;
            font-weight: 700;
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
        
        .btn-primary {
            background: var(--primary);
        }
        
        .btn-secondary {
            background: #6c757d;
        }
        
        .btn-block {
            display: block;
            width: 100%;
            text-align: center;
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
        
        /* Footer */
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
        
        /* Cart Actions */
        .cart-actions {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
        }
        
        @media (max-width: 768px) {
            .cart-table {
                display: block;
                overflow-x: auto;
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
    
    <!-- Cart Content -->
    <div class="cart-container">
        <div class="container">
            <div class="page-title">
                <h1>Shopping Cart</h1>
                <p>Review your items</p>
            </div>
            
            <?php if (empty($cart_items)): ?>
                <div class="empty-state">
                    <i class="fas fa-shopping-cart"></i>
                    <h3>Your cart is empty</h3>
                    <p>Add some items to get started!</p>
                    <a href="shop.php" class="btn btn-primary">Continue Shopping</a>
                </div>
            <?php else: ?>
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($cart_items as $item): ?>
                        <tr>
                            <td>
                                <div class="product-info">
                                    <div class="product-image">
                                        <img src="<?php echo getImage($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                    </div>
                                    <div>
                                        <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                                        <?php if($item['size']): ?>
                                        <p>Size: <?php echo $item['size']; ?></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td><?php echo formatPrice($item['price']); ?></td>
                            <td>
                                <input type="number" value="<?php echo $item['quantity']; ?>" 
                                       min="1" max="<?php echo $item['stock']; ?>"
                                       class="quantity-input" id="qty-<?php echo $item['id']; ?>">
                            </td>
                            <td><?php echo formatPrice($item['subtotal']); ?></td>
                            <td>
                                <button class="remove-btn" onclick="removeFromCart(<?php echo $item['id']; ?>)">
                                    <i class="fas fa-trash"></i> Remove
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
                <div class="cart-actions">
                    <button class="btn btn-secondary" onclick="updateCart()">
                        <i class="fas fa-sync-alt"></i> Update Cart
                    </button>
                    <button class="btn btn-secondary" onclick="clearCart()">
                        <i class="fas fa-trash"></i> Clear Cart
                    </button>
                    <a href="shop.php" class="btn">
                        <i class="fas fa-arrow-left"></i> Continue Shopping
                    </a>
                </div>
                
                <div class="cart-summary">
                    <h3>Order Summary</h3>
                    <div class="summary-row">
                        <span>Subtotal:</span>
                        <span><?php echo formatPrice($total_price); ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping:</span>
                        <span>$5.00</span>
                    </div>
                    <div class="summary-row">
                        <span>Tax:</span>
                        <span><?php echo formatPrice($total_price * 0.08); ?></span>
                    </div>
                    <div class="summary-row total-row">
                        <span>Total:</span>
                        <span><?php echo formatPrice($total_price + 5 + ($total_price * 0.08)); ?></span>
                    </div>
                    <a href="checkout.php" class="btn btn-primary btn-block">
                        <i class="fas fa-lock"></i> Proceed to Checkout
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
    function updateCart() {
        alert('Cart updated! (In a real app, this would save to database)');
    }
    
    function removeFromCart(itemId) {
        if (confirm('Remove this item from cart?')) {
            fetch('ajax/remove_from_cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    cart_id: itemId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            });
        }
    }
    
    function clearCart() {
        if (confirm('Clear all items from cart?')) {
            fetch('ajax/clear_cart.php', {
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
    </script>
</body>
</html>
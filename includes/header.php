<?php
// includes/header.php
if (!isset($title)) {
    $title = 'Nifty Thrift - Sustainable Clothing';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo ASSETS_URL; ?>styles.css">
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
            --warning: #ed8936;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light);
            color: var(--dark);
            line-height: 1.6;
        }
        
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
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
        
        /* Main Header */
        .main-header {
            background: white;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
        }
        
        .logo {
            display: flex;
            align-items: center;
            text-decoration: none;
        }
        
        .logo-icon {
            color: var(--primary);
            font-size: 2.5rem;
            margin-right: 10px;
        }
        
        .logo-text {
            font-family: 'Montserrat', sans-serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--dark);
        }
        
        .logo-text span {
            color: var(--primary);
        }
        
        /* Navigation */
        .nav-container {
            display: flex;
            align-items: center;
            gap: 30px;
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
            outline: none;
        }
        
        .search-bar button {
            background: var(--primary);
            color: white;
            border: none;
            padding: 0 20px;
            border-radius: 0 4px 4px 0;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .search-bar button:hover {
            background: var(--primary-dark);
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
            transition: color 0.3s;
        }
        
        .action-link:hover {
            color: var(--primary);
        }
        
        .action-link i {
            font-size: 1.2rem;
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
        
        /* Main Navigation */
        .main-nav {
            border-top: 1px solid #eee;
            padding: 10px 0;
        }
        
        .nav-links {
            display: flex;
            list-style: none;
            gap: 30px;
        }
        
        .nav-links a {
            text-decoration: none;
            color: var(--dark);
            font-weight: 600;
            font-size: 1rem;
            padding: 5px 0;
            position: relative;
            transition: color 0.3s;
        }
        
        .nav-links a:hover {
            color: var(--primary);
        }
        
        .nav-links a:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: width 0.3s;
        }
        
        .nav-links a:hover:after {
            width: 100%;
        }
        
        /* Mobile Menu Toggle */
        .menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--dark);
            cursor: pointer;
        }
        
        @media (max-width: 992px) {
            .search-bar {
                width: 300px;
            }
            
            .nav-container {
                gap: 20px;
            }
        }
        
        @media (max-width: 768px) {
            .menu-toggle {
                display: block;
            }
            
            .nav-links {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background: white;
                flex-direction: column;
                padding: 20px;
                box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            }
            
            .nav-links.active {
                display: flex;
            }
            
            .search-bar {
                width: 100%;
                margin: 10px 0;
            }
            
            .header-content {
                flex-wrap: wrap;
            }
            
            .nav-container {
                order: 3;
                width: 100%;
                justify-content: space-between;
            }
        }
    </style>
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container">
            <div class="contact-info">
                <i class="fas fa-phone"></i> (123) 456-7890 | 
                <i class="fas fa-envelope"></i> hello@niftythrift.com
            </div>
            <div class="top-links">
                <a href="#"><i class="fas fa-question-circle"></i> Help</a>
<a href="admin/login.php"><i class="fas fa-lock"></i> Admin Login</a>            </div>
        </div>
    </div>
    
    <!-- Main Header -->
    <header class="main-header">
        <div class="container">
            <div class="header-content">
                <a href="index.php" class="logo">
                    <i class="fas fa-recycle logo-icon"></i>
                    <div class="logo-text">Nifty<span>Thrift</span></div>
                </a>
                
                <button class="menu-toggle" id="menuToggle">
                    <i class="fas fa-bars"></i>
                </button>
                
                <div class="top-links">
    <a href="#"><i class="fas fa-question-circle"></i> Help</a>
    <a href="admin/login.php"><i class="fas fa-lock"></i> Admin</a>
</div>
                <div class="nav-container">
                    <div class="search-bar">
                        <form action="search.php" method="GET">
                            <input type="text" name="q" placeholder="Search for clothes..." value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
                            <button type="submit"><i class="fas fa-search"></i></button>
                        </form>
                    </div>
                    
                    <div class="user-actions">
                        <?php if(isset($_SESSION['user_id'])): ?>
                            <a href="account.php" class="action-link">
                                <i class="fas fa-user"></i> Account
                            </a>
                            <a href="logout.php" class="action-link">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        <?php else: ?>
                            <a href="login.php" class="action-link">
                                <i class="fas fa-user"></i> Login
                            </a>
                            <a href="register.php" class="action-link">
                                <i class="fas fa-user-plus"></i> Register
                            </a>
                        <?php endif; ?>
                        
                        <a href="cart.php" class="action-link">
                            <i class="fas fa-shopping-cart"></i> Cart
                            <span class="cart-count">0</span>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Main Navigation -->
            <nav class="main-nav">
                <ul class="nav-links" id="navLinks">
                    <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
                    <li><a href="shop.php"><i class="fas fa-tshirt"></i> All Clothing</a></li>
                    <li><a href="shop.php?category=men"><i class="fas fa-male"></i> Men</a></li>
                    <li><a href="shop.php?category=women"><i class="fas fa-female"></i> Women</a></li>
                    <li><a href="shop.php?filter=new"><i class="fas fa-star"></i> New Arrivals</a></li>
                    <li><a href="shop.php?filter=featured"><i class="fas fa-crown"></i> Featured</a></li>
                    <li><a href="shop.php?filter=sale"><i class="fas fa-tag"></i> On Sale</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <script>
        // Mobile menu toggle
        document.getElementById('menuToggle').addEventListener('click', function() {
            document.getElementById('navLinks').classList.toggle('active');
        });
        
        // Update cart count from localStorage
        function updateCartCount() {
            const cart = JSON.parse(localStorage.getItem('cart')) || [];
            const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
            document.querySelector('.cart-count').textContent = totalItems;
        }
        
        // Update cart count on page load
        document.addEventListener('DOMContentLoaded', updateCartCount);
    </script>
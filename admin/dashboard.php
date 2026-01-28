<?php
// admin/dashboard.php
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Check if user is admin
if (!isAdmin()) {
    // Alternative check for backward compatibility
    if (!(isset($_SESSION['admin']) && $_SESSION['admin'] === true)) {
        header('Location: login.php');
        exit;
    }
}

// Now $conn should be available from config.php
$user_id = $_SESSION['user_id'] ?? 1; // Fallback to 1 if not set

// Get statistics
$total_products = 0;
$total_orders = 0;
$total_revenue = 0;
$total_sellers = 0;

// Check if tables exist and get counts
$products_result = $conn->query("SELECT COUNT(*) as count FROM products");
if ($products_result) {
    $total_products = $products_result->fetch_assoc()['count'];
}

// Add similar checks for other tables
$orders_result = $conn->query("SELECT COUNT(*) as count FROM orders");
if ($orders_result) {
    $total_orders = $orders_result->fetch_assoc()['count'];
}

$revenue_result = $conn->query("SELECT SUM(total_amount) as total FROM orders WHERE status = 'completed'");
if ($revenue_result) {
    $total_revenue = $revenue_result->fetch_assoc()['total'] ?? 0;
}

$sellers_result = $conn->query("SELECT COUNT(DISTINCT seller_id) as count FROM products");
if ($sellers_result) {
    $total_sellers = $sellers_result->fetch_assoc()['count'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Nifty Thrift</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #3a7d7c;
            --dark: #1a202c;
            --light: #f8f5f2;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: var(--light);
        }
        
        .admin-container {
            display: flex;
            min-height: 100vh;
        }
        
        .sidebar {
            width: 250px;
            background: var(--dark);
            color: white;
            padding: 20px;
        }
        
        .sidebar h2 {
            color: var(--primary);
            margin-bottom: 30px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--primary);
        }
        
        .sidebar ul {
            list-style: none;
        }
        
        .sidebar li {
            margin-bottom: 10px;
        }
        
        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 10px;
            border-radius: 5px;
            transition: background 0.3s;
        }
        
        .sidebar a:hover,
        .sidebar a.active {
            background: var(--primary);
        }
        
        .main-content {
            flex: 1;
            padding: 30px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .stat-card i {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 15px;
        }
        
        .stat-card h3 {
            font-size: 2rem;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <h2>Admin Panel</h2>
            <ul>
                <li><a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="add_item.php"><i class="fas fa-plus-circle"></i> Add Item</a></li>
                <li><a href="manage_item.php"><i class="fas fa-edit"></i> Manage Items</a></li>
                <li><a href="../index.php"><i class="fas fa-store"></i> View Store</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <h1>Admin Dashboard</h1>
            <p>Welcome, <?php echo $_SESSION['admin_username'] ?? 'Admin'; ?></p>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <i class="fas fa-tshirt"></i>
                    <h3><?php echo $total_products; ?></h3>
                    <p>Total Products</p>
                </div>
                
                <div class="stat-card">
                    <i class="fas fa-shopping-cart"></i>
                    <h3><?php echo $total_orders; ?></h3>
                    <p>Total Orders</p>
                </div>
                
                <div class="stat-card">
                    <i class="fas fa-dollar-sign"></i>
                    <h3>$<?php echo number_format($total_revenue, 2); ?></h3>
                    <p>Total Revenue</p>
                </div>
                
                <div class="stat-card">
                    <i class="fas fa-users"></i>
                    <h3><?php echo $total_sellers; ?></h3>
                    <p>Total Sellers</p>
                </div>
            </div>
            
            <div style="margin-top: 30px;">
                <h3>Quick Actions</h3>
                <div style="display: flex; gap: 15px; margin-top: 20px;">
                    <a href="add_item.php" style="background: var(--primary); color: white; padding: 15px 25px; border-radius: 5px; text-decoration: none;">
                        <i class="fas fa-plus"></i> Add New Product
                    </a>
                    <a href="manage_item.php" style="background: #6c757d; color: white; padding: 15px 25px; border-radius: 5px; text-decoration: none;">
                        <i class="fas fa-edit"></i> Manage Products
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
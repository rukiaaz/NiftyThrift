<?php
// admin/manage_item.php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header('Location: login.php');
    exit;
}

require_once '../includes/config.php';

// Handle delete action
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // First, get the image filename to delete it from server
    $result = $conn->query("SELECT image FROM products WHERE id = $id");
    if ($result && $row = $result->fetch_assoc()) {
        $image_path = '../assets/uploads/products/' . $row['image'];
        if (file_exists($image_path)) {
            unlink($image_path); // Delete the image file
        }
    }
    
    // Then delete from database
    $conn->query("DELETE FROM products WHERE id = $id");
    
    // Redirect with success message
    header('Location: manage_item.php?msg=deleted');
    exit;
}

// Get all products
$products = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Items - Nifty Thrift</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
        }
        
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }
        
        .sidebar {
            width: 250px;
            background: #2d3748;
            color: white;
            padding: 20px;
        }
        
        .sidebar h2 {
            color: #3a7d7c;
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 2px solid #3a7d7c;
        }
        
        .nav-links {
            list-style: none;
        }
        
        .nav-links li {
            margin-bottom: 10px;
        }
        
        .nav-links a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 15px;
            color: #ddd;
            text-decoration: none;
            border-radius: 5px;
            transition: all 0.3s;
        }
        
        .nav-links a:hover,
        .nav-links a.active {
            background: rgba(58, 125, 124, 0.8);
            color: white;
        }
        
        .main-content {
            flex: 1;
            padding: 20px;
        }
        
        .header {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .alert {
            padding: 12px 20px;
            border-radius: 5px;
            margin-bottom: 20px;
            display: none;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            display: block;
        }
        
        .table-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        th {
            background: #f8f9fa;
            font-weight: 600;
        }
        
        .product-img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 5px;
        }
        
        .btn {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            margin-right: 5px;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-edit {
            background: #3a7d7c;
            color: white;
        }
        
        .btn-delete {
            background: #f56565;
            color: white;
        }
        
        .btn-view {
            background: #4299e1;
            color: white;
        }
        
        .status {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
            margin-right: 5px;
        }
        
        .status-new {
            background: #48bb78;
            color: white;
        }
        
        .status-featured {
            background: #8a4fff;
            color: white;
        }
        
        .no-products {
            text-align: center;
            padding: 40px;
            color: #666;
        }
        
        .no-products i {
            font-size: 48px;
            margin-bottom: 15px;
            color: #ccc;
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <div class="sidebar">
            <h2>Admin Panel</h2>
            
            <ul class="nav-links">
                <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="add_item.php"><i class="fas fa-plus-circle"></i> Add Item</a></li>
                <li><a href="manage_item.php" class="active"><i class="fas fa-tshirt"></i> Manage Items</a></li>
                <li><a href="../index.php"><i class="fas fa-store"></i> View Store</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>
        
        <div class="main-content">
            <div class="header">
                <h1>Manage Products</h1>
                <p>Edit or delete clothing items</p>
            </div>
            
            <?php if (isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
            <div class="alert alert-success" id="successMessage">
                <i class="fas fa-check-circle"></i> Product deleted successfully!
            </div>
            <?php endif; ?>
            
            <div class="table-container">
                <?php if ($products && $products->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($product = $products->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <?php 
                                $image_path = '../assets/uploads/products/' . $product['image'];
                                $image_url = file_exists($image_path) ? 
                                    '../assets/uploads/products/' . $product['image'] : 
                                    'https://images.unsplash.com/photo-1523381210434-271e8be1f52b?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80';
                                ?>
                                <img src="<?php echo $image_url; ?>" 
                                     alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                     class="product-img">
                            </td>
                            <td>
                                <strong><?php echo htmlspecialchars($product['name']); ?></strong><br>
                                <small><?php echo $product['size']; ?> • <?php echo $product['color']; ?></small>
                            </td>
                            <td><?php echo htmlspecialchars($product['category']); ?></td>
                            <td>$<?php echo number_format($product['price'], 2); ?></td>
                            <td><?php echo $product['stock']; ?></td>
                            <td>
                                <?php if($product['is_new']): ?>
                                <span class="status status-new">New</span>
                                <?php endif; ?>
                                <?php if($product['is_featured']): ?>
                                <span class="status status-featured">Featured</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="../index.php?page=product&id=<?php echo $product['id']; ?>" 
                                   class="btn btn-view" 
                                   target="_blank">
                                    <i class="fas fa-eye"></i> View
                                </a>
                                <a href="add_item.php?edit=<?php echo $product['id']; ?>" class="btn btn-edit">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="?delete=<?php echo $product['id']; ?>" 
                                   class="btn btn-delete"
                                   onclick="return confirm('Are you sure you want to delete this item? This action cannot be undone.')">
                                    <i class="fas fa-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <div class="no-products">
                    <i class="fas fa-tshirt"></i>
                    <h3>No Products Found</h3>
                    <p>Start by adding your first product.</p>
                    <a href="add_item.php" class="btn btn-edit" style="margin-top: 15px;">
                        <i class="fas fa-plus"></i> Add First Product
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script>
        // Auto-hide success message after 3 seconds
        setTimeout(function() {
            var successMessage = document.getElementById('successMessage');
            if (successMessage) {
                successMessage.style.display = 'none';
            }
        }, 3000);
        
        // Confirm delete with better message
        document.addEventListener('DOMContentLoaded', function() {
            var deleteLinks = document.querySelectorAll('.btn-delete');
            deleteLinks.forEach(function(link) {
                link.addEventListener('click', function(e) {
                    if (!confirm('Are you sure you want to delete this product?\n\nThis action will permanently remove the product and its image.\nThis cannot be undone!')) {
                        e.preventDefault();
                    }
                });
            });
        });
    </script>
</body>
</html>
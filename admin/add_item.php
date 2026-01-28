<?php
// admin/add_item.php - SIMPLIFIED
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Check if user is admin
if (!isAdmin()) {
    header('Location: login.php');
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $description = $conn->real_escape_string($_POST['description']);
    $price = floatval($_POST['price']);
    $old_price = floatval($_POST['old_price']);
    $category = $conn->real_escape_string($_POST['category']);
    $stock = intval($_POST['stock']);
    $brand = $conn->real_escape_string($_POST['brand']);
    $size = $conn->real_escape_string($_POST['size']);
    $color = $conn->real_escape_string($_POST['color']);
    $condition = $conn->real_escape_string($_POST['condition']);
    $gender = $conn->real_escape_string($_POST['gender']);
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $is_new = isset($_POST['is_new']) ? 1 : 0;
    
    // Handle image upload
    $image_name = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image_name = time() . '_' . basename($_FILES['image']['name']);
        $upload_path = $_SERVER['DOCUMENT_ROOT'] . '/NiftyThrift/assets/uploads/' . $image_name;
        move_uploaded_file($_FILES['image']['tmp_name'], $upload_path);
    }
    
    $sql = "INSERT INTO products (name, description, price, old_price, category, stock, brand, size, color, condition, gender, image, is_featured, is_new) 
            VALUES ('$name', '$description', $price, $old_price, '$category', $stock, '$brand', '$size', '$color', '$condition', '$gender', '$image_name', $is_featured, $is_new)";
    
    if ($conn->query($sql)) {
        $success = "Product added successfully!";
    } else {
        $error = "Error adding product: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Item - Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Same styles as dashboard.php sidebar */
        /* Add form styles */
        .form-container {
            max-width: 800px;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-family: 'Poppins', sans-serif;
        }
        
        .form-row {
            display: flex;
            gap: 20px;
        }
        
        .form-row .form-group {
            flex: 1;
        }
        
        .btn-submit {
            background: #3a7d7c;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
        }
        
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Include sidebar from dashboard -->
        <?php include 'dashboard.php'; ?>
        
        <div class="main-content">
            <h1>Add New Product</h1>
            
            <?php if (isset($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="form-container">
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Product Name *</label>
                        <input type="text" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" rows="4"></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Price *</label>
                            <input type="number" name="price" step="0.01" required>
                        </div>
                        <div class="form-group">
                            <label>Old Price (for sale)</label>
                            <input type="number" name="old_price" step="0.01">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Category *</label>
                            <input type="text" name="category" required>
                        </div>
                        <div class="form-group">
                            <label>Stock *</label>
                            <input type="number" name="stock" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Brand</label>
                            <input type="text" name="brand">
                        </div>
                        <div class="form-group">
                            <label>Size</label>
                            <select name="size">
                                <option value="">Select Size</option>
                                <option value="XS">XS</option>
                                <option value="S">S</option>
                                <option value="M">M</option>
                                <option value="L">L</option>
                                <option value="XL">XL</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Color</label>
                            <input type="text" name="color" placeholder="e.g., Black, Blue, Red">
                        </div>
                        <div class="form-group">
                            <label>Condition</label>
                            <select name="condition">
                                <option value="new">New</option>
                                <option value="like_new">Like New</option>
                                <option value="good" selected>Good</option>
                                <option value="fair">Fair</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Gender</label>
                            <select name="gender">
                                <option value="Men">Men</option>
                                <option value="Women">Women</option>
                                <option value="Unisex" selected>Unisex</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Product Image</label>
                            <input type="file" name="image" accept="image/*">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group" style="display: flex; align-items: center; gap: 10px;">
                            <input type="checkbox" name="is_featured" id="is_featured">
                            <label for="is_featured" style="margin-bottom: 0;">Featured Product</label>
                        </div>
                        <div class="form-group" style="display: flex; align-items: center; gap: 10px;">
                            <input type="checkbox" name="is_new" id="is_new" checked>
                            <label for="is_new" style="margin-bottom: 0;">New Arrival</label>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn-submit">Add Product</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
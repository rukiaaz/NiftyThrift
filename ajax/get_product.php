<?php
// ajax/get_product.php
require_once '../includes/config.php';

if (!isset($_GET['id'])) {
    echo json_encode(['error' => 'No product ID provided']);
    exit;
}

$id = intval($_GET['id']);
$sql = "SELECT *, category as category_name, 'Nifty Thrift' as shop_name FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $product = $result->fetch_assoc();
    
    // Get seller info
    if (isset($product['seller_id'])) {
        $seller_sql = "SELECT shop_name FROM sellers WHERE id = ?";
        $seller_stmt = $conn->prepare($seller_sql);
        $seller_stmt->bind_param('i', $product['seller_id']);
        $seller_stmt->execute();
        $seller_result = $seller_stmt->get_result();
        
        if ($seller_result && $seller_result->num_rows > 0) {
            $seller = $seller_result->fetch_assoc();
            $product['shop_name'] = $seller['shop_name'];
        }
    }
    
    // Get image URL
    require_once '../includes/functions.php';
    $product['image'] = getProductImage($product['image']);
    
    echo json_encode($product);
} else {
    echo json_encode(['error' => 'Product not found']);
}
?>
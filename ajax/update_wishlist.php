<?php
require_once '../includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$action = $_POST['action'] ?? '';

if ($action == 'remove') {
    $product_id = intval($_POST['product_id'] ?? 0);
    $conn->query("DELETE FROM wishlist WHERE user_id = $user_id AND product_id = $product_id");
} elseif ($action == 'clear') {
    $conn->query("DELETE FROM wishlist WHERE user_id = $user_id");
}

header('Location: ../wishlist.php');
exit;
?>
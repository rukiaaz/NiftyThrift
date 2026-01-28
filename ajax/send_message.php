<?php
// ajax/send_message.php
require_once '../includes/config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit;
}

$sender_id = $_SESSION['user_id'];
$receiver_id = intval($_POST['seller_id'] ?? 0);
$product_id = intval($_POST['product_id'] ?? 0);
$message = trim($conn->real_escape_string($_POST['message'] ?? ''));

if (empty($message)) {
    echo json_encode(['success' => false, 'message' => 'Message cannot be empty']);
    exit;
}

// Check if receiver exists
$sql = "SELECT id FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $receiver_id);
$stmt->execute();
$result = $stmt->get_result();

if (!$result || $result->num_rows == 0) {
    echo json_encode(['success' => false, 'message' => 'Seller not found']);
    exit;
}

// Insert message
$sql = "INSERT INTO messages (sender_id, receiver_id, product_id, message) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param('iiis', $sender_id, $receiver_id, $product_id, $message);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Message sent successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error sending message: ' . $conn->error]);
}
?>
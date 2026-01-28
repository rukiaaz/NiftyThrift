<?php
// includes/functions.php - COMPLETE VERSION WITH ALL REQUIRED FUNCTIONS

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get database connection safely
function getDB() {
    global $conn;
    if (!$conn || !$conn->ping()) {
        // Try to reconnect
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($conn->connect_error) {
            return null;
        }
    }
    return $conn;
}

// Check if user is admin - COMPATIBLE WITH YOUR LOGIN SYSTEM
function isAdmin() {
    // Check if session is started
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    // Check multiple possible admin session variables for compatibility
    $is_admin = false;
    
    // Check your current login system
    if (isset($_SESSION['admin']) && $_SESSION['admin'] === true) {
        $is_admin = true;
    }
    
    // Check your other admin session variable
    if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
        $is_admin = true;
    }
    
    // Check for user_role system (for future compatibility)
    if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin') {
        $is_admin = true;
    }
    
    return $is_admin;
}

function getUserData() {
    if (!isset($_SESSION['user_id'])) {
        return null;
    }
    
    $conn = getDB();
    if (!$conn) {
        return null;
    }
    
    $user_id = $_SESSION['user_id'];
    
    // Check if users table exists
    $table_check = $conn->query("SHOW TABLES LIKE 'users'");
    if (!$table_check || $table_check->num_rows == 0) {
        return null;
    }
    
    $sql = "SELECT * FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    
    return null;
}

function getCartCount() {
    if (!isset($_SESSION['user_id'])) {
        return 0;
    }
    
    $conn = getDB();
    if (!$conn) {
        return 0;
    }
    
    $user_id = $_SESSION['user_id'];
    
    // Check if cart table exists
    $table_check = $conn->query("SHOW TABLES LIKE 'cart'");
    if (!$table_check || $table_check->num_rows == 0) {
        return 0;
    }
    
    $sql = "SELECT SUM(quantity) as total FROM cart WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result) {
        $row = $result->fetch_assoc();
        return $row['total'] ?? 0;
    }
    
    return 0;
}

// NEW FUNCTION: Get unread message count
function getUnreadMessageCount($user_id) {
    $conn = getDB();
    if (!$conn) {
        return 0;
    }
    
    // Check if messages table exists
    $table_check = $conn->query("SHOW TABLES LIKE 'messages'");
    if (!$table_check || $table_check->num_rows == 0) {
        return 0;
    }
    
    $sql = "SELECT COUNT(*) as count FROM messages WHERE receiver_id = ? AND is_read = 0";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result) {
        $row = $result->fetch_assoc();
        return $row['count'] ?? 0;
    }
    
    return 0;
}

function formatPrice($price) {
    return '$' . number_format($price, 2);
}

function getProductImage($image_name) {
    if (!empty($image_name)) {
        $base_path = '/NiftyThrift/';
        
        // Try different possible paths
        $possible_paths = [
            'assets/uploads/products/' . $image_name,
            'assets/uploads/' . $image_name,
            'uploads/' . $image_name
        ];
        
        foreach ($possible_paths as $path) {
            $full_path = $_SERVER['DOCUMENT_ROOT'] . $base_path . $path;
            if (file_exists($full_path)) {
                return $path;
            }
        }
    }
    return 'https://images.unsplash.com/photo-1523381210434-271e8be1f52b?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80';
}
?>
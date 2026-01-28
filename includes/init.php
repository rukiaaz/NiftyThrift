<?php
// includes/init.php - Master initialization file

// 1. Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Load configuration (database, constants)
require_once __DIR__ . '/config.php';

// 3. Now that we have database connection, load functions
require_once __DIR__ . '/functions.php';

// 4. Initialize global variables safely
global $user, $cart_count;

// 5. Get user data only if session exists
$user = null;
if (isset($_SESSION['user_id'])) {
    $user = getUserData();
}

// 6. Get cart count
$cart_count = getCartCount();

// 7. Set default page title
$page_title = $page_title ?? 'Nifty Thrift';
?>
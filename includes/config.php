<?php
// includes/config.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'thrift_shop');

// Site configuration
define('SITE_NAME', 'Nifty Thrift');
define('SITE_URL', 'http://localhost/NiftyThrift/');
define('ASSETS_URL', SITE_URL . 'assets/');

// Set timezone
date_default_timezone_set('America/New_York');

// Error reporting for development
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Global variable for database connection
global $conn;

// Create connection if not exists
if (!isset($conn)) {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Check connection
    if ($conn->connect_error) {
        die("Database connection failed: " . $conn->connect_error);
    }
}

// Simple function to get connection
function getConnection() {
    global $conn;
    return $conn;
}
?>
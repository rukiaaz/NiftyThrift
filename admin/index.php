<?php
// admin/index.php
session_start();

// If admin is logged in, redirect to dashboard
if (isset($_SESSION['admin']) && $_SESSION['admin'] === true) {
    header('Location: dashboard.php');
    exit;
}

// If not logged in, redirect to login
header('Location: login.php');
exit;
?>
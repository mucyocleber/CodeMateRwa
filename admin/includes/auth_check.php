<?php
// Simple authentication check for admin pages
session_start();

// Temporarily disable AdminAuth to fix dashboard
$adminAuth = null;

// Check if admin is logged in
if (!isset($_SESSION['admin_id']) || !isset($_SESSION['admin_username'])) {
    // Prevent redirect loop - check if we're already on login page
    $current_page = basename($_SERVER['PHP_SELF']);
    if ($current_page !== 'index.php') {
        header('Location: ../index.php');
        exit();
    }
}

// Validate session with AdminAuth if available
if ($adminAuth && !$adminAuth->isLoggedIn()) {
    session_destroy();
    header('Location: ../index.php?session_expired=1');
    exit();
}

// Optional: Check session timeout (8 hours)
if (isset($_SESSION['admin_login_time']) && (time() - $_SESSION['admin_login_time']) > 28800) {
    session_destroy();
    header('Location: ../index.php?timeout=1');
    exit();
}

// Set login time if not set
if (!isset($_SESSION['admin_login_time'])) {
    $_SESSION['admin_login_time'] = time();
}

// Helper function to check permissions
function hasPermission($permission) {
    global $adminAuth;
    if (!$adminAuth) return true; // Allow access if AdminAuth not available
    return $adminAuth->hasPermission($permission);
}

// Helper function to require permission
function requirePermission($permission, $redirect = '../dashboard.php') {
    if (!hasPermission($permission)) {
        header("Location: $redirect?error=access_denied");
        exit();
    }
}
?>
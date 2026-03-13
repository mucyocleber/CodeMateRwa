<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "Starting debug...<br>";

try {
    require_once 'includes/auth_check.php';
    echo "Auth check OK<br>";
} catch (Exception $e) {
    echo "Auth error: " . $e->getMessage() . "<br>";
}

try {
    require_once '../config/database.php';
    echo "Database include OK<br>";
} catch (Exception $e) {
    echo "Database include error: " . $e->getMessage() . "<br>";
}

try {
    $db = new Database();
    echo "Database connection OK<br>";
} catch (Exception $e) {
    echo "Database connection error: " . $e->getMessage() . "<br>";
}

try {
    $db->query('SELECT COUNT(*) as total FROM admin_users');
    $result = $db->single();
    echo "Query test OK: " . $result['total'] . " admin users<br>";
} catch (Exception $e) {
    echo "Query error: " . $e->getMessage() . "<br>";
}

echo "Debug complete";
?>
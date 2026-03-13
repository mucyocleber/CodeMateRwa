<?php
// Simple setup script to create database and admin user
$host = 'localhost';
$user = 'root';
$pass = '';

try {
    // Connect to MySQL without database
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database if not exists
    $pdo->exec("CREATE DATABASE IF NOT EXISTS codematerwa");
    echo "Database 'codematerwa' created or already exists.<br>";
    
    // Use the database
    $pdo->exec("USE codematerwa");
    
    // Execute admin setup SQL
    $adminSetupSQL = file_get_contents('config/admin_setup.sql');
    $pdo->exec($adminSetupSQL);
    echo "Admin tables and permissions created.<br>";
    
    // Check if super admin exists
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM admin_users WHERE role = 'super_admin'");
    $stmt->execute();
    $adminCount = $stmt->fetchColumn();
    
    if ($adminCount == 0) {
        echo "<h3>Super Admin created from SQL file!</h3>";
    } else {
        echo "<h3>Admin system ready!</h3>";
    }
    
    echo "Username: <strong>superadmin</strong><br>";
    echo "Email: <strong>admin@codematerwa.com</strong><br>";
    echo "Password: <strong>SecureAdmin123!</strong><br>";
    echo "<br><a href='admin/'>Go to Admin Login</a>";
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
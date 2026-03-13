<?php
require_once '../config/database.php';

$db = new Database();

// Check all users
$db->query('SELECT id, username, email, role, status FROM users');
$users = $db->resultset();

echo "<h3>All Users:</h3>";
foreach ($users as $user) {
    echo "ID: {$user['id']}, Username: {$user['username']}, Email: {$user['email']}, Role: {$user['role']}, Status: {$user['status']}<br>";
}

// Check if admin user exists
$db->query('SELECT * FROM users WHERE role = "admin"');
$admins = $db->resultset();

echo "<h3>Admin Users:</h3>";
if (empty($admins)) {
    echo "No admin users found!<br>";
    
    // Create default admin user
    $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
    $db->query('INSERT INTO users (username, email, password, full_name, role, status, created_at) VALUES (:username, :email, :password, :full_name, :role, :status, NOW())');
    $db->bind(':username', 'admin');
    $db->bind(':email', 'admin@codematerwa.com');
    $db->bind(':password', $admin_password);
    $db->bind(':full_name', 'Administrator');
    $db->bind(':role', 'admin');
    $db->bind(':status', 'active');
    
    if ($db->execute()) {
        echo "Default admin user created!<br>";
        echo "Username: admin<br>";
        echo "Email: admin@codematerwa.com<br>";
        echo "Password: admin123<br>";
    } else {
        echo "Failed to create admin user<br>";
    }
} else {
    foreach ($admins as $admin) {
        echo "Admin found - Username: {$admin['username']}, Email: {$admin['email']}, Status: {$admin['status']}<br>";
    }
}
?>
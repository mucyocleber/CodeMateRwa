<?php
require_once '../config/database.php';

$db = new Database();

// Check if table exists
$db->query("SHOW TABLES LIKE 'admin_users'");
$tableExists = $db->single();

if (!$tableExists) {
    echo "admin_users table does not exist<br>";
} else {
    echo "admin_users table exists<br>";
    
    // Check data
    $db->query("SELECT username, email, status FROM admin_users");
    $users = $db->resultSet();
    
    if (empty($users)) {
        echo "No admin users found<br>";
        
        // Create admin user
        $password = password_hash('admin123', PASSWORD_DEFAULT);
        $db->query("INSERT INTO admin_users (username, email, password, full_name, role, status) VALUES ('admin', 'admin@test.com', :password, 'Admin User', 'super_admin', 'active')");
        $db->bind(':password', $password);
        $db->execute();
        echo "Created admin user: admin / admin123<br>";
    } else {
        echo "Found admin users:<br>";
        foreach ($users as $user) {
            echo "- {$user['username']} ({$user['email']}) - {$user['status']}<br>";
        }
    }
}
?>
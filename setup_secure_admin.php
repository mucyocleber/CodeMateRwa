<?php
/**
 * Secure Admin Setup Script
 * Run this once to set up the admin system
 */

require_once 'config/database.php';

try {
    $db = new Database();
    
    echo "<h2>CodeMateRwa Secure Admin Setup</h2>";
    
    // Check if admin tables exist
    $db->query("SHOW TABLES LIKE 'admin_users'");
    $adminTableExists = $db->single();
    
    if (!$adminTableExists) {
        echo "<p>Creating admin tables...</p>";
        
        // Read and execute the admin setup SQL
        $sqlFile = file_get_contents('config/admin_setup.sql');
        $statements = explode(';', $sqlFile);
        
        foreach ($statements as $statement) {
            $statement = trim($statement);
            if (!empty($statement)) {
                $db->query($statement);
                $db->execute();
            }
        }
        
        echo "<p style='color: green;'>✓ Admin tables created successfully!</p>";
    } else {
        echo "<p style='color: blue;'>ℹ Admin tables already exist.</p>";
    }
    
    // Check if default admin exists
    $db->query("SELECT * FROM admin_users WHERE username = 'superadmin'");
    $adminExists = $db->single();
    
    if (!$adminExists) {
        echo "<p>Creating default admin user...</p>";
        
        // Create default admin with secure password
        $defaultPassword = 'SecureAdmin123!';
        $hashedPassword = password_hash($defaultPassword, PASSWORD_DEFAULT);
        
        $db->query("INSERT INTO admin_users (username, email, password, full_name, role, status) VALUES (:username, :email, :password, :full_name, :role, :status)");
        $db->bind(':username', 'superadmin');
        $db->bind(':email', 'admin@codematerwa.com');
        $db->bind(':password', $hashedPassword);
        $db->bind(':full_name', 'System Administrator');
        $db->bind(':role', 'super_admin');
        $db->bind(':status', 'active');
        $db->execute();
        
        echo "<p style='color: green;'>✓ Default admin user created!</p>";
        echo "<div style='background: #fff3cd; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
        echo "<strong>Default Admin Credentials:</strong><br>";
        echo "Username: <code>superadmin</code><br>";
        echo "Password: <code>SecureAdmin123!</code><br>";
        echo "<em>Please change this password after first login!</em>";
        echo "</div>";
    } else {
        echo "<p style='color: blue;'>ℹ Default admin user already exists.</p>";
    }
    
    // Test admin authentication
    echo "<p>Testing admin authentication system...</p>";
    require_once 'admin/includes/AdminAuth.php';
    
    $auth = new AdminAuth();
    echo "<p style='color: green;'>✓ AdminAuth class loaded successfully!</p>";
    
    // Security recommendations
    echo "<div style='background: #d4edda; padding: 20px; border-radius: 5px; margin: 20px 0;'>";
    echo "<h3>Security Recommendations:</h3>";
    echo "<ul>";
    echo "<li>Change the default admin password immediately</li>";
    echo "<li>Enable 2FA for all admin accounts</li>";
    echo "<li>Regularly monitor admin login logs</li>";
    echo "<li>Use strong, unique passwords</li>";
    echo "<li>Keep the system updated</li>";
    echo "<li>Delete this setup file after use</li>";
    echo "</ul>";
    echo "</div>";
    
    echo "<div style='background: #cce5ff; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<strong>Admin Access:</strong><br>";
    echo "• Go to the main site and click 'Admin Access' button<br>";
    echo "• Or directly visit: <a href='admin/login.php'>admin/login.php</a><br>";
    echo "• Or use the integrated login on the homepage<br>";
    echo "</div>";
    
    echo "<p style='color: green; font-weight: bold;'>🎉 Setup completed successfully!</p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
    echo "<p>Please check your database configuration and try again.</p>";
}
?>

<style>
body {
    font-family: Arial, sans-serif;
    max-width: 800px;
    margin: 50px auto;
    padding: 20px;
    background: #f8f9fa;
}
h2 {
    color: #2c5aa0;
    border-bottom: 2px solid #2c5aa0;
    padding-bottom: 10px;
}
code {
    background: #f1f3f4;
    padding: 2px 6px;
    border-radius: 3px;
    font-family: monospace;
}
</style>
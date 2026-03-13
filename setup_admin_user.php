<?php
require_once 'config/database.php';

try {
    $db = new Database();
    
    // Admin credentials
    $username = 'coderwa';
    $email = 'codematerwa@gmail.com';
    $password = '@CodeRwa1234';
    $fullName = 'Mucyo Clebere';
    $role = 'super_admin';
    
    // Hash the password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Check if user exists
    $db->query('SELECT id FROM admin_users WHERE username = :username OR email = :email');
    $db->bind(':username', $username);
    $db->bind(':email', $email);
    $existing = $db->single();
    
    if ($existing) {
        // Update existing user
        $db->query('UPDATE admin_users SET 
            email = :email, 
            password = :password, 
            full_name = :full_name, 
            role = :role, 
            status = "active",
            login_attempts = 0,
            locked_until = NULL
            WHERE username = :username');
        
        $db->bind(':username', $username);
        $db->bind(':email', $email);
        $db->bind(':password', $hashedPassword);
        $db->bind(':full_name', $fullName);
        $db->bind(':role', $role);
        
        if ($db->execute()) {
            echo "Admin user updated successfully!\n";
        } else {
            echo "Failed to update admin user!\n";
        }
    } else {
        // Create new user
        $db->query('INSERT INTO admin_users (username, email, password, full_name, role, status, login_attempts) 
                   VALUES (:username, :email, :password, :full_name, :role, "active", 0)');
        
        $db->bind(':username', $username);
        $db->bind(':email', $email);
        $db->bind(':password', $hashedPassword);
        $db->bind(':full_name', $fullName);
        $db->bind(':role', $role);
        
        if ($db->execute()) {
            echo "Admin user created successfully!\n";
        } else {
            echo "Failed to create admin user!\n";
        }
    }
    
    echo "Username: $username\n";
    echo "Email: $email\n";
    echo "Password: $password\n";
    echo "Full Name: $fullName\n";
    echo "Role: $role\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
<?php
// Secure admin user creation script
require_once 'config/database.php';

// Check if admin already exists
$stmt = $pdo->prepare("SELECT COUNT(*) FROM admin_users WHERE username = 'coderwa'");
$stmt->execute();
if ($stmt->fetchColumn() > 0) {
    // Update existing user
    $password = '@CodeRwa1234';
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare("
        UPDATE admin_users SET 
        email = ?, password = ?, full_name = ?, role = 'super_admin', status = 'active',
        login_attempts = 0, locked_until = NULL
        WHERE username = 'coderwa'
    ");
    
    $result = $stmt->execute([
        'codematerwa@gmail.com',
        $hashedPassword,
        'Mucyo Clebere'
    ]);
    
    if ($result) {
        echo "Admin user updated successfully!\n";
    } else {
        echo "Failed to update admin user!\n";
    }
} else {
    // Create new admin user
    $password = '@CodeRwa1234';
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare("
        INSERT INTO admin_users (username, email, password, full_name, role, status, login_attempts) 
        VALUES (?, ?, ?, ?, 'super_admin', 'active', 0)
    ");
    
    $result = $stmt->execute([
        'coderwa',
        'codematerwa@gmail.com',
        $hashedPassword,
        'Mucyo Clebere'
    ]);
}

if ($result) {
    echo "Admin user created successfully!\n";
    echo "Username: coderwa\n";
    echo "Email: codematerwa@gmail.com\n";
    echo "Password: @CodeRwa1234\n";
    echo "Full Name: Mucyo Clebere\n";
    echo "Role: super_admin\n";
} else {
    echo "Failed to create admin user!\n";
}
?>
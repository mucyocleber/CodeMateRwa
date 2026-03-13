<?php
require_once 'config/database.php';

try {
    $db = new Database();
    
    // Read and execute the admin setup SQL
    $sql = file_get_contents('config/admin_setup.sql');
    
    // Split SQL statements and execute them
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    
    foreach ($statements as $statement) {
        if (!empty($statement)) {
            $db->query($statement);
            $db->execute();
        }
    }
    
    echo "<h2>Admin Table Setup Complete!</h2>";
    echo "<p>Default admin credentials:</p>";
    echo "<ul>";
    echo "<li><strong>Username:</strong> admin</li>";
    echo "<li><strong>Email:</strong> admin@codematerwa.com</li>";
    echo "<li><strong>Password:</strong> password</li>";
    echo "</ul>";
    echo "<p><a href='admin/index.php'>Go to Admin Login</a></p>";
    
} catch (Exception $e) {
    echo "<h2>Error setting up admin table:</h2>";
    echo "<p>" . $e->getMessage() . "</p>";
}
?>
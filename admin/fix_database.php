<?php
require_once '../config/database.php';

try {
    $db = new Database();
    
    // Fix complexity_level ENUM
    $db->query("ALTER TABLE services MODIFY COLUMN complexity_level ENUM('basic', 'standard', 'advanced', 'enterprise') DEFAULT 'standard'");
    $db->execute();
    
    echo "✓ Database fixed successfully!<br>";
    echo "<a href='services/add.php'>Test Add Service</a> | <a href='services/index.php'>Back to Services</a>";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
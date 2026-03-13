<?php
require_once 'config/database.php';

try {
    $db = new Database();
    
    // Check which columns already exist
    $db->query("DESCRIBE users");
    $columns = $db->resultset();
    $existingColumns = array_column($columns, 'Field');
    
    $columnsToAdd = [
        'phone' => 'VARCHAR(20)',
        'location' => 'VARCHAR(100)',
        'bio' => 'TEXT',
        'experience_level' => "ENUM('beginner', 'intermediate', 'advanced', 'expert') DEFAULT 'beginner'",
        'hourly_rate' => 'DECIMAL(10,2) DEFAULT 0.00',
        'is_available_for_hire' => 'BOOLEAN DEFAULT FALSE',
        'github_url' => 'VARCHAR(255)',
        'linkedin_url' => 'VARCHAR(255)',
        'website_url' => 'VARCHAR(255)',
        'avatar' => 'VARCHAR(255)',
        'updated_at' => 'TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'
    ];
    
    echo "<h2>Database Migration</h2>";
    
    foreach ($columnsToAdd as $column => $definition) {
        if (!in_array($column, $existingColumns)) {
            $sql = "ALTER TABLE users ADD COLUMN $column $definition";
            $db->query($sql);
            $db->execute();
            echo "<p style='color: green;'>✓ Added column: $column</p>";
        } else {
            echo "<p style='color: blue;'>- Column already exists: $column</p>";
        }
    }
    
    echo "<p style='color: green; font-weight: bold;'>Migration completed successfully!</p>";
    echo "<p><a href='profile.php'>Go to Profile Page</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Migration failed: " . $e->getMessage() . "</p>";
}
?>
<?php
require_once '../config/database.php';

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
    
    foreach ($columnsToAdd as $column => $definition) {
        if (!in_array($column, $existingColumns)) {
            $sql = "ALTER TABLE users ADD COLUMN $column $definition";
            $db->query($sql);
            $db->execute();
            echo "Added column: $column\n";
        } else {
            echo "Column already exists: $column\n";
        }
    }
    
    echo "Migration completed successfully!\n";
    
} catch (Exception $e) {
    echo "Migration failed: " . $e->getMessage() . "\n";
}
?>
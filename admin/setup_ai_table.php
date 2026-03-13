<?php
require_once '../config/database.php';

try {
    $db = new Database();
    
    // Create AI knowledge base table
    $sql = "CREATE TABLE IF NOT EXISTS ai_knowledge_base (
        id INT AUTO_INCREMENT PRIMARY KEY,
        content LONGTEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    $db->query($sql);
    $db->execute();
    
    echo "AI knowledge base table created successfully!";
    
} catch (Exception $e) {
    echo "Error creating table: " . $e->getMessage();
}
?>
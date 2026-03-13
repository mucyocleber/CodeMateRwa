<?php
require_once '../../config/database.php';

$db = new Database();

// Create admin_notifications table if it doesn't exist
$sql = "
CREATE TABLE IF NOT EXISTS admin_notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('info', 'warning', 'error', 'success') DEFAULT 'info',
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES admin_users(id) ON DELETE CASCADE,
    INDEX idx_admin_id (admin_id),
    INDEX idx_is_read (is_read),
    INDEX idx_created_at (created_at)
)
";

try {
    $db->query($sql);
    $db->execute();
    echo "Admin notifications table created successfully!";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
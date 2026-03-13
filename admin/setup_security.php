<?php
require_once __DIR__ . '/../config/database.php';

$db = new Database();
$messages = [];

try {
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
    )";
    
    $db->query($sql);
    $db->execute();
    $messages[] = "✅ Admin notifications table created/verified";
    
    // Check if default permissions exist, if not create them
    $db->query('SELECT COUNT(*) as count FROM admin_permissions');
    $permission_count = $db->single()['count'];
    
    if ($permission_count == 0) {
        $default_permissions = [
            ['users.view', 'View users'],
            ['users.create', 'Create users'],
            ['users.edit', 'Edit users'],
            ['users.delete', 'Delete users'],
            ['content.view', 'View content'],
            ['content.create', 'Create content'],
            ['content.edit', 'Edit content'],
            ['content.delete', 'Delete content'],
            ['settings.view', 'View settings'],
            ['settings.edit', 'Edit settings'],
            ['logs.view', 'View system logs'],
            ['admin.manage', 'Manage admin users']
        ];
        
        foreach ($default_permissions as $perm) {
            $db->query('INSERT INTO admin_permissions (name, description) VALUES (:name, :description)');
            $db->bind(':name', $perm[0]);
            $db->bind(':description', $perm[1]);
            $db->execute();
        }
        $messages[] = "✅ Default permissions created";
        
        // Assign all permissions to super_admin
        $db->query('SELECT id FROM admin_permissions');
        $permissions = $db->resultSet();
        
        foreach ($permissions as $permission) {
            $db->query('INSERT IGNORE INTO admin_role_permissions (role, permission_id) VALUES ("super_admin", :permission_id)');
            $db->bind(':permission_id', $permission['id']);
            $db->execute();
        }
        $messages[] = "✅ Super admin permissions assigned";
    } else {
        $messages[] = "ℹ️ Permissions already exist";
    }
    
    echo "<h2>Security System Setup Complete</h2>";
    foreach ($messages as $message) {
        echo "<p>$message</p>";
    }
    echo "<p><a href='dashboard.php'>← Back to Dashboard</a></p>";
    
} catch (Exception $e) {
    echo "<h2>Setup Error</h2>";
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
    echo "<p><a href='dashboard.php'>← Back to Dashboard</a></p>";
}
?>
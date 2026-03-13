<?php
// Simple script to create missing admin_notifications table
$host = 'localhost';
$dbname = 'codematerwa';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create admin_notifications table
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
        INDEX idx_is_read (is_read)
    )";
    
    $pdo->exec($sql);
    echo "✅ Admin notifications table created successfully!<br>";
    
    // Check if permissions exist
    $stmt = $pdo->query("SELECT COUNT(*) FROM admin_permissions");
    $count = $stmt->fetchColumn();
    
    if ($count == 0) {
        echo "ℹ️ Creating default permissions...<br>";
        
        $permissions = [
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
        
        $stmt = $pdo->prepare("INSERT INTO admin_permissions (name, description) VALUES (?, ?)");
        foreach ($permissions as $perm) {
            $stmt->execute($perm);
        }
        echo "✅ Default permissions created!<br>";
        
        // Assign all permissions to super_admin
        $stmt = $pdo->query("SELECT id FROM admin_permissions");
        $permIds = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        $stmt = $pdo->prepare("INSERT IGNORE INTO admin_role_permissions (role, permission_id) VALUES ('super_admin', ?)");
        foreach ($permIds as $permId) {
            $stmt->execute([$permId]);
        }
        echo "✅ Super admin permissions assigned!<br>";
    } else {
        echo "ℹ️ Permissions already exist<br>";
    }
    
    echo "<br><strong>Setup complete! <a href='dashboard.php'>Go to Dashboard</a></strong>";
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
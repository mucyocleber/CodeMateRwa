<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit();
}

require_once '../config/database.php';
$db = new Database();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .header { background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; }
        .stat-card { background: white; padding: 20px; border-radius: 8px; text-align: center; }
        .stat-number { font-size: 2em; font-weight: bold; color: #3b82f6; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Admin Dashboard</h1>
            <p>Welcome, <?php echo $_SESSION['admin_username']; ?>!</p>
            <a href="logout.php">Logout</a>
        </div>
        
        <div class="stats">
            <?php
            try {
                $db->query('SELECT COUNT(*) as total FROM admin_users WHERE status = "active"');
                $admins = $db->single()['total'] ?? 0;
                echo "<div class='stat-card'><div class='stat-number'>$admins</div><div>Admin Users</div></div>";
                
                $db->query('SELECT COUNT(*) as total FROM admin_login_logs');
                $logins = $db->single()['total'] ?? 0;
                echo "<div class='stat-card'><div class='stat-number'>$logins</div><div>Total Logins</div></div>";
                
                $db->query('SELECT COUNT(*) as total FROM admin_permissions');
                $permissions = $db->single()['total'] ?? 0;
                echo "<div class='stat-card'><div class='stat-number'>$permissions</div><div>Permissions</div></div>";
                
            } catch (Exception $e) {
                echo "<div class='stat-card'>Error: " . $e->getMessage() . "</div>";
            }
            ?>
        </div>
    </div>
</body>
</html>
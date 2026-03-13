<?php
require_once '../config/database.php';

$db = new Database();
$messages = [];

try {
    // Update complexity_level ENUM
    $db->query("ALTER TABLE services MODIFY COLUMN complexity_level ENUM('basic', 'standard', 'advanced', 'enterprise') DEFAULT 'standard'");
    $db->execute();
    $messages[] = "✓ Updated complexity_level ENUM successfully";
    
    // Update target_audience ENUM  
    $db->query("ALTER TABLE services MODIFY COLUMN target_audience ENUM('startups', 'small_business', 'enterprise', 'individuals', 'all') DEFAULT 'all'");
    $db->execute();
    $messages[] = "✓ Updated target_audience ENUM successfully";
    
    // Update any existing premium values to advanced
    $db->query("UPDATE services SET complexity_level = 'advanced' WHERE complexity_level = 'premium'");
    $db->execute();
    $messages[] = "✓ Updated existing premium values to advanced";
    
} catch (Exception $e) {
    $messages[] = "✗ Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Database Migration</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .message { padding: 10px; margin: 5px 0; border-radius: 5px; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <h1>Database Migration Results</h1>
    <?php foreach ($messages as $message): ?>
        <div class="message <?php echo strpos($message, '✓') === 0 ? 'success' : 'error'; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endforeach; ?>
    <p><a href="services/add.php">Test Add Service</a> | <a href="services/index.php">Back to Services</a></p>
</body>
</html>
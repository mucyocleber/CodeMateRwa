<?php
require_once '../config/database.php';

$db = new Database();
$messages = [];

try {
    // Read and execute migration script
    $sql = file_get_contents('../config/migrate_partners.sql');
    
    // Split by semicolons and execute each statement
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    
    foreach ($statements as $statement) {
        if (!empty($statement) && !str_starts_with($statement, '--') && !str_starts_with($statement, 'USE')) {
            $db->query($statement);
            $db->execute();
        }
    }
    
    $messages[] = "✓ Partners table enhanced successfully";
    $messages[] = "✓ Partnership collaborations table created";
    $messages[] = "✓ Partnership contacts table created";
    $messages[] = "✓ Sample strategic partners inserted";
    
} catch (Exception $e) {
    $messages[] = "✗ Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Partners Migration</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .message { padding: 10px; margin: 5px 0; border-radius: 5px; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <h1>Partners Migration Results</h1>
    <?php foreach ($messages as $message): ?>
        <div class="message <?php echo strpos($message, '✓') === 0 ? 'success' : 'error'; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endforeach; ?>
    <p><a href="partners/">Go to Partners Management</a> | <a href="index.php">Back to Dashboard</a></p>
</body>
</html>
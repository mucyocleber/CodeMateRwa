<?php
require_once '../config/database.php';

try {
    // Read and execute the sample data SQL
    $sql = file_get_contents('../config/sample_hero_data.sql');
    
    // Split by semicolon and execute each statement
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    
    foreach ($statements as $statement) {
        if (!empty($statement) && !str_starts_with($statement, '--')) {
            $pdo->exec($statement);
        }
    }
    
    echo "✅ Hero section sample data has been successfully inserted!<br>";
    echo "📊 Added 3 hero slides and 4 company statistics<br>";
    echo "🎨 Your innovative hero section is now ready with database content<br><br>";
    echo "<a href='../index.php' style='background: #3b82f6; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>View Homepage</a>";
    
} catch (Exception $e) {
    echo "❌ Error setting up hero data: " . $e->getMessage();
}
?>
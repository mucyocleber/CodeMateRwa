<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';

$db = new Database();
$user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$user_id) {
    header('Location: index.php?error=invalid_id');
    exit;
}

// Get user data
try {
    $db->query('SELECT * FROM users WHERE id = :id');
    $db->bind(':id', $user_id);
    $user = $db->single();
    
    if (!$user) {
        header('Location: index.php?error=user_not_found');
        exit;
    }
} catch (Exception $e) {
    header('Location: index.php?error=database_error');
    exit;
}

// Perform deletion
try {
    // Delete user
    $db->query('DELETE FROM users WHERE id = :id');
    $db->bind(':id', $user_id);
    
    if ($db->execute()) {
        header('Location: index.php?success=user_deleted');
    } else {
        header('Location: index.php?error=delete_failed');
    }
} catch (Exception $e) {
    header('Location: index.php?error=delete_failed');
}
exit;
?>
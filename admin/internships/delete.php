<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';

$db = new Database();

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // Check if application exists and is admin-created
    $db->query('SELECT entry_source, full_name FROM internship_applications WHERE id = :id');
    $db->bind(':id', $id);
    $app = $db->single();
    
    if ($app && $app['entry_source'] == 'Admin') {
        // Delete the application
        $db->query('DELETE FROM internship_applications WHERE id = :id');
        $db->bind(':id', $id);
        
        if ($db->execute()) {
            header('Location: index.php?deleted=1');
        } else {
            header('Location: index.php?error=delete_failed');
        }
    } else {
        header('Location: index.php?error=not_allowed');
    }
} else {
    header('Location: index.php');
}
exit;
?>
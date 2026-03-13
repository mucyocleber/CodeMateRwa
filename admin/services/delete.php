<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';

$db = new Database();
$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    header('Location: index.php?error=Invalid service ID');
    exit;
}

try {
    // Get service info first
    $db->query('SELECT * FROM services WHERE id = :id');
    $db->bind(':id', $id);
    $service = $db->single();
    
    if (!$service) {
        header('Location: index.php?error=Service not found');
        exit;
    }
    
    // Delete image file if exists
    if ($service['image']) {
        $image_path = '../../uploads/services/' . $service['image'];
        if (file_exists($image_path)) {
            unlink($image_path);
        }
    }
    
    // Delete from database
    $db->query('DELETE FROM services WHERE id = :id');
    $db->bind(':id', $id);
    
    if ($db->execute()) {
        header('Location: index.php?success=Service deleted successfully');
    } else {
        header('Location: index.php?error=Failed to delete service');
    }
} catch (Exception $e) {
    header('Location: index.php?error=Database error: ' . urlencode($e->getMessage()));
}
exit;
?>
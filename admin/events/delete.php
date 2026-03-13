<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';

$db = new Database();
$event_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($event_id) {
    // Get event data to delete image file
    $db->query('SELECT image FROM events WHERE id = :id');
    $db->bind(':id', $event_id);
    $event = $db->single();
    
    // Delete the event
    $db->query('DELETE FROM events WHERE id = :id');
    $db->bind(':id', $event_id);
    
    if ($db->execute()) {
        // Delete image file if exists
        if ($event && $event['image']) {
            $image_path = '../../uploads/events/' . $event['image'];
            if (file_exists($image_path)) {
                unlink($image_path);
            }
        }
        header('Location: index.php?deleted=1');
    } else {
        header('Location: index.php?error=1');
    }
} else {
    header('Location: index.php');
}
exit;
?>
<?php
require_once '../../includes/auth_check.php';
require_once '../../../config/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$event_id = $_GET['id'] ?? 0;
if (!$event_id) {
    echo json_encode(['success' => false, 'message' => 'Event ID is required']);
    exit;
}

$db = new Database();

try {
    // Get event details for file cleanup
    $db->query('SELECT featured_image FROM events WHERE id = :id');
    $db->bind(':id', $event_id);
    $event = $db->single();
    
    if (!$event) {
        echo json_encode(['success' => false, 'message' => 'Event not found']);
        exit;
    }
    
    // Delete the event
    $db->query('DELETE FROM events WHERE id = :id');
    $db->bind(':id', $event_id);
    
    if ($db->execute()) {
        // Delete associated image file
        if ($event['featured_image']) {
            $image_path = '../../../uploads/events/' . $event['featured_image'];
            if (file_exists($image_path)) {
                unlink($image_path);
            }
        }
        
        echo json_encode(['success' => true, 'message' => 'Event deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete event']);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
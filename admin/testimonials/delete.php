<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';

$db = new Database();
$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    header('Location: index.php?error=Invalid testimonial ID');
    exit;
}

// Get testimonial to check if it exists and get avatar filename
$db->query('SELECT * FROM testimonials WHERE id = :id');
$db->bind(':id', $id);
$testimonial = $db->single();

if (!$testimonial) {
    header('Location: index.php?error=Testimonial not found');
    exit;
}

try {
    // Delete the testimonial
    $db->query('DELETE FROM testimonials WHERE id = :id');
    $db->bind(':id', $id);
    
    if ($db->execute()) {
        // Delete avatar file if exists
        if ($testimonial['client_avatar']) {
            $avatar_path = '../../uploads/testimonials/' . $testimonial['client_avatar'];
            if (file_exists($avatar_path)) {
                unlink($avatar_path);
            }
        }
        
        header('Location: index.php?success=Testimonial deleted successfully');
    } else {
        header('Location: index.php?error=Failed to delete testimonial');
    }
} catch (Exception $e) {
    header('Location: index.php?error=Database error: ' . urlencode($e->getMessage()));
}

exit;
?>
<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';

$project_id = $_GET['id'] ?? 0;

if (!$project_id) {
    header('Location: ./');
    exit;
}

$db = new Database();

// Get project data to delete associated files
$db->query('SELECT featured_image, gallery_images FROM portfolio_projects WHERE id = :id');
$db->bind(':id', $project_id);
$project = $db->single();

if (!$project) {
    header('Location: ./');
    exit;
}

try {
    // Delete project from database
    $db->query('DELETE FROM portfolio_projects WHERE id = :id');
    $db->bind(':id', $project_id);
    
    if ($db->execute()) {
        // Delete associated files
        $upload_dir = '../../uploads/portfolio/';
        
        // Delete featured image
        if ($project['featured_image'] && file_exists($upload_dir . $project['featured_image'])) {
            unlink($upload_dir . $project['featured_image']);
        }
        
        // Delete gallery images
        if ($project['gallery_images']) {
            $gallery_images = json_decode($project['gallery_images'], true);
            if (is_array($gallery_images)) {
                foreach ($gallery_images as $image) {
                    if (file_exists($upload_dir . $image)) {
                        unlink($upload_dir . $image);
                    }
                }
            }
        }
        
        // Redirect with success message
        header('Location: ./?deleted=1');
    } else {
        // Redirect with error message
        header('Location: ./?error=1');
    }
} catch (Exception $e) {
    error_log('Delete project error: ' . $e->getMessage());
    header('Location: ./?error=1');
}
exit;
?>
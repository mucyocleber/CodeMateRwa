<?php
require_once '../../includes/auth_check.php';
require_once '../../../config/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$project_id = (int)($input['id'] ?? 0);

if (!$project_id) {
    echo json_encode(['success' => false, 'message' => 'Invalid project ID']);
    exit;
}

$db = new Database();

// Get project data to delete associated files
$db->query('SELECT featured_image, gallery_images FROM portfolio_projects WHERE id = :id');
$db->bind(':id', $project_id);
$project = $db->single();

if (!$project) {
    echo json_encode(['success' => false, 'message' => 'Project not found']);
    exit;
}

try {
    // Delete project from database
    $db->query('DELETE FROM portfolio_projects WHERE id = :id');
    $db->bind(':id', $project_id);
    
    if ($db->execute()) {
        // Delete associated files
        $upload_dir = '../../../uploads/portfolio/';
        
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
        
        echo json_encode(['success' => true, 'message' => 'Project deleted successfully!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete project from database']);
    }
} catch (Exception $e) {
    error_log('Delete project error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error occurred']);
}
?>
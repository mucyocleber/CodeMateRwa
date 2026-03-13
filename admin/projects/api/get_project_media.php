<?php
require_once '../../includes/auth_check.php';
require_once '../../../config/database.php';

header('Content-Type: application/json');

$project_id = (int)($_GET['id'] ?? 0);

if (!$project_id) {
    echo json_encode(['success' => false, 'message' => 'Invalid project ID']);
    exit;
}

$db = new Database();

// Get project media
$db->query('SELECT title, featured_image, gallery_images FROM portfolio_projects WHERE id = :id');
$db->bind(':id', $project_id);
$project = $db->single();

if (!$project) {
    echo json_encode(['success' => false, 'message' => 'Project not found']);
    exit;
}

$gallery_images = [];
if ($project['gallery_images']) {
    $decoded = json_decode($project['gallery_images'], true);
    if (is_array($decoded)) {
        $gallery_images = $decoded;
    }
}

echo json_encode([
    'success' => true,
    'title' => $project['title'],
    'featured_image' => $project['featured_image'],
    'gallery_images' => $gallery_images
]);
?>
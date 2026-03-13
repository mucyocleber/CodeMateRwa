<?php
require_once '../../includes/auth_check.php';
require_once '../../../config/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$db = new Database();
$errors = [];

// Validate inputs
$project_id = (int)($_POST['project_id'] ?? 0);
$title = trim($_POST['title'] ?? '');
$client_name = trim($_POST['client_name'] ?? '');
$project_type = trim($_POST['project_type'] ?? '');
$status = trim($_POST['status'] ?? '');
$project_duration = trim($_POST['project_duration'] ?? '');
$short_description = trim($_POST['short_description'] ?? '');
$description = trim($_POST['description'] ?? '');
$technologies = trim($_POST['technologies'] ?? '');
$features = trim($_POST['features'] ?? '');
$live_url = trim($_POST['live_url'] ?? '');
$github_url = trim($_POST['github_url'] ?? '');

if (!$project_id) {
    echo json_encode(['success' => false, 'message' => 'Invalid project ID']);
    exit;
}

// Check if project exists
$db->query('SELECT * FROM portfolio_projects WHERE id = :id');
$db->bind(':id', $project_id);
$current_project = $db->single();

if (!$current_project) {
    echo json_encode(['success' => false, 'message' => 'Project not found']);
    exit;
}

// Validate fields
if (empty($title)) {
    $errors['title'] = 'Project title is required';
} elseif (strlen($title) > 200) {
    $errors['title'] = 'Title must be less than 200 characters';
}

if (empty($project_type)) {
    $errors['project_type'] = 'Project type is required';
} elseif (!in_array($project_type, ['web_app', 'mobile_app', 'desktop_app', 'api', 'microservice', 'saas', 'ecommerce', 'ui_design', 'branding', 'prototype', 'wireframe', 'consulting', 'training', 'maintenance', 'integration', 'ai_ml', 'blockchain', 'iot', 'ar_vr'])) {
    $errors['project_type'] = 'Invalid project type selected';
}

if (empty($status)) {
    $errors['status'] = 'Status is required';
} elseif (!in_array($status, ['planning', 'ongoing', 'testing', 'deployment', 'completed', 'maintenance', 'archived', 'cancelled'])) {
    $errors['status'] = 'Invalid status selected';
}

if (empty($description)) {
    $errors['description'] = 'Description is required';
}

if (empty($technologies)) {
    $errors['technologies'] = 'Technologies are required';
}

if (!empty($short_description) && strlen($short_description) > 255) {
    $errors['short_description'] = 'Short description must be less than 255 characters';
}

if (!empty($client_name) && strlen($client_name) > 100) {
    $errors['client_name'] = 'Client name must be less than 100 characters';
}

if (!empty($project_duration) && strlen($project_duration) > 50) {
    $errors['project_duration'] = 'Project duration must be less than 50 characters';
}

// Handle image upload
$upload_dir = '../../../uploads/portfolio/';
$featured_image = $current_project['featured_image']; // Keep current image by default

if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
        chmod($upload_dir, 0777);
    }
    
    $file_extension = strtolower(pathinfo($_FILES['featured_image']['name'], PATHINFO_EXTENSION));
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    
    if (!in_array($file_extension, $allowed_extensions)) {
        $errors['featured_image'] = 'Invalid image format. Use JPG, PNG, GIF, or WebP';
    } elseif ($_FILES['featured_image']['size'] > 10 * 1024 * 1024) {
        $errors['featured_image'] = 'Image size must be less than 10MB';
    } else {
        $new_image = uniqid() . '.' . $file_extension;
        $upload_path = $upload_dir . $new_image;
        
        if (move_uploaded_file($_FILES['featured_image']['tmp_name'], $upload_path)) {
            // Delete old image if exists
            if ($featured_image && file_exists($upload_dir . $featured_image)) {
                unlink($upload_dir . $featured_image);
            }
            $featured_image = $new_image;
        } else {
            $errors['featured_image'] = 'Failed to upload featured image';
        }
    }
}

if (!empty($errors)) {
    echo json_encode(['success' => false, 'errors' => $errors, 'message' => 'Please fix the errors below']);
    exit;
}

try {
    // Generate new slug if title changed
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
    
    $db->query('UPDATE portfolio_projects SET title = :title, slug = :slug, description = :description, short_description = :short_description, client_name = :client_name, project_type = :project_type, technologies = :technologies, features = :features, status = :status, featured_image = :featured_image, project_duration = :project_duration, live_url = :live_url, github_url = :github_url, updated_at = CURRENT_TIMESTAMP WHERE id = :id');
    
    $db->bind(':title', $title);
    $db->bind(':slug', $slug);
    $db->bind(':description', $description);
    $db->bind(':short_description', $short_description ?: null);
    $db->bind(':client_name', $client_name ?: null);
    $db->bind(':project_type', $project_type);
    $db->bind(':technologies', $technologies);
    $db->bind(':features', $features ?: null);
    $db->bind(':status', $status);
    $db->bind(':featured_image', $featured_image);
    $db->bind(':project_duration', $project_duration ?: null);
    $db->bind(':live_url', $live_url ?: null);
    $db->bind(':github_url', $github_url ?: null);
    $db->bind(':id', $project_id);
    
    if ($db->execute()) {
        echo json_encode(['success' => true, 'message' => 'Project updated successfully!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update project']);
    }
} catch (Exception $e) {
    error_log('Edit project error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
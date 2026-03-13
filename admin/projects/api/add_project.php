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

if (!empty($short_description) && strlen($short_description) > 255) {
    $errors['short_description'] = 'Short description must be less than 255 characters';
}

if (!empty($client_name) && strlen($client_name) > 100) {
    $errors['client_name'] = 'Client name must be less than 100 characters';
}

if (!empty($project_duration) && strlen($project_duration) > 50) {
    $errors['project_duration'] = 'Project duration must be less than 50 characters';
}

if (empty($technologies)) {
    $errors['technologies'] = 'Technologies are required';
}

// Handle file uploads
$upload_dir = '../../../uploads/portfolio/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
    chmod($upload_dir, 0777);
}

// Featured image upload
$featured_image = null;
if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
    $file_extension = strtolower(pathinfo($_FILES['featured_image']['name'], PATHINFO_EXTENSION));
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    
    if (!in_array($file_extension, $allowed_extensions)) {
        $errors['featured_image'] = 'Invalid image format. Use JPG, PNG, GIF, or WebP';
    } elseif ($_FILES['featured_image']['size'] > 10 * 1024 * 1024) {
        $errors['featured_image'] = 'Image size must be less than 10MB';
    } else {
        $featured_image = uniqid() . '.' . $file_extension;
        $upload_path = $upload_dir . $featured_image;
        
        if (!move_uploaded_file($_FILES['featured_image']['tmp_name'], $upload_path)) {
            $errors['featured_image'] = 'Failed to upload featured image';
        }
    }
}

// Gallery images upload
$gallery_images = [];
if (isset($_FILES['gallery_images']) && is_array($_FILES['gallery_images']['name'])) {
    foreach ($_FILES['gallery_images']['name'] as $key => $name) {
        if ($_FILES['gallery_images']['error'][$key] === UPLOAD_ERR_OK) {
            $file_extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            
            if (in_array($file_extension, $allowed_extensions) && $_FILES['gallery_images']['size'][$key] <= 10 * 1024 * 1024) {
                $gallery_filename = uniqid() . '.' . $file_extension;
                $upload_path = $upload_dir . $gallery_filename;
                
                if (move_uploaded_file($_FILES['gallery_images']['tmp_name'][$key], $upload_path)) {
                    $gallery_images[] = $gallery_filename;
                }
            }
        }
    }
}

// Demo video upload
$demo_video = null;
if (isset($_FILES['demo_video']) && $_FILES['demo_video']['error'] === UPLOAD_ERR_OK) {
    $file_extension = strtolower(pathinfo($_FILES['demo_video']['name'], PATHINFO_EXTENSION));
    $allowed_extensions = ['mp4', 'avi', 'mov', 'wmv', 'webm'];
    
    if (!in_array($file_extension, $allowed_extensions)) {
        $errors['demo_video'] = 'Invalid video format. Use MP4, AVI, MOV, WMV, or WebM';
    } elseif ($_FILES['demo_video']['size'] > 100 * 1024 * 1024) {
        $errors['demo_video'] = 'Video size must be less than 100MB';
    } else {
        $demo_video = uniqid() . '.' . $file_extension;
        $upload_path = $upload_dir . $demo_video;
        
        if (!move_uploaded_file($_FILES['demo_video']['tmp_name'], $upload_path)) {
            $errors['demo_video'] = 'Failed to upload demo video';
        }
    }
}

if (!empty($errors)) {
    echo json_encode(['success' => false, 'errors' => $errors, 'message' => 'Please fix the errors below']);
    exit;
}

try {
    // Generate slug from title
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
    
    $gallery_images_json = !empty($gallery_images) ? json_encode($gallery_images) : null;
    
    $db->query('INSERT INTO portfolio_projects (title, slug, description, short_description, client_name, project_type, technologies, features, status, featured_image, gallery_images, project_duration, live_url, github_url, team_size) VALUES (:title, :slug, :description, :short_description, :client_name, :project_type, :technologies, :features, :status, :featured_image, :gallery_images, :project_duration, :live_url, :github_url, :team_size)');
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
    $db->bind(':gallery_images', $gallery_images_json);
    $db->bind(':project_duration', $project_duration ?: null);
    $db->bind(':live_url', $live_url ?: null);
    $db->bind(':github_url', $github_url ?: null);
    $db->bind(':team_size', 1);
    
    if ($db->execute()) {
        echo json_encode(['success' => true, 'message' => 'Project created successfully!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to create project']);
    }
} catch (Exception $e) {
    error_log('Add project error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
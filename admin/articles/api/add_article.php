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

// Debug: Log received data
error_log('POST data: ' . print_r($_POST, true));

// Get form data
$title = trim($_POST['title'] ?? '');
$content = trim($_POST['content'] ?? '');
$excerpt = trim($_POST['excerpt'] ?? '');
$category = trim($_POST['category'] ?? '');
$tags = trim($_POST['tags'] ?? '');
$status = trim($_POST['status'] ?? 'draft');
$language = trim($_POST['language'] ?? 'en');
$reading_time = (int)($_POST['reading_time'] ?? 5);
$featured_image_alt = trim($_POST['featured_image_alt'] ?? '');
$meta_title = trim($_POST['meta_title'] ?? '');
$meta_description = trim($_POST['meta_description'] ?? '');
$is_featured = isset($_POST['is_featured']) ? 1 : 0;
$is_trending = isset($_POST['is_trending']) ? 1 : 0;
$is_premium = isset($_POST['is_premium']) ? 1 : 0;
$allow_comments = isset($_POST['allow_comments']) ? 1 : 0;
$scheduled_at = trim($_POST['scheduled_at'] ?? '');

// Validate required fields
if (empty($title)) {
    $errors['title'] = 'Title is required';
}

if (empty($content)) {
    $errors['content'] = 'Content is required';
}

if (empty($category)) {
    $errors['category'] = 'Category is required';
}

if ($status === 'scheduled' && empty($scheduled_at)) {
    $errors['scheduled_at'] = 'Schedule date is required';
}

// Handle file uploads
$upload_dir = '../../../uploads/articles/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

$featured_image = null;
$gallery_images = [];

// Featured image
if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
    $ext = strtolower(pathinfo($_FILES['featured_image']['name'], PATHINFO_EXTENSION));
    if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
        $featured_image = 'featured_' . time() . '_' . uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['featured_image']['tmp_name'], $upload_dir . $featured_image);
    }
}

// Gallery images
if (isset($_FILES['gallery_images']) && is_array($_FILES['gallery_images']['name'])) {
    foreach ($_FILES['gallery_images']['name'] as $key => $name) {
        if ($_FILES['gallery_images']['error'][$key] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                $filename = 'gallery_' . time() . '_' . $key . '_' . uniqid() . '.' . $ext;
                if (move_uploaded_file($_FILES['gallery_images']['tmp_name'][$key], $upload_dir . $filename)) {
                    $gallery_images[] = $filename;
                }
            }
        }
    }
}

if (!empty($errors)) {
    error_log('Validation errors: ' . print_r($errors, true));
    echo json_encode([
        'success' => false, 
        'errors' => $errors, 
        'message' => 'Validation failed: ' . implode(', ', $errors),
        'debug' => [
            'title' => $title,
            'content' => substr($content, 0, 50) . '...',
            'category' => $category
        ]
    ]);
    exit;
}

try {
    // Generate slug
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
    $original_slug = $slug;
    $counter = 1;
    
    while (true) {
        $db->query('SELECT id FROM articles WHERE slug = :slug');
        $db->bind(':slug', $slug);
        if (!$db->single()) break;
        $slug = $original_slug . '-' . $counter;
        $counter++;
    }
    
    // Get the actual user ID from users table for the logged-in admin
    $db->query('SELECT id FROM users ORDER BY id ASC LIMIT 1');
    $first_user = $db->single();
    $user_id = $first_user ? $first_user['id'] : null;
    
    // Insert article
    $db->query('INSERT INTO articles (
        user_id, title, slug, content, excerpt, category, tags,
        featured_image, featured_image_alt, gallery_images, reading_time,
        meta_title, meta_description, status, is_featured, is_trending, 
        is_premium, allow_comments, language, scheduled_at, published_at
    ) VALUES (
        :user_id, :title, :slug, :content, :excerpt, :category, :tags,
        :featured_image, :featured_image_alt, :gallery_images, :reading_time,
        :meta_title, :meta_description, :status, :is_featured, :is_trending,
        :is_premium, :allow_comments, :language, :scheduled_at, :published_at
    )');
    
    $db->bind(':user_id', $user_id);
    $db->bind(':title', $title);
    $db->bind(':slug', $slug);
    $db->bind(':content', $content);
    $db->bind(':excerpt', $excerpt ?: null);
    $db->bind(':category', $category);
    $db->bind(':tags', $tags ?: null);
    $db->bind(':featured_image', $featured_image);
    $db->bind(':featured_image_alt', $featured_image_alt ?: null);
    $db->bind(':gallery_images', !empty($gallery_images) ? json_encode($gallery_images) : null);
    $db->bind(':reading_time', $reading_time);
    $db->bind(':meta_title', $meta_title ?: null);
    $db->bind(':meta_description', $meta_description ?: null);
    $db->bind(':status', $status);
    $db->bind(':is_featured', $is_featured);
    $db->bind(':is_trending', $is_trending);
    $db->bind(':is_premium', $is_premium);
    $db->bind(':allow_comments', $allow_comments);
    $db->bind(':language', $language);
    $db->bind(':scheduled_at', $status === 'scheduled' ? $scheduled_at : null);
    $db->bind(':published_at', $status === 'published' ? date('Y-m-d H:i:s') : null);
    
    if ($db->execute()) {
        echo json_encode(['success' => true, 'message' => 'Article created successfully!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to create article']);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
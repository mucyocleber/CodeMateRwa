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

// Get article ID
$article_id = (int)($_POST['article_id'] ?? 0);
if (!$article_id) {
    echo json_encode(['success' => false, 'message' => 'Article ID is required']);
    exit;
}

// Check if article exists
$db->query('SELECT * FROM articles WHERE id = :id');
$db->bind(':id', $article_id);
$existing_article = $db->single();

if (!$existing_article) {
    echo json_encode(['success' => false, 'message' => 'Article not found']);
    exit;
}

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

$featured_image = $existing_article['featured_image']; // Keep existing image by default

// Featured image
if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
    $ext = strtolower(pathinfo($_FILES['featured_image']['name'], PATHINFO_EXTENSION));
    if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
        // Delete old image if exists
        if ($existing_article['featured_image'] && file_exists($upload_dir . $existing_article['featured_image'])) {
            unlink($upload_dir . $existing_article['featured_image']);
        }
        
        $featured_image = 'featured_' . time() . '_' . uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['featured_image']['tmp_name'], $upload_dir . $featured_image);
    }
}

if (!empty($errors)) {
    echo json_encode([
        'success' => false, 
        'errors' => $errors, 
        'message' => 'Validation failed: ' . implode(', ', $errors)
    ]);
    exit;
}

try {
    // Generate slug if title changed
    $slug = $existing_article['slug'];
    if ($title !== $existing_article['title']) {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
        $original_slug = $slug;
        $counter = 1;
        
        while (true) {
            $db->query('SELECT id FROM articles WHERE slug = :slug AND id != :id');
            $db->bind(':slug', $slug);
            $db->bind(':id', $article_id);
            if (!$db->single()) break;
            $slug = $original_slug . '-' . $counter;
            $counter++;
        }
    }
    
    // Update article
    $db->query('UPDATE articles SET 
        title = :title, slug = :slug, content = :content, excerpt = :excerpt, 
        category = :category, tags = :tags, featured_image = :featured_image, 
        featured_image_alt = :featured_image_alt, reading_time = :reading_time,
        meta_title = :meta_title, meta_description = :meta_description, 
        status = :status, is_featured = :is_featured, is_trending = :is_trending, 
        is_premium = :is_premium, allow_comments = :allow_comments, 
        language = :language, scheduled_at = :scheduled_at, 
        published_at = :published_at, updated_at = NOW()
        WHERE id = :id');
    
    $db->bind(':id', $article_id);
    $db->bind(':title', $title);
    $db->bind(':slug', $slug);
    $db->bind(':content', $content);
    $db->bind(':excerpt', $excerpt ?: null);
    $db->bind(':category', $category);
    $db->bind(':tags', $tags ?: null);
    $db->bind(':featured_image', $featured_image);
    $db->bind(':featured_image_alt', $featured_image_alt ?: null);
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
    $db->bind(':published_at', 
        $status === 'published' && $existing_article['status'] !== 'published' 
            ? date('Y-m-d H:i:s') 
            : $existing_article['published_at']
    );
    
    if ($db->execute()) {
        echo json_encode(['success' => true, 'message' => 'Article updated successfully!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update article']);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
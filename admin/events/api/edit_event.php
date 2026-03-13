<?php
require_once '../../includes/auth_check.php';
require_once '../../../config/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$db = new Database();
$errors = [];

// Get event ID
$event_id = (int)($_POST['event_id'] ?? 0);
if (!$event_id) {
    echo json_encode(['success' => false, 'message' => 'Event ID is required']);
    exit;
}

// Check if event exists
$db->query('SELECT * FROM events WHERE id = :id');
$db->bind(':id', $event_id);
$existing_event = $db->single();

if (!$existing_event) {
    echo json_encode(['success' => false, 'message' => 'Event not found']);
    exit;
}

// Get form data
$title = trim($_POST['title'] ?? '');
$event_type = trim($_POST['event_type'] ?? '');
$category = trim($_POST['category'] ?? '');
$description = trim($_POST['description'] ?? '');
$short_description = trim($_POST['short_description'] ?? '');
$event_date = trim($_POST['event_date'] ?? '');
$end_date = trim($_POST['end_date'] ?? '');
$format = trim($_POST['format'] ?? 'in_person');
$venue_name = trim($_POST['venue_name'] ?? '');
$virtual_link = trim($_POST['virtual_link'] ?? '');
$max_participants = (int)($_POST['max_participants'] ?? 50);
$tags = trim($_POST['tags'] ?? '');
$is_featured = isset($_POST['is_featured']) ? 1 : 0;
$is_free = isset($_POST['is_free']) ? 1 : 0;

// Validate required fields
if (empty($title)) $errors[] = 'Title is required';
if (empty($event_type)) $errors[] = 'Event type is required';
if (empty($category)) $errors[] = 'Category is required';
if (empty($description)) $errors[] = 'Description is required';
if (empty($event_date)) $errors[] = 'Event date is required';

// Handle file upload
$upload_dir = '../../../uploads/events/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

$featured_image = $existing_event['featured_image']; // Keep existing image by default

if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
    $ext = strtolower(pathinfo($_FILES['featured_image']['name'], PATHINFO_EXTENSION));
    if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
        // Delete old image if exists
        if ($existing_event['featured_image'] && file_exists($upload_dir . $existing_event['featured_image'])) {
            unlink($upload_dir . $existing_event['featured_image']);
        }
        
        $featured_image = 'event_' . time() . '_' . uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['featured_image']['tmp_name'], $upload_dir . $featured_image);
    }
}

if (!empty($errors)) {
    echo json_encode(['success' => false, 'message' => implode(', ', $errors)]);
    exit;
}

try {
    // Generate slug if title changed
    $slug = $existing_event['slug'];
    if ($title !== $existing_event['title']) {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
        $original_slug = $slug;
        $counter = 1;
        
        while (true) {
            $db->query('SELECT id FROM events WHERE slug = :slug AND id != :id');
            $db->bind(':slug', $slug);
            $db->bind(':id', $event_id);
            if (!$db->single()) break;
            $slug = $original_slug . '-' . $counter;
            $counter++;
        }
    }
    
    // Update event
    $db->query('UPDATE events SET 
        title = :title, slug = :slug, description = :description, short_description = :short_description,
        event_type = :event_type, category = :category, event_date = :event_date, end_date = :end_date,
        format = :format, venue_name = :venue_name, virtual_link = :virtual_link, 
        max_participants = :max_participants, featured_image = :featured_image, tags = :tags,
        is_featured = :is_featured, is_free = :is_free, updated_at = NOW()
        WHERE id = :id');
    
    $db->bind(':id', $event_id);
    $db->bind(':title', $title);
    $db->bind(':slug', $slug);
    $db->bind(':description', $description);
    $db->bind(':short_description', $short_description ?: null);
    $db->bind(':event_type', $event_type);
    $db->bind(':category', $category);
    $db->bind(':event_date', $event_date);
    $db->bind(':end_date', $end_date ?: null);
    $db->bind(':format', $format);
    $db->bind(':venue_name', $venue_name ?: null);
    $db->bind(':virtual_link', $virtual_link ?: null);
    $db->bind(':max_participants', $max_participants);
    $db->bind(':featured_image', $featured_image);
    $db->bind(':tags', $tags ?: null);
    $db->bind(':is_featured', $is_featured);
    $db->bind(':is_free', $is_free);
    
    if ($db->execute()) {
        echo json_encode(['success' => true, 'message' => 'Event updated successfully!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update event']);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
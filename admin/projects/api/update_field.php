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
$field = $input['field'] ?? '';
$value = $input['value'] ?? '';

if (!$project_id || !$field) {
    echo json_encode(['success' => false, 'message' => 'Invalid parameters']);
    exit;
}

// Validate field and value
$allowed_fields = ['project_type', 'status'];
if (!in_array($field, $allowed_fields)) {
    echo json_encode(['success' => false, 'message' => 'Invalid field']);
    exit;
}

if ($field === 'project_type' && !in_array($value, ['web_app', 'mobile_app', 'desktop_app', 'api', 'microservice', 'saas', 'ecommerce', 'ui_design', 'branding', 'prototype', 'wireframe', 'consulting', 'training', 'maintenance', 'integration', 'ai_ml', 'blockchain', 'iot', 'ar_vr'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid project type']);
    exit;
}

if ($field === 'status' && !in_array($value, ['planning', 'ongoing', 'testing', 'deployment', 'completed', 'maintenance', 'archived', 'cancelled'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid status']);
    exit;
}

$db = new Database();

// Check if project exists
$db->query('SELECT id FROM portfolio_projects WHERE id = :id');
$db->bind(':id', $project_id);
if (!$db->single()) {
    echo json_encode(['success' => false, 'message' => 'Project not found']);
    exit;
}

try {
    if ($field === 'project_type') {
        $db->query('UPDATE portfolio_projects SET project_type = :value WHERE id = :id');
    } else {
        $db->query('UPDATE portfolio_projects SET status = :value WHERE id = :id');
    }
    $db->bind(':value', $value);
    $db->bind(':id', $project_id);
    
    if ($db->execute()) {
        echo json_encode(['success' => true, 'message' => ucfirst(str_replace('_', ' ', $field)) . ' updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update ' . str_replace('_', ' ', $field)]);
    }
} catch (Exception $e) {
    error_log('Update field error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
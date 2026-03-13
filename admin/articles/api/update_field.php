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
$id = $input['id'] ?? null;
$field = $input['field'] ?? null;
$value = $input['value'] ?? null;

if (!$id || !$field) {
    echo json_encode(['success' => false, 'message' => 'ID and field required']);
    exit;
}

$allowed_fields = ['status', 'is_featured', 'is_trending'];
if (!in_array($field, $allowed_fields)) {
    echo json_encode(['success' => false, 'message' => 'Invalid field']);
    exit;
}

try {
    $db = new Database();
    $db->query("UPDATE articles SET $field = :value WHERE id = :id");
    $db->bind(':value', $value);
    $db->bind(':id', $id);
    $db->execute();
    
    echo json_encode(['success' => true, 'message' => 'Updated successfully']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Failed to update']);
}
?>
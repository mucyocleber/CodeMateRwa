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

if (!$id) {
    echo json_encode(['success' => false, 'message' => 'Article ID required']);
    exit;
}

try {
    $db = new Database();
    $db->query('DELETE FROM articles WHERE id = :id');
    $db->bind(':id', $id);
    $db->execute();
    
    echo json_encode(['success' => true, 'message' => 'Article deleted successfully']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Failed to delete article']);
}
?>
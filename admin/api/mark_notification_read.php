<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$id = $input['id'] ?? 0;

if ($id) {
    $db = new Database();
    $db->query('UPDATE admin_notifications SET is_read = 1 WHERE id = :id');
    $db->bind(':id', $id);
    $db->execute();
    
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false]);
}
?>
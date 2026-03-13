<?php
session_start();
require_once '../../config/database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['id'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit();
}

$contact_id = $input['id'];
$admin_notes = $input['admin_notes'] ?? '';

try {
    $stmt = $pdo->prepare("UPDATE contacts SET 
                           admin_notes = ?,
                           updated_at = CURRENT_TIMESTAMP 
                           WHERE id = ?");
    
    $stmt->execute([$admin_notes, $contact_id]);
    
    echo json_encode(['success' => true, 'message' => 'Notes saved successfully']);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Error saving notes: ' . $e->getMessage()]);
}
?>
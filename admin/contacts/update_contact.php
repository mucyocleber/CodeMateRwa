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
$status = $input['status'] ?? '';
$priority = $input['priority'] ?? '';
$assigned_to = $input['assigned_to'] ?? null;

try {
    $stmt = $pdo->prepare("UPDATE contacts SET 
                           status = ?, 
                           priority = ?, 
                           assigned_to = ?,
                           updated_at = CURRENT_TIMESTAMP 
                           WHERE id = ?");
    
    $stmt->execute([$status, $priority, $assigned_to, $contact_id]);
    
    echo json_encode(['success' => true, 'message' => 'Contact updated successfully']);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Error updating contact: ' . $e->getMessage()]);
}
?>
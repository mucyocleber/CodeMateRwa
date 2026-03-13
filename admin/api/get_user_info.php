<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';

header('Content-Type: application/json');

$db = new Database();
$db->query('SELECT username, full_name, role FROM admin_users WHERE id = :id');
$db->bind(':id', $_SESSION['admin_id']);
$user = $db->single();

if ($user) {
    echo json_encode([
        'success' => true,
        'username' => $user['username'],
        'full_name' => $user['full_name'],
        'role' => $user['role']
    ]);
} else {
    echo json_encode(['success' => false]);
}
?>
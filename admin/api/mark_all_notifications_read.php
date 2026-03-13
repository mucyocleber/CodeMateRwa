<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';

header('Content-Type: application/json');

$db = new Database();
$db->query('UPDATE admin_notifications SET is_read = 1 WHERE admin_id = :admin_id OR admin_id IS NULL');
$db->bind(':admin_id', $_SESSION['admin_id']);
$db->execute();

echo json_encode(['success' => true]);
?>
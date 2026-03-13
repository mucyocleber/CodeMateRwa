<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';

$db = new Database();
$admin_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$admin_id) {
    header('Location: index.php?error=invalid_id');
    exit;
}

// Prevent self-deletion
if ($admin_id == $_SESSION['admin_id']) {
    header('Location: index.php?error=cannot_delete_self');
    exit;
}

// Get admin user
$db->query('SELECT * FROM admin_users WHERE id = :id');
$db->bind(':id', $admin_id);
$admin = $db->single();

if (!$admin) {
    header('Location: index.php?error=admin_not_found');
    exit;
}

// Delete admin user
$db->query('DELETE FROM admin_users WHERE id = :id');
$db->bind(':id', $admin_id);

if ($db->execute()) {
    header('Location: index.php?success=admin_deleted');
} else {
    header('Location: index.php?error=delete_failed');
}
exit;
?>
<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';

$db = new Database();
$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    header('Location: index.php?error=Invalid team member ID');
    exit;
}

try {
    // Get team member info first
    $db->query('SELECT * FROM team_members WHERE id = :id');
    $db->bind(':id', $id);
    $member = $db->single();
    
    if (!$member) {
        header('Location: index.php?error=Team member not found');
        exit;
    }
    
    // Delete avatar file if exists
    if ($member['avatar']) {
        $avatar_path = '../../uploads/team/' . $member['avatar'];
        if (file_exists($avatar_path)) {
            unlink($avatar_path);
        }
    }
    
    // Delete from database
    $db->query('DELETE FROM team_members WHERE id = :id');
    $db->bind(':id', $id);
    
    if ($db->execute()) {
        header('Location: index.php?success=Team member deleted successfully');
    } else {
        header('Location: index.php?error=Failed to delete team member');
    }
} catch (Exception $e) {
    header('Location: index.php?error=Database error: ' . urlencode($e->getMessage()));
}
exit;
?>
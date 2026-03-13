<?php
require_once '../includes/auth_check.php';
require_once '../../config/database.php';

$db = new Database();
$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    header('Location: index.php?error=Invalid FAQ ID');
    exit;
}

// Check if FAQ exists
$db->query('SELECT id FROM faqs WHERE id = :id');
$db->bind(':id', $id);
$faq = $db->single();

if (!$faq) {
    header('Location: index.php?error=FAQ not found');
    exit;
}

try {
    // Delete the FAQ
    $db->query('DELETE FROM faqs WHERE id = :id');
    $db->bind(':id', $id);
    
    if ($db->execute()) {
        header('Location: index.php?success=FAQ deleted successfully');
    } else {
        header('Location: index.php?error=Failed to delete FAQ');
    }
} catch (Exception $e) {
    header('Location: index.php?error=Database error: ' . urlencode($e->getMessage()));
}

exit;
?>
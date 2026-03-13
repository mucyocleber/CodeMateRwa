<?php
session_start();
require_once '../../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../index.php');
    exit();
}

$contact_id = $_GET['id'] ?? 0;

if ($contact_id) {
    try {
        // Get contact info for logging
        $stmt = $pdo->prepare("SELECT name, email FROM contacts WHERE id = ?");
        $stmt->execute([$contact_id]);
        $contact = $stmt->fetch();
        
        if ($contact) {
            // Delete the contact
            $delete_stmt = $pdo->prepare("DELETE FROM contacts WHERE id = ?");
            $delete_stmt->execute([$contact_id]);
            
            $_SESSION['success_message'] = "Contact '{$contact['name']}' has been deleted successfully.";
        } else {
            $_SESSION['error_message'] = "Contact not found.";
        }
    } catch (PDOException $e) {
        $_SESSION['error_message'] = "Error deleting contact: " . $e->getMessage();
    }
} else {
    $_SESSION['error_message'] = "Invalid contact ID.";
}

header('Location: index.php');
exit();
?>
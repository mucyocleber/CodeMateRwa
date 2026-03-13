<?php
session_start();
require_once '../../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../index.php');
    exit();
}

if (isset($_GET['id'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM hero_slides WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        
        header('Location: index.php?message=Slide deleted successfully');
    } catch (PDOException $e) {
        header('Location: index.php?error=Error deleting slide');
    }
} else {
    header('Location: index.php');
}
exit();
?>
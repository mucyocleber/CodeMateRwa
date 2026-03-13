<?php
header('Content-Type: application/json');
require_once '../../config/database.php';

try {
    // Return empty array for now - can be expanded later
    echo json_encode([]);
} catch (Exception $e) {
    echo json_encode([]);
}
?>
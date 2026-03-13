<?php
header('Content-Type: application/json');
require_once '../includes/auth_check.php';
require_once '../../config/database.php';
require_once '../includes/PushNotificationManager.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

try {
    $db = new Database();
    $pushManager = new PushNotificationManager($db);
    
    $pushManager->sendNotificationToAdmin(
        $_SESSION['admin_id'],
        'Test Notification',
        'This is a test push notification from CodeMateRwa Admin',
        'info'
    );
    
    echo json_encode(['success' => true, 'message' => 'Test notification sent']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Server error: ' . $e->getMessage()]);
}
?>
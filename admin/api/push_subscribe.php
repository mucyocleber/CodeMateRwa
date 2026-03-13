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

$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['subscription'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid subscription data']);
    exit;
}

try {
    $db = new Database();
    $pushManager = new PushNotificationManager($db);
    
    $result = $pushManager->saveSubscription($_SESSION['admin_id'], $input['subscription']);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Subscription saved']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to save subscription']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Server error: ' . $e->getMessage()]);
}
?>
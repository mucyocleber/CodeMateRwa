<?php
session_start();
require_once 'config/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);

if (!$email) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid email address']);
    exit;
}

try {
    // Check if email already exists
    $check_stmt = $pdo->prepare("SELECT id, status FROM newsletter_subscribers WHERE email = ?");
    $check_stmt->execute([$email]);
    $existing = $check_stmt->fetch();
    
    if ($existing) {
        if ($existing['status'] === 'active') {
            echo json_encode(['success' => false, 'message' => 'You are already subscribed to our newsletter']);
            exit;
        } else {
            // Reactivate subscription
            $update_stmt = $pdo->prepare("UPDATE newsletter_subscribers SET status = 'active', subscribed_at = NOW(), unsubscribed_at = NULL WHERE email = ?");
            $update_stmt->execute([$email]);
            echo json_encode(['success' => true, 'message' => 'Welcome back! Your subscription has been reactivated']);
            exit;
        }
    }
    
    // Insert new subscriber
    $insert_stmt = $pdo->prepare("INSERT INTO newsletter_subscribers (email, ip_address, user_agent) VALUES (?, ?, ?)");
    $insert_stmt->execute([
        $email,
        $_SERVER['REMOTE_ADDR'] ?? null,
        $_SERVER['HTTP_USER_AGENT'] ?? null
    ]);
    
    echo json_encode(['success' => true, 'message' => 'Thank you for subscribing! You will receive our weekly insights']);
    
} catch (Exception $e) {
    error_log("Newsletter subscription error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Something went wrong. Please try again later']);
}
?>
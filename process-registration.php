<?php
session_start();
require_once 'config/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

try {
    $event_id = $_POST['event_id'] ?? null;
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $company = trim($_POST['company'] ?? '');
    $job_title = trim($_POST['job_title'] ?? '');
    $experience_level = $_POST['experience_level'] ?? 'beginner';
    $special_requirements = trim($_POST['special_requirements'] ?? '');
    $dietary_restrictions = trim($_POST['dietary_restrictions'] ?? '');
    
    // Validation
    if (!$event_id || !$full_name || !$email) {
        echo json_encode(['success' => false, 'message' => 'Please fill in all required fields']);
        exit;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Please enter a valid email address']);
        exit;
    }
    
    // Get event details
    $stmt = $pdo->prepare("SELECT * FROM events WHERE id = ? AND status IN ('published', 'registration_open')");
    $stmt->execute([$event_id]);
    $event = $stmt->fetch();
    
    if (!$event) {
        echo json_encode(['success' => false, 'message' => 'Event not found or registration not available']);
        exit;
    }
    
    // Check registration deadline
    $now = new DateTime();
    $reg_end = new DateTime($event['registration_end']);
    if ($now > $reg_end) {
        echo json_encode(['success' => false, 'message' => 'Registration deadline has passed']);
        exit;
    }
    
    // Check capacity
    if ($event['current_participants'] >= $event['max_participants']) {
        echo json_encode(['success' => false, 'message' => 'Event is full']);
        exit;
    }
    
    // Check if already registered
    $check_stmt = $pdo->prepare("SELECT id FROM event_registrations WHERE event_id = ? AND email = ?");
    $check_stmt->execute([$event_id, $email]);
    if ($check_stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'You are already registered for this event']);
        exit;
    }
    
    // Get user ID if logged in
    $user_id = $_SESSION['user_id'] ?? null;
    
    // Insert registration
    $stmt = $pdo->prepare("
        INSERT INTO event_registrations 
        (event_id, user_id, full_name, email, phone, company, job_title, experience_level, special_requirements, dietary_restrictions, status, payment_status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'confirmed', ?)
    ");
    
    $payment_status = $event['is_free'] ? 'waived' : 'pending';
    
    $stmt->execute([
        $event_id,
        $user_id,
        $full_name,
        $email,
        $phone,
        $company,
        $job_title,
        $experience_level,
        $special_requirements,
        $dietary_restrictions,
        $payment_status
    ]);
    
    $registration_id = $pdo->lastInsertId();
    
    // Update event participant count
    $pdo->prepare("UPDATE events SET current_participants = current_participants + 1, registrations_count = registrations_count + 1 WHERE id = ?")
        ->execute([$event_id]);
    
    // Mark confirmation as sent
    $pdo->prepare("UPDATE event_registrations SET confirmation_sent = TRUE, confirmed_at = NOW() WHERE id = ?")
        ->execute([$registration_id]);
    
    echo json_encode([
        'success' => true, 
        'message' => 'Registration successful!',
        'registration_id' => $registration_id
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Registration failed: ' . $e->getMessage()]);
}
?>
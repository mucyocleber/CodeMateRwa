<?php
session_start();
require_once '../config/database.php';
require_once '../config/google-config.php';

// Ensure clean JSON output
ob_clean();
header('Content-Type: application/json');

try {
    $input = json_decode(file_get_contents('php://input'), true);
    $credential = $input['credential'] ?? null;
    
    if (!$credential) {
        throw new Exception('No credential provided');
    }
    
    // Verify token with Google
    $url = 'https://oauth2.googleapis.com/tokeninfo?id_token=' . urlencode($credential);
    $response = file_get_contents($url);
    
    if (!$response) {
        throw new Exception('Failed to verify token');
    }
    
    $payload = json_decode($response, true);
    
    if (!$payload || !isset($payload['email'])) {
        throw new Exception('Invalid token');
    }
    
    $email = $payload['email'];
    $name = $payload['name'];
    $google_id = $payload['sub'];
    $avatar = $payload['picture'] ?? null;
    
    $db = new Database();
    
    // Check existing user
    $db->query('SELECT * FROM users WHERE email = :email');
    $db->bind(':email', $email);
    $user = $db->single();
    
    if ($user) {
        $user_id = $user['id'];
        $username = $user['username'];
    } else {
        // Create new user
        $username = strtolower(str_replace(' ', '', $name)) . rand(100, 999);
        
        $db->query('INSERT INTO users (full_name, email, username, google_id, avatar, status, role) VALUES (:name, :email, :username, :google_id, :avatar, "verified", "member")');
        $db->bind(':name', $name);
        $db->bind(':email', $email);
        $db->bind(':username', $username);
        $db->bind(':google_id', $google_id);
        $db->bind(':avatar', $avatar);
        $db->execute();
        
        $user_id = $db->lastInsertId();
    }
    
    // Set session
    $_SESSION['user_id'] = $user_id;
    $_SESSION['full_name'] = $name;
    $_SESSION['email'] = $email;
    $_SESSION['username'] = $username;
    $_SESSION['role'] = 'member';
    
    echo json_encode(['success' => true, 'redirect' => $user ? null : '../complete-profile.php']);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
<?php
session_start();
require_once '../config/database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

try {
    $db = new Database();
    
    // Prepare update data
    $updateFields = [];
    $params = [':id' => $_SESSION['user_id']];
    
    // Handle each field
    if (isset($_POST['full_name'])) {
        $updateFields[] = 'full_name = :full_name';
        $params[':full_name'] = trim($_POST['full_name']);
    }
    
    if (isset($_POST['email'])) {
        // Check if email is already taken by another user
        $db->query('SELECT id FROM users WHERE email = :email AND id != :user_id');
        $db->bind(':email', trim($_POST['email']));
        $db->bind(':user_id', $_SESSION['user_id']);
        if ($db->single()) {
            echo json_encode(['success' => false, 'message' => 'Email is already taken']);
            exit;
        }
        
        $updateFields[] = 'email = :email';
        $params[':email'] = trim($_POST['email']);
    }
    
    if (isset($_POST['phone'])) {
        $updateFields[] = 'phone = :phone';
        $params[':phone'] = trim($_POST['phone']);
    }
    
    if (isset($_POST['location'])) {
        $updateFields[] = 'location = :location';
        $params[':location'] = trim($_POST['location']);
    }
    
    if (isset($_POST['bio'])) {
        $updateFields[] = 'bio = :bio';
        $params[':bio'] = trim($_POST['bio']);
    }
    
    if (isset($_POST['experience_level'])) {
        $updateFields[] = 'experience_level = :experience_level';
        $params[':experience_level'] = $_POST['experience_level'];
    }
    
    if (isset($_POST['hourly_rate'])) {
        $updateFields[] = 'hourly_rate = :hourly_rate';
        $params[':hourly_rate'] = floatval($_POST['hourly_rate']);
    }
    
    if (isset($_POST['is_available_for_hire'])) {
        $updateFields[] = 'is_available_for_hire = :is_available_for_hire';
        $params[':is_available_for_hire'] = $_POST['is_available_for_hire'] === '1' ? 1 : 0;
    }
    
    if (isset($_POST['github_url'])) {
        $updateFields[] = 'github_url = :github_url';
        $params[':github_url'] = trim($_POST['github_url']);
    }
    
    if (isset($_POST['linkedin_url'])) {
        $updateFields[] = 'linkedin_url = :linkedin_url';
        $params[':linkedin_url'] = trim($_POST['linkedin_url']);
    }
    
    if (isset($_POST['website_url'])) {
        $updateFields[] = 'website_url = :website_url';
        $params[':website_url'] = trim($_POST['website_url']);
    }
    
    // Add updated_at timestamp
    $updateFields[] = 'updated_at = NOW()';
    
    if (empty($updateFields)) {
        echo json_encode(['success' => false, 'message' => 'No fields to update']);
        exit;
    }
    
    // Build and execute update query
    $sql = 'UPDATE users SET ' . implode(', ', $updateFields) . ' WHERE id = :id';
    $db->query($sql);
    
    foreach ($params as $key => $value) {
        $db->bind($key, $value);
    }
    
    $result = $db->execute();
    if ($result) {
        echo json_encode([
            'success' => true, 
            'message' => 'Profile updated successfully',
            'data' => $_POST
        ]);
    } else {
        echo json_encode([
            'success' => false, 
            'message' => 'Failed to update profile in database'
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
}
?>
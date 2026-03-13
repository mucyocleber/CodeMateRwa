<?php
session_start();
require_once '../config/database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

try {
    $db = new Database();
    
    $location = $_POST['location'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $bio = $_POST['bio'] ?? '';
    $experience_level = $_POST['experience_level'] ?? 'beginner';
    $hourly_rate = $_POST['hourly_rate'] ?? null;
    $is_available_for_hire = isset($_POST['is_available_for_hire']) ? 1 : 0;
    $github_url = $_POST['github_url'] ?? '';
    $linkedin_url = $_POST['linkedin_url'] ?? '';
    $website_url = $_POST['website_url'] ?? '';
    
    // Calculate profile completion percentage
    $completion = 40; // Base for having name and email
    if ($location) $completion += 10;
    if ($phone) $completion += 10;
    if ($bio) $completion += 15;
    if ($github_url) $completion += 10;
    if ($linkedin_url) $completion += 10;
    if ($website_url) $completion += 5;
    
    $db->query('UPDATE users SET 
        location = :location,
        phone = :phone,
        bio = :bio,
        experience_level = :experience_level,
        hourly_rate = :hourly_rate,
        is_available_for_hire = :is_available_for_hire,
        github_url = :github_url,
        linkedin_url = :linkedin_url,
        website_url = :website_url,
        profile_completion = :completion
        WHERE id = :user_id');
    
    $db->bind(':location', $location);
    $db->bind(':phone', $phone);
    $db->bind(':bio', $bio);
    $db->bind(':experience_level', $experience_level);
    $db->bind(':hourly_rate', $hourly_rate);
    $db->bind(':is_available_for_hire', $is_available_for_hire);
    $db->bind(':github_url', $github_url);
    $db->bind(':linkedin_url', $linkedin_url);
    $db->bind(':website_url', $website_url);
    $db->bind(':completion', $completion);
    $db->bind(':user_id', $_SESSION['user_id']);
    
    $db->execute();
    
    // Remove profile incomplete flag
    unset($_SESSION['profile_incomplete']);
    
    echo json_encode(['success' => true]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
?>
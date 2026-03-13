<?php
session_start();
require_once '../config/database.php';

header('Content-Type: application/json');

if (isset($_SESSION['user_id'])) {
    echo json_encode([
        'success' => true,
        'message' => 'Already logged in',
        'redirect' => '../dashboard.php'
    ]);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
    exit();
}

$full_name = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';
$phone = trim($_POST['phone'] ?? '');
$location = trim($_POST['location'] ?? '');
$github_url = trim($_POST['github_url'] ?? '');
$linkedin_url = trim($_POST['linkedin_url'] ?? '');
$website_url = trim($_POST['website_url'] ?? '');
$experience_level = $_POST['experience_level'] ?? 'beginner';
$role = $_POST['role'] ?? 'member';
$preferred_contact = $_POST['preferred_contact'] ?? 'email';
$hourly_rate = $_POST['hourly_rate'] ?? null;
$timezone = $_POST['timezone'] ?? 'Africa/Kigali';
$is_available_for_hire = isset($_POST['is_available_for_hire']) ? 1 : 0;

// Handle avatar upload
$avatar = null;
if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
    $upload_dir = '../uploads/avatars/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    
    $file_extension = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
    $avatar = uniqid() . '.' . $file_extension;
    $upload_path = $upload_dir . $avatar;
    
    if (move_uploaded_file($_FILES['avatar']['tmp_name'], $upload_path)) {
        $avatar = 'uploads/avatars/' . $avatar;
    } else {
        $avatar = null;
    }
}

// Validation
if (empty($full_name) || empty($email) || empty($username) || empty($password)) {
    echo json_encode([
        'success' => false,
        'message' => 'Please fill in all required fields'
    ]);
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode([
        'success' => false,
        'message' => 'Please enter a valid email address'
    ]);
    exit();
}

if (strlen($password) < 8) {
    echo json_encode([
        'success' => false,
        'message' => 'Password must be at least 8 characters long'
    ]);
    exit();
}

if ($password !== $confirm_password) {
    echo json_encode([
        'success' => false,
        'message' => 'Passwords do not match'
    ]);
    exit();
}

if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
    echo json_encode([
        'success' => false,
        'message' => 'Username can only contain letters, numbers, and underscores'
    ]);
    exit();
}

if (strlen($username) < 3 || strlen($username) > 30) {
    echo json_encode([
        'success' => false,
        'message' => 'Username must be between 3 and 30 characters'
    ]);
    exit();
}

try {
    $db = new Database();
    
    // Check if email already exists
    $db->query('SELECT id FROM users WHERE email = :email');
    $db->bind(':email', $email);
    if ($db->single()) {
        echo json_encode([
            'success' => false,
            'message' => 'Email address is already registered'
        ]);
        exit();
    }
    
    // Check if username already exists
    $db->query('SELECT id FROM users WHERE username = :username');
    $db->bind(':username', $username);
    if ($db->single()) {
        echo json_encode([
            'success' => false,
            'message' => 'Username is already taken'
        ]);
        exit();
    }
    
    // Create new user
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    $db->query('INSERT INTO users (full_name, email, username, password, phone, location, github_url, linkedin_url, website_url, experience_level, role, preferred_contact, hourly_rate, timezone, is_available_for_hire, avatar, bio, status, created_at) 
                VALUES (:full_name, :email, :username, :password, :phone, :location, :github_url, :linkedin_url, :website_url, :experience_level, :role, :preferred_contact, :hourly_rate, :timezone, :is_available_for_hire, :avatar, :bio, :status, NOW())');
    $db->bind(':full_name', $full_name);
    $db->bind(':email', $email);
    $db->bind(':username', $username);
    $db->bind(':password', $hashed_password);
    $db->bind(':phone', $phone);
    $db->bind(':location', $location);
    $db->bind(':github_url', $github_url);
    $db->bind(':linkedin_url', $linkedin_url);
    $db->bind(':website_url', $website_url);
    $db->bind(':experience_level', $experience_level);
    $db->bind(':role', $role);
    $db->bind(':preferred_contact', $preferred_contact);
    $db->bind(':hourly_rate', $hourly_rate);
    $db->bind(':timezone', $timezone);
    $db->bind(':is_available_for_hire', $is_available_for_hire);
    $db->bind(':avatar', $avatar);
    $db->bind(':bio', $bio);
    $db->bind(':status', 'not_verified');
    
    if ($db->execute()) {
        $user_id = $db->lastInsertId();
        
        echo json_encode([
            'success' => true,
            'message' => 'Registration successful! You can now login with your credentials.',
            'user_id' => $user_id
        ]);
        
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Registration failed. Please try again.'
        ]);
    }
    
} catch (Exception $e) {
    error_log('Registration error: ' . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred. Please try again.'
    ]);
}
?>
<?php
require_once '../../includes/auth_check.php';
require_once '../../../config/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$db = new Database();
$errors = [];

// Validate inputs
$username = trim($_POST['username'] ?? '');
$full_name = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$role = trim($_POST['role'] ?? '');
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

if (empty($username)) {
    $errors['username'] = 'Username is required';
} elseif (strlen($username) < 3) {
    $errors['username'] = 'Username must be at least 3 characters';
} else {
    // Check if username exists
    $db->query('SELECT id FROM admin_users WHERE username = :username');
    $db->bind(':username', $username);
    if ($db->single()) {
        $errors['username'] = 'Username already exists';
    }
}

if (empty($full_name)) {
    $errors['full_name'] = 'Full name is required';
}

if (empty($email)) {
    $errors['email'] = 'Email is required';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Invalid email format';
} else {
    // Check if email exists
    $db->query('SELECT id FROM admin_users WHERE email = :email');
    $db->bind(':email', $email);
    if ($db->single()) {
        $errors['email'] = 'Email already exists';
    }
}

if (empty($role)) {
    $errors['role'] = 'Role is required';
} elseif (!in_array($role, ['admin', 'mod', 'editor'])) {
    $errors['role'] = 'Invalid role selected';
}

if (empty($password)) {
    $errors['password'] = 'Password is required';
} elseif (strlen($password) < 6) {
    $errors['password'] = 'Password must be at least 6 characters';
}

if ($password !== $confirm_password) {
    $errors['confirm_password'] = 'Passwords do not match';
}

if (!empty($errors)) {
    echo json_encode(['success' => false, 'errors' => $errors, 'message' => 'Please fix the errors below']);
    exit;
}

try {
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    $db->query('INSERT INTO admin_users (username, full_name, email, password, role, status) VALUES (:username, :full_name, :email, :password, :role, :status)');
    $db->bind(':username', $username);
    $db->bind(':full_name', $full_name);
    $db->bind(':email', $email);
    $db->bind(':password', $hashed_password);
    $db->bind(':role', $role);
    $db->bind(':status', 'active');
    
    if ($db->execute()) {
        echo json_encode(['success' => true, 'message' => 'User created successfully!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to create user']);
    }
} catch (Exception $e) {
    error_log('Add user error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
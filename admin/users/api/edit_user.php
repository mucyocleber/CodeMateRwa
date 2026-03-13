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
$user_id = (int)($_POST['user_id'] ?? 0);
$username = trim($_POST['username'] ?? '');
$full_name = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$role = trim($_POST['role'] ?? '');
$status = trim($_POST['status'] ?? '');
$password = $_POST['password'] ?? '';

if (!$user_id) {
    echo json_encode(['success' => false, 'message' => 'Invalid user ID']);
    exit;
}

// Check if user exists
$db->query('SELECT * FROM admin_users WHERE id = :id');
$db->bind(':id', $user_id);
$current_user = $db->single();

if (!$current_user) {
    echo json_encode(['success' => false, 'message' => 'User not found']);
    exit;
}

if (empty($username)) {
    $errors['username'] = 'Username is required';
} elseif (strlen($username) < 3) {
    $errors['username'] = 'Username must be at least 3 characters';
} else {
    // Check if username exists for other users
    $db->query('SELECT id FROM admin_users WHERE username = :username AND id != :id');
    $db->bind(':username', $username);
    $db->bind(':id', $user_id);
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
    // Check if email exists for other users
    $db->query('SELECT id FROM admin_users WHERE email = :email AND id != :id');
    $db->bind(':email', $email);
    $db->bind(':id', $user_id);
    if ($db->single()) {
        $errors['email'] = 'Email already exists';
    }
}

if (empty($role)) {
    $errors['role'] = 'Role is required';
} elseif (!in_array($role, ['admin', 'mod', 'editor'])) {
    $errors['role'] = 'Invalid role selected';
}

if (empty($status)) {
    $errors['status'] = 'Status is required';
} elseif (!in_array($status, ['active', 'inactive'])) {
    $errors['status'] = 'Invalid status selected';
}

if (!empty($password) && strlen($password) < 6) {
    $errors['password'] = 'Password must be at least 6 characters';
}

if (!empty($errors)) {
    echo json_encode(['success' => false, 'errors' => $errors, 'message' => 'Please fix the errors below']);
    exit;
}

try {
    if (!empty($password)) {
        // Update with new password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $db->query('UPDATE admin_users SET username = :username, full_name = :full_name, email = :email, password = :password, role = :role, status = :status, updated_at = NOW() WHERE id = :id');
        $db->bind(':password', $hashed_password);
    } else {
        // Update without changing password
        $db->query('UPDATE admin_users SET username = :username, full_name = :full_name, email = :email, role = :role, status = :status, updated_at = NOW() WHERE id = :id');
    }
    
    $db->bind(':username', $username);
    $db->bind(':full_name', $full_name);
    $db->bind(':email', $email);
    $db->bind(':role', $role);
    $db->bind(':status', $status);
    $db->bind(':id', $user_id);
    
    if ($db->execute()) {
        echo json_encode(['success' => true, 'message' => 'User updated successfully!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update user']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Database error occurred']);
}
?>
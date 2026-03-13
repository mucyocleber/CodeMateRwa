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

$email_username = trim($_POST['email_username'] ?? '');
$password = $_POST['password'] ?? '';
$remember = isset($_POST['remember']);

if (empty($email_username) || empty($password)) {
    echo json_encode([
        'success' => false,
        'message' => 'Please fill in all fields'
    ]);
    exit();
}

try {
    $db = new Database();
    
    // Check if input is email or username
    if (filter_var($email_username, FILTER_VALIDATE_EMAIL)) {
        $db->query('SELECT * FROM users WHERE email = :email AND status IN ("verified", "not_verified")');
        $db->bind(':email', $email_username);
    } else {
        $db->query('SELECT * FROM users WHERE username = :username AND status IN ("verified", "not_verified")');
        $db->bind(':username', $email_username);
    }
    
    $user = $db->single();
    
    if ($user && password_verify($password, $user['password'])) {
        // Check if account is suspended or spam
        if ($user['status'] === 'suspended') {
            echo json_encode([
                'success' => false,
                'message' => 'Your account has been suspended. Please contact support.'
            ]);
            exit();
        }
        
        if ($user['status'] === 'spam') {
            echo json_encode([
                'success' => false,
                'message' => 'Your account has been flagged. Please contact support.'
            ]);
            exit();
        }
        
        // Set session variables
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['status'] = $user['status'];
        $_SESSION['avatar'] = $user['avatar'];
        $_SESSION['experience_level'] = $user['experience_level'];
        $_SESSION['location'] = $user['location'];
        
        // Update last login and last active
        $db->query('UPDATE users SET last_active = NOW() WHERE id = :id');
        $db->bind(':id', $user['id']);
        $db->execute();
        
        // Handle remember me
        if ($remember) {
            $token = bin2hex(random_bytes(32));
            setcookie('remember_token', $token, time() + (86400 * 30), '/'); // 30 days
            
            // Store token in database (you may want to create a remember_tokens table)
            $db->query('UPDATE users SET remember_token = :token WHERE id = :id');
            $db->bind(':token', hash('sha256', $token));
            $db->bind(':id', $user['id']);
            $db->execute();
        }
        
        // Determine redirect based on role
        $redirect = '../dashboard.php';
        if ($user['role'] === 'admin') {
            $redirect = '../admin/dashboard.php';
        }
        
        echo json_encode([
            'success' => true,
            'message' => 'Login successful! Redirecting...',
            'redirect' => $redirect,
            'user' => [
                'id' => $user['id'],
                'username' => $user['username'],
                'full_name' => $user['full_name'],
                'role' => $user['role'],
                'status' => $user['status'],
                'avatar' => $user['avatar'],
                'experience_level' => $user['experience_level']
            ]
        ]);
        
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid email/username or password'
        ]);
    }
    
} catch (Exception $e) {
    error_log('Login error: ' . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred. Please try again.'
    ]);
}
?>